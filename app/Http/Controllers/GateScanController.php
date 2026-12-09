<?php

namespace App\Http\Controllers;

use App\Jobs\SendAttendanceWhatsAppNotification;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\AttendanceRule;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\User;
use App\Services\DayStatusService;
use App\Services\LateViolationService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GateScanController extends Controller
{
    public function index(DayStatusService $dayStatus)
    {
        $status = $dayStatus->status();

        if ($status['closed']) {
            return view('closed-scan', compact('status'));
        }

        $schoolProfile = SchoolProfile::first();

        $todayName = Carbon::now()->locale('id')->translatedFormat('l');
        $rules = AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();

        return view('gate-scan.index', compact('schoolProfile', 'rules'));
    }

    public function qrIndex(DayStatusService $dayStatus)
    {
        $status = $dayStatus->status();

        if ($status['closed']) {
            return view('closed-scan', compact('status'));
        }

        $schoolProfile = SchoolProfile::first();

        $todayName = Carbon::now()->locale('id')->translatedFormat('l');
        $rules = AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();

        return view('qr-scan.index', compact('schoolProfile', 'rules'));
    }

    /**
     * Endpoint publik: 20 log absensi RFID hari ini (server-side).
     */
    public function logs()
    {
        $logs = Attendance::with(['student', 'classRoom'])
            ->where('source', 'rfid')
            ->whereDate('date', today())
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get()
            ->map(fn ($a) => [
                'name' => $a->student->full_name ?? '-',
                'nis' => $a->student->nis ?? '-',
                'class_name' => $a->classRoom->name ?? '-',
                'status' => match ($a->status) {
                    'hadir' => 'present',
                    'terlambat' => 'late',
                    default => $a->status,
                },
                'check_in_time' => $a->check_in_time
                    ? Carbon::parse($a->check_in_time)->format('H:i')
                    : null,
                'check_out_time' => $a->check_out_time
                    ? Carbon::parse($a->check_out_time)->format('H:i')
                    : null,
                'badge' => match ($a->status) {
                    'hadir' => 'Masuk',
                    'terlambat' => 'Terlambat',
                    default => ucfirst($a->status),
                },
            ]);

        return response()->json([
            'logs' => $logs,
            'total' => Attendance::where('source', 'rfid')->whereDate('date', today())->count(),
            'late' => Attendance::where('source', 'rfid')->whereDate('date', today())->where('status', 'terlambat')->count(),
            'checkout' => Attendance::where('source', 'rfid')->whereDate('date', today())->whereNotNull('check_out_time')->count(),
        ]);
    }

    /**
     * Endpoint publik: 20 log absensi QR Code hari ini (server-side).
     */
    public function qrLogs()
    {
        $logs = Attendance::with(['student', 'classRoom'])
            ->where('source', 'qr')
            ->whereDate('date', today())
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get()
            ->map(fn ($a) => [
                'name' => $a->student->full_name ?? '-',
                'nis' => $a->student->nis ?? '-',
                'class_name' => $a->classRoom->name ?? '-',
                'status' => match ($a->status) {
                    'hadir' => 'present',
                    'terlambat' => 'late',
                    default => $a->status,
                },
                'check_in_time' => $a->check_in_time
                    ? Carbon::parse($a->check_in_time)->format('H:i')
                    : null,
                'check_out_time' => $a->check_out_time
                    ? Carbon::parse($a->check_out_time)->format('H:i')
                    : null,
                'badge' => match ($a->status) {
                    'hadir' => 'Masuk',
                    'terlambat' => 'Terlambat',
                    default => ucfirst($a->status),
                },
            ]);

        return response()->json([
            'logs' => $logs,
            'total' => Attendance::where('source', 'qr')->whereDate('date', today())->count(),
            'late' => Attendance::where('source', 'qr')->whereDate('date', today())->where('status', 'terlambat')->count(),
            'checkout' => Attendance::where('source', 'qr')->whereDate('date', today())->whereNotNull('check_out_time')->count(),
        ]);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'uid' => 'required|string',
        ]);

        $source = $request->source ?? 'rfid';

        $uid = trim($request->uid);
        $now = now();
        $today = $now->format('Y-m-d');
        $time = $now->format('H:i:s');
        $todayName = $now->locale('id')->translatedFormat('l');

        // 1. Cari kartu aktif atau siswa berdasarkan RFID UID / NIS / NISN / No. Kartu
        $card = StudentCard::with(['student.classRoom'])->where('rfid_uid', $uid)->orWhere('card_number', $uid)->first();

        if (! $card) {
            $studentObj = Student::with(['classRoom', 'cards'])->where('nis', $uid)->orWhere('nisn', $uid)->first();
            if ($studentObj) {
                $card = $studentObj->cards()->where('status', 'aktif')->first() ?? $studentObj->cards()->first();
                if (! $card) {
                    $activePeriod = AcademicPeriod::current() ?? AcademicPeriod::latest()->first();
                    $card = StudentCard::create([
                        'student_id' => $studentObj->id,
                        'rfid_uid' => 'RFID-'.$studentObj->nis,
                        'card_number' => date('Y').'-'.str_pad($studentObj->id, 4, '0', STR_PAD_LEFT),
                        'status' => 'aktif',
                        'issued_date' => now(),
                        'valid_until' => now()->addYears(3),
                        'academic_period_id' => $activePeriod?->id,
                    ]);
                }
                $card->load(['student.classRoom']);
            }
        }

        if (! $card) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu / NIS tidak dikenali di sistem. Pastikan NIS yang dimasukkan benar.',
                'status' => 'error',
            ], 404);
        }

        if (! $card->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Kartu ditolak. Status kartu: '.ucfirst($card->status).'. Silakan hubungi bagian administrasi.',
                'student_name' => $card->student->full_name,
                'nis' => $card->student->nis,
                'class_name' => $card->student->classRoom?->name ?? '-',
                'photo' => $card->student->photo_path ? asset('storage/'.$card->student->photo_path) : null,
                'status' => 'error',
            ], 403);
        }

        $student = $card->student;

        // 2. Tentukan ini Check In atau Check Out
        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->first();

        // 3. Konfigurasi jam dari AttendanceRule berdasarkan shift kelas
        $shift = $student->classRoom->shift ?? 'full';
        $shiftLabel = match ($shift) {
            'pagi' => 'Shift Pagi',
            'sore' => 'Shift Sore',
            default => 'Full Day',
        };
        $rule = AttendanceRule::getTodayRule($shift);

        // Defaults jika aturan hari ini belum di-set di database
        $ruleNotFound = ! $rule;
        $checkinStart = $rule ? $rule->checkin_start_time : '05:30:00';
        $lateThreshold = $rule ? $rule->late_threshold_time : '07:15:00';
        $lateTolerance = $rule ? $rule->late_tolerance_minutes : 0;

        $checkoutStart = $rule ? $rule->checkout_start_time : '14:00:00';
        $checkoutEnd = $rule ? $rule->checkout_end_time : '18:00:00';

        $shiftInfo = 'Kelas '.($student->classRoom?->name ?? '-').' ('.$shiftLabel.')';

        if (! $attendance) {
            // Belum absen sama sekali -> CHECK IN

            // Cek apakah ada jadwal aktif untuk shift ini hari ini
            if ($ruleNotFound) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada jadwal absensi untuk '.$shiftInfo.' hari '.$todayName.'. Silakan hubungi bagian administrasi.',
                    'student_name' => $student->full_name,
                    'nis' => $student->nis,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'status' => 'warning',
                ], 400);
            }

            // Cek apakah belum waktunya check in
            if ($time < $checkinStart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, '.$shiftInfo.' belum bisa absen masuk. Waktu masuk dimulai jam '.Carbon::parse($checkinStart)->format('H:i').'.',
                    'student_name' => $student->full_name,
                    'nis' => $student->nis,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'status' => 'warning',
                ], 400);
            }

            // Cek apakah sudah masuk waktu check out (terlalu siang untuk check in)
            if ($time >= $checkoutStart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, '.$shiftInfo.' sudah melewati waktu check in. Check in berakhir jam '.Carbon::parse($checkoutStart)->format('H:i').'.',
                    'student_name' => $student->full_name,
                    'nis' => $student->nis,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'status' => 'error',
                ], 400);
            }

            // Hitung status keterlambatan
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
                    $diffInMinutes = $lateTime->diffInMinutes($currentTime, false);
                    if ($diffInMinutes > $lateTolerance) {
                        $statusDb = 'terlambat';
                        $statusJson = 'late';
                    }
                }
            }

            $activePeriod = AcademicPeriod::current();
            $adminUser = User::first(); // Fallback untuk recorded_by karena route ini public

            $attendance = Attendance::create([
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'academic_period_id' => $activePeriod?->id,
                'date' => $today,
                'status' => $statusDb,
                'notes' => $source === 'qr' ? 'Scan QR Code' : 'Scan Gerbang RFID',
                'check_in_time' => $time,
                'source' => $source,
                'recorded_by' => $adminUser?->id,
            ]);

            // Dispatch WhatsApp Notification (Check In)
            SendAttendanceWhatsAppNotification::dispatch($attendance, 'in');

            // Auto-create violation jika terlambat
            if ($statusDb === 'terlambat') {
                $minutesLate = (int) Carbon::parse($lateThreshold)->diffInMinutes(Carbon::parse($time));
                app(LateViolationService::class)->handleLateAttendance($student, $minutesLate, $source);
            }

            return response()->json([
                'success' => true,
                'message' => $statusJson === 'late'
                    ? 'Check In tercatat — terlambat '.(int) Carbon::parse($lateThreshold)->diffInMinutes(Carbon::parse($time)).' menit.'
                    : 'Berhasil Check In tepat waktu!',
                'student_name' => $student->full_name,
                'nis' => $student->nis,
                'class_name' => $student->classRoom?->name ?? '-',
                'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                'type' => 'in',
                'status' => $statusJson,
                'time' => Carbon::parse($time)->format('H:i'),
            ]);
        } else {
            // Sudah ada absen hari ini

            // Siswa yang sudah dicatat manual oleh petugas (tanpa waktu scan, misal status S/I/A)
            // tidak boleh melakukan presensi lain hari ini.
            if (! $attendance->check_in_time) {
                $manualStatusLabel = match ($attendance->status) {
                    'sakit' => 'Sakit',
                    'izin' => 'Izin',
                    'alpa' => 'Alpa',
                    'terlambat' => 'Terlambat',
                    default => 'Hadir',
                };

                return response()->json([
                    'success' => false,
                    'message' => 'Siswa sudah dicatat manual oleh petugas hari ini (status: '.$manualStatusLabel.'). Tidak dapat melakukan scan ulang.',
                    'student_name' => $student->full_name,
                    'nis' => $student->nis,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'status' => 'warning',
                ], 400);
            }

            if ($attendance->check_out_time) {
                // Sudah check out
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan check out hari ini pada jam '.Carbon::parse($attendance->check_out_time)->format('H:i').'. Tidak bisa check out lagi.',
                    'student_name' => $student->full_name,
                    'nis' => $student->nis,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'status' => 'warning',
                ], 400);
            }

            if ($time < $checkoutStart) {
                // Belum masuk waktu pulang
                return response()->json([
                    'success' => false,
                    'message' => 'Siswa sudah absen masuk pada jam '.Carbon::parse($attendance->check_in_time)->format('H:i').'. Maaf, '.$shiftInfo.' belum bisa check out (waktu pulang dibuka mulai jam '.Carbon::parse($checkoutStart)->format('H:i').').',
                    'student_name' => $student->full_name,
                    'nis' => $student->nis,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'status' => 'warning',
                ], 400);
            }

            if ($time > $checkoutEnd) {
                // Lewat batas waktu pulang
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, waktu check out '.$shiftInfo.' sudah berakhir jam '.Carbon::parse($checkoutEnd)->format('H:i').'.',
                    'student_name' => $student->full_name,
                    'nis' => $student->nis,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'status' => 'error',
                ], 400);
            }

            // CHECK OUT
            $attendance->update([
                'check_out_time' => $time,
            ]);

            // Dispatch WhatsApp Notification (Check Out)
            SendAttendanceWhatsAppNotification::dispatch($attendance, 'out');

            return response()->json([
                'success' => true,
                'message' => 'Berhasil Check Out. Sampai jumpa!',
                'student_name' => $student->full_name,
                'nis' => $student->nis,
                'class_name' => $student->classRoom?->name ?? '-',
                'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                'type' => 'out',
                'status' => 'success',
                'time' => Carbon::parse($time)->format('H:i'),
            ]);
        }
    }

    public function gpsIndex()
    {
        $schoolProfile = SchoolProfile::first();
        $todayName = Carbon::now()->locale('id')->translatedFormat('l');
        $rules = AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();

        return view('public.gps-scan', compact('schoolProfile', 'rules'));
    }

    public function validateGps(Request $request)
    {
        return response()->json(['success' => true]);
    }

    public function processGps(Request $request)
    {
        $request->validate([
            'uid' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $uid = trim((string) $request->uid);
        $userLat = (float) $request->latitude;
        $userLng = (float) $request->longitude;

        $now = now();
        $today = $now->format('Y-m-d');
        $time = $now->format('H:i:s');

        $student = Student::query()
            ->select(['id', 'class_id', 'nis', 'nisn', 'full_name', 'photo_path'])
            ->with(['classRoom:id,name,shift'])
            ->where('nis', $uid)
            ->orWhere('nisn', $uid)
            ->first();

        if (! $student) {
            return response()->json([
                'success' => false,
                'message' => 'NIS tidak ditemukan di sistem.',
                'status' => 'error',
            ], 404);
        }

        $locations = AttendanceLocation::query()
            ->select(['id', 'name', 'latitude', 'longitude', 'radius_meters'])
            ->where('is_active', true)
            ->get();
        $validLocation = null;
        $closestDistance = INF;

        foreach ($locations as $loc) {
            $dist = $this->calculateDistance($userLat, $userLng, (float) $loc->latitude, (float) $loc->longitude);
            if ($dist < $closestDistance) {
                $closestDistance = $dist;
            }
            if ($dist <= $loc->radius_meters) {
                $validLocation = $loc;
                break;
            }
        }

        if (! $validLocation) {
            return response()->json([
                'success' => false,
                'message' => 'Anda berada di luar area presensi yang diizinkan (Jarak: '.round($closestDistance).'m).',
                'student_name' => $student->full_name,
                'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                'status' => 'error',
            ], 403);
        }

        $shift = $student->classRoom->shift ?? 'full';
        $rule = AttendanceRule::getTodayRule($shift);

        $checkinStart = $rule ? $rule->checkin_start_time : '05:30:00';
        $lateThreshold = $rule ? $rule->late_threshold_time : '07:15:00';
        $lateTolerance = $rule ? $rule->late_tolerance_minutes : 0;
        $checkoutStart = $rule ? $rule->checkout_start_time : '14:00:00';
        $checkoutEnd = $rule ? $rule->checkout_end_time : '18:00:00';

        $attendance = Attendance::query()
            ->where('student_id', $student->id)
            ->whereDate('date', $today)
            ->first();

        if (! $attendance) {
            if ($time < $checkinStart) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum waktunya absen masuk.',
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
            } elseif ($time > $lateThreshold) {
                $lateTime = Carbon::parse($lateThreshold);
                $currentTime = Carbon::parse($time);
                if ($lateTime->diffInMinutes($currentTime, false) > $lateTolerance) {
                    $statusDb = 'terlambat';
                    $statusJson = 'late';
                }
            }

            $activePeriod = AcademicPeriod::current();
            $attendance = Attendance::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'date' => $today,
                    'time_slot_id' => null,
                ],
                [
                    'class_id' => $student->class_id,
                    'academic_period_id' => $activePeriod?->id,
                    'status' => $statusDb,
                    'notes' => 'Presensi GPS di '.$validLocation->name,
                    'check_in_time' => $time,
                    'source' => 'gps',
                    'check_in_latitude' => $userLat,
                    'check_in_longitude' => $userLng,
                    'location_id' => $validLocation->id,
                    'recorded_by' => User::query()->value('id'),
                ]
            );

            if (! $attendance->wasRecentlyCreated) {
                if (! $attendance->check_in_time) {
                    $manualStatusLabel = match ($attendance->status) {
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'alpa' => 'Alpa',
                        'terlambat' => 'Terlambat',
                        default => 'Hadir',
                    };

                    return response()->json([
                        'success' => false,
                        'message' => 'Siswa sudah dicatat manual oleh petugas hari ini (status: '.$manualStatusLabel.').',
                        'student_name' => $student->full_name,
                        'status' => 'warning',
                    ], 400);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Check In sudah tercatat sebelumnya.',
                    'student_name' => $student->full_name,
                    'class_name' => $student->classRoom?->name ?? '-',
                    'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                    'type' => 'in',
                    'status' => $attendance->status === 'terlambat' ? 'late' : 'present',
                    'time' => Carbon::parse($attendance->check_in_time)->format('H:i'),
                ]);
            }

            SendAttendanceWhatsAppNotification::dispatch($attendance, 'in');

            if ($statusDb === 'terlambat') {
                $minutesLate = (int) Carbon::parse($lateThreshold)->diffInMinutes(Carbon::parse($time));
                app(LateViolationService::class)->handleLateAttendance($student, $minutesLate, 'GPS');
            }

            return response()->json([
                'success' => true,
                'message' => 'Berhasil Check In GPS di '.$validLocation->name,
                'student_name' => $student->full_name,
                'class_name' => $student->classRoom?->name ?? '-',
                'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                'type' => 'in',
                'status' => $statusJson,
                'time' => Carbon::parse($time)->format('H:i'),
            ]);
        }

        if (! $attendance->check_in_time) {
            $manualStatusLabel = match ($attendance->status) {
                'sakit' => 'Sakit',
                'izin' => 'Izin',
                'alpa' => 'Alpa',
                'terlambat' => 'Terlambat',
                default => 'Hadir',
            };

            return response()->json([
                'success' => false,
                'message' => 'Siswa sudah dicatat manual oleh petugas hari ini (status: '.$manualStatusLabel.').',
                'student_name' => $student->full_name,
                'status' => 'warning',
            ], 400);
        }

        if ($attendance->check_out_time) {
            return response()->json([
                'success' => true,
                'message' => 'Check Out sudah tercatat sebelumnya.',
                'student_name' => $student->full_name,
                'class_name' => $student->classRoom?->name ?? '-',
                'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
                'type' => 'out',
                'status' => 'success',
                'time' => Carbon::parse($attendance->check_out_time)->format('H:i'),
            ]);
        }
        if ($time < $checkoutStart) {
            return response()->json([
                'success' => false,
                'message' => 'Belum waktunya pulang.',
                'student_name' => $student->full_name,
                'status' => 'warning',
            ], 400);
        }
        if ($time > $checkoutEnd) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu absen pulang sudah berakhir.',
                'student_name' => $student->full_name,
                'status' => 'error',
            ], 400);
        }

        $updated = Attendance::query()
            ->whereKey($attendance->id)
            ->whereNull('check_out_time')
            ->update([
                'check_out_time' => $time,
                'check_out_latitude' => $userLat,
                'check_out_longitude' => $userLng,
            ]);

        $attendance->refresh();

        if ($updated === 1) {
            SendAttendanceWhatsAppNotification::dispatch($attendance, 'out');
        }

        return response()->json([
            'success' => true,
            'message' => $updated === 1 ? 'Berhasil Check Out GPS.' : 'Check Out sudah tercatat sebelumnya.',
            'student_name' => $student->full_name,
            'class_name' => $student->classRoom?->name ?? '-',
            'photo' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
            'type' => 'out',
            'status' => 'success',
            'time' => Carbon::parse($attendance->check_out_time)->format('H:i'),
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
