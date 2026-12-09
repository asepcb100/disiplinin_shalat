<?php

namespace App\Http\Controllers;

use App\Jobs\SendAttendanceWhatsAppNotification;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\AttendanceRule;
use App\Services\LateViolationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StudentGpsController extends Controller
{
    /**
     * Max acceptable GPS accuracy in meters. Above this, signal is too weak to
     * reliably verify the position (common indoors on mobile devices).
     */
    private const MAX_ACCURACY = 300;

    public function show()
    {
        $user = Auth::user();
        $student = $user->student;

        if (! $student) {
            return redirect()->route('dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }

        $locations = AttendanceLocation::where('is_active', true)->get([
            'id', 'name', 'latitude', 'longitude', 'radius_meters',
        ]);

        $todayRecord = Attendance::where('student_id', $student->id)
            ->whereDate('date', today())
            ->first();

        $shift = $student->classRoom?->shift ?? 'full';
        $rule = AttendanceRule::getTodayRule($shift);

        return view('student.gps-scan', compact('student', 'locations', 'todayRecord', 'rule', 'shift'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'required|numeric',
            'location_id' => 'required|exists:attendance_locations,id',
            'type' => 'required|in:in,out',
            'mocked' => 'nullable|boolean',
            'client_signals' => 'nullable|array',
            'client_signals.*' => 'string|max:64',
        ]);

        $user = Auth::user();
        $student = $user->student;

        if (! $student) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.',
                'status' => 'error',
            ], 404);
        }

        $userLat = (float) $request->latitude;
        $userLng = (float) $request->longitude;
        $accuracy = (float) $request->accuracy;
        $clientSignals = collect($request->input('client_signals', []))->filter(fn ($v) => is_string($v))->values()->all();
        $mocked = $request->boolean('mocked') || in_array('mocked_flag', $clientSignals, true) || in_array('mock_provider_bridge', $clientSignals, true);

        if ($mocked) {
            Log::warning('Presensi GPS siswa ditolak: mock/fake GPS terdeteksi', [
                'student_id' => $student->id,
                'signals' => $clientSignals,
                'ip' => $request->ip(),
                'ua' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Presensi ditolak: terdeteksi menggunakan Fake/Mock GPS. Matikan aplikasi lokasi palsu lalu coba lagi.',
                'status' => 'error',
            ], 422);
        }

        if (in_array('usb_debug_bridge', $clientSignals, true)) {
            Log::warning('Presensi GPS siswa ditolak: USB debugging terdeteksi', [
                'student_id' => $student->id,
                'signals' => $clientSignals,
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Presensi ditolak: USB Debugging terdeteksi aktif. Matikan USB Debugging di Opsi Pengembang lalu coba lagi.',
                'status' => 'error',
            ], 422);
        }

        // Reject if GPS accuracy is too weak to reliably verify the position.
        if ($accuracy > self::MAX_ACCURACY) {
            Log::warning('Presensi GPS siswa ditolak: akurasi terlalu lemah', [
                'student_id' => $student->id,
                'accuracy' => $accuracy,
                'type' => $request->type,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Sinyal GPS terlalu lemah (akurasi: '.round($accuracy).'m). Pindah ke area terbuka lalu coba lagi.',
            ], 422);
        }

        // Validate still in radius of the reported active location.
        $location = AttendanceLocation::where('is_active', true)->findOrFail($request->location_id);
        $distance = $this->calculateDistance(
            $userLat, $userLng,
            (float) $location->latitude,
            (float) $location->longitude
        );

        if ($distance > $location->radius_meters) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berada dalam radius absen. Jarak: '.round($distance).'m (max: '.$location->radius_meters.'m).',
                'status' => 'error',
            ], 422);
        }

        $now = now();
        $today = $now->format('Y-m-d');
        $time = $now->format('H:i:s');

        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->first();

        $shift = $student->classRoom->shift ?? 'full';
        $rule = AttendanceRule::getTodayRule($shift);

        if ($request->type === 'in') {
            if ($attendance) {
                if ($attendance->check_in_time) {
                    $message = 'Anda sudah melakukan absen masuk hari ini.';
                } else {
                    $manualStatusLabel = match ($attendance->status) {
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'alpa' => 'Alpa',
                        'terlambat' => 'Terlambat',
                        default => 'Hadir',
                    };

                    $message = 'Anda sudah dicatat manual oleh petugas hari ini (status: '.$manualStatusLabel.'). Tidak perlu melakukan presensi GPS lagi.';
                }

                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'student_name' => $student->full_name,
                    'status' => 'warning',
                ], 400);
            }

            $checkinStart = $rule ? $rule->checkin_start_time : '05:30:00';
            $lateThreshold = $rule ? $rule->late_threshold_time : '07:15:00';
            $lateTolerance = $rule ? $rule->late_tolerance_minutes : 0;
            $checkoutStart = $rule ? $rule->checkout_start_time : '14:00:00';

            if ($time < $checkinStart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum waktunya absen masuk. Absen masuk dimulai jam '.Carbon::parse($checkinStart)->format('H:i'),
                    'student_name' => $student->full_name,
                    'status' => 'warning',
                ], 400);
            }

            if ($time >= $checkoutStart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bukan waktu untuk masuk / check in.',
                    'student_name' => $student->full_name,
                    'status' => 'error',
                ], 400);
            }

            $statusDb = 'hadir';
            $statusJson = 'present';
            if ($rule) {
                $statusDb = $rule->checkinStatus($time);
                if ($statusDb === 'terlambat') {
                    $statusJson = 'late';
                }
            } else {
                if ($time > $lateThreshold) {
                    $lateTime = Carbon::parse($lateThreshold);
                    $currentTime = Carbon::parse($time);
                    if ($lateTime->diffInMinutes($currentTime, false) > $lateTolerance) {
                        $statusDb = 'terlambat';
                        $statusJson = 'late';
                    }
                }
            }

            $activePeriod = AcademicPeriod::current()
                ?? AcademicPeriod::orderByDesc('start_date')->first();

            $attendance = Attendance::create([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'academic_period_id' => $activePeriod?->id,
                'date' => $today,
                'status' => $statusDb,
                'notes' => 'Presensi GPS Mandiri di '.$location->name,
                'check_in_time' => $time,
                'source' => 'gps',
                'recorded_by' => $user->id,
                'location_id' => $location->id,
                'check_in_latitude' => $userLat,
                'check_in_longitude' => $userLng,
            ]);

            SendAttendanceWhatsAppNotification::dispatch($attendance, 'in');

            // Auto-create violation jika terlambat
            if ($statusDb === 'terlambat') {
                $minutesLate = (int) Carbon::parse($lateThreshold)->diffInMinutes(Carbon::parse($time));
                app(LateViolationService::class)->handleLateAttendance($student, $minutesLate, 'GPS Mandiri');
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil Absen Masuk GPS.',
                'student_name' => $student->full_name,
                'class_name' => $student->classRoom?->name ?? '-',
                'type' => 'in',
                'status' => $statusJson,
                'time' => Carbon::parse($time)->format('H:i'),
            ]);
        }

        // Check Out
        if (! $attendance || ! $attendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum absen masuk, tidak bisa absen pulang.',
                'student_name' => $student->full_name,
                'status' => 'error',
            ], 400);
        }

        if ($attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah check out hari ini.',
                'student_name' => $student->full_name,
                'status' => 'warning',
            ], 400);
        }

        $checkoutStart = $rule ? $rule->checkout_start_time : '14:00:00';
        $checkoutEnd = $rule ? $rule->checkout_end_time : '18:00:00';

        if ($time < $checkoutStart) {
            return response()->json([
                'success' => false,
                'message' => 'Belum waktunya pulang. Waktu pulang dimulai jam '.Carbon::parse($checkoutStart)->format('H:i'),
                'student_name' => $student->full_name,
                'status' => 'warning',
            ], 400);
        }
        if ($time > $checkoutEnd) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu absen pulang sudah berakhir pada jam '.Carbon::parse($checkoutEnd)->format('H:i'),
                'student_name' => $student->full_name,
                'status' => 'error',
            ], 400);
        }

        $attendance->update([
            'check_out_time' => $time,
            'check_out_latitude' => $userLat,
            'check_out_longitude' => $userLng,
        ]);

        SendAttendanceWhatsAppNotification::dispatch($attendance, 'out');

        return response()->json([
            'success' => true,
            'message' => 'Berhasil Absen Pulang GPS.',
            'student_name' => $student->full_name,
            'class_name' => $student->classRoom?->name ?? '-',
            'type' => 'out',
            'status' => 'success',
            'time' => Carbon::parse($time)->format('H:i'),
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
