<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\SanctionController;
use App\Http\Controllers\HomeVisitController;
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
    $todayName = \Carbon\Carbon::now()->locale('id')->translatedFormat('l');
    $rules = \App\Models\AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();
    return view('public.gate-scan', compact('rules'));
})->name('public.gate-scan');

Route::get('/scan-qr', function () {
    $todayName = \Carbon\Carbon::now()->locale('id')->translatedFormat('l');
    $rules = \App\Models\AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();
    return view('public.qr-scan', compact('rules'));
})->name('public.qr-scan');

Route::get('/scan/logs', [\App\Http\Controllers\GateScanController::class, 'logs'])->name('public.gate-scan.logs');

Route::get('/live-monitoring', [\App\Http\Controllers\LiveMonitoringController::class, 'index'])->name('live-monitoring.index');
Route::get('/live-monitoring/data', [\App\Http\Controllers\LiveMonitoringController::class, 'data'])->name('live-monitoring.data');
Route::post('gate-scan/process', [App\Http\Controllers\GateScanController::class, 'scan'])->name('gate-scan.process');

// Live Monitoring Presensi Siswa (RFID, Kartu, GPS/Maps) - public tanpa login
Route::get('live-monitoring', [\App\Http\Controllers\LiveMonitoringController::class, 'index'])->name('live-monitoring.index');
Route::get('live-monitoring/data', [\App\Http\Controllers\LiveMonitoringController::class, 'data'])->name('live-monitoring.data');
Route::get('live-monitoring/maps', [\App\Http\Controllers\LiveMonitoringController::class, 'maps'])->name('live-monitoring.maps');
Route::get('live-monitoring/maps/data', [\App\Http\Controllers\LiveMonitoringController::class, 'mapsData'])->name('live-monitoring.maps-data');

