<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\AcademicYear;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ClassRoom::with(['academicYear', 'homeroomTeacher'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('major', 'like', "%{$search}%")
                ->orWhereHas('homeroomTeacher', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        $classRooms = $query->get();
        $academicYears = AcademicYear::latest('year_label')->get();

        if ($request->ajax()) {
            return view('class_rooms.partials.list', compact('classRooms'))->render();
        }

        return view('class_rooms.index', compact('classRooms', 'academicYears'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academicYears = AcademicYear::latest('year_label')->get();
        $teachers = Teacher::with('user')->get()->sortBy(function ($teacher) {
            return $teacher->user->name ?? '';
        });
        return view('class_rooms.create', compact('academicYears', 'teachers'));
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
            'academic_year_id' => 'Tahun Pelajaran',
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
            'academic_year_id' => 'required|exists:academic_years,id',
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
        $classRoom->load(['academicYear', 'homeroomTeacher.user', 'teachingLoads.teacher.user', 'teachingLoads.subject']);
        $students = $classRoom->students()->orderBy('full_name', 'asc')->get();

        $scheduleEntries = \App\Models\ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot'])
            ->whereHas('schedule', function ($q) use ($classRoom) {
                $q->where('class_id', $classRoom->id)
                  ->where('academic_year_id', $classRoom->academic_year_id);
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
        $academicYears = AcademicYear::latest('year_label')->get();
        $teachers = Teacher::with('user')->get()->sortBy(function ($teacher) {
            return $teacher->user->name ?? '';
        });
        return view('class_rooms.edit', compact('classRoom', 'academicYears', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassRoom $classRoom)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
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

        return redirect()->route('class-rooms.index')->with('success', count($request->ids) . ' kelas berhasil dihapus!');
    }
}
