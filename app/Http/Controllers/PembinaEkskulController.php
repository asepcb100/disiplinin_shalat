<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Extracurricular;
use App\Models\ExtracurricularAttendance;
use App\Models\ExtracurricularSession;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PembinaEkskulController extends Controller
{
    public function myEkskul()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $activePeriod = AcademicPeriod::current();

        $extracurriculars = collect();
        $ekskulData = collect();

        if ($teacher) {
            $extracurriculars = Extracurricular::with(['students', 'sessions', 'coach.user'])
                ->where('coach_teacher_id', $teacher->id)
                ->where('is_active', true)
                ->when($activePeriod, fn ($q) => $q->where('academic_period_id', $activePeriod->id))
                ->get();

            $ekskulData = $extracurriculars->map(function ($ekskul) {
                $students = $ekskul->students;
                $sessions = $ekskul->sessions()->latest('date')->get();

                $attendanceStats = ExtracurricularAttendance::whereIn('session_id', $sessions->pluck('id'))
                    ->selectRaw('student_id, status, count(*) as total')
                    ->groupBy('student_id', 'status')
                    ->get()
                    ->groupBy('student_id')
                    ->map(function ($rows) {
                        return $rows->pluck('total', 'status')->toArray();
                    });

                $studentStats = $students->map(function ($student) use ($attendanceStats) {
                    $stats = $attendanceStats->get($student->id, []);

                    return [
                        'student' => $student,
                        'hadir' => $stats['hadir'] ?? 0,
                        'izin' => $stats['izin'] ?? 0,
                        'sakit' => $stats['sakit'] ?? 0,
                        'alpa' => $stats['alpa'] ?? 0,
                        'total_sessions' => array_sum($stats),
                    ];
                })->sortByDesc('hadir')->values();

                return [
                    'ekskul' => $ekskul,
                    'totalStudents' => $students->count(),
                    'totalSessions' => $sessions->count(),
                    'todaySessions' => $sessions->where('date', now()->toDateString())->count(),
                    'studentStats' => $studentStats,
                ];
            });
        }

        return view('ekskul.my-ekskul', compact('extracurriculars', 'ekskulData', 'activePeriod') + [
            // Blade still reads $activeAcademic; converted in the view pass.
            'activeAcademic' => $activePeriod?->academicYear,
        ]);
    }

    public function show(Extracurricular $extracurricular)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher || $extracurricular->coach_teacher_id !== $teacher->id) {
            abort(403, 'Anda bukan pembina ekskul ini.');
        }

        $activePeriod = AcademicPeriod::current();

        $extracurricular->load(['coach.user', 'academicPeriod.academicYear', 'students' => function ($q) use ($activePeriod) {
            $q->with('classRoom')
                ->when($activePeriod, fn ($q) => $q->where('student_extracurriculars.academic_period_id', $activePeriod->id))
                ->orderBy('full_name', 'asc');
        }]);

        $students = Student::with('classRoom')
            ->whereDoesntHave('extracurriculars', function ($q) use ($extracurricular, $activePeriod) {
                $q->where('extracurricular_id', $extracurricular->id)
                    ->when($activePeriod, fn ($q) => $q->where('student_extracurriculars.academic_period_id', $activePeriod->id));
            })
            ->orderBy('full_name', 'asc')
            ->get();

        $sessions = $extracurricular->sessions()
            ->withCount(['attendances as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
            ->orderByDesc('date')
            ->get();

        return view('ekskul.show', compact('extracurricular', 'students', 'sessions', 'activePeriod') + [
            // Blade still reads $activeAcademic; converted in the view pass.
            'activeAcademic' => $activePeriod?->academicYear,
        ]);
    }

    public function enroll(Request $request, Extracurricular $extracurricular)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher || $extracurricular->coach_teacher_id !== $teacher->id) {
            abort(403, 'Anda bukan pembina ekskul ini.');
        }

        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        if ($extracurricular->quota) {
            $currentCount = $extracurricular->students()
                ->where('student_extracurriculars.academic_period_id', $activePeriod->id)
                ->count();
            $newCount = count($request->student_ids);
            if ($currentCount + $newCount > $extracurricular->quota) {
                return back()->with('error', 'Kuota tidak mencukupi (Sisa kuota: '.($extracurricular->quota - $currentCount).').');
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

        return back()->with('success', 'Berhasil mendaftarkan peserta.');
    }

    public function unenroll(Extracurricular $extracurricular, Student $student)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher || $extracurricular->coach_teacher_id !== $teacher->id) {
            abort(403, 'Anda bukan pembina ekskul ini.');
        }

        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $extracurricular->students()->wherePivot('academic_period_id', $activePeriod->id)->detach($student->id);

        return back()->with('success', 'Peserta berhasil dikeluarkan dari ekskul.');
    }

    public function presensiEkskul(Extracurricular $extracurricular)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher || $extracurricular->coach_teacher_id !== $teacher->id) {
            abort(403, 'Anda bukan pembina ekskul ini.');
        }

        $activePeriod = AcademicPeriod::current();

        $sessions = $extracurricular->sessions()
            ->with(['attendances'])
            ->orderByDesc('date')
            ->get();

        $students = $extracurricular->students()
            ->with('classRoom')
            ->when($activePeriod, fn ($q) => $q->where('student_extracurriculars.academic_period_id', $activePeriod->id))
            ->orderBy('full_name')
            ->get();

        $todaySession = $sessions->firstWhere('date', now()->toDateString());

        return view('ekskul.presensi', compact('extracurricular', 'sessions', 'students', 'todaySession', 'activePeriod') + [
            // Blade still reads $activeAcademic; converted in the view pass.
            'activeAcademic' => $activePeriod?->academicYear,
        ]);
    }

    public function storeSession(Request $request, Extracurricular $extracurricular)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher || $extracurricular->coach_teacher_id !== $teacher->id) {
            abort(403, 'Anda bukan pembina ekskul ini.');
        }

        $request->validate([
            'date' => 'required|date',
            'agenda' => 'nullable|string|max:255',
        ]);

        $session = $extracurricular->sessions()->create([
            'date' => $request->date,
            'agenda' => $request->agenda,
        ]);

        return redirect()->route('pembina.ekskul.presensi', $extracurricular)
            ->with('success', 'Sesi pertemuan berhasil dibuat.');
    }

    public function saveAttendances(Request $request, Extracurricular $extracurricular, ExtracurricularSession $session)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher || $extracurricular->coach_teacher_id !== $teacher->id) {
            abort(403, 'Anda bukan pembina ekskul ini.');
        }

        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alpa',
            'attendances.*.notes' => 'nullable|string',
        ]);

        foreach ($request->attendances as $studentId => $data) {
            ExtracurricularAttendance::updateOrCreate(
                [
                    'session_id' => $session->id,
                    'student_id' => $studentId,
                ],
                [
                    'status' => $data['status'],
                    'notes' => $data['notes'] ?? null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        return back()->with('success', 'Data presensi berhasil disimpan.');
    }
}
