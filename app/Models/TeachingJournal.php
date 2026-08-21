<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TeachingJournal extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'schedule_entry_id',
        'teacher_id',
        'class_id',
        'subject_id',
        'academic_year_id',
        'time_slot_id',
        'date',
        'standar_kompetensi',
        'kompetensi_dasar',
        'materi',
        'catatan',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function scheduleEntry()
    {
        return $this->belongsTo(ScheduleEntry::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function attendances()
    {
        return $this->hasMany(JournalAttendance::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
