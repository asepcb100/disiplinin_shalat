<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceRuleController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\DutyScheduleController;
use App\Http\Controllers\ExtracurricularAttendanceDashboardController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\ExtracurricularSessionController;
use App\Http\Controllers\GateScanController;
use App\Http\Controllers\GpsAttendanceController;
use App\Http\Controllers\HomeVisitController;
use App\Http\Controllers\LiveMonitoringController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\PembinaEkskulController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RfidAttendanceController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SanctionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\StudentCardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentGpsController;
use App\Http\Controllers\StudentPanelController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherAttendanceController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherPanelController;
use App\Http\Controllers\TeachingJournalController;
use App\Http\Controllers\TimeSlotController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ViolationCategoryController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\WalikelasController;
use App\Http\Controllers\WhatsappGatewayController;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceRule;
use App\Models\ClassRoom;
use App\Models\DutyLog;
use App\Models\DutySchedule;
use App\Models\Extracurricular;
use App\Models\ExtracurricularSession;
use App\Models\HomeVisit;
use App\Models\Sanction;
use App\Models\ScheduleEntry;
use App\Models\Student;
use App\Models\StudentExtracurricular;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TeacherSubject;
use App\Models\Violation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login-landing');
})->name('landing');

Route::get('/sw.js', function () {
    return response()->view('sw')->header('Content-Type', 'application/javascript');
});

Route::get('/manifest.json', function () {
    return response()->view('manifest')->header('Content-Type', 'application/json');
});

// Public routes (no login required)
Route::get('/docs/{page?}', [DocumentationController::class, 'show'])->name('public.docs');
Route::get('/info/jadwal', [PublicController::class, 'jadwal'])->name('public.jadwal');
Route::get('/info/absensi', [PublicController::class, 'absensi'])->name('public.absensi');
Route::get('/info/pelanggaran', [PublicController::class, 'pelanggaran'])->name('public.pelanggaran');
Route::get('/info/kunjungan', [PublicController::class, 'kunjungan'])->name('public.kunjungan');

// Public gate scan & QR scan (tanpa login)
Route::get('/scan', function () {
    $todayName = Carbon::now()->locale('id')->translatedFormat('l');
    $rules = AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();

    return view('public.gate-scan', compact('rules'));
})->name('public.gate-scan');

Route::get('/scan-qr', function () {
    $todayName = Carbon::now()->locale('id')->translatedFormat('l');
    $rules = AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();

    return view('public.qr-scan', compact('rules'));
})->name('public.qr-scan');

Route::get('/scan/logs', [GateScanController::class, 'logs'])->name('public.gate-scan.logs');

Route::get('/live-monitoring', [LiveMonitoringController::class, 'index'])->name('live-monitoring.index');
Route::get('/live-monitoring/data', [LiveMonitoringController::class, 'data'])->name('live-monitoring.data');
Route::post('gate-scan/process', [GateScanController::class, 'scan'])->name('gate-scan.process');

// Live Monitoring Presensi Siswa (RFID, Kartu, GPS/Maps) - public tanpa login
Route::get('live-monitoring', [LiveMonitoringController::class, 'index'])->name('live-monitoring.index');
Route::get('live-monitoring/data', [LiveMonitoringController::class, 'data'])->name('live-monitoring.data');
Route::get('live-monitoring/maps', [LiveMonitoringController::class, 'maps'])->name('live-monitoring.maps');
Route::get('live-monitoring/maps/data', [LiveMonitoringController::class, 'mapsData'])->name('live-monitoring.maps-data');

