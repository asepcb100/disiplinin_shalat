<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Assignment;
use App\Models\ClassRoom;
use App\Models\JournalAttendance;
use App\Models\ScheduleEntry;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeachingJournal;
use App\Models\TimeSlot;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeachingJournalController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isTeacher = $user->hasRole('teacher') || $user->hasRole('Guru Piket') || $user->hasRole('walikelas');
        $isAdmin = $user->hasRole('admin') || $user->hasRole('administrator');

        $journalQuery = TeachingJournal::query();
        if ($isTeacher && ! $isAdmin) {
            $journalQuery->where('teacher_id', $user->teacher->id ?? null);
        }
        $totalJournals = $journalQuery->count();

        return view('teaching-journals.index', compact('isTeacher', 'isAdmin', 'totalJournals'));
    }

    public function data(Request $request)
    {
        $user = auth()->user();
        $isTeacher = $user->hasRole('teacher') || $user->hasRole('Guru Piket') || $user->hasRole('walikelas');
        $isAdmin = $user->hasRole('admin') || $user->hasRole('administrator');

        $query = TeachingJournal::with(['teacher.user', 'classRoom', 'subject', 'timeSlot', 'attendances', 'assignments']);

        if ($isTeacher && ! $isAdmin) {
            $query->where('teacher_id', $user->teacher->id ?? null);
        }

        if ($teacherId = $request->input('teacher_id')) {
            $query->where('teacher_id', $teacherId);
        }

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('teacher.user', function ($qUser) use ($search) {
                    $qUser->where('name', 'like', "%{$search}%");
                })->orWhereHas('subject', function ($qSubject) use ($search) {
                    $qSubject->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($dateFrom = $request->date_from) {
            $query->whereDate('date', '>=', $dateFrom);
        }
        if ($dateTo = $request->date_to) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $total = (clone $query)->count();

        $query->orderBy('date', 'desc')->orderBy('created_at', 'desc');

        $records = $query
            ->skip($request->input('start', 0))
            ->take($request->input('length', 25))
            ->get();

        $data = $records->map(function ($record) use ($isAdmin, $user) {
            $tugasHtml = $record->assignments->count() > 0
                ? '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-orange-50 text-orange-600 text-[10px] font-black uppercase tracking-wider">Ada Tugas</span>'
                : '<span class="text-gray-400 text-xs">-</span>';

            $aksi = '<div class="flex items-center justify-center gap-1">';
            $aksi .= '<a href="'.route('teaching-journals.export-pdf', $record->id).'" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-rose-50 hover:text-rose-600 transition-colors" title="Export PDF"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></a>';
            $aksi .= '<a href="'.route('teaching-journals.show', $record->id).'" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors" title="Lihat Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></a>';

            if ($isAdmin || $record->teacher_id == ($user->teacher->id ?? null)) {
                $aksi .= '<a href="'.route('teaching-journals.edit', $record->id).'" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-emerald-50 hover:text-emerald-600 transition-colors" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></a>';
                $aksi .= '<button type="button" onclick="confirmDeleteJournal(\''.route('teaching-journals.destroy', $record->id).'\')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus"><svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>';
            }
            $aksi .= '</div>';

            $kelasHtml = '<span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-black text-xs">'.e($record->classRoom->name ?? '-').'</span>';
            $mapelHtml = '<span class="font-extrabold text-gray-900 text-xs">'.e($record->subject->name ?? '-').'</span>';

            return [
                'id' => $record->id,
                'tanggal' => '<div class="font-bold text-gray-900 text-xs">'.Carbon::parse($record->date)->translatedFormat('d M Y').'</div><div class="text-[10px] font-bold text-purple-600 mt-0.5">Jam ke-'.($record->timeSlot->sequence ?? '-').'</div>',
                'guru' => '<div class="font-bold text-gray-900 text-xs">'.e($record->teacher->user->name ?? '-').'</div>',
                'kelas' => $kelasHtml,
                'mapel' => $mapelHtml,
                'materi' => '<div class="text-xs text-gray-600 font-medium line-clamp-2 max-w-xs" title="'.e($record->materi).'">'.e($record->materi).'</div>',
                'tugas' => $tugasHtml,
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

    public function create(Request $request)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        if (! $teacher) {
            return redirect()->route('dashboard')->with('error', 'Akun Anda tidak terkait dengan data guru.');
        }

        $activePeriod = AcademicPeriod::current();
        if (! $activePeriod) {
            return redirect()->route('teaching-journals.index')->with('error', 'Tidak ada semester aktif.');
        }

        $today = Carbon::now();
        $dayOfWeek = match (strtolower($today->locale('en')->dayName)) {
            'monday' => 1, 'tuesday' => 2, 'wednesday' => 3, 'thursday' => 4, 'friday' => 5, 'saturday' => 6, default => 0,
        };

        if ($request->has('schedule_id')) {
            $requestedSchedule = ScheduleEntry::find($request->schedule_id);
            if ($requestedSchedule) {
                $dayOfWeek = $requestedSchedule->day_of_week;
                // Geser tanggal form ke hari yang sesuai di minggu ini jika perlu
                $today = Carbon::now()->startOfWeek()->addDays($dayOfWeek - 1);
            }
        }

        // Get schedules for the relevant day
        $schedules = ScheduleEntry::with(['subject', 'schedule.classRoom', 'timeSlot'])
            ->whereHas('schedule', fn ($q) => $q->where('academic_period_id', $activePeriod->id))
            ->where('teacher_id', $teacher->id)
            ->where('day_of_week', $dayOfWeek)
            ->get()
            ->sortBy('timeSlot.sequence');

        $classes = ClassRoom::where('academic_period_id', $activePeriod->id)->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $timeSlots = TimeSlot::orderBy('sequence')->get();

        return view('teaching-journals.create', compact('teacher', 'schedules', 'classes', 'subjects', 'timeSlots', 'activePeriod', 'today') + [
            // Blade still reads $activeYear for the year label; the owning
            // agent switches the view over to the period.
            'activeYear' => $activePeriod->academicYear,
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $teacher = $user->teacher;

        $request->validate([
            'date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'time_slot_id' => 'nullable|exists:time_slots,id',
            'schedule_entry_id' => 'nullable|exists:schedule_entries,id',
            'materi' => 'required|string',
            'standar_kompetensi' => 'nullable|string',
            'kompetensi_dasar' => 'nullable|string',
            'catatan' => 'nullable|string',
            // Attendances
            'attendances' => 'nullable|array',
            'attendances.*' => 'in:hadir,izin,sakit,alpa',
            // Assignment
            'has_assignment' => 'nullable|boolean',
            'assignment_type' => 'required_if:has_assignment,1|in:individu,kelompok',
            'assignment_title' => 'required_if:has_assignment,1|nullable|string|max:200',
            'assignment_description' => 'nullable|string',
            'assignment_group_notes' => 'nullable|string',
            'assignment_due_date' => 'nullable|date',
            'assignment_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,rar|max:5120', // 5MB max
        ]);

        $activePeriod = AcademicPeriod::current();

        if (! $activePeriod) {
            return back()->with('error', 'Tidak ada semester aktif.')->withInput();
        }

        DB::beginTransaction();
        try {
            // Create Journal
            $journal = TeachingJournal::create([
                'schedule_entry_id' => $request->schedule_entry_id,
                'teacher_id' => $teacher->id,
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'academic_period_id' => $activePeriod->id,
                'time_slot_id' => $request->time_slot_id,
                'date' => $request->date,
                'standar_kompetensi' => $request->standar_kompetensi,
                'kompetensi_dasar' => $request->kompetensi_dasar,
                'materi' => $request->materi,
                'catatan' => $request->catatan,
            ]);

            // Create Attendances for all students in the class
            $students = Student::where('class_id', $request->class_id)->get();
            $attendanceData = [];

            $inputAttendances = $request->input('attendances', []);

            foreach ($students as $student) {
                $status = $inputAttendances[$student->id] ?? 'hadir';

                $attendanceData[] = [
                    'id' => (string) Str::uuid(),
                    'teaching_journal_id' => $journal->id,
                    'student_id' => $student->id,
                    'status' => $status,
                    'notes' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (count($attendanceData) > 0) {
                JournalAttendance::insert($attendanceData);
            }

            // Create Assignment if has_assignment
            if ($request->input('has_assignment')) {
                $attachmentPath = null;
                if ($request->hasFile('assignment_file')) {
                    $attachmentPath = $request->file('assignment_file')->store('assignments', 'public');
                }

                Assignment::create([
                    'teaching_journal_id' => $journal->id,
                    'type' => $request->assignment_type,
                    'title' => $request->assignment_title,
                    'description' => $request->assignment_description,
                    'group_notes' => $request->assignment_type === 'kelompok' ? $request->assignment_group_notes : null,
                    'due_date' => $request->assignment_due_date,
                    'attachment_path' => $attachmentPath,
                ]);
            }

            DB::commit();

            return redirect()->route('teaching-journals.index')->with('success', 'Jurnal mengajar berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage())->withInput();
        }
    }

    public function show(TeachingJournal $teachingJournal)
    {
        $teachingJournal->load(['teacher.user', 'classRoom', 'subject', 'timeSlot', 'attendances.student', 'assignments']);

        return view('teaching-journals.show', compact('teachingJournal'));
    }

    public function exportPdf(TeachingJournal $teachingJournal)
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('administrator');

        if (! $isAdmin && $teachingJournal->teacher_id !== ($user->teacher->id ?? null)) {
            abort(403, 'Unauthorized action.');
        }

        $teachingJournal->load(['teacher.user', 'classRoom', 'subject', 'timeSlot', 'attendances.student', 'assignments']);
        $schoolProfile = SchoolProfile::current();
        $activePeriod = AcademicPeriod::current();

        $pdf = Pdf::loadView('teaching-journals.pdf-single', compact('teachingJournal', 'schoolProfile', 'activePeriod') + [
            // Blade still reads $activeYear for the year label; the owning
            // agent switches the view over to the period.
            'activeYear' => $activePeriod?->academicYear,
        ])->setPaper('a4', 'portrait');

        $filename = 'Jurnal-Mengajar-'.$teachingJournal->date->format('Y-m-d').'-'.Str::slug($teachingJournal->subject->name ?? 'mapel').'.pdf';

        return $pdf->download($filename);
    }

    public function exportPeriodPdf(Request $request)
    {
        $user = auth()->user();
        $isTeacher = $user->hasRole('teacher') || $user->hasRole('Guru Piket') || $user->hasRole('walikelas');
        $isAdmin = $user->hasRole('admin') || $user->hasRole('administrator');

        $query = TeachingJournal::with(['teacher.user', 'classRoom', 'subject', 'timeSlot', 'attendances', 'assignments']);

        if ($isTeacher && ! $isAdmin) {
            $query->where('teacher_id', $user->teacher->id ?? null);
        }

        $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : null;
        $dateTo = $request->date_to ? Carbon::parse($request->date_to) : null;

        if ($dateFrom) {
            $query->whereDate('date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $journals = $query->orderBy('date')->orderBy('time_slot_id')->get();

        $schoolProfile = SchoolProfile::current();
        $activePeriod = AcademicPeriod::current();

        $periodLabel = $dateFrom && $dateTo
            ? $dateFrom->translatedFormat('d F Y').' s.d '.$dateTo->translatedFormat('d F Y')
            : ($dateFrom ? $dateFrom->translatedFormat('d F Y').' s.d sekarang' : 'Seluruh Periode');

        $totalHadir = $journals->sum(fn ($j) => $j->attendances->where('status', 'hadir')->count());
        $totalIzin = $journals->sum(fn ($j) => $j->attendances->where('status', 'izin')->count());
        $totalSakit = $journals->sum(fn ($j) => $j->attendances->where('status', 'sakit')->count());
        $totalAlpa = $journals->sum(fn ($j) => $j->attendances->where('status', 'alpa')->count());

        $pdf = Pdf::loadView('teaching-journals.pdf-period', compact(
            'journals',
            'schoolProfile',
            'activePeriod',
            'dateFrom',
            'dateTo',
            'periodLabel',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpa',
        ) + [
            // Blade still reads $activeYear for the year label; the owning
            // agent switches the view over to the period.
            'activeYear' => $activePeriod?->academicYear,
        ])->setPaper('a4', 'portrait');

        $filename = 'Rekap-Jurnal-Mengajar-'.now()->format('Y-m-d').'.pdf';

        return $pdf->download($filename);
    }

    public function edit(TeachingJournal $teachingJournal)
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('administrator');

        if (! $isAdmin && $teachingJournal->teacher_id !== ($user->teacher->id ?? null)) {
            abort(403, 'Unauthorized action.');
        }

        $teachingJournal->load(['attendances.student', 'assignments']);
        $activePeriod = AcademicPeriod::current();

        $classes = ClassRoom::when($activePeriod, fn ($query) => $query->where('academic_period_id', $activePeriod->id))
            ->orderBy('name')
            ->get();
        $subjects = Subject::orderBy('name')->get();
        $timeSlots = TimeSlot::orderBy('sequence')->get();

        return view('teaching-journals.edit', compact('teachingJournal', 'classes', 'subjects', 'timeSlots'));
    }

    public function update(Request $request, TeachingJournal $teachingJournal)
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('administrator');

        if (! $isAdmin && $teachingJournal->teacher_id !== ($user->teacher->id ?? null)) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'time_slot_id' => 'nullable|exists:time_slots,id',
            'materi' => 'required|string',
            'standar_kompetensi' => 'nullable|string',
            'kompetensi_dasar' => 'nullable|string',
            'catatan' => 'nullable|string',
            // Attendances
            'attendances' => 'nullable|array',
            'attendances.*' => 'in:hadir,izin,sakit,alpa',
            // Assignment
            'has_assignment' => 'nullable|boolean',
            'assignment_type' => 'required_if:has_assignment,1|in:individu,kelompok',
            'assignment_title' => 'required_if:has_assignment,1|nullable|string|max:200',
            'assignment_description' => 'nullable|string',
            'assignment_group_notes' => 'nullable|string',
            'assignment_due_date' => 'nullable|date',
            'assignment_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,rar|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $teachingJournal->update([
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'time_slot_id' => $request->time_slot_id,
                'date' => $request->date,
                'standar_kompetensi' => $request->standar_kompetensi,
                'kompetensi_dasar' => $request->kompetensi_dasar,
                'materi' => $request->materi,
                'catatan' => $request->catatan,
            ]);

            // Sync Attendances
            $inputAttendances = $request->input('attendances', []);
            foreach ($inputAttendances as $studentId => $status) {
                JournalAttendance::updateOrCreate(
                    [
                        'teaching_journal_id' => $teachingJournal->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'status' => $status,
                    ]
                );
            }

            // Handle Assignment
            if ($request->input('has_assignment')) {
                $assignment = $teachingJournal->assignments()->first();

                $attachmentPath = $assignment ? $assignment->attachment_path : null;
                if ($request->hasFile('assignment_file')) {
                    if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                        Storage::disk('public')->delete($attachmentPath);
                    }
                    $attachmentPath = $request->file('assignment_file')->store('assignments', 'public');
                }

                if ($assignment) {
                    $assignment->update([
                        'type' => $request->assignment_type,
                        'title' => $request->assignment_title,
                        'description' => $request->assignment_description,
                        'group_notes' => $request->assignment_type === 'kelompok' ? $request->assignment_group_notes : null,
                        'due_date' => $request->assignment_due_date,
                        'attachment_path' => $attachmentPath,
                    ]);
                } else {
                    Assignment::create([
                        'teaching_journal_id' => $teachingJournal->id,
                        'type' => $request->assignment_type,
                        'title' => $request->assignment_title,
                        'description' => $request->assignment_description,
                        'group_notes' => $request->assignment_type === 'kelompok' ? $request->assignment_group_notes : null,
                        'due_date' => $request->assignment_due_date,
                        'attachment_path' => $attachmentPath,
                    ]);
                }
            } else {
                // If they unchecked it, maybe delete existing assignment?
                $assignment = $teachingJournal->assignments()->first();
                if ($assignment) {
                    if ($assignment->attachment_path && Storage::disk('public')->exists($assignment->attachment_path)) {
                        Storage::disk('public')->delete($assignment->attachment_path);
                    }
                    $assignment->delete();
                }
            }

            DB::commit();

            return redirect()->route('teaching-journals.index')->with('success', 'Jurnal mengajar berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage())->withInput();
        }
    }

    public function destroy(TeachingJournal $teachingJournal)
    {
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin') || $user->hasRole('administrator');

        if (! $isAdmin && $teachingJournal->teacher_id !== ($user->teacher->id ?? null)) {
            abort(403, 'Unauthorized action.');
        }

        try {
            foreach ($teachingJournal->assignments as $assignment) {
                if ($assignment->attachment_path && Storage::disk('public')->exists($assignment->attachment_path)) {
                    Storage::disk('public')->delete($assignment->attachment_path);
                }
            }
            $teachingJournal->delete();

            return back()->with('success', 'Jurnal mengajar berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus jurnal: '.$e->getMessage());
        }
    }
}
