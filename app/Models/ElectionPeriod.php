<?php

namespace App\Models;

use Database\Factories\ElectionPeriodFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class ElectionPeriod extends Model
{
    /** @use HasFactory<ElectionPeriodFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'academic_period_id',
        'title',
        'description',
        'start_datetime',
        'end_datetime',
        'status',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function academicYear(): HasOneThrough
    {
        return $this->hasOneThrough(
            AcademicYear::class,
            AcademicPeriod::class,
            'id',
            'id',
            'academic_period_id',
            'academic_year_id'
        );
    }

    public function getAcademicYearIdAttribute(): ?string
    {
        return $this->academicPeriod?->academic_year_id;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(ElectionCandidate::class)->orderBy('candidate_number');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(ElectionVote::class);
    }
}
