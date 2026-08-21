<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\HomeVisit;
use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\Violation;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Halaman publik jadwal pelajaran.
     */
    public function jadwal(Request $request)
    {
        $activeAcademic = AcademicYear::where('is_active', true)->first();
        $classes = ClassRoom::when($activeAcademic, fn ($q) => $q->where('academic_year_id', $activeAcademic->id))
            ->orderBy('grade')
            ->orderBy('name')
            ->get();

        $selectedClassId = $request->get('class_id');
        
        if ($selectedClassId) {
            $selectedClass = ClassRoom::find($selectedClassId);
        } else {
            $selectedClass = ClassRoom::when($activeAcademic, fn ($query) => $query->where('academic_year_id', $activeAcademic->id))
                ->orderBy('grade')
                ->orderBy('name')
                ->first();
        }

        $entries = collect();
        if ($selectedClass && $activeAcademic) {
            $schedule = Schedule::where('class_id', $selectedClass->id)
                ->where('academic_year_id', $activeAcademic->id)
                ->first();

            if ($schedule) {
                $entries = ScheduleEntry::with(['subject', 'timeSlot', 'teacher'])
                    ->where('schedule_id', $schedule->id)
                    ->get()
                    ->groupBy('day_of_week');
            }
        }

        $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        $todayDayNum = (int) now()->locale('id')->dayOfWeekIso;

        return view('public.jadwal', compact('classes', 'selectedClass', 'entries', 'days', 'todayDayNum', 'activeAcademic'));
    }

    /**
     * Halaman publik rekap absensi.
     */
    public function absensi(Request $request)
    {
        $activeAcademic = AcademicYear::where('is_active', true)->first();
        $classes = ClassRoom::when($activeAcademic, fn ($q) => $q->where('academic_year_id', $activeAcademic->id))
            ->orderBy('grade')
            ->orderBy('name')
            ->get();

        $selectedClassId = $request->get('class_id', $classes->first()?->id);
        $selectedDate = $request->get('date', now()->toDateString());
        $selectedClass = $classes->find($selectedClassId);

        $attendances = Attendance::with('student')
            ->when($selectedClassId, fn ($q) => $q->where('class_id', $selectedClassId))
            ->where('date', $selectedDate)
            ->latest()
            ->get()
            ->unique('student_id');

        $summary = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'alpa' => $attendances->where('status', 'alpa')->count(),
            'terlambat' => $attendances->where('status', 'terlambat')->count(),
        ];

        return view('public.absensi', compact('classes', 'selectedClass', 'attendances', 'summary', 'selectedDate', 'activeAcademic'));
    }

    /**
     * Halaman publik data pelanggaran.
     */
    public function pelanggaran(Request $request)
    {
        $activeAcademic = AcademicYear::where('is_active', true)->first();

        $search = $request->get('search');
        $selectedCategories = $request->get('categories', []);

        $violations = Violation::with(['student.classRoom', 'category'])
            ->when($search, fn ($q, $s) => $q->whereHas('student', fn ($sq) => $sq->where('full_name', 'like', "%$s%")))
            ->when(!empty($selectedCategories), fn ($q) => $q->whereIn('violation_category_id', $selectedCategories))
            ->orderByDesc('date')
            ->paginate(15);

        $totalViolations = Violation::when($search, fn ($q, $s) => $q->whereHas('student', fn ($sq) => $sq->where('full_name', 'like', "%$s%")))
            ->when(!empty($selectedCategories), fn ($q) => $q->whereIn('violation_category_id', $selectedCategories))
            ->count();
        $totalThisMonth = Violation::when($search, fn ($q, $s) => $q->whereHas('student', fn ($sq) => $sq->where('full_name', 'like', "%$s%")))
            ->when(!empty($selectedCategories), fn ($q) => $q->whereIn('violation_category_id', $selectedCategories))
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();
        $totalPoints = Violation::when($search, fn ($q, $s) => $q->whereHas('student', fn ($sq) => $sq->where('full_name', 'like', "%$s%")))
            ->when(!empty($selectedCategories), fn ($q) => $q->whereIn('violation_category_id', $selectedCategories))
            ->sum('point_deducted');
        $totalStudentsViolated = Violation::when($search, fn ($q, $s) => $q->whereHas('student', fn ($sq) => $sq->where('full_name', 'like', "%$s%")))
            ->when(!empty($selectedCategories), fn ($q) => $q->whereIn('violation_category_id', $selectedCategories))
            ->distinct('student_id')->count('student_id');

        $categories = \App\Models\ViolationCategory::orderBy('name')->get();

        return view('public.pelanggaran', compact('violations', 'totalViolations', 'totalThisMonth', 'totalPoints', 'totalStudentsViolated', 'categories'));
    }

    /**
     * Halaman publik data kunjungan rumah.
     */
    public function kunjungan(Request $request)
    {
        $homeVisits = HomeVisit::with(['student.classRoom'])
            ->when($request->get('search'), function ($q, $s) {
                $q->whereHas('student', fn ($sq) => $sq->where('full_name', 'like', "%$s%"));
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        $totalVisits = HomeVisit::count();
        $selesai = HomeVisit::where('status', 'selesai')->count();
        $direncanakan = HomeVisit::where('status', 'direncanakan')->count();
        $berlangsung = HomeVisit::where('status', 'berlangsung')->count();

        return view('public.kunjungan', compact('homeVisits', 'totalVisits', 'selesai', 'direncanakan', 'berlangsung'));
    }
}
