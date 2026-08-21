<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'manual');

        if ($tab === 'rfid') {
            return app(RfidAttendanceController::class)->index($request);
        }

        if ($tab === 'ekskul') {
            return app(ExtracurricularAttendanceDashboardController::class)->index($request);
        }

        $query = Attendance::with(['student', 'classRoom', 'recorder'])
            ->orderByDesc('date');

        if ($search = $request->search) {
            $query->whereHas('student', fn($q) => $q->where('full_name', 'like', "%{$search}%"));
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($classId = $request->class_id) {
            $query->where('class_id', $classId);
        }

        if (!$request->has('date_from') && !$request->has('date_to') && !$request->has('search')) {
            $request->merge(['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]);
        }

        if ($dateFrom = $request->date_from) {
            $query->where('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->date_to) {
            $query->where('date', '<=', $dateTo);
        }

        $attendances = $query->paginate(25)->withQueryString();
        $classRooms = ClassRoom::orderBy('name')->get();

        // Calculate unrecorded classes for today
        $todayStr = date('Y-m-d');
        $allClasses = ClassRoom::withCount('students')->orderBy('name')->get();
        $recordedClassIds = Attendance::where('date', $todayStr)->distinct()->pluck('class_id')->toArray();
        $unrecordedClasses = $allClasses->filter(function($class) use ($recordedClassIds) {
            return !in_array($class->id, $recordedClassIds);
        })->values();

        if ($request->ajax()) {
            return view('attendances.partials.list', compact('attendances'))->render();
        }

        return view('attendances.index', compact('attendances', 'classRooms', 'unrecordedClasses'));
    }

    public function create()
    {
        $classRooms = ClassRoom::orderBy('grade')->orderBy('name')->get();
        $academicYear = AcademicYear::where('is_active', true)->first();
        return view('attendances.create', compact('classRooms', 'academicYear'));
    }

    public function studentsByClass(ClassRoom $classRoom): JsonResponse
    {
        $students = $classRoom->students()->orderBy('full_name')->get(['id', 'full_name']);
        return response()->json($students);
    }

    public function store(Request $request)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();

        if ($request->has('records')) {
            $request->validate([
                'date' => ['required', 'date'],
                'records' => ['required', 'array', 'min:1'],
                'records.*.student_id' => ['required', 'exists:students,id'],
                'records.*.status' => ['required', Rule::in(['hadir', 'alpa', 'izin', 'sakit', 'terlambat'])],
            ]);

            foreach ($request->records as $record) {
                $student = Student::findOrFail($record['student_id']);

                Attendance::updateOrCreate(
                    [
                        'student_id' => $record['student_id'],
                        'date' => $request->date,
                        'time_slot_id' => null,
                    ],
                    [
                        'class_id' => $student->class_id,
                        'academic_year_id' => $academicYear?->id,
                        'status' => $record['status'],
                        'recorded_by' => auth()->id(),
                    ]
                );
            }

            return redirect()->route('attendances.index')->with('success', count($request->records) . ' data absensi berhasil dicatat.');
        }

        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'date' => ['required', 'date'],
            'status' => ['required', Rule::in(['hadir', 'alpa', 'izin', 'sakit', 'terlambat'])],
            'notes' => ['nullable', 'string'],
        ]);

        $student = Student::findOrFail($request->student_id);

        Attendance::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'date' => $request->date,
                'time_slot_id' => null,
            ],
            [
                'class_id' => $student->class_id,
                'academic_year_id' => $academicYear?->id,
                'status' => $request->status,
                'notes' => $request->notes,
                'recorded_by' => auth()->id(),
            ]
        );

        return redirect()->route('attendances.index')->with('success', 'Data absensi berhasil dicatat.');
    }

    public function edit(Attendance $attendance)
    {
        $attendance->load('student.classRoom');
        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status' => ['required', Rule::in(['hadir', 'alpa', 'izin', 'sakit', 'terlambat'])],
            'notes' => ['nullable', 'string'],
        ]);

        $attendance->update([
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->route('attendances.index')->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'Data absensi berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:attendances,id',
        ]);

        Attendance::whereIn('id', $request->ids)->delete();

        return redirect()->route('attendances.index')->with('success', count($request->ids) . ' data absensi berhasil dihapus!');
    }
}
