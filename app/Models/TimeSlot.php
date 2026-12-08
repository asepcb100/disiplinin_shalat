<?php

namespace App\Models;

use Database\Factories\TimeSlotFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    /** @use HasFactory<TimeSlotFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'sequence',
        'slot_number',
        'start_time',
        'end_time',
        'is_break',
        'label',
    ];

    protected function casts(): array
    {
        return [
            'is_break' => 'boolean',
        ];
    }
}
