<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\StudentPoint;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticController extends Controller
{
    public function dashboard(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return view('analytics.dashboard', ['error' => 'Tahun ajaran aktif tidak ditemukan.']);
        }

        // 1. Siswa berisiko tinggi (SP1, SP2, Terancam Dikeluarkan)
        $highRiskStudents = StudentPoint::with(['student.classRoom'])
            ->where('academic_period_id', $activePeriod->id)
            ->whereIn('level', ['sp1', 'sp2', 'terancam_dikeluarkan'])
            ->orderBy('total_point', 'desc')
            ->limit(10)
            ->get();

        // 2. Tren Pelanggaran per Bulan (dalam semester aktif)
        $violationsTrend = Violation::select(
            DB::raw('MONTH(date) as month'),
            DB::raw('COUNT(id) as count')
        )
            ->whereBetween('date', [$activePeriod->start_date, $activePeriod->end_date])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // 3. Rekap Absensi Global Harian (Hari ini)
        $today = now()->toDateString();
        $attendanceSummary = Attendance::select('status', DB::raw('COUNT(id) as count'))
            ->where('academic_period_id', $activePeriod->id)
            ->where('date', $today)
            ->groupBy('status')
            ->get();

        return view('analytics.dashboard', compact(
            'activePeriod',
            'highRiskStudents',
            'violationsTrend',
            'attendanceSummary'
        ) + [
            // Blade still reads $activeAcademic; converted in the view pass.
            'activeAcademic' => $activePeriod->academicYear,
        ]);
    }
}
