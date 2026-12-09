<?php

use App\Http\Controllers\Api\ParentAccessController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\StudentGpsController;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/debug/attendances', function () {
    return Attendance::orderBy('created_at', 'desc')->take(10)->get();
});

// Student Mobile App API (Login NISN/NIS + tanggal lahir, Bearer token)
Route::prefix('v1/student')->group(function () {
    Route::post('/login', [StudentAuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        // Authentication
        Route::post('/logout', [StudentAuthController::class, 'logout']);
        Route::get('/me', [StudentAuthController::class, 'me']);

        // Profile
        Route::get('/profile', [StudentController::class, 'profile']);
        Route::put('/profile', [StudentController::class, 'updateProfile']);
        Route::post('/profile', [StudentController::class, 'updateProfile']);

        // Dashboard
        Route::get('/dashboard', [StudentController::class, 'dashboard']);

        // Presensi & riwayat
        Route::get('/attendances', [StudentController::class, 'attendances']);
        Route::get('/attendance-today', [StudentController::class, 'attendanceToday']);
        Route::post('/attendance/gps', [StudentGpsController::class, 'process']);

        // Jadwal pelajaran
        Route::get('/schedules', [StudentController::class, 'schedules']);

        // Kedisiplinan
        Route::get('/violations', [StudentController::class, 'violations']);
        Route::get('/sanctions', [StudentController::class, 'sanctions']);

        // Reward & beasiswa
        Route::get('/rewards', [StudentController::class, 'rewards']);
        Route::get('/scholarships', [StudentController::class, 'scholarships']);

        // Leaderboard & kartu digital
        Route::get('/leaderboard', [StudentController::class, 'leaderboard']);
        Route::get('/card', [StudentController::class, 'card']);
    });
});

// Parent / Wali Murid Access Routes (Tanpa Login / Pencarian Siswa & No HP)
Route::prefix('v1/parent')->group(function () {
    // 0. Info Sekolah & Periode Aktif
    Route::get('/school-info', [ParentAccessController::class, 'getSchoolInfo']);

    // 1. Publik: Autocomplete nama siswa
    Route::get('/students/search', [ParentAccessController::class, 'searchStudents'])
        ->middleware('throttle:60,1');

    // 2. Publik: Verifikasi kecocokan nama siswa & no HP orang tua (Anti brute-force: maks 10 per 5 menit)
    Route::post('/verify-access', [ParentAccessController::class, 'verifyAccess'])
        ->middleware('throttle:10,5');

    // 3. Terproteksi: Menggunakan Bearer Token hasil verifikasi
    Route::middleware('parent.auth')->group(function () {
        Route::get('/overview', [ParentAccessController::class, 'getOverview']);
        Route::get('/attendances', [ParentAccessController::class, 'getAttendances']);
        Route::get('/violations', [ParentAccessController::class, 'getViolations']);
        Route::get('/rewards', [ParentAccessController::class, 'getRewards']);
        Route::get('/grades', [ParentAccessController::class, 'getGrades']);
        Route::get('/leaderboard', [ParentAccessController::class, 'getLeaderboard']);
        Route::get('/schedules', [ParentAccessController::class, 'getSchedules']);
        Route::post('/switch-child', [ParentAccessController::class, 'switchChild']);
    });
});
