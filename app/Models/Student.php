<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'class_id',
        'nis',
        'nisn',
        'full_name',
        'birthplace',
        'photo_path',
        'date_of_birth',
        'gender',
        'parent_name',
        'parent_phone',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }

    public function sanctions()
    {
        return $this->hasMany(Sanction::class);
    }

    public function extracurriculars()
    {
        return $this->belongsToMany(Extracurricular::class, 'student_extracurriculars')
            ->withPivot('id', 'academic_period_id', 'joined_date', 'status', 'notes')
            ->withTimestamps()
            ->using(StudentExtracurricular::class);
    }

    public function homeVisits()
    {
        return $this->hasMany(HomeVisit::class);
    }

    public function scholarships()
    {
        return $this->hasMany(StudentScholarship::class);
    }

    public function parents()
    {
        return $this->belongsToMany(User::class, 'parent_students', 'student_id', 'parent_user_id')
            ->withPivot('relationship')
            ->withTimestamps();
    }

    public function cards()
    {
        return $this->hasMany(StudentCard::class);
    }

    public function activeCard()
    {
        return $this->hasOne(StudentCard::class)->where('status', 'aktif')->latestOfMany();
    }

    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function currentEnrollment()
    {
        return $this->hasOne(StudentEnrollment::class)
            ->where('status', 'active')
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true));
    }

    public function counselings()
    {
        return $this->hasMany(Counseling::class);
    }

    public function points()
    {
        return $this->hasMany(StudentPoint::class);
    }

    public function rewards()
    {
        return $this->hasMany(StudentReward::class);
    }

    public function grades()
    {
        return $this->hasMany(StudentGrade::class);
    }

    public function currentPoint()
    {
        return $this->hasOne(StudentPoint::class)
            ->whereHas('academicYear', fn ($q) => $q->where('is_active', true));
    }
}
