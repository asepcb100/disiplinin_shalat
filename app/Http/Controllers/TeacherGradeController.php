<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use App\Services\GradeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeacherGradeController extends Controller
{
    public function __construct(
        protected GradeService $gradeService
    ) {}

    /**
     * Display a listing of exams.
     */
    public function index(Request $request): View|JsonResponse
    {
        $user = Auth::user();
        $isAdminUser = $user?->hasRole('admin') || $user?->hasRole('administrator') || $user?->hasRole('super_admin');
        $teacher = Teacher::where('user_id', $user?->id)->first();
        $activePeriod = AcademicPeriod::with('academicYear')->where('is_current', true)->first()
            ?? AcademicPeriod::current();

        $baseCountQuery = Exam::query();
        if ($teacher && ! $isAdminUser) {
            $baseCountQuery->where('teacher_id', $teacher->id);
        }

        $totalExams = (clone $baseCountQuery)->count();
        $publishedExams = (clone $baseCountQuery)->where('status', 'published')->count();
        $draftExams = (clone $baseCountQuery)->where('status', 'draft')->count();
        $totalGradedStudents = StudentGrade::whereIn('exam_id', (clone $baseCountQuery)->select('id'))->count();

        if ($teacher && ! $isAdminUser) {
            $teachingLoads = TeacherSubject::with(['subject', 'classRoom'])
                ->where('teacher_id', $teacher->id)
                ->get();

            $classes = $teachingLoads->pluck('classRoom')->filter()->unique('id')->values();
            $subjects = $teachingLoads->pluck('subject')->filter()->unique('id')->values();
        } else {
            $classes = ClassRoom::orderBy('name')->get();
            $subjects = Subject::where('is_active', true)->orderBy('name')->get();
        }

        $examTypes = ExamType::where('is_active', true)->orderBy('name')->get();
        $teachers = Teacher::with('user')->get();

        return view('teacher.grades.index', compact(
            'totalExams',
            'publishedExams',
            'draftExams',
            'totalGradedStudents',
            'classes',
            'subjects',
            'examTypes',
            'activePeriod',
            'teachers',
            'isAdminUser'
        ));
    }

    /**
     * Server-side DataTables JSON endpoint.
     */
    public function data(Request $request): JsonResponse
    {
        $user = Auth::user();
        $isAdminUser = $user?->hasRole('admin') || $user?->hasRole('administrator') || $user?->hasRole('super_admin');
        $teacher = Teacher::where('user_id', $user?->id)->first();

        $draw = (int) $request->input('draw', 1);
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $searchValue = $request->input('search.value');
        $classId = $request->input('class_id');
        $subjectId = $request->input('subject_id');
        $examTypeId = $request->input('exam_type_id');
        $status = $request->input('status');
        $teacherId = $request->input('teacher_id');

        $query = Exam::with(['subject', 'classRoom', 'examType', 'teacher.user'])
            ->withCount('grades');

        if ($teacher && ! $isAdminUser) {
            $query->where('teacher_id', $teacher->id);
        } elseif (! empty($teacherId)) {
            $query->where('teacher_id', $teacherId);
        }

        $recordsTotal = (clone $query)->count();

        if (! empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('title', 'like', "%{$searchValue}%")
                    ->orWhere('description', 'like', "%{$searchValue}%")
                    ->orWhereHas('subject', fn ($sub) => $sub->where('name', 'like', "%{$searchValue}%")->orWhere('code', 'like', "%{$searchValue}%"))
                    ->orWhereHas('classRoom', fn ($cls) => $cls->where('name', 'like', "%{$searchValue}%"))
                    ->orWhereHas('examType', fn ($ext) => $ext->where('name', 'like', "%{$searchValue}%")->orWhere('code', 'like', "%{$searchValue}%"))
                    ->orWhereHas('teacher.user', fn ($u) => $u->where('name', 'like', "%{$searchValue}%"));
            });
        }

        if (! empty($classId)) {
            $query->where('class_id', $classId);
        }

        if (! empty($subjectId)) {
            $query->where('subject_id', $subjectId);
        }

        if (! empty($examTypeId)) {
            $query->where('exam_type_id', $examTypeId);
        }

        if (! empty($status)) {
            $query->where('status', $status);
        }

        $recordsFiltered = (clone $query)->count();

        // Ordering
        $orderColumnIndex = $request->input('order.0.column');
        $orderDirection = $request->input('order.0.dir', 'desc');
        $columns = [
            0 => 'id',
            1 => 'title',
            2 => 'subject_id',
            3 => 'class_id',
            4 => 'teacher_id',
            5 => 'passing_grade',
            6 => 'grades_count',
            7 => 'status',
            8 => 'id',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'created_at';

        if ($orderColumn === 'grades_count') {
            $query->orderBy('grades_count', $orderDirection);
        } elseif (in_array($orderColumn, ['title', 'passing_grade', 'status', 'created_at'])) {
            $query->orderBy($orderColumn, $orderDirection);
        } else {
            $query->latest('created_at');
        }

        $exams = $query->skip($start)->take($length)->get();

        $data = [];
        $index = $start + 1;

        foreach ($exams as $exam) {
            $noCol = '<span class="font-bold text-gray-400 text-xs">'.$index++.'</span>';

            $typeCode = e($exam->examType?->code ?? 'UH');
            $typeName = e($exam->examType?->name ?? 'Ulangan Harian');
            $title = e($exam->title);
            $showUrl = route('teacher.grades.show', $exam->id);
            $dateStr = $exam->exam_date ? $exam->exam_date->format('d M Y') : 'Tanpa tanggal';

            $titleCol = '<div class="flex items-start gap-2.5">'.
                '<span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase shrink-0 mt-0.5">'.$typeCode.'</span>'.
                '<div class="min-w-0">'.
                    '<a href="'.$showUrl.'" class="font-black text-gray-900 text-xs sm:text-sm hover:text-emerald-600 transition block leading-snug">'.$title.'</a>'.
                    '<p class="text-[11px] font-semibold text-gray-400 mt-0.5 flex items-center gap-1">'.
                        '<svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'.
                        '<span>'.$dateStr.'</span>'.
                    '</p>'.
                '</div>'.
            '</div>';

            $subjectName = e($exam->subject?->name ?? '-');
            $subjectCol = '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-2xl text-xs font-bold bg-white text-gray-800 border border-emerald-200 shadow-2xs">'.
                '<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'.
                '<span class="truncate max-w-[140px]">'.$subjectName.'</span>'.
            '</span>';

            $className = e($exam->classRoom?->name ?? '-');
            $classCol = '<span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">'.$className.'</span>';

            $teacherName = e($exam->teacher?->user?->name ?? '-');
            $teacherCol = '<span class="text-xs font-bold text-gray-700 truncate max-w-[150px] block" title="'.$teacherName.'">'.$teacherName.'</span>';

            $kkmCol = '<span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">'.e($exam->passing_grade).'</span>';

            $gradesCount = $exam->grades_count;
            $gradesBadgeColor = $gradesCount > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-gray-50 text-gray-400 border-gray-200';
            $gradesCol = '<span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-bold border '.$gradesBadgeColor.'">'.$gradesCount.' Siswa</span>';

            $statusCol = $exam->status === 'published'
                ? '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/60 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Terbit</span>'
                : '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100/60 text-amber-800"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Draf</span>';

            $editUrl = route('teacher.grades.edit', $exam->id);
            $actionCol = '<div class="flex items-center justify-end gap-1.5">'.
                '<a href="'.$editUrl.'" class="inline-flex items-center justify-center p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition shadow-2xs" title="Edit Sesi Ujian">'.
                    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>'.
                '</a>'.
                '<a href="'.$showUrl.'" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-600 hover:text-white rounded-xl text-xs font-black text-emerald-800 transition shadow-sm leading-tight" title="Input / Upload Nilai">'.
                    '<span class="text-left">Input<br>Nilai</span>'.
                    '<span class="text-sm font-black ml-0.5">&rarr;</span>'.
                '</a>'.
            '</div>';

            $data[] = [
                $noCol,
                $titleCol,
                $subjectCol,
                $classCol,
                $teacherCol,
                $kkmCol,
                $gradesCol,
                $statusCol,
                $actionCol,
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Show form to create a new exam session.
     */
    public function create(): View|JsonResponse
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user?->id)->first();
        $activePeriod = AcademicPeriod::with('academicYear')->where('is_current', true)->first()
            ?? AcademicPeriod::current();

        // Get classes and subjects taught by this teacher
        if ($teacher) {
            $teachingLoads = TeacherSubject::with(['subject', 'classRoom'])
                ->where('teacher_id', $teacher->id)
                ->get();

            $classes = $teachingLoads->pluck('classRoom')->unique('id')->values();
            $subjects = $teachingLoads->pluck('subject')->unique('id')->values();
        } else {
            $classes = ClassRoom::all();
            $subjects = Subject::where('is_active', true)->get();
        }

        $examTypes = ExamType::where('is_active', true)->get();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'active_period' => $activePeriod,
                    'classes' => $classes,
                    'subjects' => $subjects,
                    'exam_types' => $examTypes,
                ],
            ]);
        }

        return view('teacher.grades.create', compact('activePeriod', 'classes', 'subjects', 'examTypes'));
    }

    /**
     * Store a newly created exam session.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'academic_period_id' => 'required|uuid|exists:academic_periods,id',
            'class_id' => 'required|uuid|exists:classes,id',
            'subject_id' => 'required|uuid|exists:subjects,id',
            'exam_type_id' => 'required|uuid|exists:exam_types,id',
            'title' => 'required|string|max:255',
            'exam_date' => 'nullable|date',
            'passing_grade' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user?->id)->first();

        // Fallback for admin
        $teacherId = $teacher?->id ?? Teacher::first()?->id;

        $exam = Exam::create(array_merge($validated, [
            'teacher_id' => $teacherId,
            'status' => 'draft',
        ]));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Sesi ujian berhasil dibuat.',
                'data' => $exam,
            ], 201);
        }

        return redirect()->route('teacher.grades.show', $exam->id)
            ->with('success', 'Sesi ujian berhasil dibuat. Silakan input atau upload nilai.');
    }

    /**
     * Show form to edit an exam session.
     */
    public function edit(string $id): View
    {
        $user = Auth::user();
        $isAdminUser = $user?->hasRole('admin') || $user?->hasRole('administrator') || $user?->hasRole('super_admin');
        $teacher = Teacher::where('user_id', $user?->id)->first();

        $exam = Exam::with(['subject', 'classRoom', 'examType', 'academicPeriod.academicYear'])->findOrFail($id);

        if ($teacher && ! $isAdminUser && $exam->teacher_id !== $teacher->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah sesi ujian ini.');
        }

        $activePeriod = $exam->academicPeriod ?? AcademicPeriod::current() ?? AcademicPeriod::first();

        if ($teacher && ! $isAdminUser) {
            $teachingLoads = TeacherSubject::with(['subject', 'classRoom'])
                ->where('teacher_id', $teacher->id)
                ->get();

            $classes = $teachingLoads->pluck('classRoom')->filter()->unique('id')->values();
            if ($classes->isEmpty()) {
                $classes = ClassRoom::all();
            }
            $subjects = $teachingLoads->pluck('subject')->filter()->unique('id')->values();
            if ($subjects->isEmpty()) {
                $subjects = Subject::where('is_active', true)->get();
            }
        } else {
            $classes = ClassRoom::all();
            $subjects = Subject::where('is_active', true)->get();
        }

        $examTypes = ExamType::where('is_active', true)->orderBy('code')->get();

        return view('teacher.grades.edit', compact('exam', 'activePeriod', 'classes', 'subjects', 'examTypes'));
    }

    /**
     * Update an exam session.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $user = Auth::user();
        $isAdminUser = $user?->hasRole('admin') || $user?->hasRole('administrator') || $user?->hasRole('super_admin');
        $teacher = Teacher::where('user_id', $user?->id)->first();

        $exam = Exam::with('grades')->findOrFail($id);

        if ($teacher && ! $isAdminUser && $exam->teacher_id !== $teacher->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah sesi ujian ini.');
        }

        $validated = $request->validate([
            'academic_period_id' => 'required|uuid|exists:academic_periods,id',
            'class_id' => 'required|uuid|exists:classes,id',
            'subject_id' => 'required|uuid|exists:subjects,id',
            'exam_type_id' => 'required|uuid|exists:exam_types,id',
            'title' => 'required|string|max:255',
            'exam_date' => 'nullable|date',
            'passing_grade' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $exam->update($validated);

        // Update is_passed on existing student grades if KKM changed
        foreach ($exam->grades as $grade) {
            $finalScore = $grade->final_score ?? $grade->score;
            if ($finalScore !== null) {
                $grade->update([
                    'is_passed' => $finalScore >= $exam->passing_grade,
                ]);
            }
        }

        return redirect()->route('teacher.grades.show', $exam->id)
            ->with('success', 'Sesi ujian berhasil diperbarui.');
    }

    /**
     * Show exam detail & student grades grid.
     */
    public function show(string $id): View|JsonResponse
    {
        $exam = Exam::with(['subject', 'classRoom', 'examType', 'teacher.user', 'academicPeriod.academicYear'])
            ->findOrFail($id);

        $students = Student::where('class_id', $exam->class_id)
            ->orderBy('full_name')
            ->get();

        $grades = StudentGrade::where('exam_id', $exam->id)
            ->get()
            ->keyBy('student_id');

        $totalStudents = $students->count();
        $gradedCount = $grades->count();
        $passedCount = $grades->where('is_passed', true)->count();
        $remedialCount = $grades->where('is_passed', false)->count();
        $averageScore = $gradedCount > 0 ? round($grades->avg('score'), 1) : 0;
        $highestScore = $gradedCount > 0 ? $grades->max('score') : 0;

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'exam' => $exam,
                    'students' => $students->map(fn (Student $s) => [
                        'id' => $s->id,
                        'nis' => $s->nis,
                        'nisn' => $s->nisn,
                        'full_name' => $s->full_name,
                        'grade' => $grades->get($s->id),
                    ]),
                    'stats' => [
                        'total_students' => $totalStudents,
                        'graded_count' => $gradedCount,
                        'passed_count' => $passedCount,
                        'remedial_count' => $remedialCount,
                        'average_score' => $averageScore,
                        'highest_score' => $highestScore,
                    ],
                ],
            ]);
        }

        return view('teacher.grades.show', compact(
            'exam',
            'students',
            'grades',
            'totalStudents',
            'gradedCount',
            'passedCount',
            'remedialCount',
            'averageScore',
            'highestScore'
        ));
    }

    /**
     * Server-side DataTables JSON endpoint for exam student grades.
     */
    public function studentGradesData(Request $request, string $id): JsonResponse
    {
        $exam = Exam::with('classRoom')->findOrFail($id);

        $draw = (int) $request->input('draw', 1);
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 50);
        $searchValue = $request->input('search.value');
        $ketuntasanFilter = $request->input('ketuntasan');

        $studentsQuery = Student::where('class_id', $exam->class_id);

        $recordsTotal = (clone $studentsQuery)->count();

        if (! empty($searchValue)) {
            $studentsQuery->where(function ($q) use ($searchValue) {
                $q->where('full_name', 'like', "%{$searchValue}%")
                    ->orWhere('nis', 'like', "%{$searchValue}%")
                    ->orWhere('nisn', 'like', "%{$searchValue}%");
            });
        }

        if ($ketuntasanFilter === 'tuntas') {
            $studentsQuery->whereHas('grades', function ($g) use ($exam) {
                $g->where('exam_id', $exam->id)->where('is_passed', true);
            });
        } elseif ($ketuntasanFilter === 'remedial') {
            $studentsQuery->whereHas('grades', function ($g) use ($exam) {
                $g->where('exam_id', $exam->id)->where('is_passed', false);
            });
        } elseif ($ketuntasanFilter === 'belum') {
            $studentsQuery->whereDoesntHave('grades', function ($g) use ($exam) {
                $g->where('exam_id', $exam->id);
            });
        }

        $recordsFiltered = (clone $studentsQuery)->count();

        // Ordering
        $orderColumnIndex = $request->input('order.0.column');
        $orderDirection = $request->input('order.0.dir', 'asc');
        $orderColumn = match ((int) $orderColumnIndex) {
            1 => 'nis',
            2 => 'full_name',
            default => 'full_name',
        };

        $students = $studentsQuery->orderBy($orderColumn, $orderDirection)
            ->skip($start)
            ->take($length)
            ->get();

        $grades = StudentGrade::where('exam_id', $exam->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $data = [];
        $index = $start + 1;

        foreach ($students as $student) {
            $grade = $grades->get($student->id);
            $score = $grade !== null ? $grade->score : '';
            $isPassed = $grade ? $grade->is_passed : null;
            $letter = $grade ? $grade->letter_grade : '-';
            $notes = $grade ? e($grade->teacher_notes) : '';

            $noCol = '<span class="font-bold text-gray-400 text-xs">'.$index++.'</span>'.
                '<input type="hidden" name="grades['.$student->id.'][student_id]" value="'.$student->id.'">';

            $nisCol = '<span class="font-mono text-xs font-bold text-gray-600 bg-gray-50 px-2 py-0.5 rounded-lg border border-gray-100">'.e($student->nis ?? '-').'</span>';

            $nameCol = '<div>'.
                '<p class="font-black text-gray-900 text-xs sm:text-sm">'.e($student->full_name).'</p>'.
                ($student->nisn ? '<p class="text-[10px] font-bold text-gray-400">NISN: '.e($student->nisn).'</p>' : '').
            '</div>';

            $scoreInput = '<div class="flex items-center justify-center gap-1.5">'.
                '<input type="number" step="0.5" min="0" max="100" data-student-id="'.$student->id.'" name="grades['.$student->id.'][score]" value="'.$score.'" placeholder="0.0" class="score-input w-20 px-2.5 py-1.5 bg-gray-50 border-2 border-transparent focus:border-emerald-500 rounded-xl text-xs font-black text-gray-900 text-center transition">'.
                '<span class="save-status-'.$student->id.' w-5 h-5 flex items-center justify-center text-xs"></span>'.
            '</div>';

            if ($grade !== null) {
                $statusBadge = $isPassed
                    ? '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-black bg-emerald-100 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tuntas</span>'
                    : '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-black bg-rose-100 text-rose-800"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Remedial</span>';
            } else {
                $statusBadge = '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-black bg-gray-100 text-gray-400"><span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span> Belum Dinilai</span>';
            }

            $predikatCol = '<span class="inline-flex items-center justify-center w-7 h-7 rounded-xl text-xs font-black bg-slate-100 text-slate-700">'.$letter.'</span>';

            $notesInput = '<input type="text" data-student-id="'.$student->id.'" name="grades['.$student->id.'][notes]" value="'.$notes.'" placeholder="Catatan untuk siswa/ortu..." class="notes-input w-full px-3 py-1.5 bg-gray-50 border-2 border-transparent focus:border-emerald-500 rounded-xl text-xs font-medium text-gray-700 transition">';

            $actionCol = '<button type="button" onclick="saveSingleGrade(\''.$student->id.'\')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 rounded-xl text-xs font-bold transition shadow-sm inline-flex items-center gap-1" title="Simpan Baris Ini">'.
                '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>'.
                '<span class="hidden sm:inline">Simpan</span>'.
            '</button>';

            $data[] = [
                $noCol,
                $nisCol,
                $nameCol,
                $scoreInput,
                $statusBadge,
                $predikatCol,
                $notesInput,
                $actionCol,
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Download CSV template pre-filled with students of this class.
     */
    public function downloadTemplate(string $id): Response
    {
        $exam = Exam::with(['subject', 'classRoom'])->findOrFail($id);
        $csvContent = $this->gradeService->generateCsvTemplate($exam);

        $className = str_replace(' ', '_', $exam->classRoom?->name ?? 'Kelas');
        $subjectName = str_replace(' ', '_', $exam->subject?->name ?? 'Mapel');
        $filename = "Template_Nilai_{$className}_{$subjectName}.csv";

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Upload and parse CSV grades file.
     */
    public function uploadGrades(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $exam = Exam::findOrFail($id);
        $file = $request->file('file');

        $rows = [];
        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle);
            while (($data = fgetcsv($handle)) !== false) {
                // Expected columns: 0: No, 1: NIS, 2: NISN, 3: Nama, 4: Nilai, 5: Catatan
                if (isset($data[1]) && isset($data[4])) {
                    $rows[] = [
                        'nis' => $data[1],
                        'score' => $data[4],
                        'notes' => $data[5] ?? null,
                    ];
                }
            }
            fclose($handle);
        }

        $result = $this->gradeService->importGrades($exam, $rows);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => count($result['errors']) === 0,
                'message' => "Berhasil memproses {$result['imported']} nilai siswa.",
                'data' => $result,
            ]);
        }

        $msg = "Berhasil mengimpor {$result['imported']} nilai siswa.";
        if (count($result['errors']) > 0) {
            $msg .= ' Beberapa baris diabaikan: '.implode('; ', array_slice($result['errors'], 0, 3));
        }

        return back()->with('success', $msg);
    }

    /**
     * Save student grades directly from web table/grid.
     */
    public function saveGradesBatch(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|uuid|exists:students,id',
            'grades.*.score' => 'required|numeric|min:0|max:100',
            'grades.*.notes' => 'nullable|string|max:500',
        ]);

        $exam = Exam::findOrFail($id);

        foreach ($request->grades as $item) {
            $student = Student::findOrFail($item['student_id']);
            $this->gradeService->saveGrade($exam, $student, (float) $item['score'], $item['notes'] ?? null);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Nilai siswa berhasil disimpan.',
            ]);
        }

        return back()->with('success', 'Nilai siswa berhasil disimpan.');
    }

    /**
     * Publish exam grades so students & parents can view.
     */
    public function publish(string $id): JsonResponse|RedirectResponse
    {
        $exam = Exam::findOrFail($id);
        $exam->update(['status' => 'published']);

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Nilai ujian berhasil dipublikasikan ke siswa dan orang tua.',
            ]);
        }

        return back()->with('success', 'Nilai ujian berhasil dipublikasikan ke siswa dan orang tua.');
    }
}
