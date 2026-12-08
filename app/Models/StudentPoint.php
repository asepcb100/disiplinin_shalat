<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentPoint extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'academic_period_id',
        'starting_point',
        'points_deducted',
        'points_rewarded',
        'remaining_point',
        'total_point',
        'total_reward_records',
        'level',
        'stage_code',
        'last_recalculated_at',
    ];

    protected function casts(): array
    {
        return [
            'starting_point' => 'integer',
            'points_deducted' => 'integer',
            'points_rewarded' => 'integer',
            'remaining_point' => 'integer',
            'total_point' => 'integer',
            'total_reward_records' => 'integer',
            'last_recalculated_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(DisciplineStage::class, 'stage_code', 'stage_code');
    }

    /**
     * Determine if student's remaining points is at or below zero (critical DO stage).
     */
    public function isCritical(): bool
    {
        return (int) $this->remaining_point <= 0 || (int) $this->points_deducted >= 100;
    }
}
