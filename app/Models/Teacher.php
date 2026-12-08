<?php

namespace App\Models;

use Database\Factories\TeacherFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Teacher extends Model
{
    /** @use HasFactory<TeacherFactory> */
    use HasFactory, HasUuids;

    /**
     * Day keys used by the schedule grid, mapped to their Indonesian labels.
     *
     * @var array<string, string>
     */
    public const SCHEDULE_DAYS = [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
    ];

    /**
     * Day numbers as stored in `schedule_entries.day_of_week`, limited to the
     * days the grid renders.
     *
     * @var array<int, string>
     */
    private const SCHEDULE_DAY_NUMBERS = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    /**
     * Normalize a stored `day_of_week` value into a schedule grid day key.
     *
     * Returns null for days the grid does not render, such as Sunday.
     */
    public static function scheduleDayKey(int|string|null $dayOfWeek): ?string
    {
        if (is_numeric($dayOfWeek)) {
            return self::SCHEDULE_DAY_NUMBERS[(int) $dayOfWeek] ?? null;
        }

        return array_key_exists((string) $dayOfWeek, self::SCHEDULE_DAYS) ? (string) $dayOfWeek : null;
    }

    /**
     * Normalize a day value into the number stored in `day_of_week`.
     *
     * Returns null for days the grid does not render, such as Sunday.
     */
    public static function scheduleDayNumber(int|string|null $dayOfWeek): ?int
    {
        $dayKey = static::scheduleDayKey($dayOfWeek);

        if ($dayKey === null) {
            return null;
        }

        $number = array_search($dayKey, self::SCHEDULE_DAY_NUMBERS, true);

        return $number === false ? null : (int) $number;
    }

    protected $fillable = [
        'user_id',
        'nip',
        'employee_number',
        'specialization',
        'max_hours_per_week',
    ];

    public function getNameAttribute(): string
    {
        return $this->user->name;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function teachingLoads()
    {
        return $this->hasMany(TeacherSubject::class, 'teacher_id');
    }

    /**
     * Resolve the semester that workload figures default to.
     */
    public static function workloadPeriod(): ?AcademicPeriod
    {
        return AcademicPeriod::current();
    }

    /**
     * Teaching loads limited to the given semester, defaulting to the current
     * one. When no period can be resolved, every load is returned.
     *
     * @return Collection<int, TeacherSubject>
     */
    public function teachingLoadsForPeriod(?AcademicPeriod $period = null): Collection
    {
        $period ??= static::workloadPeriod();

        return $this->teachingLoads()
            ->when($period, fn ($query) => $query->whereHas(
                'classRoom',
                fn ($classQuery) => $classQuery->where('academic_period_id', $period->id)
            ))
            ->with(['subject', 'classRoom'])
            ->get();
    }

    /**
     * Planned weekly teaching hours, i.e. the sum of the teaching load hours.
     */
    public function weeklyTeachingHours(?AcademicPeriod $period = null): int
    {
        return (int) $this->teachingLoadsForPeriod($period)->sum('hours');
    }

    /**
     * Weekly teaching hours already placed in the schedule grid.
     */
    public function scheduledWeeklyHours(?AcademicPeriod $period = null): int
    {
        return $this->scheduledEntriesQuery($period ?? static::workloadPeriod())->count();
    }

    /**
     * Weekly teaching hours that are still waiting to be placed in the schedule.
     */
    public function remainingWeeklyHours(?AcademicPeriod $period = null): int
    {
        return $this->weeklyTeachingHours($period) - $this->scheduledWeeklyHours($period);
    }

    /**
     * Per teaching load breakdown of the weekly workload, with the number of
     * hours already scheduled for each class/subject pair.
     *
     * @return Collection<int, array{class_room_id: string, class_name: string, subject_id: string, subject_name: string, target: int, scheduled: int, remaining: int}>
     */
    public function teachingLoadBreakdown(?AcademicPeriod $period = null): Collection
    {
        $period ??= static::workloadPeriod();

        $scheduledByPair = $this->scheduledEntriesQuery(null)
            ->join('schedules', 'schedules.id', '=', 'schedule_entries.schedule_id')
            ->join('classes', 'classes.id', '=', 'schedules.class_id')
            ->when(
                $period,
                fn ($query) => $query->where('classes.academic_period_id', $period->id)
            )
            ->toBase()
            ->selectRaw('classes.id as class_id, schedule_entries.subject_id, count(*) as scheduled')
            ->groupBy('classes.id', 'schedule_entries.subject_id')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->class_id.':'.$row->subject_id => (int) $row->scheduled]);

        return $this->teachingLoadsForPeriod($period)
            ->map(function (TeacherSubject $load) use ($scheduledByPair) {
                $target = (int) $load->hours;
                $scheduled = (int) $scheduledByPair->get($load->class_room_id.':'.$load->subject_id, 0);

                return [
                    'class_room_id' => $load->class_room_id,
                    'class_name' => $load->classRoom?->name ?? '-',
                    'subject_id' => $load->subject_id,
                    'subject_name' => $load->subject?->name ?? '-',
                    'target' => $target,
                    'scheduled' => $scheduled,
                    'remaining' => $target - $scheduled,
                ];
            })
            ->values();
    }

    /**
     * Base query for this teacher's schedule entries within a semester.
     *
     * @return Builder<ScheduleEntry>
     */
    protected function scheduledEntriesQuery(?AcademicPeriod $period = null): Builder
    {
        return ScheduleEntry::where('teacher_id', $this->getKey())
            ->when($period, fn ($query) => $query->whereHas(
                'schedule',
                fn ($scheduleQuery) => $scheduleQuery->where('academic_period_id', $period->id)
            ));
    }

    /**
     * This teacher's weekly teaching grid, keyed by day then time slot, so it
     * can be rendered with the same layout as the schedules page.
     *
     * @return array<string, array<string, array<int, ScheduleEntry>>>
     */
    public function weeklyTeachingGrid(?AcademicPeriod $period = null): array
    {
        $entries = $this->scheduledEntriesQuery($period ?? static::workloadPeriod())
            ->with(['subject', 'schedule.classRoom', 'room'])
            ->get();

        $grid = [];

        foreach ($entries as $entry) {
            $day = static::scheduleDayKey($entry->day_of_week);

            if ($day === null) {
                continue;
            }

            $grid[$day][$entry->time_slot_id][] = $entry;
        }

        return $grid;
    }

    public function homeroomClasses()
    {
        return $this->hasMany(ClassRoom::class, 'homeroom_teacher_id');
    }

    public function homeroomClass()
    {
        $currentPeriod = AcademicPeriod::current();

        return $this->hasOne(ClassRoom::class, 'homeroom_teacher_id')
            ->when($currentPeriod, fn ($q) => $q->where('academic_period_id', $currentPeriod->id));
    }

    public function coachedExtracurriculars()
    {
        return $this->hasMany(Extracurricular::class, 'coach_teacher_id');
    }
}
