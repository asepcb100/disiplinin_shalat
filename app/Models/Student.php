<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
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
                    ->withPivot('id', 'academic_year_id', 'joined_date', 'status', 'notes')
                    ->withTimestamps()
                    ->using(StudentExtracurricular::class);
    }

    public function homeVisits()
    {
        return $this->hasMany(HomeVisit::class);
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
}
