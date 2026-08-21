<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLocation;
use App\Models\TeacherAttendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TeacherAttendanceController extends Controller
{
    /**
     * Max acceptable GPS accuracy in meters. Above this, signal is too weak to
     * reliably verify the position (common indoors on mobile devices).
     */
    private const MAX_ACCURACY = 300;

    /**
     * Show the GPS attendance page for teacher.
     */
    public function gpsPage()
    {
        $locations = AttendanceLocation::where('is_active', true)->get([
            'id', 'name', 'latitude', 'longitude', 'radius_meters',
        ]);

        $user = Auth::user();
        $todayRecord = TeacherAttendance::where('teacher_user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        return view('teacher.presensi-gps', compact('locations', 'user', 'todayRecord'));
    }

    /**
     * Validate GPS position and return JSON.
     * Used by AJAX to check if within radius before allowing submit.
     */
    public function validateGps(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric',
        ]);

        $lat = (float) $request->latitude;
        $lon = (float) $request->longitude;
        $accuracy = (float) ($request->accuracy ?? 999);

        // Reject if GPS accuracy is too poor (more than MAX_ACCURACY meters)
        if ($accuracy > self::MAX_ACCURACY) {
            return response()->json([
                'valid' => false,
                'message' => 'Sinyal GPS terlalu lemah (akurasi: ' . round($accuracy) . 'm). Pindah ke area terbuka.',
                'accuracy' => $accuracy,
            ]);
        }

        $locations = AttendanceLocation::where('is_active', true)->get();
        $nearestLocation = null;
        $nearestDistance = PHP_INT_MAX;

        foreach ($locations as $location) {
            $distance = $this->haversineDistance(
                $lat, $lon,
                (float) $location->latitude,
                (float) $location->longitude
            );

            if ($distance < $nearestDistance) {
                $nearestDistance = $distance;
                $nearestLocation = $location;
            }
        }

        if (!$nearestLocation) {
            return response()->json([
                'valid' => false,
                'message' => 'Tidak ada titik absen yang aktif.',
                'distance' => null,
            ]);
        }

        $inRadius = $nearestDistance <= $nearestLocation->radius_meters;

        return response()->json([
            'valid' => $inRadius,
            'location_id' => $nearestLocation->id,
            'location_name' => $nearestLocation->name,
            'distance' => round($nearestDistance),
            'radius' => $nearestLocation->radius_meters,
            'message' => $inRadius
                ? 'Anda berada dalam area ' . $nearestLocation->name . ' (' . round($nearestDistance) . 'm dari titik)'
                : 'Anda berada ' . round($nearestDistance) . 'm dari ' . $nearestLocation->name . '. Jarak melebihi radius ' . $nearestLocation->radius_meters . 'm.',
        ]);
    }

    /**
     * Process check-in or check-out.
     */
    public function processGps(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'required|numeric',
            'location_id' => 'required|exists:attendance_locations,id',
            'type' => 'required|in:in,out',
        ]);

        $user = Auth::user();
        $lat = (float) $request->latitude;
        $lon = (float) $request->longitude;
        $accuracy = (float) $request->accuracy;

        // Reject if GPS accuracy is too weak to reliably verify the position.
        if ($accuracy > self::MAX_ACCURACY) {
            Log::warning('Presensi GPS ditolak: akurasi terlalu lemah', [
                'user_id' => $user->id,
                'accuracy' => $accuracy,
                'type' => $request->type,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Sinyal GPS terlalu lemah (akurasi: ' . round($accuracy) . 'm). Pindah ke area terbuka lalu coba lagi.',
            ], 422);
        }

        // Validate still in radius
        $location = AttendanceLocation::findOrFail($request->location_id);
        $distance = $this->haversineDistance(
            $lat, $lon,
            (float) $location->latitude,
            (float) $location->longitude
        );

        if ($distance > $location->radius_meters) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak berada dalam radius absen. Jarak: ' . round($distance) . 'm (max: ' . $location->radius_meters . 'm).',
            ], 422);
        }

        $today = TeacherAttendance::where('teacher_user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        $now = Carbon::now();

        if ($request->type === 'in') {
            if ($today && $today->check_in_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absen masuk hari ini pada ' . Carbon::parse($today->check_in_time)->format('H:i'),
                ], 422);
            }

            $record = TeacherAttendance::updateOrCreate(
                ['teacher_user_id' => $user->id, 'date' => today()->toDateString()],
                [
                    'check_in_time' => $now,
                    'check_in_latitude' => $lat,
                    'check_in_longitude' => $lon,
                    'location_id' => $location->id,
                    'source' => 'gps',
                    'status' => 'hadir',
                ]
            );

            return response()->json([
                'success' => true,
                'type' => 'in',
                'message' => 'Absen masuk berhasil!',
                'time' => $now->format('H:i'),
                'location' => $location->name,
            ]);
        } else {
            if (!$today || !$today->check_in_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum melakukan absen masuk hari ini.',
                ], 422);
            }

            if ($today->check_out_time) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absen pulang hari ini pada ' . Carbon::parse($today->check_out_time)->format('H:i'),
                ], 422);
            }

            $today->update([
                'check_out_time' => $now,
                'check_out_latitude' => $lat,
                'check_out_longitude' => $lon,
            ]);

            return response()->json([
                'success' => true,
                'type' => 'out',
                'message' => 'Absen pulang berhasil!',
                'time' => $now->format('H:i'),
                'location' => $location->name,
            ]);
        }
    }

    /**
     * Show the teacher's own attendance history.
     */
    public function presensiHistory()
    {
        $user = Auth::user();

        $attendances = TeacherAttendance::with('location')
            ->where('teacher_user_id', $user->id)
            ->orderByDesc('date')
            ->paginate(15);

        $all = TeacherAttendance::where('teacher_user_id', $user->id)->get();

        $recordCount = $all->count();
        $monthCount = 0;
        $totalMinutes = 0;

        foreach ($all as $attendance) {
            if ($attendance->check_in_time && $attendance->check_out_time) {
                $totalMinutes += abs($attendance->check_out_time->diffInMinutes($attendance->check_in_time));
            }

            if ($attendance->date->isSameMonth(now())) {
                $monthCount++;
            }
        }

        return view('teacher.presensi-history', compact('attendances', 'recordCount', 'monthCount', 'totalMinutes'));
    }

    /**
     * Admin rekap of all teacher GPS attendance records (main page).
     */
    public function rekapIndex(Request $request)
    {
        $todayCount = TeacherAttendance::whereDate('date', today())->count();
        $notCheckedOut = TeacherAttendance::whereDate('date', today())->whereNull('check_out_time')->count();
        $monthCount = TeacherAttendance::whereYear('date', now()->year)->whereMonth('date', now()->month)->count();
        $activeTeachers = User::where('role', 'teacher')->where('is_active', true)->count();

        $query = TeacherAttendance::with(['user.teacher', 'location'])
            ->orderByDesc('date')
            ->orderByDesc('created_at');

        if ($search = $request->search) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        if ($status = $request->status) {
            match ($status) {
                'belum_pulang' => $query->whereNotNull('check_in_time')->whereNull('check_out_time'),
                'selesai'      => $query->whereNotNull('check_in_time')->whereNotNull('check_out_time'),
                default        => $query->whereNotNull('check_in_time'),
            };
        }

        if ($dateFrom = $request->date_from) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->date_to) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $records = $query->paginate(15)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return view('admin.teacher-attendances.partials.list', compact('records'));
        }

        return view('admin.teacher-attendances.index', compact('todayCount', 'notCheckedOut', 'monthCount', 'activeTeachers', 'records'));
    }

    /**
     * Server-side DataTables JSON endpoint.
     */
    public function data(Request $request)
    {
        $query = TeacherAttendance::with(['user.teacher', 'location'])
            ->orderByDesc('date')
            ->orderByDesc('created_at');

        // Global search from DataTables
        if ($search = $request->input('search.value')) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        // Custom filters
        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->date_from) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->date_to) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $total = (clone $query)->count();

        $records = $query
            ->skip($request->input('start', 0))
            ->take($request->input('length', 25))
            ->get();

        $data = $records->map(function ($record) {
            $statusLabel = match ($record->status) {
                'hadir'  => '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase bg-amber-50 text-amber-700">Hadir</span>',
                'selesai', null => $record->check_in_time && $record->check_out_time
                    ? '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase bg-green-50 text-green-700">Selesai</span>'
                    : '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase bg-amber-50 text-amber-700">Hadir</span>',
                default  => '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase bg-gray-50 text-gray-600">'
                    . ucfirst($record->status) . '</span>',
            };

            if ($record->check_in_time && $record->check_out_time) {
                $statusLabel = '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase bg-green-50 text-green-700">Selesai</span>';
            } elseif ($record->check_in_time) {
                $statusLabel = '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase bg-amber-50 text-amber-700">Belum Pulang</span>';
            }

            $radiusHtml = '-';
            if ($record->location) {
                $batas = $record->location->radius_meters;
                $radiusHtml = "<div class='text-[10px] whitespace-nowrap'><span class='text-gray-500 font-bold'>Batas: {$batas}m</span><br>";
                
                if ($record->check_in_latitude && $record->check_in_longitude) {
                    $distIn = round($this->haversineDistance(
                        (float) $record->check_in_latitude, (float) $record->check_in_longitude,
                        (float) $record->location->latitude, (float) $record->location->longitude
                    ));
                    $colorIn = $distIn <= $batas ? 'text-green-600' : 'text-red-500';
                    $radiusHtml .= "Masuk: <span class='{$colorIn} font-black'>{$distIn}m</span>";
                }
                
                if ($record->check_out_latitude && $record->check_out_longitude) {
                    $distOut = round($this->haversineDistance(
                        (float) $record->check_out_latitude, (float) $record->check_out_longitude,
                        (float) $record->location->latitude, (float) $record->location->longitude
                    ));
                    $colorOut = $distOut <= $batas ? 'text-green-600' : 'text-red-500';
                    $radiusHtml .= " | Pulang: <span class='{$colorOut} font-black'>{$distOut}m</span>";
                }
                
                $radiusHtml .= "</div>";
            }

            return [
                'id'          => $record->id,
                'name'        => e($record->user->name ?? '-'),
                'nip'         => e($record->user->teacher->employee_number ?? '-'),
                'date'        => $record->date ? $record->date->translatedFormat('d M Y') : '-',
                'check_in'    => $record->check_in_time ? $record->check_in_time->format('H:i') : '-',
                'check_out'   => $record->check_out_time ? $record->check_out_time->format('H:i') : '-',
                'location'    => e($record->location->name ?? '-'),
                'radius'      => $radiusHtml,
                'status'      => $statusLabel,
                'delete_url'  => route('admin.teacher-attendances.destroy', $record->id),
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $total,
            'recordsFiltered' => $total,
            'data'            => $data,
        ]);
    }

    /**
     * Delete a teacher attendance record.
     */
    public function destroy(TeacherAttendance $teacherAttendance)
    {
        $teacherAttendance->delete();

        return response()->json(['success' => true, 'message' => 'Data presensi berhasil dihapus.']);
    }

    /**
     * Show the form for managing attendance locations for teacher GPS.
     */
    public function locations()
    {
        $locations = AttendanceLocation::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.teacher-attendances.locations', compact('locations'));
    }

    /**
     * Calculate distance in meters between two GPS coordinates using Haversine formula.
     */
    private function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
