<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AttendanceRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_name',
        'shift',
        'checkin_start_time',
        'late_threshold_time',
        'late_tolerance_minutes',
        'checkout_start_time',
        'checkout_end_time',
        'is_active',
    ];

    /**
     * Get the attendance rule for today.
     */
    public static function getTodayRule($shift = 'full')
    {
        // Get Indonesian day name (Senin, Selasa, etc)
        $todayName = Carbon::now()->locale('id')->translatedFormat('l');
        
        return self::where('day_name', $todayName)
                   ->where('shift', $shift)
                   ->where('is_active', true)
                   ->first();
    }
}
