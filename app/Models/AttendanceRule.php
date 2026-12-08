<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    /**
     * Determine check-in status ("hadir"|"terlambat") for a given server time.
     *
     * Lateness is judged in whole minutes relative to the minute of
     * late_threshold_time, so a tap that lands on the exact batas-telat minute
     * (e.g. 06:30:59 vs batas 06:30) is still on time. This avoids flagging
     * students as late just because they tap a few seconds after the threshold
     * or because the device clock drifts a little.
     */
    public function checkinStatus(string $time): string
    {
        $threshold = Carbon::parse($this->late_threshold_time)->startOfMinute();

        if (! Carbon::parse($time)->startOfMinute()->gt($threshold)) {
            return 'hadir';
        }

        $minutesLate = (int) $threshold->diffInMinutes(Carbon::parse($time)->startOfMinute());

        return $minutesLate > (int) $this->late_tolerance_minutes ? 'terlambat' : 'hadir';
    }
}
