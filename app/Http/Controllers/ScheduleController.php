<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Schedule;
use App\Models\ScheduleEntry;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TimeSlot;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ScheduleController extends Controller
{
    /**
     * Display schedule management page with tabs + grid.
     */
    public function index(Request $request)
    {
        $activePeriod = AcademicPeriod::current();

        if (! $activePeriod) {
            return view('schedules.index', [
                'schedules' => collect(),
                'activePeriod' => null,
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
        $allClasses = ClassRoom::where('academic_period_id', $activePeriod->id)->get();
        foreach ($allClasses as $cr) {
            Schedule::firstOrCreate([
                'academic_period_id' => $activePeriod->id,
                'class_id' => $cr->id,
            ], [
                'status' => 'draft',
            ]);
        }

        $schedules = Schedule::with(['classRoom'])
            ->where('academic_period_id', $activePeriod->id)
            ->get()
            ->sortBy('classRoom.name');

        $timeSlots = TimeSlot::orderBy('sequence')->orderBy('start_time')->get();
        $days = Teacher::SCHEDULE_DAYS;
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        $teachers = Teacher::with('user')->get()->sortBy('user.name');

        // Pre-process for JavaScript (avoid complex expressions in Blade)
        $schedulesJson = $schedules->map(function ($s) {
            return ['id' => $s->id, 'class_name' => $s->classRoom->name ?? 'Unknown', 'status' => $s->status, 'class_id' => $s->class_id];
        })->values();

        $teachersJson = $teachers->map(function (Teacher $t) use ($activePeriod) {
            $totalHours = $t->weeklyTeachingHours($activePeriod);
            $scheduledHours = $t->scheduledWeeklyHours($activePeriod);

            return [
                'id' => $t->id,
                'name' => $t->user->name,
                'loads' => $t->teachingLoadBreakdown($activePeriod)->values(),
                'total_hours' => $totalHours,
                'scheduled_hours' => $scheduledHours,
                'remaining_hours' => $totalHours - $scheduledHours,
            ];
        })->values();

        $timeSlotsJson = $timeSlots->map(function ($s) {
            return [
                'id' => $s->id,
                'sequence' => $s->sequence,
                'start' => Carbon::parse($s->start_time)->format('H:i'),
                'end' => Carbon::parse($s->end_time)->format('H:i'),
                'label' => $s->label,
                'is_break' => $s->is_break,
            ];
        });

        $yearLabel = $activePeriod->academicYear->year_label.' (Semester '.$activePeriod->semester.')';

        $grid = $this->buildMasterGrid($activePeriod);

        return view('schedules.index', compact('schedules', 'activePeriod', 'timeSlots', 'days', 'subjects', 'teachers', 'schedulesJson', 'teachersJson', 'timeSlotsJson', 'yearLabel') + [
            // Blade still reads $activeYear for the year label; the owning agent
            // switches the view over to the period.
            'activeYear' => $activePeriod->academicYear,
        ] + $grid);
    }

    /**
     * Build the master grid payload: entries keyed by day, time slot and schedule,
     * together with the detected scheduling conflicts.
     *
     * @return array{allGridData: array<string, array<string, mixed>>, conflicts: array<int, string>}
     */
    private function buildMasterGrid(?AcademicPeriod $activePeriod): array
    {
        if (! $activePeriod) {
            return ['allGridData' => [], 'conflicts' => []];
        }

        $allEntries = ScheduleEntry::with(['subject', 'teacher.user', 'timeSlot', 'schedule.classRoom'])
            ->whereHas('schedule', fn ($query) => $query->where('academic_period_id', $activePeriod->id))
            ->get();

        $mergedPartners = [];
        foreach ($allEntries as $partner) {
            if ($partner->merge_group_id) {
                $mergedPartners[$partner->merge_group_id][] = [
                    'schedule_id' => $partner->schedule_id,
                    'class_name' => $partner->schedule->classRoom->name ?? '?',
                ];
            }
        }

        $allGridData = [];
        $conflicts = [];

        foreach ($allEntries as $entry) {
            $dayString = Teacher::scheduleDayKey($entry->day_of_week) ?? $entry->day_of_week;
            $key = $dayString.'_'.$entry->time_slot_id.'_'.$entry->schedule_id;

            $partners = [];
            if ($entry->merge_group_id && isset($mergedPartners[$entry->merge_group_id])) {
                foreach ($mergedPartners[$entry->merge_group_id] as $p) {
                    if ($p['schedule_id'] != $entry->schedule_id) {
                        $partners[] = $p['class_name'];
                    }
                }
            }

            $hasConflict = $this->hasTeacherConflict($entry, $allEntries);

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
                'has_conflict' => $hasConflict,
            ];

            if ($hasConflict) {
                $conflicts[] = $this->conflictMessage($entry, $allEntries);
            }
        }

        return compact('allGridData', 'conflicts');
    }

    /**
     * Whether the entry shares a day, time slot and teacher with another class.
     *
     * @param  Collection<int, ScheduleEntry>  $allEntries
     */
    private function hasTeacherConflict(ScheduleEntry $entry, $allEntries): bool
    {
        if (! $entry->teacher_id) {
            return false;
        }

        return $allEntries->contains(fn (ScheduleEntry $other) => $this->clashesWith($entry, $other));
    }

    /**
     * Two entries clash when they share a day, time slot and teacher while
     * belonging to different classes. Merge group partners never clash.
     */
    private function clashesWith(ScheduleEntry $entry, ScheduleEntry $other): bool
    {
        if ($other->id === $entry->id) {
            return false;
        }

        if ($other->teacher_id !== $entry->teacher_id) {
            return false;
        }

        if ($other->time_slot_id !== $entry->time_slot_id) {
            return false;
        }

        if ((int) $other->day_of_week !== (int) $entry->day_of_week) {
            return false;
        }

        if ($entry->merge_group_id && $entry->merge_group_id === $other->merge_group_id) {
            return false;
        }

        return true;
    }

    /**
     * @param  Collection<int, ScheduleEntry>  $allEntries
     */
    private function conflictMessage(ScheduleEntry $entry, $allEntries): string
    {
        $clashing = $allEntries->first(fn (ScheduleEntry $other) => $this->clashesWith($entry, $other));

        $dayKey = Teacher::scheduleDayKey($entry->day_of_week);
        $dayLabel = $dayKey ? (Teacher::SCHEDULE_DAYS[$dayKey] ?? $dayKey) : $entry->day_of_week;
        $timeRange = $entry->timeSlot
            ? Carbon::parse($entry->timeSlot->start_time)->format('H:i').'-'.Carbon::parse($entry->timeSlot->end_time)->format('H:i')
            : '';

        return sprintf(
            '%s & %s taught by %s at %s %s',
            $entry->schedule->classRoom->name ?? '?',
            $clashing?->schedule->classRoom->name ?? '?',
            $entry->teacher?->user->name ?? '-',
            $dayLabel,
            $timeRange
        );
    }

    /**
     * AJAX: Get grid data for a specific schedule (class).
     *
     * @return JsonResponse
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
            $key = $dayString.'_'.$entry->time_slot_id;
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
     * @return JsonResponse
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
     * AJAX: Move an existing schedule entry to another day and/or time slot.
     *
     * A merged entry moves together with every partner in its merge group.
     *
     * @return JsonResponse
     */
    public function moveEntry(Request $request)
    {
        $validated = $request->validate([
            'entry_id' => 'required|exists:schedule_entries,id',
            'day_of_week' => 'required|string',
            'time_slot_id' => 'required|exists:time_slots,id',
        ]);

        $timeSlot = TimeSlot::findOrFail($validated['time_slot_id']);

        if ($timeSlot->is_break) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa memindahkan jadwal ke jam istirahat.',
            ], 422);
        }

        $dayNumber = Teacher::scheduleDayNumber($validated['day_of_week']);

        if ($dayNumber === null) {
            return response()->json([
                'success' => false,
                'message' => 'Hari tersebut tidak tersedia pada grid jadwal.',
            ], 422);
        }

        $entry = ScheduleEntry::with('schedule')->findOrFail($validated['entry_id']);

        $moving = $entry->merge_group_id
            ? ScheduleEntry::where('merge_group_id', $entry->merge_group_id)->get()
            : collect([$entry]);

        $occupied = ScheduleEntry::whereIn('schedule_id', $moving->pluck('schedule_id'))
            ->where('day_of_week', $dayNumber)
            ->where('time_slot_id', $timeSlot->id)
            ->when(
                $entry->merge_group_id,
                fn ($query) => $query->where(fn ($groupQuery) => $groupQuery
                    ->whereNull('merge_group_id')
                    ->orWhere('merge_group_id', '!=', $entry->merge_group_id))
            )
            ->exists();

        if ($occupied) {
            return response()->json([
                'success' => false,
                'message' => 'Slot tersebut sudah terisi pada kelas yang sama.',
            ], 422);
        }

        foreach ($moving as $movingEntry) {
            $movingEntry->update([
                'day_of_week' => $dayNumber,
                'time_slot_id' => $timeSlot->id,
            ]);
        }

        $activePeriod = AcademicPeriod::current();

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil dipindahkan!',
            'moved_count' => $moving->count(),
        ] + $this->buildMasterGrid($activePeriod));
    }

    /**
     * AJAX: Delete a schedule entry (and all merged partners if applicable).
     *
     * @return JsonResponse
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
     * @return JsonResponse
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
            $desc = ($entry->subject->name ?? '').' oleh '.($entry->teacher->user->name ?? '');
            $occupiedSchedules[$entry->schedule_id] = $desc;

            if ($entry->teacher_id) {
                $teacherDesc = ($entry->subject->name ?? '').' di '.($entry->schedule->classRoom->name ?? '');
                $occupiedTeachers[$entry->teacher_id] = $teacherDesc;
            }
        }

        return response()->json([
            'schedules' => $occupiedSchedules,
            'teachers' => $occupiedTeachers,
        ]);
    }

    public function create()
    {
        $academicPeriods = AcademicPeriod::with('academicYear')
            ->orderByDesc('start_date')
            ->get();
        $classRooms = ClassRoom::all();

        return view('schedules.create', [
            'academicPeriods' => $academicPeriods,
            // The create blade still loops $academicYears; the owning agent
            // switches it over to $academicPeriods.
            'academicYears' => $academicPeriods,
            'classRooms' => $classRooms,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_period_id' => 'required|exists:academic_periods,id',
            'class_id' => 'required|exists:classes,id',
        ]);

        $exists = Schedule::where('academic_period_id', $validated['academic_period_id'])
            ->where('class_id', $validated['class_id'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['class_id' => 'Jadwal untuk kelas ini pada tahun ajaran terpilih sudah ada.']);
        }

        Schedule::create([
            'academic_period_id' => $validated['academic_period_id'],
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
        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return null;
        }

        $schedules = Schedule::with(['classRoom'])->where('academic_period_id', $activePeriod->id)->get()->sortBy('classRoom.name');
        $timeSlots = TimeSlot::orderBy('sequence')->orderBy('start_time')->get();
        $days = Teacher::SCHEDULE_DAYS;

        $allEntries = ScheduleEntry::with(['subject', 'teacher.user'])
            ->whereIn('schedule_id', $schedules->pluck('id'))
            ->get();

        $grid = [];
        $teacherGrid = [];
        foreach ($allEntries as $entry) {
            $dayString = Teacher::scheduleDayKey($entry->day_of_week);
            if ($dayString === null) {
                continue;
            }
            $grid[$dayString][$entry->time_slot_id][$entry->schedule_id] = $entry;
            $teacherGrid[$entry->teacher_id][$dayString][$entry->time_slot_id][] = $entry;
        }

        return [
            'activePeriod' => $activePeriod,
            // The preview blades still read $activeYear; the owning agent
            // switches them over to the period.
            'activeYear' => $activePeriod->academicYear,
            'schedules' => $schedules,
            'timeSlots' => $timeSlots,
            'days' => $days,
            'grid' => $grid,
            'teacherGrid' => $teacherGrid,
        ];
    }

    public function previewAll()
    {
        $data = $this->getPreviewData();
        if (! $data) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        }

        return view('schedules.preview-all', $data);
    }

    public function previewClass(ClassRoom $classRoom)
    {
        $data = $this->getPreviewData();
        if (! $data) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        }
        $schedule = $data['schedules']->firstWhere('class_id', $classRoom->id);
        if (! $schedule) {
            return redirect()->back()->with('error', 'Jadwal kelas belum dibuat');
        }

        return view('schedules.preview-class', array_merge($data, ['classRoom' => $classRoom, 'schedule' => $schedule]));
    }

    public function previewTeacher(Teacher $teacher)
    {
        $teacher->load('user');
        $data = $this->getPreviewData();
        if (! $data) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        }

        return view('schedules.preview-teacher', array_merge($data, ['teacher' => $teacher]));
    }

    public function previewClassPdf(ClassRoom $classRoom)
    {
        $data = $this->getPreviewData();
        if (! $data) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        }
        $schedule = $data['schedules']->firstWhere('class_id', $classRoom->id);
        if (! $schedule) {
            return redirect()->back()->with('error', 'Jadwal kelas belum dibuat');
        }

        $pdfData = array_merge($data, ['classRoom' => $classRoom, 'schedule' => $schedule]);
        $pdf = Pdf::loadView('schedules.pdf-class', $pdfData)->setPaper('a4', 'landscape');

        return $pdf->stream('Jadwal-Kelas-'.$classRoom->name.'.pdf');
    }

    public function previewTeacherPdf(Teacher $teacher)
    {
        $teacher->load('user');
        $data = $this->getPreviewData();
        if (! $data) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif');
        }

        $pdfData = array_merge($data, ['teacher' => $teacher]);
        $pdf = Pdf::loadView('schedules.pdf-teacher', $pdfData)->setPaper('a4', 'landscape');

        return $pdf->stream('Jadwal-Guru-'.$teacher->user->name.'.pdf');
    }
}
