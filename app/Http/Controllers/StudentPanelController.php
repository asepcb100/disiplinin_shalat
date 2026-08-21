<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\Sanction;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPanelController extends Controller
{
    public function jadwal(): View
    {
        $user = auth()->user();
        $student = $user->student;
        $activeAcademic = AcademicYear::where('is_active', true)->first();
        $todayDayNum = match (strtolower(now()->locale('id')->dayName)) {
            'senin' => 1, 'selasa' => 2, 'rabu' => 3, 'kamis' => 4, 'jumat' => 5, 'sabtu' => 6, default => 0,
        };

        $entries = collect();
        if ($student && $activeAcademic) {
            $entries = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot', 'schedule.classRoom'])
                ->join('time_slots', 'time_slots.id', '=', 'schedule_entries.time_slot_id')
                ->whereHas('schedule', fn ($q) => $q->where('class_id', $student->class_id)->where('academic_year_id', $activeAcademic->id))
                ->select('schedule_entries.*')
                ->orderBy('day_of_week')
                ->orderBy('time_slots.sequence')
                ->get();
        }

        return view('student.jadwal', [
            'entries' => $entries,
            'todayDayNum' => $todayDayNum,
            'student' => $student,
        ]);
    }

    public function absensi(Request $request): View
    {
        $user = auth()->user();
        $student = $user->student;

        $attendances = collect();
        if ($student) {
            $attendances = Attendance::with(['classRoom', 'timeSlot'])
                ->where('student_id', $student->id)
                ->orderByDesc('date')
                ->paginate(15);
        }

        return view('student.absensi', [
            'attendances' => $attendances,
            'student' => $student,
        ]);
    }

    public function pelanggaran(): View
    {
        $user = auth()->user();
        $student = $user->student;

        $violations = collect();
        $totalPoints = 0;
        if ($student) {
            $violations = Violation::with(['category', 'reporter'])
                ->where('student_id', $student->id)
                ->orderByDesc('date')
                ->paginate(15);

            $totalPoints = Violation::where('student_id', $student->id)->sum('point_deducted');
        }

        return view('student.pelanggaran', [
            'violations' => $violations,
            'totalPoints' => $totalPoints,
            'student' => $student,
        ]);
    }

    public function sanksi(): View
    {
        $user = auth()->user();
        $student = $user->student;

        $sanctions = collect();
        if ($student) {
            $sanctions = Sanction::with(['violation.category', 'handler'])
                ->where('student_id', $student->id)
                ->orderByDesc('sanction_date')
                ->paginate(15);
        }

        return view('student.sanksi', [
            'sanctions' => $sanctions,
            'student' => $student,
        ]);
    }

    public function kartuDigital(): View
    {
        $user = auth()->user();
        $student = $user->student;
        $card = null;
        if ($student) {
            $card = \App\Models\StudentCard::where('student_id', $student->id)->where('status', 'aktif')->first();
        }

        $schoolProfile = \App\Models\SchoolProfile::first();
        $schoolName = strtoupper($schoolProfile->name ?? config('app.name', 'Disiplin.in'));
        $hasLogo = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));

        return view('student.kartu-digital', [
            'student' => $student,
            'card' => $card,
            'schoolProfile' => $schoolProfile,
            'schoolName' => $schoolName,
            'hasLogo' => $hasLogo,
        ]);
    }
}
