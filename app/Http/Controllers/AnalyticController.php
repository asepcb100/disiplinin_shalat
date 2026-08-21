<?php

namespace App\Http\Controllers;

use App\Models\StudentPoint;
use App\Models\Violation;
use App\Models\Attendance;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticController extends Controller
{
    public function dashboard(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
            return view('analytics.dashboard', ['error' => 'Tahun ajaran aktif tidak ditemukan.']);
        }

        // 1. Siswa berisiko tinggi (SP1, SP2, Terancam Dikeluarkan)
        $highRiskStudents = StudentPoint::with(['student.classRoom'])
            ->where('academic_year_id', $activeYear->id)
            ->whereIn('level', ['sp1', 'sp2', 'terancam_dikeluarkan'])
            ->orderBy('total_point', 'desc')
            ->limit(10)
            ->get();

        // 2. Tren Pelanggaran per Bulan (dalam tahun ajaran aktif)
        $violationsTrend = Violation::select(
                DB::raw('MONTH(date) as month'),
                DB::raw('COUNT(id) as count')
            )
            ->whereBetween('date', [$activeYear->start_date ?? now()->startOfYear(), $activeYear->end_date ?? now()->endOfYear()])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // 3. Rekap Absensi Global Harian (Hari ini)
        $today = now()->toDateString();
        $attendanceSummary = Attendance::select('status', DB::raw('COUNT(id) as count'))
            ->where('academic_year_id', $activeYear->id)
            ->where('date', $today)
            ->groupBy('status')
            ->get();

        return view('analytics.dashboard', compact(
            'activeYear',
            'highRiskStudents',
            'violationsTrend',
            'attendanceSummary'
        ));
    }
}