// Public GPS Attendance
Route::prefix('/absen-gps')->name('gps-attendance.')->group(function () {
    Route::get('/', [\App\Http\Controllers\GateScanController::class, 'gpsIndex'])->name('index');
    Route::post('/validate', [\App\Http\Controllers\GateScanController::class, 'validateGps'])->name('validate');
    Route::post('/process', [\App\Http\Controllers\GateScanController::class, 'processGps'])->name('process');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $roleModel = $user->getRoleModelAttribute();
    $roleName = $roleModel?->name ?? '';
    $userRoles = $user->roles->pluck('display_name')->filter()->values()->all();
    if (empty($userRoles) && $roleModel) {
        $userRoles = [$roleModel->display_name];
    }

    $activeAcademic = \App\Models\AcademicYear::where('is_active', true)->first();

    $stats = [
        'activeAcademic' => $activeAcademic,
    ];

    $recentViolations = collect();
    $recentAttendances = collect();
    $recentHomeVisits = collect();

    if (in_array($roleName, ['admin'])) {
        $stats['teachers'] = \App\Models\Teacher::count();
        $stats['students'] = \App\Models\Student::count();
        $stats['classes'] = \App\Models\ClassRoom::count();
        $stats['violations'] = \App\Models\Violation::count();
        $stats['sanctions'] = \App\Models\Sanction::where('status', 'diproses')->count();

        $recentViolations = \App\Models\Violation::with(['student', 'category'])
            ->orderByDesc('date')
            ->limit(5)
            ->get();

        $recentAttendances = \App\Models\Attendance::with(['student', 'classRoom'])
            ->where('date', now()->toDateString())
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentHomeVisits = \App\Models\HomeVisit::with(['student.classRoom'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();
    } elseif (in_array($roleName, ['teacher', 'Wakasis', 'walikelas', 'Guru Piket'])) {
        $teacher = $user->teacher;
        $isGuruPiket = $user->hasRole('Guru Piket');
        $isWalikelas = $roleName === 'walikelas' || $roleName === 'Wakasis';
        $todayDayNum = match(strtolower(now()->locale('id')->dayName)) {
            'senin' => 1, 'selasa' => 2, 'rabu' => 3, 'kamis' => 4, 'jumat' => 5, 'sabtu' => 6, default => 0,
        };
        $todayDayStr = match($todayDayNum) {
            1 => 'senin', 2 => 'selasa', 3 => 'rabu', 4 => 'kamis', 5 => 'jumat', 6 => 'sabtu', default => '',
        };

        $stats['todayAttendance'] = \App\Models\TeacherAttendance::where('teacher_user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        if ($teacher) {
            $classIds = \App\Models\TeacherSubject::where('teacher_id', $teacher->id)
                ->pluck('class_room_id')
                ->unique()
                ->toArray();

            $homeroomClassId = \App\Models\ClassRoom::where('homeroom_teacher_id', $teacher->id)
                ->where('academic_year_id', $activeAcademic?->id)
                ->value('id');

            if ($homeroomClassId) {
                $classIds[] = $homeroomClassId;
            }
            $classIds = array_unique($classIds);

            $stats['myClassesCount'] = count($classIds);
            $stats['myStudentsCount'] = \App\Models\Student::whereIn('class_id', $classIds)->count();
            $stats['pendingSanctions'] = \App\Models\Sanction::where('status', 'diproses')
                ->whereHas('student', fn($q) => $q->whereIn('class_id', $classIds))
                ->count();
            $stats['myClassViolationsCount'] = \App\Models\Violation::whereHas('student', fn($q) => $q->whereIn('class_id', $classIds))
                ->count();
            $stats['myClassSanctionsCount'] = \App\Models\Sanction::whereHas('student', fn($q) => $q->whereIn('class_id', $classIds))
                ->count();
            $stats['homeroomClassId'] = $homeroomClassId;
            $stats['isWalikelas'] = (bool) $homeroomClassId;
            $stats['isGuruPiket'] = $isGuruPiket;

            // Today's teaching schedule
            $todaySchedule = collect();
            if ($activeAcademic && $todayDayNum) {
                $entries = \App\Models\ScheduleEntry::with(['subject', 'schedule.classRoom', 'timeSlot'])
                    ->where('teacher_id', $teacher->id)
                    ->where('day_of_week', $todayDayNum)
                    ->whereHas('schedule', fn($q) => $q->where('academic_year_id', $activeAcademic->id))
                    ->get();
                $todaySchedule = $entries->sortBy('timeSlot.sequence')->values();
            }
            $stats['todaySchedule'] = $todaySchedule;

            // Guru Piket: today's duties + logs count
            if ($isGuruPiket) {
                $todayDuties = \App\Models\DutySchedule::with('logs.student.classRoom')
                    ->where('teacher_id', $teacher->id)
                    ->where('day_of_week', $todayDayStr)
                    ->where('academic_year_id', $activeAcademic?->id)
                    ->get();
                $stats['todayDutiesCount'] = $todayDuties->count();

                $stats['todayLogsCount'] = \App\Models\DutyLog::whereHas('schedule', fn($q) =>
                    $q->where('teacher_id', $teacher->id)
                        ->where('academic_year_id', $activeAcademic?->id)
                )->count();
            }

            // Walikelas: recent data for homeroom class
            if ($stats['isWalikelas']) {
                $recentViolations = \App\Models\Violation::with(['student', 'category'])
                    ->whereHas('student', fn($q) => $q->where('class_id', $homeroomClassId))
                    ->orderByDesc('date')
                    ->limit(5)
                    ->get();

                $recentAttendances = \App\Models\Attendance::with(['student', 'classRoom'])
                    ->where('date', now()->toDateString())
                    ->where('class_id', $homeroomClassId)
                    ->orderByDesc('created_at')
                    ->limit(5)
                    ->get();

                $stats['homeroomSanctions'] = \App\Models\Sanction::where('status', 'diproses')
                    ->whereHas('student', fn($q) => $q->where('class_id', $homeroomClassId))
                    ->count();
            } else {
                $recentViolations = collect();
                $recentAttendances = collect();
            }
        }
    } elseif ($roleName === 'student') {
        $student = $user->student;

        if ($student) {
            $stats['myViolations'] = \App\Models\Violation::where('student_id', $student->id)->count();
            $stats['myTotalPoints'] = \App\Models\Violation::where('student_id', $student->id)->sum('point_deducted');
            $stats['mySanctions'] = \App\Models\Sanction::where('student_id', $student->id)->where('status', 'diproses')->count();

            $stats['attendanceSummary'] = \App\Models\Attendance::where('student_id', $student->id)
                ->where('date', '>=', now()->startOfMonth())
                ->selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            $recentAttendances = \App\Models\Attendance::with(['classRoom'])
                ->where('student_id', $student->id)
                ->orderByDesc('date')
                ->limit(5)
                ->get();

            $recentViolations = \App\Models\Violation::with(['category'])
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
                $todaySchedule = \App\Models\ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot'])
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
            $stats['todayRule'] = \App\Models\AttendanceRule::getTodayRule($shift);
            $stats['todayAttendance'] = \App\Models\Attendance::where('student_id', $student->id)
                ->where('date', now()->toDateString())
                ->first();
        }
    } elseif ($roleName === 'bk') {
        $stats['students'] = \App\Models\Student::count();
        $stats['totalViolations'] = \App\Models\Violation::count();
        $stats['pendingSanctions'] = \App\Models\Sanction::where('status', 'diproses')->count();
        $stats['classes'] = \App\Models\ClassRoom::count();

        $recentViolations = \App\Models\Violation::with(['student', 'category'])
            ->orderByDesc('date')
            ->limit(5)
            ->get();

        $recentAttendances = \App\Models\Attendance::with(['student', 'classRoom'])
            ->where('date', now()->toDateString())
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentHomeVisits = \App\Models\HomeVisit::with(['student.classRoom'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();
    } elseif ($roleName === 'parent') {
        $children = $user->children()->with(['classRoom'])->get();
        $stats['childrenCount'] = $children->count();

        $childIds = $children->pluck('id')->toArray();

        if (!empty($childIds)) {
            $stats['childrenViolations'] = \App\Models\Violation::whereIn('student_id', $childIds)->count();
            $stats['childrenSanctions'] = \App\Models\Sanction::whereIn('student_id', $childIds)->where('status', 'diproses')->count();

            $recentAttendances = \App\Models\Attendance::with(['student', 'classRoom'])
                ->whereIn('student_id', $childIds)
                ->where('date', now()->toDateString())
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            $recentViolations = \App\Models\Violation::with(['student', 'category'])
                ->whereIn('student_id', $childIds)
                ->orderByDesc('date')
                ->limit(5)
                ->get();
        }

        $stats['children'] = $children;
    } else {
        $stats['teachers'] = \App\Models\Teacher::count();
        $stats['students'] = \App\Models\Student::count();
        $stats['classes'] = \App\Models\ClassRoom::count();
        $stats['sanctions'] = \App\Models\Sanction::where('status', 'diproses')->count();

        $recentViolations = \App\Models\Violation::with(['student', 'category'])
            ->orderByDesc('date')
            ->limit(5)
            ->get();

        $recentAttendances = \App\Models\Attendance::with(['student', 'classRoom'])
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
    Route::get('teaching-journals/data', [\App\Http\Controllers\TeachingJournalController::class, 'data'])->name('teaching-journals.data');
    Route::resource('teaching-journals', \App\Http\Controllers\TeachingJournalController::class);
    // Sanksi & Kunjungan Rumah
    Route::middleware('role:admin,administrator,bk')->group(function () {
        Route::resource('sanctions', SanctionController::class);
        Route::get('home-visits/{home_visit}/export-pdf', [HomeVisitController::class, 'exportPdf'])->name('home-visits.export-pdf');
        Route::resource('home-visits', HomeVisitController::class);
        
        // Class Rooms (index + show)
        Route::get('class-rooms', [\App\Http\Controllers\ClassRoomController::class, 'index'])->name('class-rooms.index');
        Route::get('class-rooms/{class_room}', [\App\Http\Controllers\ClassRoomController::class, 'show'])->name('class-rooms.show')->whereUuid('class_room');
    });

    // Teacher Panel (all teacher roles)
    Route::get('my-schedule', [\App\Http\Controllers\TeacherPanelController::class, 'mySchedule'])->name('teacher.my-schedule');
    Route::get('my-subjects', [\App\Http\Controllers\TeacherPanelController::class, 'mySubjects'])->name('teacher.my-subjects');
    Route::get('lainnya', [\App\Http\Controllers\TeacherPanelController::class, 'lainnya'])->name('teacher.lainnya');

    // Teacher GPS Attendance
    Route::get('presensi-guru', [\App\Http\Controllers\TeacherAttendanceController::class, 'gpsPage'])->name('teacher.presensi-gps');
    Route::get('presensi-guru/riwayat', [\App\Http\Controllers\TeacherAttendanceController::class, 'presensiHistory'])->name('teacher.presensi-history');
    Route::post('presensi-guru/validate', [\App\Http\Controllers\TeacherAttendanceController::class, 'validateGps'])->name('teacher.presensi-gps.validate');
    Route::post('presensi-guru/process', [\App\Http\Controllers\TeacherAttendanceController::class, 'processGps'])->name('teacher.presensi-gps.process');

    // Wali Kelas
    Route::get('my-class', [\App\Http\Controllers\WalikelasController::class, 'myClass'])->name('walikelas.my-class');
    Route::get('my-class-violations', [\App\Http\Controllers\WalikelasController::class, 'myClassViolations'])->name('walikelas.my-class-violations');
    Route::get('my-class-sanctions', [\App\Http\Controllers\WalikelasController::class, 'myClassSanctions'])->name('walikelas.my-class-sanctions');

    // Students (index + show accessible to all, CRUD admin only)
    Route::get('students', [\App\Http\Controllers\StudentController::class, 'index'])->name('students.index');
    Route::get('students/{student}', [\App\Http\Controllers\StudentController::class, 'show'])->name('students.show')->whereUuid('student');
    Route::get('students/{student}/preview-card', [\App\Http\Controllers\StudentController::class, 'previewCard'])->name('students.preview-card')->whereUuid('student');
    Route::get('students/{student}/print-card', [\App\Http\Controllers\StudentController::class, 'printCard'])->name('students.print-card')->whereUuid('student');
});

// Admin only
Route::middleware(['auth', 'role:admin,administrator'])->group(function () {

    Route::get('/master', function () {
        return view('master.index');
    })->name('master');

    // Master Data
    Route::get('teachers/upload', [\App\Http\Controllers\TeacherController::class, 'upload'])->name('teachers.upload');
    Route::get('teachers/upload/template', [\App\Http\Controllers\TeacherController::class, 'downloadTemplate'])->name('teachers.upload.template');
    Route::post('teachers/upload/preview', [\App\Http\Controllers\TeacherController::class, 'previewUpload'])->name('teachers.upload.preview');
    Route::get('teachers/upload/preview', fn() => redirect()->route('teachers.upload'));
    Route::post('teachers/upload/import', [\App\Http\Controllers\TeacherController::class, 'importUpload'])->name('teachers.upload.import');
    Route::get('teachers/upload/import', fn() => redirect()->route('teachers.upload'));
    Route::post('teachers/bulk-delete', [\App\Http\Controllers\TeacherController::class, 'bulkDelete'])->name('teachers.bulk-delete');
    Route::get('teachers/data', [\App\Http\Controllers\TeacherController::class, 'data'])->name('teachers.data');
    Route::resource('teachers', \App\Http\Controllers\TeacherController::class);
    Route::post('teachers/{teacher}/subjects', [\App\Http\Controllers\TeacherController::class, 'attachSubject'])->name('teachers.subjects.store');
    Route::put('teachers/{teacher}/subjects/{teacherSubject}', [\App\Http\Controllers\TeacherController::class, 'updateSubject'])->name('teachers.subjects.update');
    Route::delete('teachers/{teacher}/subjects/{teacherSubject}', [\App\Http\Controllers\TeacherController::class, 'detachSubject'])->name('teachers.subjects.destroy');
    Route::resource('academic-years', \App\Http\Controllers\AcademicYearController::class);
    Route::post('class-rooms/bulk-delete', [\App\Http\Controllers\ClassRoomController::class, 'bulkDelete'])->name('class-rooms.bulk-delete');
    Route::resource('class-rooms', \App\Http\Controllers\ClassRoomController::class)->except(['index', 'show']);
    Route::post('students/bulk-delete', [\App\Http\Controllers\StudentController::class, 'bulkDelete'])->name('students.bulk-delete');
    Route::resource('students', \App\Http\Controllers\StudentController::class)->except(['index', 'show']);
    Route::get('students/upload', [\App\Http\Controllers\StudentController::class, 'upload'])->name('students.upload');
    Route::get('students/upload/template', [\App\Http\Controllers\StudentController::class, 'downloadTemplate'])->name('students.upload.template');
    Route::post('students/upload/preview', [\App\Http\Controllers\StudentController::class, 'previewUpload'])->name('students.upload.preview');
    Route::get('students/upload/preview', fn() => redirect()->route('students.upload'));
    Route::post('students/upload/import', [\App\Http\Controllers\StudentController::class, 'importUpload'])->name('students.upload.import');
    Route::get('students/upload/import', fn() => redirect()->route('students.upload'));
    Route::post('subjects/bulk-delete', [\App\Http\Controllers\SubjectController::class, 'bulkDelete'])->name('subjects.bulk-delete');
    Route::resource('subjects', \App\Http\Controllers\SubjectController::class);
    Route::post('schedules/save-entry', [\App\Http\Controllers\ScheduleController::class, 'saveEntry'])->name('schedules.save-entry');
    Route::get('schedules/slot-occupied', [\App\Http\Controllers\ScheduleController::class, 'slotOccupied'])->name('schedules.slot-occupied');
    Route::post('schedules/check-conflict', [\App\Http\Controllers\ScheduleController::class, 'checkConflict'])->name('schedules.check-conflict');
    Route::delete('schedules/delete-entry/{entry}', [\App\Http\Controllers\ScheduleController::class, 'deleteEntry'])->name('schedules.delete-entry');
    Route::get('schedules/{schedule}/grid-data', [\App\Http\Controllers\ScheduleController::class, 'gridData'])->name('schedules.grid-data');
    Route::get('schedules/preview/all', [\App\Http\Controllers\ScheduleController::class, 'previewAll'])->name('schedules.preview.all');
    Route::get('schedules/preview/class/{classRoom}', [\App\Http\Controllers\ScheduleController::class, 'previewClass'])->name('schedules.preview.class');
    Route::get('schedules/preview/class/{classRoom}/pdf', [\App\Http\Controllers\ScheduleController::class, 'previewClassPdf'])->name('schedules.preview.class.pdf');
    Route::get('schedules/preview/teacher/{teacher}', [\App\Http\Controllers\ScheduleController::class, 'previewTeacher'])->name('schedules.preview.teacher');
    Route::get('schedules/preview/teacher/{teacher}/pdf', [\App\Http\Controllers\ScheduleController::class, 'previewTeacherPdf'])->name('schedules.preview.teacher.pdf');
    Route::resource('schedules', \App\Http\Controllers\ScheduleController::class);
    Route::post('time-slots/bulk-delete', [\App\Http\Controllers\TimeSlotController::class, 'bulkDelete'])->name('time-slots.bulk-delete');
    Route::get('time-slots/data', [\App\Http\Controllers\TimeSlotController::class, 'data'])->name('time-slots.data');
    Route::resource('time-slots', \App\Http\Controllers\TimeSlotController::class);

    // Pengguna & Role
    Route::delete('users/bulk-delete', [\App\Http\Controllers\UserController::class, 'bulkDelete'])->name('users.bulk-delete');
    Route::get('users/data', [\App\Http\Controllers\UserController::class, 'data'])->name('users.data');
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::resource('roles', \App\Http\Controllers\RoleController::class);

    // Orang Tua
    Route::get('parents', [\App\Http\Controllers\ParentController::class, 'index'])->name('parents.index');

    // Profil Sekolah
    Route::get('profil-sekolah', [\App\Http\Controllers\SchoolProfileController::class, 'edit'])->name('school-profiles.edit');
    Route::put('profil-sekolah', [\App\Http\Controllers\SchoolProfileController::class, 'update'])->name('school-profiles.update');
    
    // WhatsApp Gateway Settings
    Route::get('whatsapp-gateway', [\App\Http\Controllers\WhatsappGatewayController::class, 'index'])->name('whatsapp-gateway.index');
    Route::put('whatsapp-gateway', [\App\Http\Controllers\WhatsappGatewayController::class, 'update'])->name('whatsapp-gateway.update');
    Route::post('whatsapp-gateway/device', [\App\Http\Controllers\WhatsappGatewayController::class, 'checkDevice'])->name('whatsapp-gateway.device');
    Route::post('whatsapp-gateway/disconnect', [\App\Http\Controllers\WhatsappGatewayController::class, 'disconnectDevice'])->name('whatsapp-gateway.disconnect');
    Route::post('whatsapp-gateway/qr', [\App\Http\Controllers\WhatsappGatewayController::class, 'getQr'])->name('whatsapp-gateway.qr');

    
    // Attendance Rules (RFID Time Settings)
    Route::get('attendance-rules', [\App\Http\Controllers\AttendanceRuleController::class, 'index'])->name('attendance-rules.index');
    Route::post('attendance-rules', [\App\Http\Controllers\AttendanceRuleController::class, 'store'])->name('attendance-rules.store');

    // Kategori Pelanggaran
    Route::resource('violation-categories', \App\Http\Controllers\ViolationCategoryController::class);

    // Ekstrakurikuler
    Route::post('extracurriculars/{extracurricular}/enroll', [\App\Http\Controllers\ExtracurricularController::class, 'enroll'])->name('extracurriculars.enroll');
    Route::delete('extracurriculars/{extracurricular}/unenroll/{student}', [\App\Http\Controllers\ExtracurricularController::class, 'unenroll'])->name('extracurriculars.unenroll');
    Route::resource('extracurriculars', App\Http\Controllers\ExtracurricularController::class);

    // Sesi Ekstrakurikuler
    Route::post('extracurriculars/{extracurricular}/sessions', [\App\Http\Controllers\ExtracurricularSessionController::class, 'store'])->name('extracurriculars.sessions.store');
    Route::get('extracurriculars/{extracurricular}/sessions/{session}', [\App\Http\Controllers\ExtracurricularSessionController::class, 'show'])->name('extracurriculars.sessions.show');
    Route::put('extracurriculars/{extracurricular}/sessions/{session}', [\App\Http\Controllers\ExtracurricularSessionController::class, 'update'])->name('extracurriculars.sessions.update');
    Route::delete('extracurriculars/{extracurricular}/sessions/{session}', [\App\Http\Controllers\ExtracurricularSessionController::class, 'destroy'])->name('extracurriculars.sessions.destroy');
    Route::post('extracurriculars/{extracurricular}/sessions/{session}/attendances', [\App\Http\Controllers\ExtracurricularSessionController::class, 'saveAttendances'])->name('extracurriculars.sessions.attendances');
    Route::post('extracurriculars/{extracurricular}/sessions/{session}/images', [\App\Http\Controllers\ExtracurricularSessionController::class, 'uploadImage'])->name('extracurriculars.sessions.images.store');
    Route::delete('extracurriculars/{extracurricular}/sessions/{session}/images/{image}', [\App\Http\Controllers\ExtracurricularSessionController::class, 'destroyImage'])->name('extracurriculars.sessions.images.destroy');

    // Dashboard Absensi Ekskul Terpusat
    Route::get('extracurricular-attendances', [\App\Http\Controllers\ExtracurricularAttendanceDashboardController::class, 'index'])->name('extracurricular-attendances.index');
    Route::post('extracurricular-attendances/sessions', [\App\Http\Controllers\ExtracurricularAttendanceDashboardController::class, 'storeSession'])->name('extracurricular-attendances.sessions.store');
    
    // Modul Kartu Pelajar
    Route::resource('student-cards', App\Http\Controllers\StudentCardController::class);
    Route::get('student-cards/print/{studentCard}', [App\Http\Controllers\StudentCardController::class, 'printCard'])
        ->name('student-cards.print');
    Route::post('student-cards/print-batch', [App\Http\Controllers\StudentCardController::class, 'printBatch'])
        ->name('student-cards.print-batch');
        
    // Modul: Scan RFID & Scan QR Code
    Route::get('gate-scan', [App\Http\Controllers\GateScanController::class, 'index'])->name('gate-scan.index');
    Route::get('qr-scan', [App\Http\Controllers\GateScanController::class, 'qrIndex'])->name('qr-scan.index');
    
    // Rekap Absensi RFID
    Route::get('rfid-attendances', [App\Http\Controllers\RfidAttendanceController::class, 'index'])->name('rfid-attendances.index');

    // Pengaturan Lokasi GPS (Admin)
    Route::get('absen-gps/locations', [\App\Http\Controllers\GpsAttendanceController::class, 'webIndex'])->name('gps-attendance.locations.index');
    Route::get('absen-gps/locations/geocode', [\App\Http\Controllers\GpsAttendanceController::class, 'geocode'])->name('gps-attendance.locations.geocode');
    Route::get('absen-gps/locations/create', [\App\Http\Controllers\GpsAttendanceController::class, 'create'])->name('gps-attendance.locations.create');
    Route::post('absen-gps/locations', [\App\Http\Controllers\GpsAttendanceController::class, 'store'])->name('gps-attendance.locations.store');
    Route::get('absen-gps/locations/{id}/edit', [\App\Http\Controllers\GpsAttendanceController::class, 'edit'])->name('gps-attendance.locations.edit');
    Route::put('absen-gps/locations/{id}', [\App\Http\Controllers\GpsAttendanceController::class, 'update'])->name('gps-attendance.locations.update');
    Route::delete('absen-gps/locations/{id}', [\App\Http\Controllers\GpsAttendanceController::class, 'destroy'])->name('gps-attendance.locations.destroy');
    
    // Rekap Presensi Guru
    Route::get('rekap-presensi-guru', [\App\Http\Controllers\TeacherAttendanceController::class, 'rekapIndex'])->name('admin.teacher-attendances.index');
    Route::get('rekap-presensi-guru/data', [\App\Http\Controllers\TeacherAttendanceController::class, 'data'])->name('admin.teacher-attendances.data');
    Route::delete('rekap-presensi-guru/{teacherAttendance}', [\App\Http\Controllers\TeacherAttendanceController::class, 'destroy'])->name('admin.teacher-attendances.destroy');
});

// Admin + BK + Guru + Guru Piket: Kesiswaan
Route::middleware(['auth', 'role:admin,bk,teacher,Guru Piket'])->group(function () {
    Route::post('violations/bulk-delete', [\App\Http\Controllers\ViolationController::class, 'bulkDelete'])->name('violations.bulk-delete');
    Route::resource('violations', \App\Http\Controllers\ViolationController::class);
    Route::post('sanctions/bulk-delete', [\App\Http\Controllers\SanctionController::class, 'bulkDelete'])->name('sanctions.bulk-delete');
    Route::resource('sanctions', \App\Http\Controllers\SanctionController::class);
    Route::get('attendances/students-by-class/{classRoom}', [\App\Http\Controllers\AttendanceController::class, 'studentsByClass'])->name('attendances.students-by-class');
    Route::post('attendances/bulk-delete', [\App\Http\Controllers\AttendanceController::class, 'bulkDelete'])->name('attendances.bulk-delete');
    Route::resource('attendances', \App\Http\Controllers\AttendanceController::class);
});

// Admin + Guru Piket: Piket (view only for Guru Piket)
Route::middleware(['auth', 'role:admin,Guru Piket'])->group(function () {
    Route::get('duty-schedules', [\App\Http\Controllers\DutyScheduleController::class, 'index'])->name('duty-schedules.index');
    Route::get('duty-schedules/{dutySchedule}', [\App\Http\Controllers\DutyScheduleController::class, 'show'])->name('duty-schedules.show')->whereUuid('dutySchedule');
    Route::get('duty-schedules/{dutySchedule}/absen', [\App\Http\Controllers\DutyScheduleController::class, 'absen'])->name('duty-schedules.absen');
    Route::post('duty-schedules/{dutySchedule}/logs', [\App\Http\Controllers\DutyScheduleController::class, 'storeLog'])->name('duty-schedules.store-log');
    Route::put('duty-schedules/logs/{dutyLog}', [\App\Http\Controllers\DutyScheduleController::class, 'updateLog'])->name('duty-schedules.update-log');
    Route::delete('duty-schedules/logs/{dutyLog}', [\App\Http\Controllers\DutyScheduleController::class, 'destroyLog'])->name('duty-schedules.destroy-log');
});

// Admin only: Piket CRUD
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('duty-schedules/create', [\App\Http\Controllers\DutyScheduleController::class, 'create'])->name('duty-schedules.create');
    Route::post('duty-schedules', [\App\Http\Controllers\DutyScheduleController::class, 'store'])->name('duty-schedules.store');
    Route::get('duty-schedules/{dutySchedule}/edit', [\App\Http\Controllers\DutyScheduleController::class, 'edit'])->name('duty-schedules.edit');
    Route::put('duty-schedules/{dutySchedule}', [\App\Http\Controllers\DutyScheduleController::class, 'update'])->name('duty-schedules.update');
    Route::delete('duty-schedules/{dutySchedule}', [\App\Http\Controllers\DutyScheduleController::class, 'destroy'])->name('duty-schedules.destroy');
});

// Student Panel
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/jadwal', [\App\Http\Controllers\StudentPanelController::class, 'jadwal'])->name('jadwal');
    Route::get('/absensi', [\App\Http\Controllers\StudentPanelController::class, 'absensi'])->name('absensi');
    Route::get('/pelanggaran', [\App\Http\Controllers\StudentPanelController::class, 'pelanggaran'])->name('pelanggaran');
    Route::get('/sanksi', [\App\Http\Controllers\StudentPanelController::class, 'sanksi'])->name('sanksi');
    Route::get('/kartu-digital', [\App\Http\Controllers\StudentPanelController::class, 'kartuDigital'])->name('kartu-digital');
    
    // GPS Attendance
    Route::get('/gps-absen', [\App\Http\Controllers\StudentGpsController::class, 'show'])->name('gps');
    Route::post('/gps-absen/process', [\App\Http\Controllers\StudentGpsController::class, 'process'])->name('gps.process');
});

// Laporan
    Route::middleware(['auth', 'role:admin,bk,teacher,Wakasis,walikelas'])->prefix('laporan')->name('reports.')->group(function () {
        Route::get('', [\App\Http\Controllers\ReportController::class, 'attendance'])->name('index');
        Route::get('/absensi', [\App\Http\Controllers\ReportController::class, 'attendance'])->name('attendance');
        Route::get('/kedisiplinan', [\App\Http\Controllers\ReportController::class, 'discipline'])->name('discipline');

    Route::get('/export/absensi', [\App\Http\Controllers\ReportController::class, 'exportAttendance'])->name('export.attendance');
    Route::get('/export/manual', [\App\Http\Controllers\ReportController::class, 'exportManual'])->name('export.manual');
    Route::get('/export/rfid', [\App\Http\Controllers\ReportController::class, 'exportRfid'])->name('export.rfid');
    Route::get('/export/ekstrakurikuler', [\App\Http\Controllers\ReportController::class, 'exportExtracurricular'])->name('export.extracurricular');
    Route::get('/export/pelanggaran', [\App\Http\Controllers\ReportController::class, 'exportViolations'])->name('export.violations');
    Route::get('/export/sanksi', [\App\Http\Controllers\ReportController::class, 'exportSanctions'])->name('export.sanctions');
});

require __DIR__ . '/auth.php';

Route::get('/debug/attendances', function() {
    return \App\Models\Attendance::orderBy('created_at', 'desc')->take(10)->get();
});
