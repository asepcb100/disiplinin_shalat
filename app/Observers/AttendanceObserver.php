<?php

namespace App\Observers;

use App\Models\Attendance;
use App\Services\StudentPointService;

class AttendanceObserver
{
    public function __construct(
        protected StudentPointService $pointService
    ) {}

    /**
     * Handle the Attendance "created" event.
     */
    public function created(Attendance $attendance): void
    {
        if ($attendance->status === 'hadir') {
            $this->pointService->awardOnTimeAttendance($attendance);
        }
    }

    /**
     * Handle the Attendance "updated" event.
     */
    public function updated(Attendance $attendance): void
    {
        $originalStatus = $attendance->getOriginal('status');
        $newStatus = $attendance->status;

        if ($originalStatus !== 'hadir' && $newStatus === 'hadir') {
            $this->pointService->awardOnTimeAttendance($attendance);
        } elseif ($originalStatus === 'hadir' && $newStatus !== 'hadir') {
            $this->pointService->revokeAttendanceReward($attendance);
        }
    }

    /**
     * Handle the Attendance "deleted" event.
     */
    public function deleted(Attendance $attendance): void
    {
        $this->pointService->revokeAttendanceReward($attendance);
    }
}
