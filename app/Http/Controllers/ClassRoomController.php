<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\ScheduleEntry;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $totalClasses = ClassRoom::count();
        $totalStudents = Student::count();
        $academicPeriods = AcademicPeriod::with('academicYear')->orderByDesc('start_date')->get();
        $grades = ClassRoom::distinct()->orderBy('grade')->pluck('grade');
        $isAdmin = auth()->user()->hasRole('admin');

        return view('class_rooms.index', compact('totalClasses', 'totalStudents', 'academicPeriods', 'grades', 'isAdmin') + [
            // Blade compatibility for academic years
            'academicYears' => $academicPeriods,
        ]);
    }

    /**
     * Server-side DataTables endpoint for class rooms.
     */
    public function data(Request $request)
    {
        $query = ClassRoom::with(['academicPeriod.academicYear', 'homeroomTeacher.user'])
            ->withCount('students');

        $totalRecords = ClassRoom::count();

        // Search filter
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('major', 'like', "%{$searchValue}%")
                    ->orWhere('grade', 'like', "%{$searchValue}%")
                    ->orWhereHas('homeroomTeacher.user', function ($tq) use ($searchValue) {
                        $tq->where('name', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('homeroomTeacher', function ($tq) use ($searchValue) {
                        $tq->where('name', 'like', "%{$searchValue}%");
                    });
            });
        }

        // Filter Grade
        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        // Filter Shift
        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }

        // Filter Academic Period
        if ($request->filled('academic_period_id')) {
            $query->where('academic_period_id', $request->academic_period_id);
        }

        $filteredRecords = (clone $query)->count();

        $isAdmin = auth()->user()->hasRole('admin');

        // Order
        if ($request->has('order.0.column')) {
            $colIdx = intval($request->input('order.0.column'));
            $colDir = $request->input('order.0.dir', 'asc') === 'desc' ? 'desc' : 'asc';
            $colShift = $isAdmin ? 1 : 0;

            if ($colIdx === (1 + $colShift)) {
                $query->orderBy('name', $colDir);
            } elseif ($colIdx === (2 + $colShift)) {
                $query->orderBy('grade', $colDir);
            } elseif ($colIdx === (3 + $colShift)) {
                $query->orderBy('shift', $colDir);
            } elseif ($colIdx === (4 + $colShift)) {
                $query->orderBy('homeroom_teacher_id', $colDir);
            } elseif ($colIdx === (5 + $colShift)) {
                $query->orderBy('students_count', $colDir);
            } else {
                $query->orderBy('grade', 'asc')->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('grade', 'asc')->orderBy('name', 'asc');
        }

        // Pagination
        if ($request->has('start') && $request->input('length') != -1) {
            $query->skip(max(0, intval($request->input('start'))))
                ->take(max(1, intval($request->input('length', 20))));
        }

        $classRooms = $query->get();

        $data = [];
        $start = max(0, intval($request->input('start', 0)));

        foreach ($classRooms as $index => $class) {
            $displayIndex = $start + $index + 1;
            $showUrl = route('class-rooms.show', $class);
            $editUrl = route('class-rooms.edit', $class);
            $destroyUrl = route('class-rooms.destroy', $class);
            $csrf = csrf_token();

            // Checkbox
            $checkboxHtml = $isAdmin ? '
                <div class="flex items-center justify-center">
                    <input type="checkbox" value="'.$class->id.'" class="class-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                </div>
            ' : '';

            // No
            $noHtml = '<span class="text-[11px] font-bold text-gray-400">'.$displayIndex.'</span>';

            // Nama Kelas + Subtitle Jurusan
            $nameHtml = '
                <div class="min-w-0">
                    <a href="'.$showUrl.'" class="text-xs font-black text-gray-900 hover:text-blue-600 transition-colors block truncate">
                        '.e($class->name).'
                    </a>
                    <div class="text-[10px] font-semibold text-gray-400 mt-0.5">
                        '.($class->major ? e($class->major).' &bull; ' : '').'Kapasitas: <span class="font-bold text-gray-600">'.$class->capacity.'</span>
                    </div>
                </div>
            ';

            // Tingkat / Grade
            $gradeHtml = '
                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-black bg-blue-50 text-blue-700">
                    Kelas '.e($class->grade).'
                </span>
            ';

            // Shift Absensi
            $shift = $class->shift ?? 'full';
            $shiftHtml = match ($shift) {
                'pagi' => '<span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10.5px] font-black bg-amber-50 text-amber-700">Absensi Pagi</span>',
                'sore' => '<span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10.5px] font-black bg-indigo-50 text-indigo-700">Absensi Sore</span>',
                default => '<span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[10.5px] font-black bg-emerald-50 text-emerald-700">Absensi Full</span>',
            };

            // Wali Kelas
            $teacherName = $class->homeroomTeacher?->user?->name ?? ($class->homeroomTeacher?->name ?? null);
            $teacherHtml = $teacherName ? '
                <div class="text-xs font-bold text-gray-800 truncate">'.e($teacherName).'</div>
            ' : '<span class="text-xs text-gray-400 italic">Belum Ada Wali</span>';

            // Count Siswa
            $count = $class->students_count;
            $countColor = $count >= $class->capacity ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-800';

            $countHtml = '
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-black '.$countColor.'">
                        <svg class="w-3.5 h-3.5 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                        '.$count.' Siswa
                    </span>
                    <span class="text-[10px] font-bold text-gray-400">/ '.$class->capacity.'</span>
                </div>
            ';

            // Aksi
            $actions = '
                <div class="flex items-center justify-end gap-1">
                    <a href="'.$showUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-colors" title="Lihat Detail Kelas">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
            ';

            if ($isAdmin) {
                $actions .= '
                    <a href="'.$editUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Edit Data Kelas">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </a>
                    <form action="'.$destroyUrl.'" method="POST" class="inline" id="delete-form-class-'.$class->id.'">
                        <input type="hidden" name="_token" value="'.$csrf.'">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="button" onclick="confirmDeleteClass(\'delete-form-class-'.$class->id.'\', \''.e(addslashes($class->name)).'\')" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus Kelas">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                ';
            }
            $actions .= '</div>';

            $row = [];
            if ($isAdmin) {
                $row[] = $checkboxHtml;
            }
            $row[] = $noHtml;
            $row[] = $nameHtml;
            $row[] = $gradeHtml;
            $row[] = $shiftHtml;
            $row[] = $teacherHtml;
            $row[] = $countHtml;
            $row[] = $actions;

            $data[] = $row;
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academicPeriods = AcademicPeriod::with('academicYear')->orderByDesc('start_date')->get();
        $teachers = Teacher::with('user')->get()->sortBy(function ($teacher) {
            return $teacher->user->name ?? '';
        });

        return view('class_rooms.create', compact('academicPeriods', 'teachers') + [
            // Blade still reads $academicYears; converted in the view pass.
            'academicYears' => $academicPeriods,
        ]);
    }

    private function getValidationMessages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka.',
            'exists' => ':attribute yang dipilih tidak valid.',
        ];
    }

    private function getValidationAttributes()
    {
        return [
            'academic_period_id' => 'Semester',
            'homeroom_teacher_id' => 'Wali Kelas',
            'name' => 'Nama Kelas',
            'grade' => 'Tingkat Kelas',
            'major' => 'Jurusan',
            'capacity' => 'Kapasitas',
            'shift' => 'Shift Absensi',
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_period_id' => 'required|uuid|exists:academic_periods,id',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
            'name' => 'required|string|max:50',
            'grade' => 'required|integer|min:1|max:13',
            'major' => 'nullable|string|max:50',
            'capacity' => 'required|integer|min:1',
            'shift' => 'required|in:full,pagi,sore',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        ClassRoom::create($validated);

        return redirect()->route('class-rooms.index')->with('success', 'Data kelas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassRoom $classRoom)
    {
        $classRoom->load(['academicPeriod.academicYear', 'homeroomTeacher.user', 'teachingLoads.teacher.user', 'teachingLoads.subject']);
        $students = $classRoom->students()->orderBy('full_name', 'asc')->get();

        $scheduleEntries = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot'])
            ->whereHas('schedule', function ($q) use ($classRoom) {
                $q->where('class_id', $classRoom->id)
                    ->where('academic_period_id', $classRoom->academic_period_id);
            })
            ->join('time_slots', 'time_slots.id', '=', 'schedule_entries.time_slot_id')
            ->select('schedule_entries.*')
            ->orderBy('schedule_entries.day_of_week')
            ->orderBy('time_slots.sequence')
            ->get();

        $teachers = $scheduleEntries->groupBy('teacher_id')->map(function ($entries, $teacherId) {
            $teacher = $entries->first()->teacher;

            return [
                'teacher' => $teacher,
                'subjects' => $entries->pluck('subject.name')->unique()->filter()->values(),
            ];
        })->values();

        return view('class_rooms.show', compact('classRoom', 'students', 'scheduleEntries', 'teachers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassRoom $classRoom)
    {
        $academicPeriods = AcademicPeriod::with('academicYear')->orderByDesc('start_date')->get();
        $teachers = Teacher::with('user')->get()->sortBy(function ($teacher) {
            return $teacher->user->name ?? '';
        });

        return view('class_rooms.edit', compact('classRoom', 'academicPeriods', 'teachers') + [
            // Blade still reads $academicYears; converted in the view pass.
            'academicYears' => $academicPeriods,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassRoom $classRoom)
    {
        $validated = $request->validate([
            'academic_period_id' => 'required|uuid|exists:academic_periods,id',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
            'name' => 'required|string|max:50',
            'grade' => 'required|integer|min:1|max:13',
            'major' => 'nullable|string|max:50',
            'capacity' => 'required|integer|min:1',
            'shift' => 'required|in:full,pagi,sore',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        $classRoom->update($validated);

        return redirect()->route('class-rooms.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();

        return redirect()->route('class-rooms.index')->with('success', 'Data kelas berhasil dihapus!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'uuid',
        ]);

        ClassRoom::whereIn('id', $request->ids)->delete();

        return redirect()->route('class-rooms.index')->with('success', count($request->ids).' kelas berhasil dihapus!');
    }
}
