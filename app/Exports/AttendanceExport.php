<?php

namespace App\Exports;

use Carbon\Carbon;

class AttendanceExport extends AttendanceMonthlyExport
{
    public function __construct(
        $monthOrStartDate = null,
        $yearOrEndDate = null,
        public ?string $classId = null,
    ) {
        $month = now()->month;
        $year = now()->year;

        if (is_numeric($monthOrStartDate) && (int) $monthOrStartDate >= 1 && (int) $monthOrStartDate <= 12) {
            $month = (int) $monthOrStartDate;
            $year = is_numeric($yearOrEndDate) ? (int) $yearOrEndDate : now()->year;
        } elseif (is_string($monthOrStartDate) && ! empty($monthOrStartDate)) {
            try {
                $carbon = Carbon::parse($monthOrStartDate);
                $month = $carbon->month;
                $year = $carbon->year;
            } catch (\Throwable) {
            }
        }

        parent::__construct($month, $year, $this->classId);
    }
}
