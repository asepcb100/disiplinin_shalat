<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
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
            $query->whereHas('student', fn ($q) => $q->where('full_name', 'like', "%{$search}%"));
        }

        if ($status = $request->status) {
            $query->where('status', $status);
        }

        if ($classId = $request->class_id) {
            $query->where('class_id', $classId);
        }

        if (! $request->has('date_from') && ! $request->has('date_to') && ! $request->has('search')) {
            $request->merge(['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]);
        }

        if ($dateFrom = $request->date_from) {
            $query->where('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->date_to) {
            $query->where('date', '<=', $dateTo);
        }

        $attendances = $query->paginate(25)->withQueryString();
        $classRooms = ClassRoom::orderBy('grade')->orderBy('name')->get();
        $totalAttendances = Attendance::count();

        // Calculate unrecorded classes for today
        $todayStr = date('Y-m-d');
        $allClasses = ClassRoom::withCount('students')->orderBy('name')->get();
        $recordedClassIds = Attendance::where('date', $todayStr)->distinct()->pluck('class_id')->toArray();
        $unrecordedClasses = $allClasses->filter(function ($class) use ($recordedClassIds) {
            return ! in_array($class->id, $recordedClassIds);
        })->values();

        if ($request->ajax()) {
            return view('attendances.partials.list', compact('attendances'))->render();
        }

        return view('attendances.index', compact('attendances', 'classRooms', 'unrecordedClasses', 'totalAttendances'));
    }

    public function data(Request $request)
    {
        $query = Attendance::with(['student', 'classRoom', 'recorder'])
            ->orderByDesc('date')
            ->orderByDesc('created_at');

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('student', function ($sq) use ($search) {
                    $sq->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                })->orWhereHas('classRoom', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($classId = $request->class_id) {
            $query->where('class_id', $classId);
        }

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

        $data = $records->map(function ($rec) {
            $statusConfig = match (strtolower($rec->status)) {
                'hadir' => ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'dot' => 'bg-emerald-500'],
                'sakit' => ['bg' => 'bg-amber-50 text-amber-700 border-amber-100', 'dot' => 'bg-amber-500'],
                'izin' => ['bg' => 'bg-blue-50 text-blue-700 border-blue-100', 'dot' => 'bg-blue-500'],
                'alpa' => ['bg' => 'bg-rose-50 text-rose-700 border-rose-100', 'dot' => 'bg-rose-500'],
                default => ['bg' => 'bg-gray-50 text-gray-700 border-gray-100', 'dot' => 'bg-gray-400']
            };

            $statusBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border '.$statusConfig['bg'].'">'
                .'<span class="w-1.5 h-1.5 rounded-full '.$statusConfig['dot'].'"></span>'
                .ucfirst($rec->status)
                .'</span>';

            $studentHtml = '<div class="flex items-center gap-3">'
                .'<div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 font-black text-xs">'
                .strtoupper(substr($rec->student->full_name ?? 'S', 0, 1))
                .'</div>'
                .'<div>'
                .'<div class="font-bold text-xs text-gray-900 leading-tight">'.e($rec->student->full_name ?? '-').'</div>'
                .'<div class="text-[10px] font-bold text-gray-400 mt-0.5">NIS: '.e($rec->student->nis ?? '-').'</div>'
                .'</div>'
                .'</div>';

            $classHtml = '<span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-black text-xs">'
                .e($rec->classRoom->name ?? '-')
                .'</span>';

            $dateHtml = '<div class="font-bold text-xs text-gray-800">'.($rec->date ? $rec->date->translatedFormat('d M Y') : '-').'</div>';

            $recorderHtml = '<div class="text-xs font-bold text-gray-600">'.e($rec->recorder->name ?? '-').'</div>';

            $aksi = '<div class="flex items-center justify-center gap-1">'
                .'<a href="'.route('attendances.edit', $rec).'" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors" title="Edit Kehadiran">'
                .'<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>'
                .'</a>'
                .'<button type="button" onclick="confirmDeleteAttendance(\''.route('attendances.destroy', $rec->id).'\', \''.addslashes($rec->student->full_name ?? 'Siswa').'\')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus">'
                .'<svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>'
                .'</button>'
                .'</div>';

            $checkbox = '<input type="checkbox" value="'.$rec->id.'" class="attendance-select-row w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">';

            return [
                'id' => $rec->id,
                'checkbox' => $checkbox,
                'student' => $studentHtml,
                'class' => $classHtml,
                'date' => $dateHtml,
                'status' => $statusBadge,
                'recorder' => $recorderHtml,
                'aksi' => $aksi,
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $data,
        ]);
    }

    public function create()
    {
        $classRooms = ClassRoom::orderBy('grade')->orderBy('name')->get();
        $activePeriod = AcademicPeriod::current();

        return view('attendances.create', compact('classRooms', 'activePeriod') + [
            // Blade still reads $academicYear; converted in the view pass.
            'academicYear' => $activePeriod?->academicYear,
        ]);
    }

    public function studentsByClass(ClassRoom $classRoom): JsonResponse
    {
        $students = $classRoom->students()->orderBy('full_name')->get(['id', 'full_name']);

        return response()->json($students);
    }

    public function store(Request $request)
    {
        $activePeriod = AcademicPeriod::current();

        if ($request->has('records')) {
            $request->validate([
                'date' => ['required', 'date'],
                'records' => ['required', 'array', 'min:1'],
                'records.*.student_id' => ['required', 'exists:students,id'],
                'records.*.status' => ['required', Rule::in(['hadir', 'alpa', 'izin', 'sakit', 'terlambat'])],
            ]);

            if (! $activePeriod) {
                return redirect()->route('attendances.index')->with('error', 'Tidak ada semester aktif.');
            }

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
                        'academic_period_id' => $activePeriod->id,
                        'status' => $record['status'],
                        'recorded_by' => auth()->id(),
                    ]
                );
            }

            return redirect()->route('attendances.index')->with('success', count($request->records).' data absensi berhasil dicatat.');
        }

        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'date' => ['required', 'date'],
            'status' => ['required', Rule::in(['hadir', 'alpa', 'izin', 'sakit', 'terlambat'])],
            'notes' => ['nullable', 'string'],
        ]);

        if (! $activePeriod) {
            return redirect()->route('attendances.index')->with('error', 'Tidak ada semester aktif.');
        }

        $student = Student::findOrFail($request->student_id);

        Attendance::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'date' => $request->date,
                'time_slot_id' => null,
            ],
            [
                'class_id' => $student->class_id,
                'academic_period_id' => $activePeriod->id,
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

        return redirect()->route('attendances.index')->with('success', count($request->ids).' data absensi berhasil dihapus!');
    }
}
