<?php

namespace App\Services;

use App\Models\AttendanceRule;
use App\Models\Holiday;
use Carbon\Carbon;

class DayStatusService
{
    /**
     * Determine whether today (or a given date) is closed for attendance,
     * either because it is a national holiday or because no effective
     * attendance rule is active for that day.
     *
     * @return array{closed: bool, holiday: ?Holiday, dayName: string, isWeekend: bool, title: string, subtitle: string, detail: string, dateLabel: string}
     */
    public function status(?Carbon $date = null): array
    {
        $date ??= Carbon::today();
        $dayName = $date->locale('id')->translatedFormat('l');

        $holiday = Holiday::where('date', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('end_date')->whereDate('date', $date)
                    ->orWhere(function ($range) use ($date) {
                        $range->whereNotNull('end_date')->whereDate('end_date', '>=', $date);
                    });
            })
            ->latest('date')
            ->first();

        $isEffective = AttendanceRule::where('day_name', $dayName)->where('is_active', true)->exists();

        $closed = $holiday !== null || ! $isEffective;
        $isWeekend = in_array($dayName, ['Sabtu', 'Minggu']);
        $dateLabel = $date->translatedFormat('l, d F Y');

        if ($holiday) {
            $title = 'Selamat Hari Libur';
            $subtitle = $holiday->name;
            $detail = $holiday->end_date
                ? $holiday->date->translatedFormat('d F Y').' - '.$holiday->end_date->translatedFormat('d F Y')
                : $holiday->date->translatedFormat('d F Y');
        } elseif ($isWeekend) {
            $title = 'Selamat Berakhir Pekan';
            $subtitle = 'Hari '.$dayName.' bukan hari efektif belajar';
            $detail = 'Absensi siswa ditutup pada akhir pekan.';
        } else {
            $title = 'Hari Ini Bukan Hari Efektif Belajar';
            $subtitle = $dayName.' dinonaktifkan pada pengaturan absensi';
            $detail = 'Absensi siswa ditutup hari ini.';
        }

        return compact('closed', 'holiday', 'dayName', 'isWeekend', 'title', 'subtitle', 'detail', 'dateLabel');
    }
}
