<?php

namespace App\Models;

use Database\Factories\ScheduleChangeFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleChange extends Model
{
    /** @use HasFactory<ScheduleChangeFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'schedule_entry_id',
        'created_by',
        'substitute_teacher_id',
        'new_room_id',
        'new_time_slot_id',
        'change_date',
        'change_type',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'change_date' => 'date',
        ];
    }

    public function entry()
    {
        return $this->belongsTo(ScheduleEntry::class, 'schedule_entry_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function substituteTeacher()
    {
        return $this->belongsTo(Teacher::class, 'substitute_teacher_id');
    }

    public function newRoom()
    {
        return $this->belongsTo(Room::class, 'new_room_id');
    }

    public function newTimeSlot()
    {
        return $this->belongsTo(TimeSlot::class, 'new_time_slot_id');
    }
}
