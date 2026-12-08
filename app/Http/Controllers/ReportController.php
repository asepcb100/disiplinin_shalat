<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceMonthlyExport;
use App\Exports\ExtracurricularAttendanceExport;
use App\Exports\GpsAttendanceExport;
use App\Exports\ManualAttendanceExport;
use App\Exports\QrAttendanceExport;
use App\Exports\RfidAttendanceExport;
use App\Exports\SanctionExport;
use App\Exports\ViolationExport;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Extracurricular;
use App\Models\ExtracurricularAttendance;
use App\Models\Sanction;
use App\Models\Student;
use App\Models\Violation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        $tab = $request->get('tab');

        return match ($tab) {
            'manual' => $this->manual($request),
            'rfid' => $this->rfid($request),
            'qr' => $this->qr($request),
            'gps' => $this->gps($request),
            'ekskul' => $this->ekskul($request),
            default => $this->global($request),
        };
    }

    public function global(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();

        $month = (int) ($request->get('month') ?? ($request->start_date ? Carbon::parse($request->start_date)->month : now()->month));
        $year = (int) ($request->get('year') ?? ($request->start_date ? Carbon::parse($request->start_date)->year : now()->year));
        $classId = $request->class_id;

        $carbonMonth = Carbon::createFromDate($year, $month, 1);
        $daysInMonth = $carbonMonth->daysInMonth;
        $monthName = $carbonMonth->locale('id')->isoFormat('MMMM');

        $startDate = $carbonMonth->copy()->startOfMonth()->format('Y-m-d');
        $endDate = $carbonMonth->copy()->endOfMonth()->format('Y-m-d');

        $studentsQuery = Student::with(['classRoom'])
            ->when($activePeriod, fn ($q) => $q->whereHas('classRoom', fn ($cq) => $cq->where('academic_period_id', $activePeriod->id)))
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->orderBy('class_id')
            ->orderBy('nis')
            ->orderBy('full_name');

        $perPage = $request->get('per_page', 50);
        if ($perPage === 'all') {
            $students = $studentsQuery->get();
            $pageStudentIds = $students->pluck('id');
        } else {
            $students = (clone $studentsQuery)->paginate(is_numeric($perPage) ? (int) $perPage : 50)->appends($request->query());
            $pageStudentIds = $students->pluck('id');
        }

        $attendances = Attendance::whereIn('student_id', $pageStudentIds)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->whereNull('time_slot_id')
            ->get(['id', 'student_id', 'date', 'status', 'check_in_time', 'check_out_time']);

        $matrix = [];
        $studentRecap = [];

        foreach ($students as $student) {
            $studentRecap[$student->id] = [
                'H' => 0,
                'S' => 0,
                'I' => 0,
                'A' => 0,
                'T' => 0,
            ];
        }

        foreach ($attendances as $att) {
            $day = (int) $att->date->format('j');
            $code = match (strtolower($att->status)) {
                'hadir', 'present' => 'H',
                'sakit' => 'S',
                'izin' => 'I',
                'alpa' => 'A',
                'terlambat', 'late' => 'T',
                default => null,
            };

            if (! $code || ! isset($studentRecap[$att->student_id])) {
                continue;
            }

            $studentRecap[$att->student_id][$code]++;
            $matrix[$att->student_id][$day] = [
                'in' => $att->check_in_time?->format('H:i') ?? $code,
                'out' => $att->check_out_time?->format('H:i') ?? ($code === 'H' ? 'H' : ''),
                'code' => $code,
            ];
        }

        $allStudentIds = (clone $studentsQuery)->pluck('id');
        $statsAttendances = Attendance::whereIn('student_id', $allStudentIds)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->whereNull('time_slot_id');

        $stats = [
            'total' => (clone $statsAttendances)->count(),
            'hadir' => (clone $statsAttendances)->whereIn('status', ['hadir', 'present'])->count(),
            'terlambat' => (clone $statsAttendances)->whereIn('status', ['terlambat', 'late'])->count(),
            'sakit' => (clone $statsAttendances)->where('status', 'sakit')->count(),
            'izin' => (clone $statsAttendances)->where('status', 'izin')->count(),
            'alpa' => (clone $statsAttendances)->where('status', 'alpa')->count(),
            'siswa' => (clone $studentsQuery)->count(),
        ];

        return view('reports.global', compact(
            'students',
            'matrix',
            'studentRecap',
            'classRooms',
            'activePeriod',
            'activeYear',
            'month',
            'year',
            'monthName',
            'daysInMonth',
            'startDate',
            'endDate',
            'classId',
            'stats',
            'perPage'
        ));
    }

    public function discipline(Request $request)
    {
        $tab = $request->query('tab', 'pelanggaran');

        if (in_array($tab, ['sanksi', 'pembinaan'])) {
            return $this->sanksi($request);
        }

        return $this->pelanggaran($request);
    }

    public function pelanggaran(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;

        $violations = Violation::with(['student.classRoom', 'student.currentPoint.stage', 'category', 'reporter', 'sanctions'])
            ->whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->orderBy('date', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $violationStats = [
            'total' => Violation::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->count(),
            'ringan' => Violation::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->whereHas('category', fn ($q) => $q->where('severity', 'ringan'))->count(),
            'sedang' => Violation::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->whereHas('category', fn ($q) => $q->where('severity', 'sedang'))->count(),
            'berat' => Violation::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->whereHas('category', fn ($q) => $q->where('severity', 'berat'))->count(),
            'total_poin' => Violation::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->sum('point_deducted'),
        ];

        return view('reports.violations', compact('classRooms', 'startDate', 'endDate', 'classId', 'violations', 'violationStats', 'activePeriod', 'activeYear'));
    }

    public function sanksi(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;

        $sanctions = Sanction::with(['student.classRoom', 'student.currentPoint.stage', 'violation.category', 'handler'])
            ->whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))
            ->whereDate('sanction_date', '>=', $startDate)
            ->whereDate('sanction_date', '<=', $endDate)
            ->orderBy('sanction_date', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $sanctionStats = [
            'total' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->count(),
            'teguran_lisan' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->where('sanction_type', 'teguran_lisan')->count(),
            'teguran_tertulis' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->where('sanction_type', 'teguran_tertulis')->count(),
            'panggilan_ortu' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->where('sanction_type', 'panggilan_ortu')->count(),
            'skorsing' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->where('sanction_type', 'skorsing')->count(),
            'dikeluarkan' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->where('sanction_type', 'dikeluarkan')->count(),
            'selesai' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->where('status', 'selesai')->count(),
            'diproses' => Sanction::whereHas('student', fn ($q) => $q->when($classId, fn ($sq) => $sq->where('class_id', $classId)))->whereDate('sanction_date', '>=', $startDate)->whereDate('sanction_date', '<=', $endDate)->where('status', 'diproses')->count(),
        ];

        return view('reports.sanctions', compact('classRooms', 'startDate', 'endDate', 'classId', 'sanctions', 'sanctionStats', 'activePeriod', 'activeYear'));
    }

    public function exportAttendance(Request $request)
    {
        $request->validate([
            'month' => 'nullable|integer|between:1,12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $month = (int) ($request->month ?? ($request->start_date ? Carbon::parse($request->start_date)->month : now()->month));
        $year = (int) ($request->year ?? ($request->start_date ? Carbon::parse($request->start_date)->year : now()->year));
        $classId = $request->class_id;

        $carbonMonth = Carbon::createFromDate($year, $month, 1);
        $monthName = $carbonMonth->locale('id')->isoFormat('MMMM');
        $classRoom = $classId ? ClassRoom::find($classId) : null;
        $classSuffix = $classRoom ? '_'.Str::slug($classRoom->name) : '';

        $filename = 'rekap_presensi_'.Str::slug($monthName).'_'.$year.$classSuffix.'.xlsx';

        return Excel::download(
            new AttendanceMonthlyExport($month, $year, $classId),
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

        $filename = 'pelanggaran_'.$request->start_date.'_sd_'.$request->end_date.'.xlsx';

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

        $filename = 'sanksi_'.$request->start_date.'_sd_'.$request->end_date.'.xlsx';

        return Excel::download(
            new SanctionExport($request->start_date, $request->end_date, $request->class_id),
            $filename,
        );
    }

    public function manual(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;

        $query = Attendance::with(['student.classRoom', 'recorder'])
            ->where('academic_period_id', $activePeriod?->id)
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->where(function ($q) {
                $q->where('source', 'manual')->orWhereNull('source');
            })
            ->when($classId, fn ($q) => $q->where('class_id', $classId));

        $attendances = (clone $query)->orderBy('date', 'desc')->orderBy('student_id')->paginate(20)->appends($request->query());

        $stats = [
            'total' => (clone $query)->count(),
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'alpa' => (clone $query)->where('status', 'alpa')->count(),
            'terlambat' => (clone $query)->where('status', 'terlambat')->count(),
        ];

        return view('reports.manual', compact('attendances', 'stats', 'classRooms', 'activePeriod', 'activeYear', 'startDate', 'endDate', 'classId'));
    }

    public function rfid(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;
        $status = $request->status;

        $query = Attendance::with(['student.classRoom'])
            ->where('source', 'rfid')
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->when($status, fn ($q) => $q->where('status', $status));

        $attendances = (clone $query)->orderBy('date', 'desc')->orderBy('check_in_time', 'desc')->paginate(20)->appends($request->query());

        $statsQuery = Attendance::where('source', 'rfid')->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->when($classId, fn ($q) => $q->where('class_id', $classId));

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'hadir' => (clone $statsQuery)->whereIn('status', ['hadir', 'present'])->count(),
            'terlambat' => (clone $statsQuery)->whereIn('status', ['terlambat', 'late'])->count(),
            'sudah_pulang' => (clone $statsQuery)->whereNotNull('check_out_time')->count(),
        ];

        return view('reports.rfid', compact('attendances', 'stats', 'classRooms', 'activePeriod', 'activeYear', 'startDate', 'endDate', 'classId', 'status'));
    }

    public function qr(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;
        $status = $request->status;

        $query = Attendance::with(['student.classRoom', 'recorder'])
            ->where('source', 'qr')
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->when($status, fn ($q) => $q->where('status', $status));

        $attendances = (clone $query)->orderBy('date', 'desc')->orderBy('check_in_time', 'desc')->paginate(20)->appends($request->query());

        $statsQuery = Attendance::where('source', 'qr')->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->when($classId, fn ($q) => $q->where('class_id', $classId));

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'hadir' => (clone $statsQuery)->whereIn('status', ['hadir', 'present'])->count(),
            'terlambat' => (clone $statsQuery)->whereIn('status', ['terlambat', 'late'])->count(),
            'sudah_pulang' => (clone $statsQuery)->whereNotNull('check_out_time')->count(),
        ];

        return view('reports.qr', compact('attendances', 'stats', 'classRooms', 'activePeriod', 'activeYear', 'startDate', 'endDate', 'classId', 'status'));
    }

    public function gps(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;
        $status = $request->status;

        $query = Attendance::with(['student.classRoom', 'location', 'recorder'])
            ->where('source', 'gps')
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->when($status, fn ($q) => $q->where('status', $status));

        $attendances = (clone $query)->orderBy('date', 'desc')->orderBy('check_in_time', 'desc')->paginate(20)->appends($request->query());

        $statsQuery = Attendance::where('source', 'gps')->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate)->when($classId, fn ($q) => $q->where('class_id', $classId));

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'hadir' => (clone $statsQuery)->whereIn('status', ['hadir', 'present'])->count(),
            'terlambat' => (clone $statsQuery)->whereIn('status', ['terlambat', 'late'])->count(),
            'sudah_pulang' => (clone $statsQuery)->whereNotNull('check_out_time')->count(),
        ];

        return view('reports.gps', compact('attendances', 'stats', 'classRooms', 'activePeriod', 'activeYear', 'startDate', 'endDate', 'classId', 'status'));
    }

    public function ekskul(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        $activeYear = $activePeriod?->academicYear;
        $classRooms = ClassRoom::when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))->orderBy('name')->get();
        $extracurriculars = Extracurricular::where('is_active', true)->orderBy('name')->get();

        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        $classId = $request->class_id;
        $extracurricularId = $request->extracurricular_id;

        $query = ExtracurricularAttendance::with(['session.extracurricular', 'student.classRoom', 'recorder'])
            ->whereHas('session', function ($q) use ($startDate, $endDate, $extracurricularId) {
                $q->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate);
                if ($extracurricularId) {
                    $q->where('extracurricular_id', $extracurricularId);
                }
            })
            ->when($classId, fn ($q) => $q->whereHas('student', fn ($sq) => $sq->where('class_id', $classId)));

        $attendances = (clone $query)->get()->sortByDesc(fn ($item) => $item->session?->date)->values();

        $perPage = 20;
        $currentPage = Paginator::resolveCurrentPage();
        $currentPageItems = $attendances->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedAttendances = new LengthAwarePaginator(
            $currentPageItems,
            $attendances->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        $stats = [
            'total' => (clone $query)->count(),
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'alpa' => (clone $query)->where('status', 'alpa')->count(),
        ];

        return view('reports.extracurricular', compact('paginatedAttendances', 'stats', 'classRooms', 'extracurriculars', 'activePeriod', 'activeYear', 'startDate', 'endDate', 'classId', 'extracurricularId'));
    }

    public function exportManual(Request $request)
    {
        $filename = 'laporan_absensi_manual_'.($request->start_date ?? date('Y-m-d')).'_sd_'.($request->end_date ?? date('Y-m-d')).'.xlsx';

        return Excel::download(new ManualAttendanceExport($request->start_date, $request->end_date, $request->class_id), $filename);
    }

    public function exportRfid(Request $request)
    {
        $filename = 'laporan_absensi_rfid_'.($request->start_date ?? date('Y-m-d')).'_sd_'.($request->end_date ?? date('Y-m-d')).'.xlsx';

        return Excel::download(new RfidAttendanceExport($request->start_date, $request->end_date, $request->class_id, $request->status), $filename);
    }

    public function exportQr(Request $request)
    {
        $filename = 'laporan_absensi_qr_'.($request->start_date ?? date('Y-m-d')).'_sd_'.($request->end_date ?? date('Y-m-d')).'.xlsx';

        return Excel::download(new QrAttendanceExport($request->start_date, $request->end_date, $request->class_id, $request->status), $filename);
    }

    public function exportGps(Request $request)
    {
        $filename = 'laporan_absensi_gps_'.($request->start_date ?? date('Y-m-d')).'_sd_'.($request->end_date ?? date('Y-m-d')).'.xlsx';

        return Excel::download(new GpsAttendanceExport($request->start_date, $request->end_date, $request->class_id, $request->status), $filename);
    }

    public function exportExtracurricular(Request $request)
    {
        $filename = 'laporan_absensi_ekskul_'.($request->start_date ?? date('Y-m-d')).'_sd_'.($request->end_date ?? date('Y-m-d')).'.xlsx';

        return Excel::download(new ExtracurricularAttendanceExport($request->start_date, $request->end_date, $request->extracurricular_id, $request->class_id), $filename);
    }
}
