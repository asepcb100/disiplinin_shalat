<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function coach()
    {
        return $this->belongsTo(Teacher::class, 'coach_teacher_id');
    }

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_extracurriculars')
            ->withPivot('id', 'academic_period_id', 'joined_date', 'status', 'notes')
            ->withTimestamps()
            ->using(StudentExtracurricular::class);
    }

    public function enrollments()
    {
        return $this->hasMany(StudentExtracurricular::class);
    }

    public function sessions()
    {
        return $this->hasMany(ExtracurricularSession::class);
    }
}
