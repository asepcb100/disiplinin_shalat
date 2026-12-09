<?php

namespace App\Http\Controllers\Api;

use App\Helpers\PhoneHelper;
use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\ScheduleEntry;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudentPoint;
use App\Models\StudentReward;
use App\Models\Violation;
use App\Services\GradeService;
use App\Services\StudentPointService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ParentAccessController extends Controller
{
    /**
     * Get school profile and active period for landing header.
     */
    public function getSchoolInfo(): JsonResponse
    {
        $schoolProfile = SchoolProfile::first();
        $activePeriod = AcademicPeriod::with('academicYear')->current()->first();

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $schoolProfile?->name ?? 'SMK NEGERI 1 CONTOH',
                'address' => $schoolProfile?->address ? ($schoolProfile->address.($schoolProfile->city ? ', '.$schoolProfile->city : '')) : 'Jl. Pendidikan No. 1, Kota Prestasi',
                'logo_url' => $schoolProfile?->logo_path ? asset($schoolProfile->logo_path) : null,
                'background_url' => $schoolProfile?->image_background ? asset($schoolProfile->image_background) : asset('images/bg_sekolah.png'),
                'npsn' => $schoolProfile?->npsn,
                'accreditation_level' => $schoolProfile?->accreditation_level,
                'phone' => $schoolProfile?->phone,
                'email' => $schoolProfile?->email,
                'website' => $schoolProfile?->website,
                'principal_name' => $schoolProfile?->principal_name,
                'active_period' => $activePeriod ? [
                    'name' => ($activePeriod->semester ? ucfirst($activePeriod->semester) : 'Ganjil').' '.($activePeriod->academicYear?->name ?? '2026/2027'),
                    'date_range' => ($activePeriod->start_date?->format('d M Y') ?? '01 Jul 2026').' – '.($activePeriod->end_date?->format('d M Y') ?? '31 Dec 2026'),
                    'is_active' => (bool) $activePeriod->is_current,
                ] : null,
            ],
        ]);
    }

    /**
     * Search students by name for autocomplete (min 3 characters).
     */
    public function searchStudents(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 3) {
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Ketik minimal 3 karakter untuk mencari.',
            ]);
        }

        $students = Student::with('classRoom')
            ->where('full_name', 'like', '%'.$query.'%')
            ->orderBy('full_name')
            ->take(10)
            ->get()
            ->map(fn (Student $student) => [
                'id' => $student->id,
                'full_name' => $student->full_name,
                'class_name' => $student->classRoom?->name ?? 'Belum ada kelas',
            ]);

        return response()->json([
            'success' => true,
            'data' => $students,
        ]);
    }

    /**
     * Verify parent access by matching student_id and parent_phone.
     */
    public function verifyAccess(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|uuid|exists:students,id',
            'parent_phone' => 'required|string|min:8|max:20',
        ]);

        $student = Student::with('classRoom')->findOrFail($validated['student_id']);

        if (empty($student->parent_phone)) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP orang tua/wali belum terdaftar pada siswa ini di sekolah. Silakan hubungi pihak sekolah.',
            ], 422);
        }

        if (! PhoneHelper::matches($student->parent_phone, $validated['parent_phone'])) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP tidak cocok dengan data orang tua/wali siswa yang dipilih.',
                'errors' => [
                    'parent_phone' => ['Nomor HP tidak sesuai dengan data terdaftar.'],
                ],
            ], 422);
        }

        $normalizedPhone = PhoneHelper::normalize($student->parent_phone);

        // Create encrypted session token (valid for 60 days)
        $token = Crypt::encryptString(json_encode([
            'student_id' => $student->id,
            'phone' => $normalizedPhone,
            'exp' => now()->addDays(60)->timestamp,
        ], JSON_THROW_ON_ERROR));

        // Find potential siblings sharing the same normalized phone
        $siblings = Student::with('classRoom')
            ->where('id', '!=', $student->id)
            ->whereNotNull('parent_phone')
            ->get()
            ->filter(fn (Student $s) => PhoneHelper::matches($s->parent_phone, $normalizedPhone))
            ->values()
            ->map(fn (Student $s) => [
                'id' => $s->id,
                'full_name' => $s->full_name,
                'class_name' => $s->classRoom?->name ?? 'Belum ada kelas',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Verifikasi berhasil.',
            'data' => [
                'access_token' => $token,
                'active_student' => [
                    'id' => $student->id,
                    'nis' => $student->nis,
                    'nisn' => $student->nisn,
                    'full_name' => $student->full_name,
                    'class_name' => $student->classRoom?->name ?? 'Belum ada kelas',
                    'parent_name' => $student->parent_name,
                    'photo_url' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                ],
                'siblings' => $siblings,
            ],
        ]);
    }

    /**
     * Get daily overview for the active student.
     */
    public function getOverview(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->get('current_student');
        $today = Carbon::today()->toDateString();

        $todayAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->first();

        $pointRecord = StudentPoint::where('student_id', $student->id)
            ->latest('last_recalculated_at')
            ->first();

        $recentViolations = Violation::with('category')
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(fn (Violation $v) => [
                'id' => $v->id,
                'date' => $v->date?->format('Y-m-d'),
                'category' => $v->category?->name ?? 'Umum',
                'description' => $v->description,
                'point_deducted' => $v->point_deducted,
                'status' => $v->status,
            ]);

        $recentRewards = StudentReward::with('category')
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(fn (StudentReward $r) => [
                'id' => $r->id,
                'date' => $r->date?->format('Y-m-d'),
                'category' => $r->category?->name ?? 'Apresiasi',
                'point_awarded' => $r->point_awarded,
                'notes' => $r->notes,
            ]);

        return response()->json([
            'success' => true,
            'data' => [
                'student' => [
                    'id' => $student->id,
                    'nis' => $student->nis,
                    'nisn' => $student->nisn,
                    'full_name' => $student->full_name,
                    'class_name' => $student->classRoom?->name ?? 'Belum ada kelas',
                    'photo_url' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                ],
                'today_attendance' => $todayAttendance ? [
                    'status' => $todayAttendance->status,
                    'check_in_time' => $todayAttendance->check_in_time?->format('H:i:s'),
                    'check_out_time' => $todayAttendance->check_out_time?->format('H:i:s'),
                    'source' => $todayAttendance->source,
                    'notes' => $todayAttendance->notes,
                ] : null,
                'discipline_summary' => [
                    'starting_point' => $pointRecord?->starting_point ?? 100,
                    'points_deducted' => $pointRecord?->points_deducted ?? 0,
                    'points_rewarded' => $pointRecord?->points_rewarded ?? 0,
                    'remaining_point' => $pointRecord?->remaining_point ?? 100,
                    'level' => $pointRecord?->level ?? 'Aman',
                    'stage_code' => $pointRecord?->stage_code,
                    'total_violations' => $recentViolations->count(),
                    'total_rewards' => $pointRecord?->total_reward_records ?? $recentRewards->count(),
                ],
                'recent_violations' => $recentViolations,
                'recent_rewards' => $recentRewards,
            ],
        ]);
    }

    /**
     * Get attendance history for the active student.
     */
    public function getAttendances(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->get('current_student');
        $month = (int) $request->query('month', (int) now()->format('m'));
        $year = (int) $request->query('year', (int) now()->format('Y'));

        $attendances = Attendance::where('student_id', $student->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderByDesc('date')
            ->get()
            ->map(fn (Attendance $a) => [
                'id' => $a->id,
                'date' => $a->date?->format('Y-m-d'),
                'status' => $a->status,
                'check_in_time' => $a->check_in_time?->format('H:i:s'),
                'check_out_time' => $a->check_out_time?->format('H:i:s'),
                'source' => $a->source,
                'notes' => $a->notes,
                'attachment_url' => $a->attachment_path ? asset('storage/'.$a->attachment_path) : null,
            ]);

        return response()->json([
            'success' => true,
            'data' => $attendances,
            'meta' => [
                'month' => $month,
                'year' => $year,
                'total_recorded' => $attendances->count(),
            ],
        ]);
    }

    /**
     * Get violations list for the active student.
     */
    public function getViolations(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->get('current_student');

        $violations = Violation::with(['category', 'sanctions'])
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Violation $v) => [
                'id' => $v->id,
                'date' => $v->date?->format('Y-m-d'),
                'category' => $v->category?->name ?? 'Umum',
                'description' => $v->description,
                'point_deducted' => $v->point_deducted,
                'status' => $v->status,
                'sanctions' => $v->sanctions?->map(fn ($s) => [
                    'id' => $s->id,
                    'description' => $s->description,
                    'status' => $s->status,
                ]) ?? [],
            ]);

        return response()->json([
            'success' => true,
            'data' => $violations,
        ]);
    }

    /**
     * Get schedule for the active student's class.
     */
    public function getSchedules(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->get('current_student');

        if (! $student->class_id) {
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Siswa belum terdaftar pada kelas aktif.',
            ]);
        }

        $dayOfWeek = $request->query('day');

        $query = ScheduleEntry::with(['subject', 'teacher', 'timeSlot', 'room'])
            ->whereHas('schedule', fn ($q) => $q->where('class_id', $student->class_id));

        if ($dayOfWeek) {
            $query->where('day_of_week', $dayOfWeek);
        }

        $entries = $query->get()->map(fn (ScheduleEntry $entry) => [
            'id' => $entry->id,
            'day_of_week' => $entry->day_of_week,
            'subject' => $entry->subject?->name ?? '-',
            'teacher' => $entry->teacher?->user?->name ?? '-',
            'room' => $entry->room?->name ?? '-',
            'time' => $entry->timeSlot ? ($entry->timeSlot->start_time.' - '.$entry->timeSlot->end_time) : null,
        ]);

        return response()->json([
            'success' => true,
            'data' => $entries,
        ]);
    }

    /**
     * Get rewards / achievements history for the active student.
     */
    public function getRewards(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->get('current_student');
        $month = $request->query('month');
        $year = $request->query('year');

        $query = StudentReward::with('category')
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at');

        if ($month) {
            $query->whereMonth('date', (int) $month);
        }

        if ($year) {
            $query->whereYear('date', (int) $year);
        }

        $rewards = $query->get()->map(fn (StudentReward $r) => [
            'id' => $r->id,
            'date' => $r->date?->format('Y-m-d'),
            'category' => $r->category?->name ?? 'Apresiasi',
            'type' => $r->category?->type ?? 'behavior',
            'point_awarded' => $r->point_awarded,
            'notes' => $r->notes,
        ]);

        return response()->json([
            'success' => true,
            'data' => $rewards,
            'meta' => [
                'total_points_rewarded' => $rewards->sum('point_awarded'),
                'total_records' => $rewards->count(),
            ],
        ]);
    }

    /**
     * Get published academic exam grades for the active student.
     */
    public function getGrades(Request $request, GradeService $gradeService): JsonResponse
    {
        /** @var Student $student */
        $student = $request->get('current_student');
        $academicPeriodId = $request->query('academic_period_id');

        $grades = $gradeService->getStudentGradesSummary($student->id, $academicPeriodId);

        $data = $grades->map(fn (StudentGrade $g) => [
            'id' => $g->id,
            'subject_name' => $g->exam?->subject?->name ?? 'Mata Pelajaran',
            'subject_code' => $g->exam?->subject?->code ?? '-',
            'exam_title' => $g->exam?->title ?? 'Ujian',
            'exam_type' => $g->exam?->examType?->name ?? 'Ujian',
            'exam_type_code' => $g->exam?->examType?->code ?? 'UH',
            'exam_date' => $g->exam?->exam_date?->format('Y-m-d'),
            'score' => $g->score,
            'passing_grade' => $g->exam?->passing_grade ?? 75.0,
            'is_passed' => $g->is_passed,
            'letter_grade' => $g->letter_grade,
            'teacher_name' => $g->exam?->teacher?->name ?? 'Guru Pengampu',
            'teacher_notes' => $g->teacher_notes,
        ]);

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'total_exams' => $data->count(),
                'average_score' => $data->count() > 0 ? round($data->avg('score'), 2) : 0,
            ],
        ]);
    }

    /**
     * Get school / batch leaderboard for top-ranked students by points.
     */
    public function getLeaderboard(Request $request, StudentPointService $pointService): JsonResponse
    {
        $limit = min((int) $request->query('limit', 10), 50);
        $topPoints = $pointService->getTopStudents(null, $limit);

        $leaderboard = $topPoints->map(fn (StudentPoint $sp, int $index) => [
            'rank' => $index + 1,
            'student_id' => $sp->student_id,
            'student_name' => $sp->student?->full_name ?? 'Siswa',
            'class_name' => $sp->student?->classRoom?->name ?? '-',
            'remaining_point' => $sp->remaining_point,
            'points_rewarded' => $sp->points_rewarded,
            'level' => $sp->level,
        ]);

        return response()->json([
            'success' => true,
            'data' => $leaderboard,
        ]);
    }

    /**
     * Switch active student to a sibling sharing the same parent phone number.
     */
    public function switchChild(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'target_student_id' => 'required|uuid|exists:students,id',
        ]);

        $parentPhone = (string) $request->get('parent_phone');
        $targetStudent = Student::with('classRoom')->findOrFail($validated['target_student_id']);

        if (! PhoneHelper::matches($targetStudent->parent_phone, $parentPhone)) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa ini tidak terdaftar dengan nomor HP orang tua Anda.',
            ], 403);
        }

        $normalizedPhone = PhoneHelper::normalize($parentPhone);

        // Generate new session token for the sibling
        $token = Crypt::encryptString(json_encode([
            'student_id' => $targetStudent->id,
            'phone' => $normalizedPhone,
            'exp' => now()->addDays(60)->timestamp,
        ], JSON_THROW_ON_ERROR));

        return response()->json([
            'success' => true,
            'message' => 'Berhasil beralih ke siswa: '.$targetStudent->full_name,
            'data' => [
                'access_token' => $token,
                'active_student' => [
                    'id' => $targetStudent->id,
                    'nis' => $targetStudent->nis,
                    'nisn' => $targetStudent->nisn,
                    'full_name' => $targetStudent->full_name,
                    'class_name' => $targetStudent->classRoom?->name ?? 'Belum ada kelas',
                    'parent_name' => $targetStudent->parent_name,
                    'photo_url' => $targetStudent->photo_path ? asset('storage/'.$targetStudent->photo_path) : null,
                ],
            ],
        ]);
    }
}
