<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\Student;
use App\Models\TeacherSubject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Copies a semester's teaching structure into another semester.
 *
 * Master data (teachers, students, subjects, rooms, time slots) belongs to the
 * school, not to a semester, so only the per-period structure is duplicated:
 * classes, their schedules, the schedule entries and the teaching loads.
 */
class AcademicPeriodCloner
{
    /**
     * Grade 12 (XII) is the final year of the SMA/SMK curriculum, so promoting
     * past it is never valid.
     */
    private const GRADUATING_GRADE = 12;

    /**
     * Clone a period without touching grades, keeping names and homeroom teachers.
     *
     * @return array{classes: int, schedules: int, entries: int, teaching_loads: int, students: int, skipped_classes: int}
     */
    public function copyFrom(AcademicPeriod $source, AcademicPeriod $target, bool $moveStudents = false): array
    {
        return $this->cloneStructure($source, $target, false, $moveStudents);
    }

    /**
     * Clone a period as part of a promotion, moving the roster up a grade.
     *
     * A grade only advances when the target period opens a new school year, so
     * Ganjil to Genap keeps the class as it is while Genap to Ganjil of the next
     * year moves the student on.
     *
     * @return array{classes: int, schedules: int, entries: int, teaching_loads: int, students: int, skipped_classes: int}
     */
    public function promoteSemester(AcademicPeriod $source, AcademicPeriod $target): array
    {
        $this->guardConsecutive($source, $target);

        return $this->cloneStructure($source, $target, $target->startsNewSchoolYear(), false);
    }

    /**
     * @return array{classes: int, schedules: int, entries: int, teaching_loads: int, students: int, skipped_classes: int}
     */
    private function cloneStructure(AcademicPeriod $source, AcademicPeriod $target, bool $advanceGrade, bool $moveStudents): array
    {
        if ($source->is($target)) {
            throw new InvalidArgumentException('Periode sumber dan tujuan tidak boleh sama.');
        }

        return DB::transaction(function () use ($source, $target, $advanceGrade, $moveStudents): array {
            $summary = [
                'classes' => 0,
                'schedules' => 0,
                'entries' => 0,
                'teaching_loads' => 0,
                'students' => 0,
                'skipped_classes' => 0,
            ];

            // Merge groups are shared across the schedules of a merger class, so
            // the map has to live for the whole run, not per class.
            $mergeGroups = [];

            $source->classRooms()
                ->with(['schedules.entries', 'teachingLoads'])
                ->orderBy('name')
                ->get()
                ->each(function (ClassRoom $class) use ($target, $advanceGrade, $moveStudents, &$summary, &$mergeGroups): void {
                    if ($advanceGrade && $class->grade >= self::GRADUATING_GRADE) {
                        // Grade 12 is the graduating year, so there is no next grade
                        // to move into. Those students leave the roster instead of
                        // being promoted into a non-existent "grade 13" class.
                        $summary['skipped_classes']++;

                        return;
                    }

                    $targetGrade = $advanceGrade ? $class->grade + 1 : $class->grade;
                    $targetName = $advanceGrade
                        ? $this->generateTargetClassName($class->name, $targetGrade)
                        : $class->name;

                    if ($this->targetAlreadyHasClass($target, $targetName, $targetGrade, $class->major)) {
                        $summary['skipped_classes']++;

                        return;
                    }

                    $clone = ClassRoom::create([
                        'academic_period_id' => $target->id,
                        // A promoted roster gets a new homeroom teacher assigned by
                        // the school, while a Ganjil to Genap move keeps the same one
                        // because it is the same class for the rest of the year.
                        'homeroom_teacher_id' => $advanceGrade ? null : $class->homeroom_teacher_id,
                        'name' => $targetName,
                        'grade' => $targetGrade,
                        'major' => $class->major,
                        'capacity' => $class->capacity,
                        'shift' => $class->shift,
                    ]);
                    $summary['classes']++;

                    foreach ($class->schedules as $schedule) {
                        $scheduleClone = Schedule::create([
                            'academic_period_id' => $target->id,
                            'class_id' => $clone->id,
                            'status' => 'draft',
                        ]);
                        $summary['schedules']++;

                        foreach ($schedule->entries as $entry) {
                            ScheduleEntry::create([
                                'schedule_id' => $scheduleClone->id,
                                'time_slot_id' => $entry->time_slot_id,
                                'subject_id' => $entry->subject_id,
                                'teacher_id' => $entry->teacher_id,
                                'room_id' => $entry->room_id,
                                'day_of_week' => $entry->day_of_week,
                                'merge_group_id' => $this->remapMergeGroup($mergeGroups, $entry->merge_group_id),
                                'notes' => $entry->notes,
                            ]);
                            $summary['entries']++;
                        }
                    }

                    foreach ($class->teachingLoads as $load) {
                        TeacherSubject::create([
                            'teacher_id' => $load->teacher_id,
                            'subject_id' => $load->subject_id,
                            'class_room_id' => $clone->id,
                            'hours' => $load->hours,
                        ]);
                        $summary['teaching_loads']++;
                    }

                    if ($moveStudents) {
                        $summary['students'] += Student::where('class_id', $class->id)
                            ->update(['class_id' => $clone->id]);
                    }
                });

            return $summary;
        }, 3);
    }

    /**
     * The target has to be the very next semester in the chain, so a promotion
     * cannot skip Ganjil or move backwards.
     */
    private function guardConsecutive(AcademicPeriod $source, AcademicPeriod $target): void
    {
        if ($source->is($target)) {
            throw new InvalidArgumentException('Periode sumber dan tujuan tidak boleh sama.');
        }

        $expected = $source->nextInChain();

        if ($expected === null || ! $target->is($expected)) {
            throw new InvalidArgumentException(
                'Promosi hanya boleh ke semester berikutnya: Ganjil ke Genap, atau Genap ke Ganjil tahun berikutnya.'
            );
        }
    }

    /**
     * A class is identified by name, grade and major, so re-running the clone
     * skips what is already there instead of tripping the schedules unique key.
     */
    private function targetAlreadyHasClass(AcademicPeriod $target, string $name, int $grade, ?string $major): bool
    {
        return ClassRoom::where('academic_period_id', $target->id)
            ->where('name', $name)
            ->where('grade', $grade)
            ->where(function ($query) use ($major) {
                $query->whereNull('major');

                if ($major !== null) {
                    $query->orWhere('major', $major);
                }
            })
            ->exists();
    }

    /**
     * Hand every merge group a fresh id for the target period.
     *
     * The schedule grid resolves merge partners by merge_group_id without
     * filtering on the period, so keeping the source id would surface last
     * period's classes as merger partners in the new one.
     *
     * @param  array<string, string>  $map
     */
    private function remapMergeGroup(array &$map, ?string $groupId): ?string
    {
        if ($groupId === null) {
            return null;
        }

        return $map[$groupId] ??= (string) Str::uuid();
    }

    /**
     * Generate the target class name for the next grade.
     * E.g., "X IPA 1" → "XI IPA 1", "XI TKJ 2" → "XII TKJ 2"
     */
    private function generateTargetClassName(string $sourceName, int $targetGrade): string
    {
        $gradeMap = [
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        $targetRoman = $gradeMap[$targetGrade] ?? (string) $targetGrade;

        if (preg_match('/^(X|XI|XII)\s+(.+)$/', $sourceName, $matches)) {
            return $targetRoman.' '.$matches[2];
        }

        return $targetRoman.' '.$sourceName;
    }
}
