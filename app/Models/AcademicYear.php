<?php

namespace App\Models;

use Database\Factories\AcademicYearFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AcademicYear extends Model
{
    /** @use HasFactory<AcademicYearFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'year_label',
        'start_date',
        'end_date',
        'ganjil_start',
        'ganjil_end',
        'genap_start',
        'genap_end',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'ganjil_start' => 'date',
            'ganjil_end' => 'date',
            'genap_start' => 'date',
            'genap_end' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->year_label,
        );
    }

    /**
     * The school year the app currently runs on.
     *
     * Most call sites used to repeat `where('is_active', true)->first()`
     * inline, which made it impossible to reason about the "no active year"
     * case in one place.
     */
    public static function active(): ?self
    {
        return static::query()->active()->first();
    }

    public static function current(): ?self
    {
        return static::active();
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * The school year a given calendar date falls inside.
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
            ->whereDate('ganjil_start', '<=', $day)
            ->whereDate('genap_end', '>=', $day)
            ->orderByDesc('ganjil_start')
            ->first();
    }

    public function containsDate(mixed $date): bool
    {
        if (! $date || ! $this->ganjil_start || ! $this->genap_end) {
            return false;
        }

        $day = $date instanceof \DateTimeInterface
            ? $date->format('Y-m-d')
            : substr((string) $date, 0, 10);

        return $day >= $this->ganjil_start->format('Y-m-d')
            && $day <= $this->genap_end->format('Y-m-d');
    }

    /**
     * The two semesters this school year contains.
     */
    public function periods(): HasMany
    {
        return $this->hasMany(AcademicPeriod::class)->orderBy('semester');
    }

    public function ganjil(): HasOne
    {
        return $this->hasOne(AcademicPeriod::class)->where('semester', 1);
    }

    public function genap(): HasOne
    {
        return $this->hasOne(AcademicPeriod::class)->where('semester', 2);
    }

    /**
     * The semester of this year that the app currently runs on.
     */
    public function currentPeriod(): HasOne
    {
        return $this->hasOne(AcademicPeriod::class)->where('is_current', true);
    }

    public function studentPoints(): HasMany
    {
        return $this->hasMany(StudentPoint::class);
    }

    /**
     * The chain position of this year's semesters, counting 1, 2, 3, 4 across
     * successive school years.
     *
     * @return array{0: int, 1: int}
     */
    public function chainPositions(): array
    {
        $earlier = static::query()
            ->whereDate('ganjil_start', '<', $this->ganjil_start)
            ->count();

        return [$earlier * 2 + 1, $earlier * 2 + 2];
    }
}
