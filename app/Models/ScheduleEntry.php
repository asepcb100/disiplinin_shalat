<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ScheduleEntry extends Model
{
    /** @use HasFactory<\Database\Factories\ScheduleEntryFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'schedule_id',
        'time_slot_id',
        'subject_id',
        'teacher_id',
        'room_id',
        'day_of_week',
        'merge_group_id',
        'notes',
    ];

    /**
     * Get all entries that share the same merge group.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<self, self>
     */
    public function mergedEntries(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(self::class, 'merge_group_id', 'merge_group_id');
    }

    /**
     * Check if this entry is part of a merge group.
     */
    public function isMerged(): bool
    {
        return $this->merge_group_id !== null;
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
