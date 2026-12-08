<?php

namespace App\Models;

use Database\Factories\ClassRoomFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    /** @use HasFactory<ClassRoomFactory> */
    use HasFactory, HasUuids;

    protected $table = 'classes';

    protected $fillable = [
        'academic_period_id',
        'homeroom_teacher_id',
        'name',
        'grade',
        'major',
        'capacity',
        'shift',
    ];

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function homeroomTeacher()
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function teachingLoads()
    {
        return $this->hasMany(TeacherSubject::class, 'class_room_id');
    }

    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class, 'class_room_id');
    }
}
