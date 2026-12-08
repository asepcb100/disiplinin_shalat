<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGrade extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'exam_id',
        'student_id',
        'score',
        'letter_grade',
        'is_passed',
        'is_remedial',
        'remedial_score',
        'final_score',
        'teacher_notes',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'float',
            'is_passed' => 'boolean',
            'is_remedial' => 'boolean',
            'remedial_score' => 'float',
            'final_score' => 'float',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