// Public GPS Attendance
Route::prefix('/absen-gps')->name('gps-attendance.')->group(function () {
    Route::get('/', [GateScanController::class, 'gpsIndex'])->name('index');
    Route::post('/validate', [GateScanController::class, 'validateGps'])->name('validate');
    Route::post('/process', [GateScanController::class, 'processGps'])->name('process');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $roleModel = $user->getRoleModelAttribute();
    $roleName = $roleModel?->name ?? '';
    $userRoles = $user->roles->pluck('display_name')->filter()->values()->all();
    if (empty($userRoles) && $roleModel) {
        $userRoles = [$roleModel->display_name];
    }

    $activeAcademic = AcademicYear::where('is_active', true)->first();

    $stats = [
        'activeAcademic' => $activeAcademic,
    ];

    $recentViolations = collect();
    $recentAttendances = collect();
    $recentHomeVisits = collect();

    if (in_array($roleName, ['admin'])) {
        $stats['teachers'] = Teacher::count();
        $stats['students'] = Student::count();
        $stats['classes'] = ClassRoom::count();
        $stats['violations'] = Violation::count();
        $stats['sanctions'] = Sanction::where('status', 'diproses')->count();

        $recentViolations = Violation::with(['student', 'category'])
            ->orderByDesc('date')
            ->limit(5)
            ->get();

        $recentAttendances = Attendance::with(['student', 'classRoom'])
            ->where('date', now()->toDateString())
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentHomeVisits = HomeVisit::with(['student.classRoom'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();
    } elseif (in_array($roleName, ['teacher', 'Wakasis', 'walikelas', 'Guru Piket'])) {
        $teacher = $user->teacher;
        $isGuruPiket = $user->hasRole('Guru Piket');
        $isWalikelas = $roleName === 'walikelas' || $roleName === 'Wakasis';
        $todayDayNum = match (strtolower(now()->locale('id')->dayName)) {
            'senin' => 1, 'selasa' => 2, 'rabu' => 3, 'kamis' => 4, 'jumat' => 5, 'sabtu' => 6, default => 0,
        };
        $todayDayStr = match ($todayDayNum) {
            1 => 'senin', 2 => 'selasa', 3 => 'rabu', 4 => 'kamis', 5 => 'jumat', 6 => 'sabtu', default => '',
        };

        $stats['todayAttendance'] = TeacherAttendance::where('teacher_user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        if ($teacher) {
            $classIds = TeacherSubject::where('teacher_id', $teacher->id)
                ->pluck('class_room_id')
                ->unique()
                ->toArray();

            $homeroomClassId = ClassRoom::where('homeroom_teacher_id', $teacher->id)
                ->where('academic_year_id', $activeAcademic?->id)
                ->value('id');

            if ($homeroomClassId) {
                $classIds[] = $homeroomClassId;
            }
            $classIds = array_unique($classIds);

            $stats['myClassesCount'] = count($classIds);
            $stats['myStudentsCount'] = Student::whereIn('class_id', $classIds)->count();
            $stats['pendingSanctions'] = Sanction::where('status', 'diproses')
                ->whereHas('student', fn ($q) => $q->whereIn('class_id', $classIds))
                ->count();
            $stats['myClassViolationsCount'] = Violation::whereHas('student', fn ($q) => $q->whereIn('class_id', $classIds))
                ->count();
            $stats['myClassSanctionsCount'] = Sanction::whereHas('student', fn ($q) => $q->whereIn('class_id', $classIds))
                ->count();
            $stats['homeroomClassId'] = $homeroomClassId;
            $stats['isWalikelas'] = (bool) $homeroomClassId;
            $stats['isGuruPiket'] = $isGuruPiket;

            // Today's teaching schedule
            $todaySchedule = collect();
            if ($activeAcademic && $todayDayNum) {
                $entries = ScheduleEntry::with(['subject', 'schedule.classRoom', 'timeSlot'])
                    ->where('teacher_id', $teacher->id)
                    ->where('day_of_week', $todayDayNum)
                    ->whereHas('schedule', fn ($q) => $q->where('academic_year_id', $activeAcademic->id))
                    ->get();
                $todaySchedule = $entries->sortBy('timeSlot.sequence')->values();
            }
            $stats['todaySchedule'] = $todaySchedule;

            // Guru Piket: today's duties + logs count
            if ($isGuruPiket) {
                $todayDuties = DutySchedule::with('logs.student.classRoom')
                    ->where('teacher_id', $teacher->id)
                    ->where('day_of_week', $todayDayStr)
                    ->where('academic_year_id', $activeAcademic?->id)
                    ->get();
                $stats['todayDutiesCount'] = $todayDuties->count();

                $stats['todayLogsCount'] = DutyLog::whereHas('schedule', fn ($q) => $q->where('teacher_id', $teacher->id)
                    ->where('academic_year_id', $activeAcademic?->id)
                )->count();
            }

            // Walikelas: recent data for homeroom class
            if ($stats['isWalikelas']) {
                $recentViolations = Violation::with(['student', 'category'])
                    ->whereHas('student', fn ($q) => $q->where('class_id', $homeroomClassId))
                    ->orderByDesc('date')
                    ->limit(5)
                    ->get();

                $recentAttendances = Attendance::with(['student', 'classRoom'])
                    ->where('date', now()->toDateString())
                    ->where('class_id', $homeroomClassId)
                    ->orderByDesc('created_at')
                    ->limit(5)
                    ->get();

                $stats['homeroomSanctions'] = Sanction::where('status', 'diproses')
                    ->whereHas('student', fn ($q) => $q->where('class_id', $homeroomClassId))
                    ->count();
            } else {
                $recentViolations = collect();
                $recentAttendances = collect();
            }

            // Pembina Ekskul: stats for coached extracurriculars
            $isPembinaEkskul = $teacher && Extracurricular::where('coach_teacher_id', $teacher->id)
                ->where('is_active', true)
                ->when($activeAcademic, fn ($q) => $q->where('academic_year_id', $activeAcademic->id))
                ->exists();
            $stats['isPembinaEkskul'] = $isPembinaEkskul;

            if ($isPembinaEkskul) {
                $myEkskulIds = Extracurricular::where('coach_teacher_id', $teacher->id)
                    ->where('is_active', true)
                    ->when($activeAcademic, fn ($q) => $q->where('academic_year_id', $activeAcademic->id))
                    ->pluck('id');

                $stats['myEkskulCount'] = $myEkskulIds->count();
                $stats['myEkskulStudentsCount'] = StudentExtracurricular::whereIn('extracurricular_id', $myEkskulIds)
                    ->where('status', 'aktif')
                    ->when($activeAcademic, fn ($q) => $q->where('academic_year_id', $activeAcademic->id))
                    ->count();
                $stats['myEkskulTodaySessions'] = ExtracurricularSession::whereIn('extracurricular_id', $myEkskulIds)
                    ->where('date', now()->toDateString())
                    ->count();
            }
        }
    } elseif ($roleName === 'student') {
        $student = $user->student;

        if ($student) {
            $stats['myViolations'] = Violation::where('student_id', $student->id)->count();
            $stats['myTotalPoints'] = Violation::where('student_id', $student->id)->sum('point_deducted');
            $stats['mySanctions'] = Sanction::where('student_id', $student->id)->where('status', 'diproses')->count();

            $stats['attendanceSummary'] = Attendance::where('student_id', $student->id)
                ->where('date', '>=', now()->startOfMonth())
                ->selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            $recentAttendances = Attendance::with(['classRoom'])
                ->where('student_id', $student->id)
                ->orderByDesc('date')
                ->limit(5)
                ->get();

            $recentViolations = Violation::with(['category'])
                ->where('student_id', $student->id)
                ->orderByDesc('date')
                ->limit(5)
                ->get();

            // Today's schedule for student's class (always set, empty on Sunday)
            $todayDayNum = match (strtolower(now()->locale('id')->dayName)) {
                'senin' => 1, 'selasa' => 2, 'rabu' => 3, 'kamis' => 4, 'jumat' => 5, 'sabtu' => 6, default => 0,
            };
            $todaySchedule = collect();
            if ($todayDayNum > 0 && $activeAcademic && $student->class_id) {
                $todaySchedule = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot'])
                    ->join('time_slots', 'time_slots.id', '=', 'schedule_entries.time_slot_id')
                    ->whereHas('schedule', fn ($q) => $q->where('class_id', $student->class_id)->where('academic_year_id', $activeAcademic->id))
                    ->where('day_of_week', $todayDayNum)
                    ->select('schedule_entries.*')
                    ->orderBy('time_slots.sequence')
                    ->get();
            }
            $stats['todaySchedule'] = $todaySchedule;

            // Fetch today's rule and attendance for GPS cards
            $shift = $student->classRoom->shift ?? 'full';
            $stats['todayRule'] = AttendanceRule::getTodayRule($shift);
            $stats['todayAttendance'] = Attendance::where('student_id', $student->id)
                ->where('date', now()->toDateString())
                ->first();
        }
    } elseif ($roleName === 'bk') {
        $stats['students'] = Student::count();
        $stats['totalViolations'] = Violation::count();
        $stats['pendingSanctions'] = Sanction::where('status', 'diproses')->count();
        $stats['classes'] = ClassRoom::count();

        $recentViolations = Violation::with(['student', 'category'])
            ->orderByDesc('date')
            ->limit(5)
            ->get();

        $recentAttendances = Attendance::with(['student', 'classRoom'])
            ->where('date', now()->toDateString())
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentHomeVisits = HomeVisit::with(['student.classRoom'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();
    } elseif ($roleName === 'parent') {
        $children = $user->children()->with(['classRoom'])->get();
        $stats['childrenCount'] = $children->count();

        $childIds = $children->pluck('id')->toArray();

        if (! empty($childIds)) {
            $stats['childrenViolations'] = Violation::whereIn('student_id', $childIds)->count();
            $stats['childrenSanctions'] = Sanction::whereIn('student_id', $childIds)->where('status', 'diproses')->count();

            $recentAttendances = Attendance::with(['student', 'classRoom'])
                ->whereIn('student_id', $childIds)
                ->where('date', now()->toDateString())
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            $recentViolations = Violation::with(['student', 'category'])
                ->whereIn('student_id', $childIds)
                ->orderByDesc('date')
                ->limit(5)
                ->get();
        }

        $stats['children'] = $children;
    } else {
        $stats['teachers'] = Teacher::count();
        $stats['students'] = Student::count();
        $stats['classes'] = ClassRoom::count();
        $stats['sanctions'] = Sanction::where('status', 'diproses')->count();

        $recentViolations = Violation::with(['student', 'category'])
            ->orderByDesc('date')
            ->limit(5)
            ->get();

        $recentAttendances = Attendance::with(['student', 'classRoom'])
            ->where('date', now()->toDateString())
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
    }

    return view('dashboard', compact('user', 'roleModel', 'roleName', 'userRoles', 'stats', 'recentViolations', 'recentAttendances', 'recentHomeVisits'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Jurnal Mengajar
    Route::get('teaching-journals/data', [TeachingJournalController::class, 'data'])->name('teaching-journals.data');
    Route::resource('teaching-journals', TeachingJournalController::class);
    // Sanksi & Kunjungan Rumah
    Route::middleware('role:admin,administrator,bk')->group(function () {
        Route::resource('sanctions', SanctionController::class);
        Route::get('home-visits/{home_visit}/export-pdf', [HomeVisitController::class, 'exportPdf'])->name('home-visits.export-pdf');
        Route::resource('home-visits', HomeVisitController::class);

        // Class Rooms (index + show)
        Route::get('class-rooms', [ClassRoomController::class, 'index'])->name('class-rooms.index');
        Route::get('class-rooms/{class_room}', [ClassRoomController::class, 'show'])->name('class-rooms.show')->whereUuid('class_room');
    });

    // Teacher Panel (all teacher roles)
    Route::get('my-schedule', [TeacherPanelController::class, 'mySchedule'])->name('teacher.my-schedule');
    Route::get('my-subjects', [TeacherPanelController::class, 'mySubjects'])->name('teacher.my-subjects');
    Route::get('lainnya', [TeacherPanelController::class, 'lainnya'])->name('teacher.lainnya');

    // Teacher GPS Attendance
    Route::get('presensi-guru', [TeacherAttendanceController::class, 'gpsPage'])->name('teacher.presensi-gps');
    Route::get('presensi-guru/riwayat', [TeacherAttendanceController::class, 'presensiHistory'])->name('teacher.presensi-history');
    Route::post('presensi-guru/validate', [TeacherAttendanceController::class, 'validateGps'])->name('teacher.presensi-gps.validate');
    Route::post('presensi-guru/process', [TeacherAttendanceController::class, 'processGps'])->name('teacher.presensi-gps.process');

    // Wali Kelas
    Route::get('my-class', [WalikelasController::class, 'myClass'])->name('walikelas.my-class');
    Route::get('my-class-violations', [WalikelasController::class, 'myClassViolations'])->name('walikelas.my-class-violations');
    Route::get('my-class-sanctions', [WalikelasController::class, 'myClassSanctions'])->name('walikelas.my-class-sanctions');

    // Pembina Ekskul
    Route::get('my-ekskul', [PembinaEkskulController::class, 'myEkskul'])->name('pembina.ekskul.mine');
    Route::get('my-ekskul/{extracurricular}', [PembinaEkskulController::class, 'show'])->name('pembina.ekskul.show')->whereUuid('extracurricular');
    Route::post('my-ekskul/{extracurricular}/enroll', [PembinaEkskulController::class, 'enroll'])->name('pembina.ekskul.enroll')->whereUuid('extracurricular');
    Route::delete('my-ekskul/{extracurricular}/unenroll/{student}', [PembinaEkskulController::class, 'unenroll'])->name('pembina.ekskul.unenroll')->whereUuid(['extracurricular', 'student']);
    Route::get('my-ekskul/{extracurricular}/presensi', [PembinaEkskulController::class, 'presensiEkskul'])->name('pembina.ekskul.presensi')->whereUuid('extracurricular');
    Route::post('my-ekskul/{extracurricular}/sessions', [PembinaEkskulController::class, 'storeSession'])->name('pembina.ekskul.store-session')->whereUuid('extracurricular');
    Route::post('my-ekskul/{extracurricular}/sessions/{session}/attendances', [PembinaEkskulController::class, 'saveAttendances'])->name('pembina.ekskul.save-attendances')->whereUuid(['extracurricular', 'session']);

    // Students (index + show accessible to all, CRUD admin only)
    Route::get('students', [StudentController::class, 'index'])->name('students.index');
    Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show')->whereUuid('student');
    Route::get('students/{student}/preview-card', [StudentController::class, 'previewCard'])->name('students.preview-card')->whereUuid('student');
    Route::get('students/{student}/print-card', [StudentController::class, 'printCard'])->name('students.print-card')->whereUuid('student');
});

// Admin only
Route::middleware(['auth', 'role:admin,administrator'])->group(function () {

    Route::get('/master', function () {
        return view('master.index');
    })->name('master');

    // Master Data
    Route::get('teachers/upload', [TeacherController::class, 'upload'])->name('teachers.upload');
    Route::get('teachers/upload/template', [TeacherController::class, 'downloadTemplate'])->name('teachers.upload.template');
    Route::post('teachers/upload/preview', [TeacherController::class, 'previewUpload'])->name('teachers.upload.preview');
    Route::get('teachers/upload/preview', fn () => redirect()->route('teachers.upload'));
    Route::post('teachers/upload/import', [TeacherController::class, 'importUpload'])->name('teachers.upload.import');
    Route::get('teachers/upload/import', fn () => redirect()->route('teachers.upload'));
    Route::post('teachers/bulk-delete', [TeacherController::class, 'bulkDelete'])->name('teachers.bulk-delete');
    Route::get('teachers/data', [TeacherController::class, 'data'])->name('teachers.data');
    Route::resource('teachers', TeacherController::class);
    Route::post('teachers/{teacher}/subjects', [TeacherController::class, 'attachSubject'])->name('teachers.subjects.store');
    Route::put('teachers/{teacher}/subjects/{teacherSubject}', [TeacherController::class, 'updateSubject'])->name('teachers.subjects.update');
    Route::delete('teachers/{teacher}/subjects/{teacherSubject}', [TeacherController::class, 'detachSubject'])->name('teachers.subjects.destroy');
    Route::resource('academic-years', AcademicYearController::class);
    Route::post('class-rooms/bulk-delete', [ClassRoomController::class, 'bulkDelete'])->name('class-rooms.bulk-delete');
    Route::resource('class-rooms', ClassRoomController::class)->except(['index', 'show']);
    Route::post('students/bulk-delete', [StudentController::class, 'bulkDelete'])->name('students.bulk-delete');
    Route::resource('students', StudentController::class)->except(['index', 'show']);
    Route::get('students/upload', [StudentController::class, 'upload'])->name('students.upload');
    Route::get('students/upload/template', [StudentController::class, 'downloadTemplate'])->name('students.upload.template');
    Route::post('students/upload/preview', [StudentController::class, 'previewUpload'])->name('students.upload.preview');
    Route::get('students/upload/preview', fn () => redirect()->route('students.upload'));
    Route::post('students/upload/import', [StudentController::class, 'importUpload'])->name('students.upload.import');
    Route::get('students/upload/import', fn () => redirect()->route('students.upload'));
    Route::post('subjects/bulk-delete', [SubjectController::class, 'bulkDelete'])->name('subjects.bulk-delete');
    Route::resource('subjects', SubjectController::class);
    Route::post('schedules/save-entry', [ScheduleController::class, 'saveEntry'])->name('schedules.save-entry');
    Route::get('schedules/slot-occupied', [ScheduleController::class, 'slotOccupied'])->name('schedules.slot-occupied');
    Route::post('schedules/check-conflict', [ScheduleController::class, 'checkConflict'])->name('schedules.check-conflict');
    Route::delete('schedules/delete-entry/{entry}', [ScheduleController::class, 'deleteEntry'])->name('schedules.delete-entry');
    Route::get('schedules/{schedule}/grid-data', [ScheduleController::class, 'gridData'])->name('schedules.grid-data');
    Route::get('schedules/preview/all', [ScheduleController::class, 'previewAll'])->name('schedules.preview.all');
    Route::get('schedules/preview/class/{classRoom}', [ScheduleController::class, 'previewClass'])->name('schedules.preview.class');
    Route::get('schedules/preview/class/{classRoom}/pdf', [ScheduleController::class, 'previewClassPdf'])->name('schedules.preview.class.pdf');
    Route::get('schedules/preview/teacher/{teacher}', [ScheduleController::class, 'previewTeacher'])->name('schedules.preview.teacher');
    Route::get('schedules/preview/teacher/{teacher}/pdf', [ScheduleController::class, 'previewTeacherPdf'])->name('schedules.preview.teacher.pdf');
    Route::resource('schedules', ScheduleController::class);
    Route::post('time-slots/bulk-delete', [TimeSlotController::class, 'bulkDelete'])->name('time-slots.bulk-delete');
    Route::get('time-slots/data', [TimeSlotController::class, 'data'])->name('time-slots.data');
    Route::resource('time-slots', TimeSlotController::class);

    // Pengguna & Role
    Route::delete('users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulk-delete');
    Route::get('users/data', [UserController::class, 'data'])->name('users.data');
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);

    // Riwayat Aktivitas
    Route::get('activity-logs/data', [ActivityLogController::class, 'data'])->name('activity-logs.data');
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // Orang Tua
    Route::get('parents', [ParentController::class, 'index'])->name('parents.index');

    // Profil Sekolah
    Route::get('profil-sekolah', [SchoolProfileController::class, 'edit'])->name('school-profiles.edit');
    Route::put('profil-sekolah', [SchoolProfileController::class, 'update'])->name('school-profiles.update');

    // WhatsApp Gateway Settings
    Route::get('whatsapp-gateway', [WhatsappGatewayController::class, 'index'])->name('whatsapp-gateway.index');
    Route::put('whatsapp-gateway', [WhatsappGatewayController::class, 'update'])->name('whatsapp-gateway.update');
    Route::post('whatsapp-gateway/device', [WhatsappGatewayController::class, 'checkDevice'])->name('whatsapp-gateway.device');
    Route::post('whatsapp-gateway/disconnect', [WhatsappGatewayController::class, 'disconnectDevice'])->name('whatsapp-gateway.disconnect');
    Route::post('whatsapp-gateway/qr', [WhatsappGatewayController::class, 'getQr'])->name('whatsapp-gateway.qr');

    // Attendance Rules (RFID Time Settings)
    Route::get('attendance-rules', [AttendanceRuleController::class, 'index'])->name('attendance-rules.index');
    Route::post('attendance-rules', [AttendanceRuleController::class, 'store'])->name('attendance-rules.store');

    // Kategori Pelanggaran
    Route::resource('violation-categories', ViolationCategoryController::class);

    // Ekstrakurikuler
    Route::post('extracurriculars/{extracurricular}/enroll', [ExtracurricularController::class, 'enroll'])->name('extracurriculars.enroll');
    Route::delete('extracurriculars/{extracurricular}/unenroll/{student}', [ExtracurricularController::class, 'unenroll'])->name('extracurriculars.unenroll');
    Route::resource('extracurriculars', ExtracurricularController::class);

    // Sesi Ekstrakurikuler
    Route::post('extracurriculars/{extracurricular}/sessions', [ExtracurricularSessionController::class, 'store'])->name('extracurriculars.sessions.store');
    Route::get('extracurriculars/{extracurricular}/sessions/{session}', [ExtracurricularSessionController::class, 'show'])->name('extracurriculars.sessions.show');
    Route::put('extracurriculars/{extracurricular}/sessions/{session}', [ExtracurricularSessionController::class, 'update'])->name('extracurriculars.sessions.update');
    Route::delete('extracurriculars/{extracurricular}/sessions/{session}', [ExtracurricularSessionController::class, 'destroy'])->name('extracurriculars.sessions.destroy');
    Route::post('extracurriculars/{extracurricular}/sessions/{session}/attendances', [ExtracurricularSessionController::class, 'saveAttendances'])->name('extracurriculars.sessions.attendances');
    Route::post('extracurriculars/{extracurricular}/sessions/{session}/images', [ExtracurricularSessionController::class, 'uploadImage'])->name('extracurriculars.sessions.images.store');
    Route::delete('extracurriculars/{extracurricular}/sessions/{session}/images/{image}', [ExtracurricularSessionController::class, 'destroyImage'])->name('extracurriculars.sessions.images.destroy');

    // Dashboard Absensi Ekskul Terpusat
    Route::get('extracurricular-attendances', [ExtracurricularAttendanceDashboardController::class, 'index'])->name('extracurricular-attendances.index');
    Route::post('extracurricular-attendances/sessions', [ExtracurricularAttendanceDashboardController::class, 'storeSession'])->name('extracurricular-attendances.sessions.store');

    // Modul Kartu Pelajar
    Route::resource('student-cards', StudentCardController::class);
    Route::get('student-cards/print/{studentCard}', [StudentCardController::class, 'printCard'])
        ->name('student-cards.print');
    Route::post('student-cards/print-batch', [StudentCardController::class, 'printBatch'])
        ->name('student-cards.print-batch');

    // Modul: Scan RFID & Scan QR Code
    Route::get('gate-scan', [GateScanController::class, 'index'])->name('gate-scan.index');
    Route::get('qr-scan', [GateScanController::class, 'qrIndex'])->name('qr-scan.index');

    // Rekap Absensi RFID
    Route::get('rfid-attendances', [RfidAttendanceController::class, 'index'])->name('rfid-attendances.index');

    // Pengaturan Lokasi GPS (Admin)
    Route::get('absen-gps/locations', [GpsAttendanceController::class, 'webIndex'])->name('gps-attendance.locations.index');
    Route::get('absen-gps/locations/geocode', [GpsAttendanceController::class, 'geocode'])->name('gps-attendance.locations.geocode');
    Route::get('absen-gps/locations/create', [GpsAttendanceController::class, 'create'])->name('gps-attendance.locations.create');
    Route::post('absen-gps/locations', [GpsAttendanceController::class, 'store'])->name('gps-attendance.locations.store');
    Route::get('absen-gps/locations/{id}/edit', [GpsAttendanceController::class, 'edit'])->name('gps-attendance.locations.edit');
    Route::put('absen-gps/locations/{id}', [GpsAttendanceController::class, 'update'])->name('gps-attendance.locations.update');
    Route::delete('absen-gps/locations/{id}', [GpsAttendanceController::class, 'destroy'])->name('gps-attendance.locations.destroy');

    // Rekap Presensi Guru
    Route::get('rekap-presensi-guru', [TeacherAttendanceController::class, 'rekapIndex'])->name('admin.teacher-attendances.index');
    Route::get('rekap-presensi-guru/data', [TeacherAttendanceController::class, 'data'])->name('admin.teacher-attendances.data');
    Route::delete('rekap-presensi-guru/{teacherAttendance}', [TeacherAttendanceController::class, 'destroy'])->name('admin.teacher-attendances.destroy');
});

// Admin + BK + Guru + Guru Piket: Kesiswaan
Route::middleware(['auth', 'role:admin,bk,teacher,Guru Piket'])->group(function () {
    Route::post('violations/bulk-delete', [ViolationController::class, 'bulkDelete'])->name('violations.bulk-delete');
    Route::resource('violations', ViolationController::class);
    Route::post('sanctions/bulk-delete', [SanctionController::class, 'bulkDelete'])->name('sanctions.bulk-delete');
    Route::resource('sanctions', SanctionController::class);
    Route::get('attendances/students-by-class/{classRoom}', [AttendanceController::class, 'studentsByClass'])->name('attendances.students-by-class');
    Route::post('attendances/bulk-delete', [AttendanceController::class, 'bulkDelete'])->name('attendances.bulk-delete');
    Route::resource('attendances', AttendanceController::class);
});

// Admin + Guru Piket: Piket (view only for Guru Piket)
Route::middleware(['auth', 'role:admin,Guru Piket'])->group(function () {
    Route::get('duty-schedules', [DutyScheduleController::class, 'index'])->name('duty-schedules.index');
    Route::get('duty-schedules/{dutySchedule}', [DutyScheduleController::class, 'show'])->name('duty-schedules.show')->whereUuid('dutySchedule');
    Route::get('duty-schedules/{dutySchedule}/absen', [DutyScheduleController::class, 'absen'])->name('duty-schedules.absen');
    Route::post('duty-schedules/{dutySchedule}/logs', [DutyScheduleController::class, 'storeLog'])->name('duty-schedules.store-log');
    Route::put('duty-schedules/logs/{dutyLog}', [DutyScheduleController::class, 'updateLog'])->name('duty-schedules.update-log');
    Route::delete('duty-schedules/logs/{dutyLog}', [DutyScheduleController::class, 'destroyLog'])->name('duty-schedules.destroy-log');
});

// Admin only: Piket CRUD
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('duty-schedules/create', [DutyScheduleController::class, 'create'])->name('duty-schedules.create');
    Route::post('duty-schedules', [DutyScheduleController::class, 'store'])->name('duty-schedules.store');
    Route::get('duty-schedules/{dutySchedule}/edit', [DutyScheduleController::class, 'edit'])->name('duty-schedules.edit');
    Route::put('duty-schedules/{dutySchedule}', [DutyScheduleController::class, 'update'])->name('duty-schedules.update');
    Route::delete('duty-schedules/{dutySchedule}', [DutyScheduleController::class, 'destroy'])->name('duty-schedules.destroy');
});

// Student Panel
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/jadwal', [StudentPanelController::class, 'jadwal'])->name('jadwal');
    Route::get('/absensi', [StudentPanelController::class, 'absensi'])->name('absensi');
    Route::get('/pelanggaran', [StudentPanelController::class, 'pelanggaran'])->name('pelanggaran');
    Route::get('/sanksi', [StudentPanelController::class, 'sanksi'])->name('sanksi');
    Route::get('/kartu-digital', [StudentPanelController::class, 'kartuDigital'])->name('kartu-digital');

    // GPS Attendance
    Route::get('/gps-absen', [StudentGpsController::class, 'show'])->name('gps');
    Route::post('/gps-absen/process', [StudentGpsController::class, 'process'])->name('gps.process');
});

// Laporan
Route::middleware(['auth', 'role:admin,bk,teacher,Wakasis,walikelas'])->prefix('laporan')->name('reports.')->group(function () {
    Route::get('', [ReportController::class, 'attendance'])->name('index');
    Route::get('/absensi', [ReportController::class, 'attendance'])->name('attendance');
    Route::get('/kedisiplinan', [ReportController::class, 'discipline'])->name('discipline');

    Route::get('/export/absensi', [ReportController::class, 'exportAttendance'])->name('export.attendance');
    Route::get('/export/manual', [ReportController::class, 'exportManual'])->name('export.manual');
    Route::get('/export/rfid', [ReportController::class, 'exportRfid'])->name('export.rfid');
    Route::get('/export/ekstrakurikuler', [ReportController::class, 'exportExtracurricular'])->name('export.extracurricular');
    Route::get('/export/pelanggaran', [ReportController::class, 'exportViolations'])->name('export.violations');
    Route::get('/export/sanksi', [ReportController::class, 'exportSanctions'])->name('export.sanctions');
});

require __DIR__.'/auth.php';

Route::get('/debug/attendances', function () {
    return Attendance::orderBy('created_at', 'desc')->take(10)->get();
});
