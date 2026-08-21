<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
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

    public function homeroomClasses()
    {
        return $this->hasMany(ClassRoom::class, 'homeroom_teacher_id');
    }

    public function homeroomClass()
    {
        $activeAcademic = AcademicYear::where('is_active', true)->first();

        return $this->hasOne(ClassRoom::class, 'homeroom_teacher_id')
            ->when($activeAcademic, fn($q) => $q->where('academic_year_id', $activeAcademic->id));
    }

    public function coachedExtracurriculars()
    {
        return $this->hasMany(Extracurricular::class, 'coach_teacher_id');
    }
}
