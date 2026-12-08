<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Sanction;
use App\Models\ScheduleEntry;
use App\Models\SchoolProfile;
use App\Models\StudentCard;
use App\Models\StudentPoint;
use App\Models\StudentReward;
use App\Models\StudentScholarship;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPanelController extends Controller
{
    public function jadwal(): View
    {
        $user = auth()->user();
        $student = $user->student;
        $activePeriod = AcademicPeriod::current();
        $activeAcademic = $activePeriod?->academicYear;
        $todayDayNum = match (strtolower(now()->locale('id')->dayName)) {
            'senin' => 1, 'selasa' => 2, 'rabu' => 3, 'kamis' => 4, 'jumat' => 5, 'sabtu' => 6, default => 0,
        };

        $entries = collect();
        if ($student && $activePeriod) {
            $entries = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot', 'schedule.classRoom'])
                ->join('time_slots', 'time_slots.id', '=', 'schedule_entries.time_slot_id')
                ->whereHas('schedule', fn ($q) => $q->where('class_id', $student->class_id)->where('academic_period_id', $activePeriod->id))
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

    public function reward(): View
    {
        $user = auth()->user();
        $student = $user->student;

        $rewards = collect();
        $studentPoint = null;
        $totalRewardPoints = 0;
        $myRank = 1;
        $activeYear = AcademicYear::active();

        if ($student) {
            $studentPoint = $student->points()->where('academic_year_id', $activeYear?->id)->first();
            $rewards = StudentReward::with(['category', 'awardedBy'])
                ->where('student_id', $student->id)
                ->orderByDesc('date')
                ->paginate(15);

            $totalRewardPoints = (int) ($studentPoint?->points_rewarded ?? StudentReward::where('student_id', $student->id)->sum('point_awarded'));
            $remPoints = $studentPoint ? $studentPoint->remaining_point : (100 + $totalRewardPoints);
            $myRank = StudentPoint::where('remaining_point', '>', $remPoints)->count() + 1;
        }

        return view('student.reward', [
            'rewards' => $rewards,
            'student' => $student,
            'studentPoint' => $studentPoint,
            'totalRewardPoints' => $totalRewardPoints,
            'myRank' => $myRank,
        ]);
    }

    public function beasiswa(): View
    {
        $user = auth()->user();
        $student = $user->student;

        $scholarships = collect();
        $totalAmount = 0;
        if ($student) {
            $scholarships = StudentScholarship::with(['scholarship', 'academicYear'])
                ->where('student_id', $student->id)
                ->orderByDesc('received_date')
                ->paginate(15);

            $totalAmount = (float) StudentScholarship::where('student_id', $student->id)->sum('amount');
        }

        return view('student.beasiswa', [
            'scholarships' => $scholarships,
            'student' => $student,
            'totalAmount' => $totalAmount,
        ]);
    }

    public function kartuDigital(): View
    {
        $user = auth()->user();
        $student = $user->student;
        $card = null;
        if ($student) {
            $card = StudentCard::where('student_id', $student->id)->where('status', 'aktif')->first();
        }

        $schoolProfile = SchoolProfile::first();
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
