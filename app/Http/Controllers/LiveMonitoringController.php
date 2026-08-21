<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LiveMonitoringController extends Controller
{
    public function index()
    {
        return view('live-monitoring.index');
    }

    public function data()
    {
        $today = today();

        // 1. Total Siswa
        $totalStudents = Student::count();

        // 2. Statistik Kehadiran Hari Ini
        $attendancesToday = Attendance::whereDate('date', $today)->get();
        
        $totalPresent = $attendancesToday->whereIn('status', ['hadir', 'terlambat'])->unique('student_id')->count();
        $totalLate = $attendancesToday->where('status', 'terlambat')->unique('student_id')->count();
        $totalAbsent = max(0, $totalStudents - $attendancesToday->unique('student_id')->count());

        // 3. Log 20 Absensi Terakhir Hari Ini
        $latestLogs = Attendance::with(['student.classRoom'])
            ->whereDate('date', $today)
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get()
            ->map(function ($a) {
                // Determine badge and color based on status
                $badge = match ($a->status) {
                    'hadir' => 'Tepat Waktu',
                    'terlambat' => 'Terlambat',
                    'izin' => 'Izin',
                    'sakit' => 'Sakit',
                    'alpa' => 'Alpa',
                    default => ucfirst($a->status),
                };

                $color = match ($a->status) {
                    'hadir' => 'emerald',
                    'terlambat' => 'orange',
                    'izin' => 'blue',
                    'sakit' => 'yellow',
                    'alpa' => 'red',
                    default => 'gray',
                };

                // Check method
                $method = match($a->source) {
                    'rfid' => 'RFID Card',
                    'qr' => 'QR Code',
                    'maps' => 'Location/Maps',
                    'manual' => 'Input Manual',
                    default => strtoupper($a->source ?? 'Sistem'),
                };

                $time = $a->check_in_time ? Carbon::parse($a->check_in_time)->format('H:i:s') : Carbon::parse($a->created_at)->format('H:i:s');
                
                if ($a->check_out_time && Carbon::parse($a->updated_at)->diffInMinutes(Carbon::parse($a->check_out_time)) < 5) {
                    $time = Carbon::parse($a->check_out_time)->format('H:i:s');
                    $badge = 'Pulang';
                    $color = 'blue';
                }

                return [
                    'id' => $a->id,
                    'name' => $a->student->full_name ?? 'Unknown',
                    'class_name' => $a->student->classRoom->name ?? '-',
                    'time' => $time,
                    'method' => $method,
                    'badge' => $badge,
                    'color' => $color,
                    'photo' => $a->student->photo_path ? asset('storage/' . $a->student->photo_path) : null,
                ];
            });

        return response()->json([
            'stats' => [
                'total' => $totalStudents,
                'present' => $totalPresent,
                'late' => $totalLate,
                'absent' => $totalAbsent,
            ],
            'logs' => $latestLogs
        ]);
    }
}
