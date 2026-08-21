<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScheduleController extends Controller
{
    /**
     * Display schedule management page with tabs + grid.
     */
    public function index(Request $request)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();

        if (! $activeYear) {
            return view('schedules.index', [
                'schedules' => collect(),
                'activeYear' => null,
                'timeSlots' => collect(),
                'days' => [],
                'subjects' => collect(),
                'teachers' => collect(),
                'schedulesJson' => [],
                'teachersJson' => [],
                'timeSlotsJson' => [],
                'yearLabel' => 'Tidak ada tahun ajaran aktif',
            ]);
        }

        // Auto-create Schedule records for all classes that don't have one yet
        $allClasses = ClassRoom::where('academic_year_id', $activeYear->id)->get();
        foreach ($allClasses as $cr) {
            Schedule::firstOrCreate([
                'academic_year_id' => $activeYear->id,
                'class_id' => $cr->id,
            ], [
                'status' => 'draft',
            ]);
        }

        $schedules = Schedule::with(['classRoom'])
            ->where('academic_year_id', $activeYear->id)
            ->get()
            ->sortBy('classRoom.name');

        $timeSlots = TimeSlot::orderBy('sequence')->orderBy('start_time')->get();
        $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $teachers = Teacher::with('user', 'teachingLoads')->get()->sortBy('user.name');

        // Pre-process for JavaScript (avoid complex expressions in Blade)
        $schedulesJson = $schedules->map(function ($s) {
            return ['id' => $s->id, 'class_name' => $s->classRoom->name ?? 'Unknown', 'status' => $s->status, 'class_id' => $s->class_id];
        })->values();

        $teachersJson = $teachers->map(function ($t) {
            return [
                'id' => $t->id,
                'name' => $t->user->name,
                'subject_ids' => $t->teachingLoads->pluck('subject_id')->unique()->values(),
                'class_ids' => $t->teachingLoads->pluck('class_room_id')->unique()->values(),
                'loads' => $t->teachingLoads->map(function ($load) {
                    return [
                        'class_room_id' => $load->class_room_id,
                        'subject_id' => $load->subject_id,
                        'hours' => $load->hours
                    ];
                })->values(),
                'total_hours' => $t->teachingLoads->sum('hours'),
            ];
        })->values();

        $timeSlotsJson = $timeSlots->map(function ($s) {
            return [
                'id' => $s->id,
                'sequence' => $s->sequence,
                'start' => \Carbon\Carbon::parse($s->start_time)->format('H:i'),
                'end' => \Carbon\Carbon::parse($s->end_time)->format('H:i'),
                'label' => $s->label,
                'is_break' => $s->is_break,
            ];
        });

        $yearLabel = $activeYear->year_label . ' (Semester ' . $activeYear->semester . ')';

        // Pre-fetch all entries for the Master Grid
        $allEntries = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot', 'schedule.classRoom'])
            ->whereHas('schedule', function ($q) use ($activeYear) {
                $q->where('academic_year_id', $activeYear->id);
            })
            ->get();

        $mergeGroupIds = $allEntries->pluck('merge_group_id')->filter()->unique();
        $mergedPartners = [];
        if ($mergeGroupIds->isNotEmpty()) {
            foreach ($allEntries as $partner) {
                if ($partner->merge_group_id) {
                    $mergedPartners[$partner->merge_group_id][] = [
                        'schedule_id' => $partner->schedule_id,
                        'class_name' => $partner->schedule->classRoom->name ?? '?'
                    ];
                }
            }
        }

        $allGridData = [];
        $dayMapReverse = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];

        foreach ($allEntries as $entry) {
            $dayString = is_numeric($entry->day_of_week) ? ($dayMapReverse[$entry->day_of_week] ?? $entry->day_of_week) : $entry->day_of_week;
            $key = $dayString . '_' . $entry->time_slot_id . '_' . $entry->schedule_id;
            
            $partners = [];
            if ($entry->merge_group_id && isset($mergedPartners[$entry->merge_group_id])) {
                foreach ($mergedPartners[$entry->merge_group_id] as $p) {
                    if ($p['schedule_id'] != $entry->schedule_id) {
                        $partners[] = $p['class_name'];
                    }
                }
            }

            $allGridData[$key] = [
                'id' => $entry->id,
                'schedule_id' => $entry->schedule_id,
                'subject_id' => $entry->subject_id,
                'subject_name' => $entry->subject->name ?? '',
                'subject_code' => $entry->subject->code ?? '',
                'subject_color' => $entry->subject->color_hex ?? '#6366f1',
                'teacher_id' => $entry->teacher_id,
                'teacher_name' => $entry->teacher?->user?->name ?? '',
                'merge_group_id' => $entry->merge_group_id,
                'merged_classes' => $partners,
            ];
        }

        return view('schedules.index', compact('schedules', 'activeYear', 'timeSlots', 'days', 'subjects', 'teachers', 'schedulesJson', 'teachersJson', 'timeSlotsJson', 'yearLabel', 'allGridData'));
    }

    /**
     * AJAX: Get grid data for a specific schedule (class).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function gridData(Schedule $schedule)
    {
        $entries = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot'])
            ->where('schedule_id', $schedule->id)
            ->get();

        // Also get merged partner info
        $mergeGroupIds = $entries->pluck('merge_group_id')->filter()->unique();
        $mergedPartners = [];

        if ($mergeGroupIds->isNotEmpty()) {
            $partnerEntries = ScheduleEntry::with('schedule.classRoom')
                ->whereIn('merge_group_id', $mergeGroupIds)
                ->where('schedule_id', '!=', $schedule->id)
                ->get();

            foreach ($partnerEntries as $partner) {
                $mergedPartners[$partner->merge_group_id][] = $partner->schedule->classRoom->name ?? '?';
            }
        }

        $data = [];
        foreach ($entries as $entry) {
            $dayMapReverse = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
            $dayString = is_numeric($entry->day_of_week) ? ($dayMapReverse[$entry->day_of_week] ?? $entry->day_of_week) : $entry->day_of_week;
            $key = $dayString . '_' . $entry->time_slot_id;
            $partners = $entry->merge_group_id ? ($mergedPartners[$entry->merge_group_id] ?? []) : [];

            $data[$key] = [
                'id' => $entry->id,
                'schedule_id' => $entry->schedule_id,
                'subject_id' => $entry->subject_id,
                'subject_name' => $entry->subject->name ?? '',
                'subject_code' => $entry->subject->code ?? '',
                'subject_color' => $entry->subject->color_hex ?? '#6366f1',
                'teacher_id' => $entry->teacher_id,
                'teacher_name' => $entry->teacher?->user?->name ?? '',
                'merge_group_id' => $entry->merge_group_id,
                'merged_classes' => $partners,
            ];
        }

        return response()->json($data);
    }

    /**
     * AJAX: Save a single schedule entry (create or update).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveEntry(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'day_of_week' => 'required|string',
            'time_slot_id' => 'required|exists:time_slots,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'is_merger' => 'boolean',
            'partner_schedule_ids' => 'array',
            'partner_schedule_ids.*' => 'exists:schedules,id',
        ]);

        $mergeGroupId = null;

        // If merger, generate a merge_group_id
        if ($request->is_merger && ! empty($request->partner_schedule_ids)) {
            $mergeGroupId = Str::uuid()->toString();
        }

        $dayMap = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7];
        $dayValue = $dayMap[$request->day_of_week] ?? $request->day_of_week;

        // Upsert main entry
        $entry = ScheduleEntry::updateOrCreate(
            [
                'schedule_id' => $request->schedule_id,
                'day_of_week' => $dayValue,
                'time_slot_id' => $request->time_slot_id,
            ],
            [
                'subject_id' => $request->subject_id,
                'teacher_id' => $request->teacher_id,
                'merge_group_id' => $mergeGroupId,
            ]
        );

        // If merger, create entries for partner schedules too
        if ($mergeGroupId && ! empty($request->partner_schedule_ids)) {
            foreach ($request->partner_schedule_ids as $partnerScheduleId) {
                ScheduleEntry::updateOrCreate(
                    [
                        'schedule_id' => $partnerScheduleId,
                        'day_of_week' => $dayValue,
                        'time_slot_id' => $request->time_slot_id,
                    ],
                    [
                        'subject_id' => $request->subject_id,
                        'teacher_id' => $request->teacher_id,
                        'merge_group_id' => $mergeGroupId,
                    ]
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil disimpan!',
            'entry_id' => $entry->id,
        ]);
    }

    /**
     * AJAX: Delete a schedule entry (and all merged partners if applicable).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteEntry(ScheduleEntry $entry)
    {
        if ($entry->merge_group_id) {
            // Delete all entries in the same merge group
            ScheduleEntry::where('merge_group_id', $entry->merge_group_id)->delete();
        } else {
            $entry->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil dihapus!',
        ]);
    }

    /**
     * AJAX: Check if teacher has a conflict at a given day+time slot.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkConflict(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|string',
            'time_slot_id' => 'required|exists:time_slots,id',
            'exclude_entry_id' => 'nullable|string',
            'merge_group_id' => 'nullable|string',
        ]);

        $dayMap = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7];
        $dayValue = $dayMap[$request->day_of_week] ?? $request->day_of_week;

        $query = ScheduleEntry::with('schedule.classRoom', 'subject')
            ->where('teacher_id', $request->teacher_id)
            ->where('day_of_week', $dayValue)
            ->where('time_slot_id', $request->time_slot_id);

        if ($request->exclude_entry_id) {
            $query->where('id', '!=', $request->exclude_entry_id);
        }

        if ($request->merge_group_id) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('merge_group_id')
                  ->orWhere('merge_group_id', '!=', $request->merge_group_id);
            });
        }

        $conflicts = $query->get();

        if ($conflicts->isEmpty()) {
            return response()->json(['has_conflict' => false]);
        }

        $details = $conflicts->map(function ($entry) {
            return [
                'class_name' => $entry->schedule->classRoom->name ?? '?',
                'subject_name' => $entry->subject->name ?? '?',
            ];
        });

        return response()->json([
            'has_conflict' => true,
            'conflicts' => $details,
        ]);
    }

    /**
     * AJAX: Get occupied classes and teachers for a specific slot.
     */
    public function slotOccupied(Request $request)
    {
        $dayMap = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6, 'Sunday' => 7];
        $dayValue = $dayMap[$request->day_of_week] ?? $request->day_of_week;

        $query = ScheduleEntry::with(['schedule.classRoom', 'teacher.user', 'subject'])
            ->where('day_of_week', $dayValue)
            ->where('time_slot_id', $request->time_slot_id);
            
        if ($request->exclude_entry_id) {
            $query->where('id', '!=', $request->exclude_entry_id);
        }

        $entries = $query->get();

        $occupiedSchedules = [];
        $occupiedTeachers = [];

        foreach ($entries as $entry) {
            $desc = ($entry->subject->name ?? '') . ' oleh ' . ($entry->teacher->user->name ?? '');
            $occupiedSchedules[$entry->schedule_id] = $desc;
            
            if ($entry->teacher_id) {
                $teacherDesc = ($entry->subject->name ?? '') . ' di ' . ($entry->schedule->classRoom->name ?? '');
                $occupiedTeachers[$entry->teacher_id] = $teacherDesc;
            }
        }

        return response()->json([
            'schedules' => $occupiedSchedules,
            'teachers' => $occupiedTeachers
        ]);
    }

    public function create()
    {
        $academicYears = AcademicYear::where('is_active', true)->get();
        $classRooms = ClassRoom::all();

        return view('schedules.create', compact('academicYears', 'classRooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
        ]);

        $exists = Schedule::where('academic_year_id', $validated['academic_year_id'])
            ->where('class_id', $validated['class_id'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['class_id' => 'Jadwal untuk kelas ini pada tahun ajaran terpilih sudah ada.']);
        }

        Schedule::create([
            'academic_year_id' => $validated['academic_year_id'],
            'class_id' => $validated['class_id'],
            'status' => 'draft',
        ]);

        return redirect()->route('schedules.index')->with('success', 'Draf jadwal berhasil dibuat!');
    }

    public function show(Schedule $schedule)
    {
        return redirect()->route('schedules.index');
    }

    public function edit(Schedule $schedule)
    {
        return redirect()->route('schedules.index');
    }

    public function update(Request $request, Schedule $schedule)
    {
        if ($request->has('publish') && $request->publish == '1') {
            $schedule->update([
                'status' => 'published',
                'published_at' => now(),
                'published_by' => auth()->id(),
            ]);
            $msg = 'Jadwal berhasil dipublikasikan!';
        } else {
            $schedule->update(['status' => 'draft']);
            $msg = 'Status jadwal diperbarui!';
        }

        return redirect()->route('schedules.index')->with('success', $msg);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->entries()->delete();
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    private function getPreviewData()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        if (!$activeYear) return null;

        $schedules = Schedule::with(['classRoom'])->where('academic_year_id', $activeYear->id)->get()->sortBy('classRoom.name');
        $timeSlots = TimeSlot::orderBy('sequence')->orderBy('start_time')->get();
        // Use mapping consistent with DB
        $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $dayMapReverse = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];

        $allEntries = ScheduleEntry::with(['subject', 'teacher.user'])
            ->whereIn('schedule_id', $schedules->pluck('id'))
            ->get();
            
        $grid = [];
        $teacherGrid = [];
        foreach ($allEntries as $entry) {
            $dayString = is_numeric($entry->day_of_week) ? ($dayMapReverse[$entry->day_of_week] ?? $entry->day_of_week) : $entry->day_of_week;
            $grid[$dayString][$entry->time_slot_id][$entry->schedule_id] = $entry;
            $teacherGrid[$entry->teacher_id][$dayString][$entry->time_slot_id][] = $entry;
        }

        return compact('activeYear', 'schedules', 'timeSlots', 'days', 'grid', 'teacherGrid');
    }

    public function previewAll()
    {
        $data = $this->getPreviewData();
        if (!$data) return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        return view('schedules.preview-all', $data);
    }

    public function previewClass(\App\Models\ClassRoom $classRoom)
    {
        $data = $this->getPreviewData();
        if (!$data) return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        $schedule = $data['schedules']->firstWhere('class_id', $classRoom->id);
        if (!$schedule) return redirect()->back()->with('error', 'Jadwal kelas belum dibuat');
        return view('schedules.preview-class', array_merge($data, ['classRoom' => $classRoom, 'schedule' => $schedule]));
    }

    public function previewTeacher(\App\Models\Teacher $teacher)
    {
        $teacher->load('user');
        $data = $this->getPreviewData();
        if (!$data) return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        return view('schedules.preview-teacher', array_merge($data, ['teacher' => $teacher]));
    }

    public function previewClassPdf(\App\Models\ClassRoom $classRoom)
    {
        $data = $this->getPreviewData();
        if (!$data) return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        $schedule = $data['schedules']->firstWhere('class_id', $classRoom->id);
        if (!$schedule) return redirect()->back()->with('error', 'Jadwal kelas belum dibuat');
        
        $pdfData = array_merge($data, ['classRoom' => $classRoom, 'schedule' => $schedule]);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('schedules.pdf-class', $pdfData)->setPaper('a4', 'landscape');
        return $pdf->stream('Jadwal-Kelas-' . $classRoom->name . '.pdf');
    }

    public function previewTeacherPdf(\App\Models\Teacher $teacher)
    {
        $teacher->load('user');
        $data = $this->getPreviewData();
        if (!$data) return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        
        $pdfData = array_merge($data, ['teacher' => $teacher]);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('schedules.pdf-teacher', $pdfData)->setPaper('a4', 'landscape');
        return $pdf->stream('Jadwal-Guru-' . $teacher->user->name . '.pdf');
    }
}
