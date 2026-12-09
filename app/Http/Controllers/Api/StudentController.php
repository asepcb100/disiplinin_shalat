<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\FormatsStudentProfile;
use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\AttendanceRule;
use App\Models\Sanction;
use App\Models\ScheduleEntry;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\StudentPoint;
use App\Models\StudentReward;
use App\Models\StudentScholarship;
use App\Models\Violation;
use App\Services\StudentPointService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class StudentController extends Controller
{
    use FormatsStudentProfile;

    /**
     * Attendance statuses used across the summaries.
     *
     * @var array<int, string>
     */
    private const ATTENDANCE_STATUSES = ['hadir', 'terlambat', 'izin', 'sakit', 'alpa'];

    /**
     * Indonesian labels for the schedule day numbers.
     *
     * @var array<int, string>
     */
    private const DAY_NAMES = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /**
     * Profile of the signed-in student.
     */
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $student = $this->resolveStudent($request);

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $this->formatUser($user),
                'student' => $this->formatStudent($student),
                'school' => $this->formatSchool(),
            ],
        ]);
    }

    /**
     * Update the signed-in student's profile and student record.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        $student = $this->resolveStudent($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique($user::class)->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
            'nis' => ['nullable', 'string', 'max:255'],
            'nisn' => ['nullable', 'string', 'max:255'],
            'birthplace' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'parent_phone' => ['nullable', 'string', 'max:255'],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        if ($request->boolean('remove_avatar') && ! $request->hasFile('avatar')) {
            $this->deleteAvatar($user->avatar_url);
            $user->avatar_url = null;
        }

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $this->deleteAvatar($user->avatar_url);
            $user->avatar_url = $this->storeAvatar($request->file('avatar'), $user->id);
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $student->fill(collect($validated)->only([
            'nis', 'nisn', 'birthplace', 'date_of_birth', 'gender', 'parent_name', 'parent_phone',
        ])->all())->save();

        $student->load('classRoom');

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => [
                'user' => $this->formatUser($user->fresh()),
                'student' => $this->formatStudent($student),
            ],
        ]);
    }

    /**
     * Dashboard summary for the student app.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $activePeriod = AcademicPeriod::current();
        $activeYear = AcademicYear::active();

        $studentPoint = $student->points()
            ->where('academic_year_id', $activeYear?->id)
            ->with('stage')
            ->first();

        if (! $studentPoint && $activeYear) {
            $studentPoint = app(StudentPointService::class)->initializeForStudent($student, $activeYear);
            $studentPoint->load('stage');
        }

        $remainingPoint = $studentPoint?->remaining_point
            ?? (100 - (int) Violation::where('student_id', $student->id)->sum('point_deducted'));

        $attendanceSummary = collect(self::ATTENDANCE_STATUSES)
            ->mapWithKeys(fn (string $status) => [$status => 0])
            ->merge(
                Attendance::where('student_id', $student->id)
                    ->where('date', '>=', now()->startOfMonth())
                    ->selectRaw('status, count(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status')
            )
            ->all();

        $todayAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        $todaySchedule = $this->todaySchedule($student, $activePeriod);

        $recentViolations = Violation::with('category')
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (Violation $violation) => $this->formatViolation($violation))
            ->values();

        $recentRewards = StudentReward::with('category')
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (StudentReward $reward) => $this->formatReward($reward))
            ->values();

        $myRewardsCount = StudentReward::where('student_id', $student->id)->count();
        $myScholarships = StudentScholarship::where('student_id', $student->id);

        return response()->json([
            'success' => true,
            'data' => [
                'school' => $this->formatSchool(),
                'student' => $this->formatStudent($student),
                'academic_period' => $activePeriod ? [
                    'id' => $activePeriod->id,
                    'semester' => $activePeriod->semester,
                    'year' => $activePeriod->academicYear?->year_label,
                    'name' => $activePeriod->name,
                    'start_date' => $activePeriod->start_date?->format('Y-m-d'),
                    'end_date' => $activePeriod->end_date?->format('Y-m-d'),
                ] : null,
                'discipline' => [
                    'starting_point' => $studentPoint?->starting_point ?? 100,
                    'points_deducted' => $studentPoint?->points_deducted ?? 0,
                    'points_rewarded' => $studentPoint?->points_rewarded ?? 0,
                    'remaining_point' => $remainingPoint,
                    'level' => $studentPoint?->level,
                    'stage_code' => $studentPoint?->stage_code,
                    'stage_name' => $studentPoint?->stage?->name,
                    'total_violations' => Violation::where('student_id', $student->id)->count(),
                    'pending_sanctions' => Sanction::where('student_id', $student->id)->where('status', 'diproses')->count(),
                    'total_rewards' => $myRewardsCount,
                ],
                'rank' => [
                    'rank' => StudentPoint::where('remaining_point', '>', $remainingPoint)->count() + 1,
                    'total_students' => StudentPoint::count(),
                ],
                'attendance' => [
                    'today' => $todayAttendance ? $this->formatAttendance($todayAttendance) : null,
                    'monthly_summary' => $attendanceSummary,
                ],
                'schedule_today' => $todaySchedule,
                'recent_violations' => $recentViolations,
                'recent_rewards' => $recentRewards,
                'scholarships' => [
                    'count' => (clone $myScholarships)->count(),
                    'total_amount' => (float) (clone $myScholarships)->sum('amount'),
                ],
            ],
        ]);
    }

    /**
     * Attendance history for the student.
     */
    public function attendances(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $month = (int) $request->query('month', (int) now()->format('m'));
        $year = (int) $request->query('year', (int) now()->format('Y'));
        $perPage = $this->perPage($request);

        $paginator = Attendance::with(['classRoom', 'timeSlot'])
            ->where('student_id', $student->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $summary = collect(self::ATTENDANCE_STATUSES)
            ->mapWithKeys(fn (string $status) => [$status => 0])
            ->merge(
                Attendance::where('student_id', $student->id)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->selectRaw('status, count(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status')
            )
            ->all();

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()->map(fn (Attendance $attendance) => $this->formatAttendance($attendance))->values(),
            'meta' => [
                'month' => $month,
                'year' => $year,
                'summary' => $summary,
                ...$this->paginationMeta($paginator),
            ],
        ]);
    }

    /**
     * Context needed to render the GPS attendance card (rule, locations, today record).
     */
    public function attendanceToday(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $shift = $student->classRoom?->shift ?? 'full';
        $rule = AttendanceRule::getTodayRule($shift);

        $todayAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        $locations = AttendanceLocation::where('is_active', true)
            ->get(['id', 'name', 'address', 'latitude', 'longitude', 'radius_meters'])
            ->map(fn (AttendanceLocation $location) => [
                'id' => $location->id,
                'name' => $location->name,
                'address' => $location->address,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'radius_meters' => (int) $location->radius_meters,
            ])
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'student' => $this->formatStudent($student),
                'shift' => $shift,
                'today' => $todayAttendance ? $this->formatAttendance($todayAttendance) : null,
                'rule' => $rule ? [
                    'day_name' => $rule->day_name,
                    'checkin_start_time' => $this->formatTime($rule->checkin_start_time),
                    'late_threshold_time' => $this->formatTime($rule->late_threshold_time),
                    'late_tolerance_minutes' => (int) $rule->late_tolerance_minutes,
                    'checkout_start_time' => $this->formatTime($rule->checkout_start_time),
                    'checkout_end_time' => $this->formatTime($rule->checkout_end_time),
                ] : null,
                'locations' => $locations,
            ],
        ]);
    }

    /**
     * Class schedule grouped by day.
     */
    public function schedules(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $activePeriod = AcademicPeriod::current();

        if (! $student->class_id || ! $activePeriod) {
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Jadwal belum tersedia untuk kelas ini.',
            ]);
        }

        $query = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot', 'room'])
            ->join('time_slots', 'time_slots.id', '=', 'schedule_entries.time_slot_id')
            ->whereHas('schedule', fn ($q) => $q->where('class_id', $student->class_id)
                ->where('academic_period_id', $activePeriod->id))
            ->select('schedule_entries.*')
            ->orderBy('day_of_week')
            ->orderBy('time_slots.sequence');

        if ($day = $request->query('day')) {
            $query->where('day_of_week', (int) $day);
        }

        $entries = $query->get();

        $data = $entries
            ->groupBy('day_of_week')
            ->map(fn ($group, $day) => [
                'day_of_week' => (int) $day,
                'day_name' => self::DAY_NAMES[(int) $day] ?? 'Hari '.$day,
                'entries' => $group->map(fn (ScheduleEntry $entry) => $this->formatScheduleEntry($entry))->values(),
            ])
            ->values();

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'academic_period_id' => $activePeriod->id,
                'academic_period_name' => $activePeriod->name,
            ],
        ]);
    }

    /**
     * Violation list and discipline point summary.
     */
    public function violations(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $perPage = $this->perPage($request);

        $paginator = Violation::with(['category', 'reporter'])
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $activeYear = AcademicYear::active();
        $studentPoint = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $activeYear?->id)
            ->with('stage')
            ->first();

        $totalDeducted = (int) Violation::where('student_id', $student->id)->sum('point_deducted');

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()->map(fn (Violation $violation) => $this->formatViolation($violation))->values(),
            'summary' => [
                'starting_point' => $studentPoint?->starting_point ?? 100,
                'points_deducted' => $studentPoint?->points_deducted ?? $totalDeducted,
                'points_rewarded' => $studentPoint?->points_rewarded ?? 0,
                'remaining_point' => $studentPoint?->remaining_point ?? (100 - $totalDeducted),
                'level' => $studentPoint?->level,
                'stage_code' => $studentPoint?->stage_code,
                'stage_name' => $studentPoint?->stage?->name,
                'total_violations' => $paginator->total(),
            ],
            'meta' => $this->paginationMeta($paginator),
        ]);
    }

    /**
     * Sanction / guidance history (bimbingan & sanksi).
     */
    public function sanctions(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $perPage = $this->perPage($request);

        $paginator = Sanction::with(['violation.category', 'handler'])
            ->where('student_id', $student->id)
            ->orderByDesc('sanction_date')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()->map(fn (Sanction $sanction) => [
                'id' => $sanction->id,
                'sanction_type' => $sanction->sanction_type,
                'sanction_date' => $sanction->sanction_date?->format('Y-m-d'),
                'status' => $sanction->status,
                'notes' => $sanction->notes,
                'handled_by' => $sanction->handler?->name,
                'violation_category' => $sanction->violation?->category?->name,
                'violation_description' => $sanction->violation?->description,
            ])->values(),
            'summary' => [
                'total' => $paginator->total(),
                'pending' => Sanction::where('student_id', $student->id)->where('status', 'diproses')->count(),
            ],
            'meta' => $this->paginationMeta($paginator),
        ]);
    }

    /**
     * Reward & achievement history.
     */
    public function rewards(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $perPage = $this->perPage($request);

        $paginator = StudentReward::with(['category', 'awarder'])
            ->where('student_id', $student->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $activeYear = AcademicYear::active();
        $studentPoint = StudentPoint::where('student_id', $student->id)
            ->where('academic_year_id', $activeYear?->id)
            ->first();

        $totalRewardPoints = $studentPoint?->points_rewarded
            ?? (int) StudentReward::where('student_id', $student->id)->sum('point_awarded');
        $remainingPoint = $studentPoint?->remaining_point ?? (100 + $totalRewardPoints);

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()->map(fn (StudentReward $reward) => $this->formatReward($reward))->values(),
            'summary' => [
                'total_records' => $paginator->total(),
                'total_points_rewarded' => $totalRewardPoints,
                'remaining_point' => $remainingPoint,
                'rank' => StudentPoint::where('remaining_point', '>', $remainingPoint)->count() + 1,
            ],
            'meta' => $this->paginationMeta($paginator),
        ]);
    }

    /**
     * Scholarship history (beasiswa saya).
     */
    public function scholarships(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $perPage = $this->perPage($request);

        $paginator = StudentScholarship::with(['scholarship', 'academicYear'])
            ->where('student_id', $student->id)
            ->orderByDesc('received_date')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $paginator->getCollection()->map(fn (StudentScholarship $scholarship) => [
                'id' => $scholarship->id,
                'program' => $scholarship->scholarship?->name,
                'program_code' => $scholarship->scholarship?->code,
                'category' => $scholarship->scholarship?->category,
                'source' => $scholarship->scholarship?->source,
                'assistance_type' => $scholarship->assistance_type,
                'amount' => (float) $scholarship->amount,
                'received_date' => $scholarship->received_date?->format('Y-m-d'),
                'reference_number' => $scholarship->reference_number,
                'notes' => $scholarship->notes,
                'academic_year' => $scholarship->academicYear?->year_label,
                'proof_url' => $scholarship->proof_file_path ? asset('storage/'.$scholarship->proof_file_path) : null,
            ])->values(),
            'summary' => [
                'total_scholarships' => $paginator->total(),
                'total_amount' => (float) StudentScholarship::where('student_id', $student->id)->sum('amount'),
            ],
            'meta' => $this->paginationMeta($paginator),
        ]);
    }

    /**
     * School leaderboard plus the signed-in student's own rank.
     */
    public function leaderboard(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $limit = min((int) $request->query('limit', 10), 50);

        $topStudents = StudentPoint::with(['student.classRoom'])
            ->whereHas('student')
            ->orderByDesc('remaining_point')
            ->orderByDesc('points_rewarded')
            ->limit($limit)
            ->get();

        $data = $topStudents->values()->map(fn (StudentPoint $point, $index) => [
            'rank' => $index + 1,
            'student_id' => $point->student_id,
            'student_name' => $point->student?->full_name ?? 'Siswa',
            'class_name' => $point->student?->classRoom?->name ?? '-',
            'remaining_point' => $point->remaining_point,
            'points_rewarded' => $point->points_rewarded,
            'level' => $point->level,
        ]);

        $myPoint = StudentPoint::where('student_id', $student->id)
            ->latest('last_recalculated_at')
            ->first();

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'my_rank' => $myPoint ? StudentPoint::where('remaining_point', '>', $myPoint->remaining_point)->count() + 1 : null,
                'my_remaining_point' => $myPoint?->remaining_point,
                'total_students' => StudentPoint::count(),
            ],
        ]);
    }

    /**
     * Digital student card details.
     */
    public function card(Request $request): JsonResponse
    {
        $student = $this->resolveStudent($request);
        $card = StudentCard::with('academicPeriod.academicYear')
            ->where('student_id', $student->id)
            ->where('status', 'aktif')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'student' => $this->formatStudent($student),
                'school' => $this->formatSchool(),
                'card' => $card ? [
                    'card_number' => $card->card_number,
                    'issued_date' => $card->issued_date?->format('Y-m-d'),
                    'valid_until' => $card->valid_until?->format('Y-m-d'),
                    'status' => $card->status,
                    'is_active' => $card->isActive(),
                    'academic_year' => $card->academicPeriod?->academicYear?->year_label,
                ] : null,
            ],
        ]);
    }

    /**
     * Resolve the authenticated student or abort with a JSON 404.
     */
    private function resolveStudent(Request $request): Student
    {
        $student = $request->user()->student?->load('classRoom');

        abort_if(! $student, 404, 'Data siswa tidak ditemukan.');

        return $student;
    }

    /**
     * Today's schedule entries for the student's class.
     */
    private function todaySchedule(Student $student, ?AcademicPeriod $activePeriod)
    {
        $todayDayNum = match (strtolower(now()->locale('id')->dayName)) {
            'senin' => 1, 'selasa' => 2, 'rabu' => 3, 'kamis' => 4, 'jumat' => 5, 'sabtu' => 6, default => 0,
        };

        if ($todayDayNum === 0 || ! $activePeriod || ! $student->class_id) {
            return collect();
        }

        return ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot', 'room'])
            ->join('time_slots', 'time_slots.id', '=', 'schedule_entries.time_slot_id')
            ->whereHas('schedule', fn ($q) => $q->where('class_id', $student->class_id)
                ->where('academic_period_id', $activePeriod->id))
            ->where('day_of_week', $todayDayNum)
            ->select('schedule_entries.*')
            ->orderBy('time_slots.sequence')
            ->get()
            ->map(fn (ScheduleEntry $entry) => $this->formatScheduleEntry($entry))
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatAttendance(Attendance $attendance): array
    {
        return [
            'id' => $attendance->id,
            'date' => $attendance->date?->format('Y-m-d'),
            'status' => $attendance->status,
            'check_in_time' => $attendance->check_in_time?->format('H:i:s'),
            'check_out_time' => $attendance->check_out_time?->format('H:i:s'),
            'class_name' => $attendance->classRoom?->name,
            'time_slot' => $attendance->timeSlot?->label,
            'source' => $attendance->source,
            'notes' => $attendance->notes,
            'attachment_url' => $attendance->attachment_path ? asset('storage/'.$attendance->attachment_path) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatScheduleEntry(ScheduleEntry $entry): array
    {
        return [
            'id' => $entry->id,
            'day_of_week' => $entry->day_of_week,
            'day_name' => self::DAY_NAMES[(int) $entry->day_of_week] ?? null,
            'subject' => $entry->subject?->name,
            'subject_code' => $entry->subject?->code,
            'teacher' => $entry->teacher?->user?->name,
            'room' => $entry->room?->name,
            'sequence' => $entry->timeSlot?->sequence,
            'start_time' => $this->formatTime($entry->timeSlot?->start_time),
            'end_time' => $this->formatTime($entry->timeSlot?->end_time),
            'is_break' => (bool) $entry->timeSlot?->is_break,
            'notes' => $entry->notes,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatViolation(Violation $violation): array
    {
        return [
            'id' => $violation->id,
            'date' => $violation->date?->format('Y-m-d'),
            'category' => $violation->category?->name ?? 'Umum',
            'severity' => $violation->category?->severity,
            'point_deducted' => $violation->point_deducted,
            'description' => $violation->description,
            'status' => $violation->status,
            'reported_by' => $violation->reporter?->name,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatReward(StudentReward $reward): array
    {
        return [
            'id' => $reward->id,
            'date' => $reward->date?->format('Y-m-d'),
            'category' => $reward->category?->name ?? 'Apresiasi',
            'type' => $reward->category?->type,
            'point_awarded' => $reward->point_awarded,
            'notes' => $reward->notes,
            'awarded_by' => $reward->awarder?->name,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatSchool(): array
    {
        $profile = SchoolProfile::first();

        return [
            'name' => $profile?->name ?? config('app.name'),
            'address' => $profile?->address,
            'phone' => $profile?->phone,
            'logo_url' => $profile?->logo_path ? asset($profile->logo_path) : null,
        ];
    }

    private function formatTime(?string $time): ?string
    {
        return $time ? Carbon::parse($time)->format('H:i') : null;
    }

    private function perPage(Request $request): int
    {
        return min(max((int) $request->query('per_page', 15), 1), 100);
    }

    /**
     * @return array<string, int>
     */
    private function paginationMeta($paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'last_page' => $paginator->lastPage(),
        ];
    }

    private function storeAvatar($file, string $userId): string
    {
        $uploadPath = public_path('uploads/avatars');

        if (! File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $manager = new ImageManager(new Driver);
        $filename = 'avatar_'.$userId.'_'.time().'_'.Str::random(5).'.webp';
        $manager->decode($file->getRealPath())
            ->scaleDown(width: 512, height: 512)
            ->encode(new WebpEncoder(80))
            ->save($uploadPath.'/'.$filename);

        return 'uploads/avatars/'.$filename;
    }

    private function deleteAvatar(?string $avatarUrl): void
    {
        if ($avatarUrl && File::exists(public_path($avatarUrl))) {
            File::delete(public_path($avatarUrl));
        }
    }
}
