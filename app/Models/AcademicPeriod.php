<?php

namespace App\Models;

use Database\Factories\AcademicPeriodFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * One semester inside a school year.
 *
 * A year always holds two of these, Ganjil and Genap. Everything that has to
 * stay separable per semester — classes, schedules, attendance, points and the
 * disciplinary record — hangs off the period rather than the year, because the
 * year reference alone can no longer say which semester it meant.
 */
class AcademicPeriod extends Model
{
    /** @use HasFactory<AcademicPeriodFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'academic_year_id',
        'semester',
        'start_date',
        'end_date',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    protected function semester(): Attribute
    {
        return Attribute::make(
            get: fn (int|string|null $value) => self::normalizeSemester($value) === 2 ? 'Genap' : 'Ganjil',
            set: fn (int|string|null $value) => self::normalizeSemester($value),
        );
    }

    /**
     * The stored semester code, for form fields and comparisons needing 1 or 2.
     *
     * This is an `Attribute` accessor, so it is read as a property
     * (`$period->semesterCode`). Calling it as a method returns the Attribute
     * object instead of the resolved value, which makes every `=== 1`
     * comparison silently false.
     */
    public function semesterCode(): Attribute
    {
        return Attribute::make(
            get: fn (): int => (int) ($this->getAttributes()['semester'] ?? 0),
        );
    }

    /**
     * Normalize a semester value from either a label or its numeric code.
     */
    public static function normalizeSemester(int|string|null $value): int
    {
        if (is_numeric($value)) {
            return (int) $value === 2 ? 2 : 1;
        }

        return Str::lower(trim((string) $value)) === 'genap' ? 2 : 1;
    }

    public function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->semester.' '.$this->academicYear->year_label,
        );
    }

    /**
     * The period the app currently runs on.
     */
    public static function current(): ?self
    {
        return static::query()->current()->first();
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeSemester(Builder $query, int|string $semester): Builder
    {
        return $query->where('semester', self::normalizeSemester($semester));
    }

    /**
     * The semester a given calendar date falls inside.
     */
    public static function findForDate(mixed $date): ?self
    {
        if (! $date) {
            return null;
        }

        $day = $date instanceof \DateTimeInterface
            ? $date->format('Y-m-d')
            : substr((string) $date, 0, 10);

        return static::query()
            ->join('academic_years', 'academic_years.id', '=', 'academic_periods.academic_year_id')
            ->whereDate('academic_periods.start_date', '<=', $day)
            ->whereDate('academic_periods.end_date', '>=', $day)
            ->orderByDesc('academic_periods.start_date')
            ->select('academic_periods.*')
            ->first();
    }

    public function containsDate(mixed $date): bool
    {
        if (! $date || ! $this->start_date || ! $this->end_date) {
            return false;
        }

        $day = $date instanceof \DateTimeInterface
            ? $date->format('Y-m-d')
            : substr((string) $date, 0, 10);

        return $day >= $this->start_date->format('Y-m-d')
            && $day <= $this->end_date->format('Y-m-d');
    }

    /**
     * Whether this period opens a new school year.
     *
     * Ganjil starts a year and Genap continues it, which is what decides whether
     * a promotion moves the student up a grade: a Ganjil to Genap move keeps the
     * grade, a Genap to Ganjil move adds one.
     */
    public function startsNewSchoolYear(): bool
    {
        return $this->semesterCode === 1;
    }

    /**
     * The next semester in the promotion chain.
     *
     * Ganjil is followed by the Genap of the same year, and Genap by the Ganjil
     * of the following year, so the chain reads 1, 2, 3, 4, 5, 6 across three
     * school years.
     */
    public function nextInChain(): ?self
    {
        if ($this->semesterCode === 1) {
            return static::query()
                ->where('academic_year_id', $this->academic_year_id)
                ->where('semester', 2)
                ->first();
        }

        return static::query()
            ->join('academic_years', 'academic_years.id', '=', 'academic_periods.academic_year_id')
            ->where('academic_periods.semester', 1)
            ->whereDate('academic_years.start_date', '>', $this->academicYear->start_date)
            ->orderBy('academic_years.start_date')
            ->select('academic_periods.*')
            ->first();
    }

    /**
     * The previous semester in the promotion chain.
     */
    public function previousInChain(): ?self
    {
        if ($this->semesterCode === 2) {
            return static::query()
                ->where('academic_year_id', $this->academic_year_id)
                ->where('semester', 1)
                ->first();
        }

        return static::query()
            ->join('academic_years', 'academic_years.id', '=', 'academic_periods.academic_year_id')
            ->where('academic_periods.semester', 2)
            ->whereDate('academic_years.start_date', '<', $this->academicYear->start_date)
            ->orderByDesc('academic_years.start_date')
            ->select('academic_periods.*')
            ->first();
    }

    /**
     * Move the current flag onto this period, leaving exactly one active period.
     */
    public function markAsCurrent(): void
    {
        static::query()->where('is_current', true)->whereKeyNot($this->getKey())->update(['is_current' => false]);

        $this->forceFill(['is_current' => true])->save();
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function classRooms(): HasMany
    {
        return $this->hasMany(ClassRoom::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function counselings(): HasMany
    {
        return $this->hasMany(Counseling::class);
    }

    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class);
    }

    public function extracurriculars(): HasMany
    {
        return $this->hasMany(Extracurricular::class);
    }

    public function studentExtracurriculars(): HasMany
    {
        return $this->hasMany(StudentExtracurricular::class);
    }

    public function dutySchedules(): HasMany
    {
        return $this->hasMany(DutySchedule::class);
    }

    public function studentCards(): HasMany
    {
        return $this->hasMany(StudentCard::class);
    }

    public function studentPoints(): HasMany
    {
        return $this->hasMany(StudentPoint::class);
    }

    public function electionPeriods(): HasMany
    {
        return $this->hasMany(ElectionPeriod::class);
    }

    public function teachingJournals(): HasMany
    {
        return $this->hasMany(TeachingJournal::class);
    }
}
