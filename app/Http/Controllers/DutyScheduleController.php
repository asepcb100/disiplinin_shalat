<?php

namespace App\Http\Controllers;

use App\Models\DutyLog;
use App\Models\DutySchedule;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class DutyScheduleController extends Controller
{
    public function index()
    {
        $activeAcademic = AcademicYear::where('is_active', true)->first();

        $schedules = DutySchedule::with(['teacher.user', 'academicYear'])
            ->when($activeAcademic, fn($q) => $q->where('academic_year_id', $activeAcademic->id))
            ->orderByRaw("FIELD(day_of_week, 'senin','selasa','rabu','kamis','jumat','sabtu')")
            ->orderBy('shift')
            ->get()
            ->groupBy('day_of_week');

        $isAdmin = auth()->user()->hasRole('admin');

        return view('duty_schedules.index', compact('schedules', 'activeAcademic', 'isAdmin'));
    }

    public function create()
    {
        $teachers = $this->getTeachers();
        $activeAcademic = AcademicYear::where('is_active', true)->first();

        return view('duty_schedules.create', compact('teachers', 'activeAcademic'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'shift' => 'required|in:pagi,siang',
            'post' => 'nullable|string|max:50',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        if (empty($validated['academic_year_id'])) {
            $validated['academic_year_id'] = AcademicYear::where('is_active', true)->value('id');
        }

        DutySchedule::create($validated);

        return redirect()->route('duty-schedules.index')->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function edit(DutySchedule $dutySchedule)
    {
        $teachers = $this->getTeachers();
        $activeAcademic = AcademicYear::where('is_active', true)->first();

        return view('duty_schedules.edit', compact('dutySchedule', 'teachers', 'activeAcademic'));
    }

    public function update(Request $request, DutySchedule $dutySchedule)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
            'shift' => 'required|in:pagi,siang',
            'post' => 'nullable|string|max:50',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        $dutySchedule->update($validated);

        return redirect()->route('duty-schedules.index')->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function destroy(DutySchedule $dutySchedule)
    {
        $dutySchedule->delete();

        return redirect()->route('duty-schedules.index')->with('success', 'Jadwal piket berhasil dihapus.');
    }

    public function absen(DutySchedule $dutySchedule)
    {
        $dutySchedule->load(['teacher.user', 'logs.student', 'logs.recorder']);

        $students = Student::orderBy('full_name')->get();

        return view('duty_schedules.absen', compact('dutySchedule', 'students'));
    }

    public function storeLog(Request $request, DutySchedule $dutySchedule)
    {
        $validated = $request->validate([
            'student_id' => 'nullable|exists:students,id',
            'activity_type' => 'required|in:terlambat,izin_keluar,tamu,kejadian_lain',
            'time' => 'required|date_format:H:i',
            'description' => 'nullable|string|max:255',
        ]);

        $validated['recorded_by'] = auth()->id();
        $validated['duty_schedule_id'] = $dutySchedule->id;

        DutyLog::create($validated);

        return redirect()->route('duty-schedules.absen', $dutySchedule)->with('success', 'Log piket berhasil ditambahkan.');
    }

    public function updateLog(Request $request, DutyLog $dutyLog)
    {
        if ($dutyLog->recorded_by !== auth()->id()) {
            abort(403, 'Anda hanya bisa mengedit log yang Anda buat.');
        }

        $validated = $request->validate([
            'student_id' => 'nullable|exists:students,id',
            'activity_type' => 'required|in:terlambat,izin_keluar,tamu,kejadian_lain',
            'time' => 'required|date_format:H:i',
            'description' => 'nullable|string|max:255',
        ]);

        $dutyLog->update($validated);

        return redirect()->route('duty-schedules.absen', $dutyLog->duty_schedule_id)->with('success', 'Log piket berhasil diperbarui.');
    }

    public function destroyLog(DutyLog $dutyLog)
    {
        if ($dutyLog->recorded_by !== auth()->id()) {
            abort(403, 'Anda hanya bisa menghapus log yang Anda buat.');
        }

        $scheduleId = $dutyLog->duty_schedule_id;
        $dutyLog->delete();

        return redirect()->route('duty-schedules.absen', $scheduleId)->with('success', 'Log piket berhasil dihapus.');
    }

    private function getTeachers()
    {
        return Teacher::with('user')
            ->orderBy(
                \App\Models\User::select('name')->whereColumn('users.id', 'teachers.user_id')
            )
            ->get();
    }
}
