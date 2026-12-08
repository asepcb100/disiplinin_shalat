<?php

namespace App\Http\Controllers;

use App\Exports\LiveMonitoringMatrixExport;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\ClassRoom;
use App\Models\SchoolProfile;
use App\Models\Student;
use Maatwebsite\Excel\Facades\Excel;

class LiveMonitoringController extends Controller
{
    /**
     * Halaman utama live monitoring presensi siswa.
     */
    public function index()
    {
        $schoolProfile = SchoolProfile::first();
        $activePeriod = AcademicPeriod::current();

        return view('live-monitoring.index', [
            'schoolProfile' => $schoolProfile,
            'activePeriod' => $activePeriod,
            'activeAcademic' => $activePeriod?->academicYear,
            'initial' => $this->collectData(),
        ]);
    }

    /**
     * Endpoint JSON realtime (dipoll dari frontend).
     */
    public function data()
    {
        return response()->json($this->collectData());
    }

    /**
     * Export Excel matrix kehadiran live monitoring hari ini.
     */
    public function exportMatrix()
    {
        $data = $this->collectData();
        $date = $data['date'] ?? now()->toDateString();
        $filename = 'live-monitoring-matrix-'.$date.'.xlsx';

        return Excel::download(new LiveMonitoringMatrixExport($data), $filename);
    }

    /**
     * Halaman monitoring presensi via maps (GPS).
     */
    public function maps()
    {
        $schoolProfile = SchoolProfile::first();
        $locations = AttendanceLocation::where('is_active', true)->get();

        return view('live-monitoring.maps', [
            'schoolProfile' => $schoolProfile,
            'locations' => $locations,
            'initial' => $this->collectMapsData($locations),
        ]);
    }

    /**
     * Endpoint JSON untuk peta GPS.
     */
    public function mapsData()
    {
        $locations = AttendanceLocation::where('is_active', true)->get();

        return response()->json($this->collectMapsData($locations));
    }

    /**
     * Kumpulkan data realtime untuk halaman utama.
     */
    private function collectData(): array
    {
        $today = now()->toDateString();
        $activePeriod = AcademicPeriod::current();

        // Jumlah siswa seharusnya (terdaftar pada semester aktif)
        $totalStudents = Student::query()
            ->when($activePeriod, fn ($q) => $q->whereHas('classRoom', fn ($cq) => $cq->where('academic_period_id', $activePeriod->id)))
            ->count();

        $attendances = Attendance::with(['student', 'classRoom'])
            ->whereDate('date', $today)
            ->get();

        $hadir = 0;
        $terlambat = 0;
        $sudahPulang = 0;
        $bySource = ['rfid' => 0, 'gps' => 0, 'qr' => 0, 'manual' => 0];

        foreach ($attendances as $a) {
            $source = $a->source ?? 'manual';
            $bySource[$source] = ($bySource[$source] ?? 0) + 1;

            if (in_array($a->status, ['hadir', 'terlambat'], true)) {
                $hadir++;
            }

            if ($a->status === 'terlambat') {
                $terlambat++;
            }

            if ($a->check_out_time) {
                $sudahPulang++;
            }
        }

        // Matrix per kelas
        $classMatrix = $this->classMatrix($today, $activePeriod);

        // Log presensi realtime (semua sumber)
        $logs = $attendances
            ->sortByDesc('updated_at')
            ->take(40)
            ->values()
            ->map(fn (Attendance $a) => $this->logPayload($a));

        return [
            'date' => $today,
            'stats' => [
                'total' => $totalStudents,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'belum' => max(0, $totalStudents - $hadir),
                'sudah_pulang' => $sudahPulang,
                'by_source' => $bySource,
            ],
            'classMatrix' => $classMatrix,
            'logs' => $logs,
            'server_time' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Matrix jumlah siswa per kelas: seharusnya vs hadir.
     */
    private function classMatrix(string $today, ?AcademicPeriod $activePeriod): array
    {
        $classes = ClassRoom::query()
            ->when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))
            ->orderBy('name')
            ->get();

        $studentCounts = Student::query()
            ->whereIn('class_id', $classes->pluck('id'))
            ->selectRaw('class_id, COUNT(*) as total')
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $presentByClass = Attendance::whereDate('date', $today)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->whereIn('class_id', $classes->pluck('id'))
            ->selectRaw('class_id, COUNT(*) as total')
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $lateByClass = Attendance::whereDate('date', $today)
            ->where('status', 'terlambat')
            ->whereIn('class_id', $classes->pluck('id'))
            ->selectRaw('class_id, COUNT(*) as total')
            ->groupBy('class_id')
            ->pluck('total', 'class_id');

        $lastActivityByClass = Attendance::whereDate('date', $today)
            ->whereIn('class_id', $classes->pluck('id'))
            ->selectRaw('class_id, MAX(updated_at) as last_activity')
            ->groupBy('class_id')
            ->pluck('last_activity', 'class_id');

        $rows = [];

        foreach ($classes as $class) {
            $total = (int) ($studentCounts[$class->id] ?? 0);
            $hadir = (int) ($presentByClass[$class->id] ?? 0);

            $rows[] = [
                'class_name' => $class->name,
                'total' => $total,
                'hadir' => $hadir,
                'terlambat' => (int) ($lateByClass[$class->id] ?? 0),
                'belum' => max(0, $total - $hadir),
                'persentase' => $total > 0 ? round(($hadir / $total) * 100) : 0,
                'last_activity' => $lastActivityByClass[$class->id] ?? null,
            ];
        }

        usort($rows, fn (array $a, array $b) => strcmp($b['last_activity'] ?? '', $a['last_activity'] ?? ''));

        return $rows;
    }

