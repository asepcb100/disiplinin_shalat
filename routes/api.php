<?php

use App\Http\Controllers\Api\ParentAccessController;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/debug/attendances', function () {
    return Attendance::orderBy('created_at', 'desc')->take(10)->get();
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
