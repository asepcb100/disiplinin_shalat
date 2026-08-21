<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/debug/attendances', function() {
    return \App\Models\Attendance::orderBy('created_at', 'desc')->take(10)->get();
});
