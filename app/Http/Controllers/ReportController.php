<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Exports\SanctionExport;
use App\Exports\ViolationExport;
use App\Exports\ManualAttendanceExport;
use App\Exports\RfidAttendanceExport;
use App\Exports\ExtracurricularAttendanceExport;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Sanction;
use App\Models\Student;
use App\Models\Violation;
use App\Models\Extracurricular;
use App\Models\ExtracurricularAttendance;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        $tab = $request->get('tab', 'manual');

        if ($tab === 'rfid') {
            return $this->rfid($request);
        }

        if ($tab === 'ekskul') {
            return $this->ekskul($request);
        }

        return $this->manual($request);
    }

    public function discipline(Request $request)
    {
        return $this->pelanggaran($request);
    }

    public function pelanggaran(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $classRooms = ClassRoom::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;

        $violations = Violation::with(['student.classRoom', 'category'])
            ->whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $violationStats = [
            'total' => Violation::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('date', [$startDate, $endDate])->count(),
            'ringan' => Violation::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('date', [$startDate, $endDate])->whereHas('category', fn($q) => $q->where('severity', 'ringan'))->count(),
            'sedang' => Violation::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('date', [$startDate, $endDate])->whereHas('category', fn($q) => $q->where('severity', 'sedang'))->count(),
            'berat' => Violation::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('date', [$startDate, $endDate])->whereHas('category', fn($q) => $q->where('severity', 'berat'))->count(),
            'total_poin' => Violation::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('date', [$startDate, $endDate])->sum('point_deducted'),
        ];

        return view('reports.violations', compact('classRooms', 'startDate', 'endDate', 'classId', 'violations', 'violationStats', 'activeYear'));
    }

    public function sanksi(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $classRooms = ClassRoom::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;

        $sanctions = Sanction::with(['student.classRoom', 'violation.category'])
            ->whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))
            ->whereBetween('sanction_date', [$startDate, $endDate])
            ->orderBy('sanction_date', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $sanctionStats = [
            'total' => Sanction::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('sanction_date', [$startDate, $endDate])->count(),
            'teguran_lisan' => Sanction::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('sanction_date', [$startDate, $endDate])->where('sanction_type', 'teguran_lisan')->count(),
            'teguran_tertulis' => Sanction::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('sanction_date', [$startDate, $endDate])->where('sanction_type', 'teguran_tertulis')->count(),
            'panggilan_ortu' => Sanction::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('sanction_date', [$startDate, $endDate])->where('sanction_type', 'panggilan_ortu')->count(),
            'skorsing' => Sanction::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('sanction_date', [$startDate, $endDate])->where('sanction_type', 'skorsing')->count(),
            'dikeluarkan' => Sanction::whereHas('student', fn($q) => $q->when($classId, fn($sq) => $sq->where('class_id', $classId)))->whereBetween('sanction_date', [$startDate, $endDate])->where('sanction_type', 'dikeluarkan')->count(),
        ];

        return view('reports.sanctions', compact('classRooms', 'startDate', 'endDate', 'classId', 'sanctions', 'sanctionStats', 'activeYear'));
    }

    public function exportAttendance(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $filename = 'absensi_' . $request->start_date . '_sd_' . $request->end_date . '.xlsx';

        return Excel::download(
            new AttendanceExport($request->start_date, $request->end_date, $request->class_id),
            $filename,
        );
    }

    public function exportViolations(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $filename = 'pelanggaran_' . $request->start_date . '_sd_' . $request->end_date . '.xlsx';

        return Excel::download(
            new ViolationExport($request->start_date, $request->end_date, $request->class_id),
            $filename,
        );
    }

    public function exportSanctions(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $filename = 'sanksi_' . $request->start_date . '_sd_' . $request->end_date . '.xlsx';

        return Excel::download(
            new SanctionExport($request->start_date, $request->end_date, $request->class_id),
            $filename,
        );
    }

    public function manual(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $classRooms = ClassRoom::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;

        $query = Attendance::with(['student.classRoom', 'recorder'])
            ->where('academic_year_id', $activeYear?->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->where(function ($q) {
                $q->where('source', 'manual')->orWhereNull('source')->orWhere('source', '!=', 'rfid');
            })
            ->when($classId, fn($q) => $q->where('class_id', $classId));

        $attendances = (clone $query)->orderBy('date', 'desc')->orderBy('student_id')->paginate(20)->appends($request->query());

        $stats = [
            'total' => (clone $query)->count(),
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'alpa' => (clone $query)->where('status', 'alpa')->count(),
            'terlambat' => (clone $query)->where('status', 'terlambat')->count(),
        ];

        return view('reports.manual', compact('attendances', 'stats', 'classRooms', 'activeYear', 'startDate', 'endDate', 'classId'));
    }

    public function rfid(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $classRooms = ClassRoom::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;
        $status = $request->status;

        $query = Attendance::with(['student.classRoom'])
            ->where('source', 'rfid')
            ->whereBetween('date', [$startDate, $endDate])
            ->when($classId, fn($q) => $q->where('class_id', $classId))
            ->when($status, fn($q) => $q->where('status', $status));

        $attendances = (clone $query)->orderBy('date', 'desc')->orderBy('check_in_time', 'desc')->paginate(20)->appends($request->query());

        $statsQuery = Attendance::where('source', 'rfid')->whereBetween('date', [$startDate, $endDate])->when($classId, fn($q) => $q->where('class_id', $classId));

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'hadir' => (clone $statsQuery)->whereIn('status', ['hadir', 'present'])->count(),
            'terlambat' => (clone $statsQuery)->whereIn('status', ['terlambat', 'late'])->count(),
            'sudah_pulang' => (clone $statsQuery)->whereNotNull('check_out_time')->count(),
        ];

        return view('reports.rfid', compact('attendances', 'stats', 'classRooms', 'activeYear', 'startDate', 'endDate', 'classId', 'status'));
    }

    public function ekskul(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $classRooms = ClassRoom::when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))->orderBy('name')->get();
        $extracurriculars = Extracurricular::where('is_active', true)->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;
        $extracurricularId = $request->extracurricular_id;

        $query = ExtracurricularAttendance::with(['session.extracurricular', 'student.classRoom', 'recorder'])
            ->whereHas('session', function ($q) use ($startDate, $endDate, $extracurricularId) {
                $q->whereBetween('date', [$startDate, $endDate]);
                if ($extracurricularId) {
                    $q->where('extracurricular_id', $extracurricularId);
                }
            })
            ->when($classId, fn($q) => $q->whereHas('student', fn($sq) => $sq->where('class_id', $classId)));

        $attendances = (clone $query)->get()->sortByDesc(fn ($item) => $item->session?->date)->values();
        
        $perPage = 20;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
        $currentPageItems = $attendances->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedAttendances = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            $attendances->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        $stats = [
            'total' => (clone $query)->count(),
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'alpa' => (clone $query)->where('status', 'alpa')->count(),
        ];

        return view('reports.extracurricular', compact('paginatedAttendances', 'stats', 'classRooms', 'extracurriculars', 'activeYear', 'startDate', 'endDate', 'classId', 'extracurricularId'));
    }

    public function exportManual(Request $request)
    {
        $filename = 'laporan_absensi_manual_' . ($request->start_date ?? date('Y-m-d')) . '_sd_' . ($request->end_date ?? date('Y-m-d')) . '.xlsx';
        return Excel::download(new ManualAttendanceExport($request->start_date, $request->end_date, $request->class_id), $filename);
    }

    public function exportRfid(Request $request)
    {
        $filename = 'laporan_absensi_rfid_' . ($request->start_date ?? date('Y-m-d')) . '_sd_' . ($request->end_date ?? date('Y-m-d')) . '.xlsx';
        return Excel::download(new RfidAttendanceExport($request->start_date, $request->end_date, $request->class_id, $request->status), $filename);
    }

    public function exportExtracurricular(Request $request)
    {
        $filename = 'laporan_absensi_ekskul_' . ($request->start_date ?? date('Y-m-d')) . '_sd_' . ($request->end_date ?? date('Y-m-d')) . '.xlsx';
        return Excel::download(new ExtracurricularAttendanceExport($request->start_date, $request->end_date, $request->extracurricular_id, $request->class_id), $filename);
    }
}