    /**
     * Payload satu baris log.
     */
    private function logPayload(Attendance $a): array
    {
        $status = match ($a->status) {
            'hadir' => 'present',
            'terlambat' => 'late',
            'sakit' => 'sick',
            'izin' => 'permit',
            'alpa' => 'absent',
            default => $a->status,
        };

        $time = $a->check_out_time
            ? $a->check_out_time->format('H:i')
            : ($a->check_in_time ? $a->check_in_time->format('H:i') : $a->created_at->format('H:i'));

        return [
            'id' => $a->id,
            'name' => $a->student->full_name ?? '-',
            'nis' => $a->student->nis ?? '-',
            'class_name' => $a->classRoom->name ?? '-',
            'status' => $status,
            'type' => $a->check_out_time ? 'out' : 'in',
            'time' => $time,
            'badge' => $a->check_out_time ? 'Pulang' : ($status === 'present' ? 'Masuk' : ucfirst($a->status)),
            'source' => $a->source ?? 'manual',
            'source_label' => match ($a->source) {
                'rfid' => 'RFID / Kartu',
                'gps' => 'GPS / Maps',
                'qr' => 'QR Code',
                'manual' => 'Manual',
                default => 'Manual',
            },
        ];
    }

    /**
     * Data untuk peta GPS: lokasi aktif + titik presensi GPS hari ini.
     */
    private function collectMapsData($locations): array
    {
        $today = now()->toDateString();

        $locationsData = $locations->map(fn (AttendanceLocation $loc) => [
            'id' => $loc->id,
            'name' => $loc->name,
            'address' => $loc->address,
            'latitude' => (float) $loc->latitude,
            'longitude' => (float) $loc->longitude,
            'radius_meters' => (int) $loc->radius_meters,
        ]);

        $gpsAttendances = Attendance::with(['student', 'classRoom'])
            ->whereDate('date', $today)
            ->where('source', 'gps')
            ->get();

        $markers = $gpsAttendances->map(fn (Attendance $a) => [
            'id' => $a->id,
            'name' => $a->student->full_name ?? '-',
            'nis' => $a->student->nis ?? '-',
            'class_name' => $a->classRoom->name ?? '-',
            'status' => $a->status === 'terlambat' ? 'late' : 'present',
            'badge' => $a->status === 'terlambat' ? 'Terlambat' : 'Masuk',
            'time' => $a->check_in_time?->format('H:i'),
            'latitude' => (float) $a->check_in_latitude,
            'longitude' => (float) $a->check_in_longitude,
        ]);

        return [
            'date' => $today,
            'locations' => $locationsData,
            'markers' => $markers,
            'total' => $gpsAttendances->count(),
            'server_time' => now()->format('Y-m-d H:i:s'),
        ];
    }
}
