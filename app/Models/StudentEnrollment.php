<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentEnrollment extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'student_enrollments';

    protected $fillable = [
        'student_id',
        'academic_period_id',
        'class_room_id',
        'grade',
        'major',
        'status',
        'promoted',
        'from_class_room_id',
        'notes',
    ];

    protected $casts = [
        'promoted' => 'boolean',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_room_id');
    }

    public function fromClassRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'from_class_room_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
