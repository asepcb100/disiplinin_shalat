<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtracurricularRequest;
use App\Models\AcademicPeriod;
use App\Models\Extracurricular;
use App\Models\ExtracurricularAttendance;
use App\Models\ExtracurricularSession;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExtracurricularController extends Controller
{
    public function index(Request $request)
    {
        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $query = Extracurricular::with(['coach', 'academicPeriod.academicYear'])
            ->withCount('students')
            ->where('academic_period_id', $activePeriod->id);

        if ($request->has('search') && is_string($request->search) && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->has('day') && $request->day != '') {
            $query->where('schedule_day', $request->day);
        }

        if ($request->ajax()) {
            if ($request->has('draw')) {
                // DataTables Server-side
                $totalData = Extracurricular::where('academic_period_id', $activePeriod->id)->count();
                $totalFiltered = $totalData;

                $limit = $request->input('length');
                $start = $request->input('start');

                $dtSearch = $request->input('search.value');
                $dtDay = $request->input('day');
                $dtStatus = $request->input('status');

                $dtQuery = Extracurricular::with(['coach.user', 'academicPeriod.academicYear'])
                    ->withCount('students')
                    ->where('academic_period_id', $activePeriod->id);

                if (! empty($dtSearch)) {
                    $dtQuery->where(function ($q) use ($dtSearch) {
                        $q->where('name', 'like', "%{$dtSearch}%")
                            ->orWhere('code', 'like', "%{$dtSearch}%");
                    });
                }

                if (! empty($dtDay)) {
                    $dtQuery->where('schedule_day', $dtDay);
                }

                if ($dtStatus !== null && $dtStatus !== '') {
                    $dtQuery->where('is_active', $dtStatus == '1');
                }

                $totalFiltered = $dtQuery->count();

                $orderColumnIndex = $request->input('order.0.column');
                $orderDir = $request->input('order.0.dir');
                $columns = $request->input('columns');

                if ($orderColumnIndex !== null && isset($columns[$orderColumnIndex]['name'])) {
                    $orderColumn = $columns[$orderColumnIndex]['name'];
                    if ($orderColumn === 'coach') {
                        $orderColumn = 'coach_teacher_id';
                    }
                    if ($orderColumn && $orderColumn !== 'action' && $orderColumn !== 'students_count') {
                        $dtQuery->orderBy($orderColumn, $orderDir);
                    } else {
                        $dtQuery->latest();
                    }
                } else {
                    $dtQuery->latest();
                }

                if ($limit != -1) {
                    $dtQuery->offset($start)->limit($limit);
                }

                $data = $dtQuery->get();

                return response()->json([
                    'draw' => intval($request->input('draw')),
                    'recordsTotal' => intval($totalData),
                    'recordsFiltered' => intval($totalFiltered),
                    'data' => $data,
                ]);
            }

            // Mobile partials
            $extracurriculars = $query->latest()->paginate(10);

            return view('extracurriculars.partials.list', compact('extracurriculars'))->render();
        }

        $extracurriculars = $query->latest()->paginate(10);
        $teachers = Teacher::with('user')->get();

        // --- Stat Data ---
        $totalExtracurriculars = Extracurricular::where('is_active', true)->where('academic_period_id', $activePeriod->id)->count();
        $totalPeserta = \DB::table('student_extracurriculars')->where('academic_period_id', $activePeriod->id)->count();
        $prestasiCount = 0; // Dummy or from Prestasi model later
        $agendaCount = ExtracurricularSession::whereMonth('date', now()->month)->count();

        // --- Chart Data ---
        $chartData = Extracurricular::withCount(['students' => function ($q) use ($activePeriod) {
            $q->where('student_extracurriculars.academic_period_id', $activePeriod->id);
        }])
            ->where('is_active', true)
            ->where('academic_period_id', $activePeriod->id)
            ->orderByDesc('students_count')
            ->take(5)
            ->get();

        // --- Recent Attendances ---
        $recentAttendances = ExtracurricularAttendance::with(['student.classRoom', 'session.extracurricular'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('extracurriculars.index', compact('extracurriculars', 'teachers', 'activePeriod', 'totalExtracurriculars', 'totalPeserta', 'prestasiCount', 'agendaCount', 'chartData', 'recentAttendances') + [
            // Blade still reads $activeAcademic; converted in the view pass.
            'activeAcademic' => $activePeriod->academicYear,
        ]);
    }

    public function show(Extracurricular $extracurricular)
    {
        $activePeriod = AcademicPeriod::current();
        $extracurricular->load(['coach.user', 'academicPeriod.academicYear', 'students' => function ($q) use ($activePeriod) {
            $q->with('classRoom')
                ->when($activePeriod, fn ($query) => $query->where('student_extracurriculars.academic_period_id', $activePeriod->id))
                ->orderBy('full_name', 'asc');
        }]);

        // Daftar semua siswa untuk form tambah peserta (yang belum terdaftar di ekskul ini)
        $students = Student::with('classRoom')->whereDoesntHave('extracurriculars', function ($q) use ($extracurricular, $activePeriod) {
            $q->where('extracurricular_id', $extracurricular->id)
                ->when($activePeriod, fn ($query) => $query->where('student_extracurriculars.academic_period_id', $activePeriod->id));
        })->orderBy('full_name', 'asc')->get();

        return view('extracurriculars.show', compact('extracurricular', 'students', 'activePeriod') + [
            // Blade still reads $activeAcademic; converted in the view pass.
            'activeAcademic' => $activePeriod?->academicYear,
        ]);
    }

    public function enroll(Request $request, Extracurricular $extracurricular)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        // Hitung kuota yang tersisa
        if ($extracurricular->quota) {
            $currentCount = $extracurricular->students()->where('student_extracurriculars.academic_period_id', $activePeriod->id)->count();
            $newCount = count($request->student_ids);
            if ($currentCount + $newCount > $extracurricular->quota) {
                return back()->with('error', 'Gagal mendaftar. Kuota tidak mencukupi (Sisa kuota: '.($extracurricular->quota - $currentCount).').');
            }
        }

        foreach ($request->student_ids as $studentId) {
            $extracurricular->students()->attach($studentId, [
                'id' => Str::uuid(),
                'academic_period_id' => $activePeriod->id,
                'joined_date' => now()->toDateString(),
                'status' => 'aktif',
            ]);
        }

        return back()->with('success', 'Berhasil mendaftarkan peserta ke ekstrakurikuler.');
    }

    public function unenroll(Request $request, Extracurricular $extracurricular, Student $student)
    {
        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $extracurricular->students()->wherePivot('academic_period_id', $activePeriod->id)->detach($student->id);

        return back()->with('success', 'Berhasil menghapus peserta dari ekstrakurikuler.');
    }

    public function store(ExtracurricularRequest $request)
    {
        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $data = $request->validated();
        $data['academic_period_id'] = $activePeriod->id;

        Extracurricular::create($data);

        return redirect()->route('extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function update(ExtracurricularRequest $request, Extracurricular $extracurricular)
    {
        $extracurricular->update($request->validated());

        return redirect()->route('extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();

        return redirect()->route('extracurriculars.index')->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}
