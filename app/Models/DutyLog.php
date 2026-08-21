<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DutyLog extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'duty_schedule_id',
        'recorded_by',
        'student_id',
        'activity_type',
        'time',
        'description',
    ];

    public function schedule()
    {
        return $this->belongsTo(DutySchedule::class, 'duty_schedule_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
