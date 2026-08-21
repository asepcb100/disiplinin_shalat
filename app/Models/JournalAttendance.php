<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JournalAttendance extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'teaching_journal_id',
        'student_id',
        'status',
        'notes',
    ];

    public function teachingJournal()
    {
        return $this->belongsTo(TeachingJournal::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
