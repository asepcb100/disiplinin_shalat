<?php

namespace App\Http\Controllers;

use App\Exports\StudentImportTemplate;
use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Counseling;
use App\Models\DisciplineStage;
use App\Models\HomeVisit;
use App\Models\Role;
use App\Models\Sanction;
use App\Models\SchoolProfile;
use App\Models\Student;
use App\Models\StudentCard;
use App\Models\StudentPoint;
use App\Models\User;
use App\Models\Violation;
use App\Services\StudentPointService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $classes = ClassRoom::withCount('students')
            ->orderBy('grade')
            ->orderBy('name')
            ->get();
        $totalStudents = Student::count();
        $isAdmin = auth()->user()->hasRole('admin');
        $activeYear = AcademicYear::active();

        $pointStats = [
            'modal' => 100,
            'aman' => StudentPoint::where('academic_year_id', $activeYear?->id)->where('stage_code', 'kategori_1')->count(),
            'sedang' => StudentPoint::where('academic_year_id', $activeYear?->id)->where('stage_code', 'kategori_2')->count(),
            'berat' => StudentPoint::where('academic_year_id', $activeYear?->id)->whereIn('stage_code', ['kategori_3', 'kritis_do'])->count(),
        ];

        return view('students.index', compact('classes', 'totalStudents', 'isAdmin', 'activeYear', 'pointStats'));
    }

    /**
     * Server-side DataTables endpoint for students.
     */
    public function data(Request $request)
    {
        $query = Student::with(['classRoom', 'currentPoint.stage']);

        $totalRecords = Student::count();

        // Search filter
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $query->where(function ($q) use ($searchValue) {
                $q->where('full_name', 'like', "%{$searchValue}%")
                    ->orWhere('nis', 'like', "%{$searchValue}%")
                    ->orWhere('nisn', 'like', "%{$searchValue}%")
                    ->orWhere('parent_name', 'like', "%{$searchValue}%")
                    ->orWhere('parent_phone', 'like', "%{$searchValue}%")
                    ->orWhereHas('classRoom', function ($cq) use ($searchValue) {
                        $cq->where('name', 'like', "%{$searchValue}%");
                    });
            });
        }

        // Filter by class_id
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        // Filter by gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        $filteredRecords = (clone $query)->count();

        $isAdmin = auth()->user()->hasRole('admin');

        // Order
        if ($request->has('order.0.column')) {
            $orderColIdx = intval($request->input('order.0.column'));
            $orderDir = $request->input('order.0.dir', 'asc') === 'desc' ? 'desc' : 'asc';
            $colShift = $isAdmin ? 1 : 0;

            if ($orderColIdx === (1 + $colShift)) {
                $query->orderBy('full_name', $orderDir);
            } elseif ($orderColIdx === (2 + $colShift)) {
                $query->join('classes', 'students.class_id', '=', 'classes.id')
                    ->orderBy('classes.name', $orderDir)
                    ->select('students.*');
            } elseif ($orderColIdx === (3 + $colShift)) {
                $query->orderBy('gender', $orderDir);
            } elseif ($orderColIdx === (5 + $colShift)) {
                $query->orderBy('parent_name', $orderDir);
            } else {
                $query->orderBy('full_name', 'asc');
            }
        } else {
            $query->orderBy('full_name', 'asc');
        }

        // Pagination
        if ($request->has('start') && $request->input('length') != -1) {
            $query->skip(max(0, intval($request->input('start'))))
                ->take(max(1, intval($request->input('length', 10))));
        }

        $students = $query->get();

        $data = [];
        $start = max(0, intval($request->input('start', 0)));

        foreach ($students as $index => $student) {
            $displayIndex = $start + $index + 1;
            $showUrl = route('students.show', $student);
            $editUrl = route('students.edit', $student);
            $destroyUrl = route('students.destroy', $student);
            $csrf = csrf_token();

            // Checkbox (Admin only)
            $checkboxHtml = $isAdmin ? '
                <div class="flex items-center justify-center">
                    <input type="checkbox" value="'.$student->id.'" class="student-checkbox w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500 cursor-pointer">
                </div>
            ' : '';

            // Number
            $noHtml = '<span class="text-[11px] font-bold text-gray-400">'.$displayIndex.'</span>';

            // Siswa (Nama + NIS/NISN, foto jika ada, tanpa icon inisial)
            $photoHtml = '';
            if ($student->photo_path && Storage::disk('public')->exists($student->photo_path)) {
                $photoHtml = '<img src="'.asset('storage/'.$student->photo_path).'" alt="'.e($student->full_name).'" class="w-9 h-9 rounded-xl object-cover shrink-0 shadow-sm">';
            }

            $studentHtml = '
                <div class="flex items-center gap-2.5">
                    '.$photoHtml.'
                    <div class="min-w-0">
                        <a href="'.$showUrl.'" class="text-xs font-black text-gray-900 hover:text-orange-600 transition-colors block truncate">
                            '.e($student->full_name).'
                        </a>
                        <div class="text-[10px] font-semibold text-gray-400 mt-0.5">
                            NIS: <span class="font-bold text-gray-600">'.e($student->nis ?: '-').'</span>'.($student->nisn ? ' &bull; NISN: <span class="font-bold text-gray-600">'.e($student->nisn).'</span>' : '').'
                        </div>
                    </div>
                </div>
            ';

            // Kelas
            $className = $student->classRoom?->name;
            $classHtml = $className ? '
                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold bg-orange-50 text-orange-700">
                    '.e($className).'
                </span>
            ' : '<span class="text-xs text-gray-400 italic">Belum Ada Kelas</span>';

            // Gender
            $genderHtml = $student->gender === 'male' ? '
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-bold bg-sky-50 text-sky-700">
                    <svg class="w-3 h-3 text-sky-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                    Laki-laki
                </span>
            ' : ($student->gender === 'female' ? '
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-bold bg-pink-50 text-pink-700">
                    <svg class="w-3 h-3 text-pink-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                    Perempuan
                </span>
            ' : '<span class="text-xs text-gray-400">-</span>');

            // Poin Kedisiplinan
            $point = $student->currentPoint;
            $remaining = $point ? $point->remaining_point : 100;
            $stage = $point?->stage;
            $stageName = $stage ? $stage->name : 'Kategori I';
            $isCrit = $point ? $point->isCritical() : false;

            if ($isCrit) {
                $pointHtml = '
                    <div class="flex flex-col items-start gap-0.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-red-100 text-red-800 border border-red-200 animate-pulse">
                            '.$remaining.' pts (Kritis)
                        </span>
                        <span class="text-[9.5px] font-black text-red-600">Melebihi Batas</span>
                    </div>
                ';
            } elseif ($remaining >= 70) {
                $pointHtml = '
                    <div class="flex flex-col items-start gap-0.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                            '.$remaining.' pts
                        </span>
                        <span class="text-[9.5px] font-bold text-emerald-600">'.e($stageName).'</span>
                    </div>
                ';
            } elseif ($remaining >= 40) {
                $pointHtml = '
                    <div class="flex flex-col items-start gap-0.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-amber-50 text-amber-700 border border-amber-200">
                            '.$remaining.' pts
                        </span>
                        <span class="text-[9.5px] font-bold text-amber-600">'.e($stageName).'</span>
                    </div>
                ';
            } else {
                $pointHtml = '
                    <div class="flex flex-col items-start gap-0.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">
                            '.$remaining.' pts
                        </span>
                        <span class="text-[9.5px] font-bold text-rose-600">'.e($stageName).'</span>
                    </div>
                ';
            }

            // Ortu & Kontak
            $cleanPhone = preg_replace('/[^0-9]/', '', (string) $student->parent_phone);
            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62'.substr($cleanPhone, 1);
            }
            $parentHtml = '
                <div class="min-w-0">
                    <div class="text-xs font-bold text-gray-800 truncate">'.e($student->parent_name ?: '-').'</div>
                    '.($student->parent_phone ? '
                        <a href="https://wa.me/'.$cleanPhone.'" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 hover:text-emerald-700 hover:underline mt-0.5">
                            <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            '.e($student->parent_phone).'
                        </a>
                    ' : '<span class="text-[11px] text-gray-400">-</span>').'
                </div>
            ';

            // Aksi
            $actions = '
                <div class="flex items-center justify-end gap-1">
                    <a href="'.$showUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-orange-50 hover:text-orange-600 transition-colors" title="Lihat Profil Siswa">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
            ';

            if ($isAdmin) {
                $actions .= '
                    <a href="'.$editUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-slate-100 hover:text-slate-700 transition-colors" title="Edit Data Siswa">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </a>
                    <form action="'.$destroyUrl.'" method="POST" class="inline" id="delete-form-student-'.$student->id.'">
                        <input type="hidden" name="_token" value="'.$csrf.'">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="button" onclick="confirmDeleteStudent(\'delete-form-student-'.$student->id.'\', \''.e(addslashes($student->full_name)).'\')" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus Siswa">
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
            $row[] = $studentHtml;
            $row[] = $classHtml;
            $row[] = $genderHtml;
            $row[] = $pointHtml;
            $row[] = $parentHtml;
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
        $classes = ClassRoom::orderBy('grade')->orderBy('name')->get();

        return view('students.create', compact('classes'));
    }

    private function getValidationMessages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'date' => 'Format :attribute tidak valid.',
            'in' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak valid.',
        ];
    }

    private function getValidationAttributes()
    {
        return [
            'class_id' => 'Kelas',
            'nis' => 'NIS',
            'nisn' => 'NISN',
            'full_name' => 'Nama Lengkap',
            'birthplace' => 'Tempat Lahir',
            'date_of_birth' => 'Tanggal Lahir',
            'gender' => 'Jenis Kelamin',
            'parent_name' => 'Nama Orang Tua',
            'parent_phone' => 'No WA Orang Tua',
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'nullable|exists:classes,id',
            'nis' => 'required|string|max:20|unique:students,nis',
            'nisn' => 'nullable|string|max:10|unique:students,nisn',
            'full_name' => 'required|string|max:150',
            'birthplace' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'photo' => 'nullable|image|max:2048',
            'parent_name' => 'nullable|string|max:200',
            'parent_phone' => 'nullable|string|max:25',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('students/photos', 'public');
        }

        DB::transaction(function () use ($validated) {
            $student = Student::create($validated);
            $this->createStudentUser($student);
            app(StudentPointService::class)->initializeForStudent($student);
        });

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load([
            'classRoom',
            'violations' => fn ($q) => $q->with(['category', 'reporter'])->latest('date')->latest('created_at'),
            'sanctions' => fn ($q) => $q->with(['violation.category', 'handler'])->latest('sanction_date')->latest('created_at'),
            'homeVisits' => fn ($q) => $q->with('conductor')->latest('planned_date'),
            'scholarships' => fn ($q) => $q->with(['scholarship', 'academicYear', 'recorder'])->latest('received_date')->latest('created_at'),
            'rewards' => fn ($q) => $q->with(['category', 'awarder', 'academicPeriod'])->latest('date')->latest('created_at'),
            'grades' => fn ($q) => $q->with(['exam.subject', 'exam.examType', 'exam.teacher.user'])->latest('created_at'),
        ]);
        $isAdmin = auth()->user()?->hasRole('admin') ?? false;
        $schoolProfile = SchoolProfile::current();

        $activeYear = AcademicYear::active();
        $studentPoint = StudentPoint::with('stage')
            ->where('student_id', $student->id)
            ->where('academic_year_id', $activeYear?->id)
            ->first();

        if (! $studentPoint && $activeYear) {
            $studentPoint = app(StudentPointService::class)->initializeForStudent($student, $activeYear);
            $studentPoint->load('stage');
        }

        $totalRewardPoints = (int) $student->rewards->sum('point_awarded');
        $totalRewardsCount = $student->rewards->count();
        $gradesCount = $student->grades->count();
        $gradesAvg = $gradesCount > 0 ? (float) $student->grades->avg(fn ($g) => $g->final_score ?? $g->score) : null;
        $passedGradesCount = $student->grades->where('is_passed', true)->count();

        $startingPoint = $studentPoint ? $studentPoint->starting_point : 100;
        $totalDeducted = $studentPoint ? $studentPoint->points_deducted : (int) $student->violations->sum('point_deducted');
        $remainingPoint = $studentPoint ? $studentPoint->remaining_point : ($startingPoint - $totalDeducted + $totalRewardPoints);
        $totalPointsWithReward = $startingPoint + $totalRewardPoints;

        return view('students.show', compact(
            'student',
            'isAdmin',
            'schoolProfile',
            'studentPoint',
            'activeYear',
            'totalRewardPoints',
            'totalRewardsCount',
            'gradesCount',
            'gradesAvg',
            'passedGradesCount',
            'startingPoint',
            'totalDeducted',
            'remainingPoint',
            'totalPointsWithReward'
        ));
    }

    public function previewCard(Student $student)
    {
        $student->load('classRoom');
        $schoolProfile = SchoolProfile::current();

        return view('students.card-pdf', compact('student', 'schoolProfile'));
    }

    public function printCard(Student $student)
    {
        $student->load('classRoom');
        $schoolProfile = SchoolProfile::current();
        $pdf = Pdf::loadView('students.card-pdf', compact('student', 'schoolProfile'))
            ->setPaper([0, 0, 153.07, 243.78], 'landscape'); // ID Card size: 54x86 mm

        return $pdf->download('Kartu_Pelajar_'.$student->nis.'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $classes = ClassRoom::orderBy('grade')->orderBy('name')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'class_id' => 'nullable|exists:classes,id',
            'nis' => 'required|string|max:20|unique:students,nis,'.$student->id,
            'nisn' => 'nullable|string|max:10|unique:students,nisn,'.$student->id,
            'full_name' => 'required|string|max:150',
            'birthplace' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'photo' => 'nullable|image|max:2048',
            'parent_name' => 'nullable|string|max:200',
            'parent_phone' => 'nullable|string|max:25',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        if ($request->hasFile('photo')) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('students/photos', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }
            $validated['photo_path'] = null;
        }

        $student->update($validated);

        if (! $student->user_id) {
            $this->createStudentUser($student);
        }

        return redirect()->route('students.show', $student)->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $userId = $student->user_id;

            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }

            $student->delete();

            if ($userId) {
                User::where('id', $userId)->delete();
            }
        });

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    public function upload()
    {
        $activeYear = AcademicYear::active();

        return view('students.upload', compact('activeYear'));
    }

    public function photoUpload()
    {
        return view('students.photos');
    }

    public function photoImport(Request $request)
    {
        set_time_limit(600);

        $request->validate([
            'file' => 'required|file|mimes:zip|max:102400',
        ], [
            'required' => ':attribute wajib diisi.',
            'file' => ':attribute harus berupa file.',
            'mimes' => ':attribute harus berformat .zip.',
            'max' => ':attribute maksimal :max KB.',
        ], [
            'file' => 'File ZIP',
        ]);

        $zip = new \ZipArchive;
        if ($zip->open($request->file('file')->getRealPath()) !== true) {
            return back()->with('error', 'File ZIP tidak dapat dibuka. Pastikan file tidak corrupt.');
        }

        $nisLookup = [];
        foreach (Student::pluck('id', 'nis') as $nis => $id) {
            $normalized = strtolower(trim((string) $nis));
            $nisLookup[$normalized] = $id;
            $stripped = ltrim($normalized, '0');
            if ($stripped !== '') {
                $nisLookup[$stripped] ??= $id;
            }
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $disk = Storage::disk('public');
        $imported = 0;
        $overwritten = 0;
        $unmatched = [];
        $invalid = [];

        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $fileName = $zip->getNameIndex($i);

                if (str_ends_with($fileName, '/') || str_contains($fileName, '__MACOSX')) {
                    continue;
                }

                $baseName = basename($fileName);
                $extension = strtolower(pathinfo($baseName, PATHINFO_EXTENSION));

                if (! in_array($extension, $allowedExtensions)) {
                    continue;
                }

                $stem = pathinfo($baseName, PATHINFO_FILENAME);

                $cleanStem = strtolower($stem);
                $studentId = $nisLookup[$cleanStem]
                    ?? $nisLookup[ltrim($cleanStem, '0')]
                    ?? null;

                if ($studentId === null) {
                    $unmatched[] = $baseName;

                    continue;
                }

                $contents = $zip->getFromIndex($i);
                if ($contents === false) {
                    $invalid[] = $baseName;

                    continue;
                }

                $tempPath = tempnam(sys_get_temp_dir(), 'foto_');
                file_put_contents($tempPath, $contents);

                if (@getimagesize($tempPath) === false) {
                    $invalid[] = $baseName;
                    @unlink($tempPath);

                    continue;
                }

                $student = Student::find($studentId);
                if (! $student) {
                    @unlink($tempPath);

                    continue;
                }

                if ($student->photo_path && $disk->exists($student->photo_path)) {
                    $disk->delete($student->photo_path);
                    $overwritten++;
                }

                $photoPath = $disk->putFileAs('students/photos', $tempPath, $cleanStem.'.'.$extension);

                $student->update(['photo_path' => $photoPath]);
                $imported++;

                @unlink($tempPath);
            }
        } finally {
            $zip->close();
        }

        session()->flash('photo_import_result', [
            'imported' => $imported,
            'overwritten' => $overwritten,
            'unmatched' => array_slice($unmatched, 0, 10),
            'unmatchedCount' => count($unmatched),
            'invalid' => array_slice($invalid, 0, 10),
            'invalidCount' => count($invalid),
            'fileName' => $request->file('file')->getClientOriginalName(),
        ]);

        return back();
    }

    public function downloadTemplate()
    {
        return Excel::download(new StudentImportTemplate, 'student-import-template.xlsx');
    }

    public function previewUpload(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(600);

        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        $uploadedFile = $request->file('file');
        $storedPath = Storage::putFileAs('imports/tmp', $uploadedFile, Str::random(40).'.'.$uploadedFile->extension());
        $token = Str::random(40);
        session()->put("import_file_tokens.student.$token", $storedPath);

        $parsed = $this->parseExcelRows(Storage::path($storedPath));
        $rowErrors = $this->validateStudentImportRows($parsed['rows']);

        Storage::put("imports/tmp/{$token}.json", json_encode([
            'header' => $parsed['header'],
            'rows' => $parsed['rows'],
            'errors' => $rowErrors,
            'fileName' => $uploadedFile->getClientOriginalName(),
            'storedPath' => $storedPath,
        ]));

        return view('students.upload', [
            'previewHeader' => $parsed['header'],
            'previewRows' => $parsed['rows'],
            'previewErrors' => $rowErrors,
            'previewToken' => $token,
            'previewFileName' => $uploadedFile->getClientOriginalName(),
        ]);
    }

    public function previewData(Request $request)
    {
        $token = (string) $request->input('preview_token');
        $jsonPath = "imports/tmp/{$token}.json";

        if (! Storage::exists($jsonPath)) {
            $storageKey = session()->get("import_file_tokens.student.{$token}");
            if ($storageKey && Storage::exists($storageKey)) {
                $parsed = $this->parseExcelRows(Storage::path($storageKey));
                $rowErrors = $this->validateStudentImportRows($parsed['rows']);
                $dataJson = [
                    'header' => $parsed['header'],
                    'rows' => $parsed['rows'],
                    'errors' => $rowErrors,
                    'fileName' => basename($storageKey),
                ];
                Storage::put($jsonPath, json_encode($dataJson));
            } else {
                return response()->json([
                    'draw' => intval($request->input('draw', 1)),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'totalCount' => 0,
                    'validCount' => 0,
                    'errorCount' => 0,
                ]);
            }
        } else {
            $dataJson = json_decode(Storage::get($jsonPath), true);
        }

        $allRows = $dataJson['rows'] ?? [];
        $header = $dataJson['header'] ?? [];
        $errors = $dataJson['errors'] ?? [];

        $removedIndices = json_decode($request->input('removed_indices', '[]'), true) ?: [];

        $activeRows = [];
        $totalValid = 0;
        $totalError = 0;

        foreach ($allRows as $origIdx => $row) {
            if (in_array($origIdx, $removedIndices)) {
                continue;
            }
            $rowErrors = $errors[$origIdx] ?? null;
            if (! empty($rowErrors)) {
                $totalError++;
            } else {
                $totalValid++;
            }
            $row['_orig_idx'] = $origIdx;
            $row['_errors'] = $rowErrors;
            $activeRows[] = $row;
        }

        $recordsTotal = count($activeRows);

        $searchValue = strtolower(trim((string) $request->input('search.value', '')));
        if ($searchValue !== '') {
            $activeRows = array_values(array_filter($activeRows, function ($row) use ($searchValue) {
                foreach ($row as $k => $v) {
                    if (str_starts_with($k, '_')) {
                        continue;
                    }
                    if ($v !== null && str_contains(strtolower((string) $v), $searchValue)) {
                        return true;
                    }
                }

                return false;
            }));
        }

        $recordsFiltered = count($activeRows);

        $start = max(0, intval($request->input('start', 0)));
        $length = intval($request->input('length', 20));
        if ($length <= 0) {
            $length = 20;
        }

        $pagedRows = array_slice($activeRows, $start, $length);

        $handSvg = '<svg class="w-4 h-4 text-orange-500 shrink-0 pointer-events-none hand-hover-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" />
        </svg>';

        $data = [];
        foreach ($pagedRows as $pagedIndex => $row) {
            $displayIndex = $start + $pagedIndex + 1;
            $origIdx = $row['_orig_idx'];
            $rowErrors = $row['_errors'];

            $rowData = [];

            // 1. Index column with hover hand SVG icon (matching Laporan style)
            $rowData[] = '<div class="flex items-center gap-1.5 select-none">
                '.$handSvg.'
                <span class="text-[11px] font-bold text-gray-500">'.$displayIndex.'</span>
            </div>';

            // 2. Dynamic data columns
            foreach ($header as $col) {
                $snakeKey = Str::snake($col);
                $val = $row[$snakeKey] ?? ($row[$col] ?? '-');
                $rowData[] = '<span class="text-[11px] font-bold text-gray-700">'.e($val ?? '-').'</span>';
            }

            // 3. Status column
            if (! empty($rowErrors)) {
                $errItems = '';
                foreach ($rowErrors as $err) {
                    $errItems .= '<p class="leading-tight mb-0.5 last:mb-0">• '.e($err).'</p>';
                }
                $statusHtml = '
                    <div class="flex flex-col items-center gap-1.5 py-1">
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-600 rounded-lg text-[10px] font-black">
                            <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            Error
                        </span>
                        <div class="text-[10px] font-bold text-red-600 bg-red-50/90 px-2 py-1.5 rounded-lg border border-red-200 text-left w-48 shadow-sm">
                            '.$errItems.'
                        </div>
                    </div>';
            } else {
                $statusHtml = '
                    <div class="text-center">
                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-600 rounded-lg text-[10px] font-black">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            Valid
                        </span>
                    </div>';
            }
            $rowData[] = $statusHtml;

            // 4. Action column
            $rowData[] = '<div class="text-center">
                <button type="button" onclick="removePreviewRow('.$origIdx.')" class="w-7 h-7 bg-red-50 hover:bg-red-100 text-red-400 hover:text-red-600 rounded-lg inline-flex items-center justify-center transition-colors" title="Hapus baris ini">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>';

            $data[] = $rowData;
        }

        return response()->json([
            'draw' => intval($request->input('draw', 1)),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
            'totalCount' => $recordsTotal,
            'validCount' => $totalValid,
            'errorCount' => $totalError,
        ]);
    }

    public function importUpload(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(600); // Allow up to 10 minutes for bulk imports of 500+ students

        $validated = $request->validate([
            'preview_token' => 'required|string',
            'removed_indices' => 'nullable|string',
        ]);

        $token = $validated['preview_token'];
        $storageKey = session()->get("import_file_tokens.student.{$token}");
        $jsonPath = "imports/tmp/{$token}.json";

        $parsed = null;
        if (Storage::exists($jsonPath)) {
            $dataJson = json_decode(Storage::get($jsonPath), true);
            if (! empty($dataJson['rows'])) {
                $parsed = [
                    'header' => $dataJson['header'] ?? [],
                    'rows' => $dataJson['rows'] ?? [],
                ];
            }
            if (! $storageKey && ! empty($dataJson['storedPath'])) {
                $storageKey = $dataJson['storedPath'];
            }
        }

        if (! $storageKey && ! $parsed) {
            $errMsg = 'File preview tidak ditemukan atau sesi telah berakhir. Silakan unggah ulang file.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errMsg], 422);
            }

            return redirect()->route('students.upload')->with('error', $errMsg);
        }

        if (! $parsed) {
            if (! Storage::exists($storageKey)) {
                $errMsg = 'File data import fisik tidak ditemukan. Silakan unggah ulang.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $errMsg], 422);
                }

                return redirect()->route('students.upload')->with('error', $errMsg);
            }
            $parsed = $this->parseExcelRows(Storage::path($storageKey));
        }

        // Filter out rows that were removed in the preview
        $removedIndices = [];
        if (! empty($validated['removed_indices'])) {
            $removedIndices = json_decode($validated['removed_indices'], true) ?? [];
        }

        $filteredRows = [];
        foreach ($parsed['rows'] as $index => $row) {
            if (! in_array($index, $removedIndices)) {
                $filteredRows[] = $row;
            }
        }
        $parsed['rows'] = $filteredRows;

        if (count($parsed['rows']) === 0) {
            $errMsg = 'Tidak ada baris data siswa yang dapat diimpor.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errMsg], 422);
            }

            return redirect()->route('students.upload')->with('error', $errMsg);
        }

        $rowErrors = $this->validateStudentImportRows($parsed['rows']);
        if (count($rowErrors) > 0) {
            $errList = [];
            foreach ($rowErrors as $idx => $errs) {
                $rowNum = $idx + 2;
                $errList[] = "Baris ke-{$rowNum}: ".implode(', ', $errs);
            }
            $errorSummary = 'Gagal impor! Terdapat error pada '.count($rowErrors).' baris data -> '.implode(' | ', array_slice($errList, 0, 5));
            if (count($errList) > 5) {
                $errorSummary .= ' (dan '.(count($errList) - 5).' baris error lainnya)';
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorSummary], 422);
            }

            return redirect()->route('students.upload')->with('error', $errorSummary);
        }

        $lock = Cache::lock("import_student_{$token}", 300);
        if (! $lock->get()) {
            $msg = 'Proses impor data siswa sedang berlangsung. Silakan tunggu.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 429);
            }

            return redirect()->route('students.index')->with('info', $msg);
        }

        try {
            DB::transaction(function () use ($parsed) {
                $latestCard = StudentCard::whereYear('created_at', date('Y'))->orderBy('card_number', 'desc')->first();
                $sequence = 0;
                if ($latestCard && ! empty($latestCard->card_number)) {
                    $parts = explode('-', $latestCard->card_number);
                    $sequence = isset($parts[1]) ? intval($parts[1]) : intval(substr($latestCard->card_number, -4));
                }

                $activeYear = AcademicYear::current();
                $activePeriod = AcademicPeriod::current() ?? ($activeYear ? AcademicPeriod::where('academic_year_id', $activeYear->id)->first() : null);
                $defaultStage = DisciplineStage::forPoints(0) ?? DisciplineStage::orderBy('order')->first();
                $defaultStageCode = $defaultStage?->stage_code ?? 'kategori_1';

                $pointService = app(StudentPointService::class);

                // Pre-cache classes, RFIDs, user emails, and student role to avoid N+1 database queries on large batches (500+ records)
                $classesByName = ClassRoom::all()->keyBy(fn ($c) => strtolower(trim($c->name)));
                $classesById = ClassRoom::all()->keyBy('id');
                $existingRfids = array_flip(StudentCard::pluck('rfid_uid')->filter()->map(fn ($v) => strtolower(trim($v)))->toArray());
                $existingEmails = array_flip(User::pluck('email')->filter()->map(fn ($v) => strtolower(trim($v)))->toArray());
                $studentRole = Role::where('name', 'student')->first();

                // Memoize password hashes to avoid calling expensive bcrypt 500 times for common passwords
                $passwordHashCache = [];

                foreach ($parsed['rows'] as $index => $row) {
                    $rowNum = $index + 2;
                    try {
                        $classId = null;
                        if (! empty($row['class_id'])) {
                            $classId = $row['class_id'];
                            $c = $classesById->get($classId);
                            if ($c && ! empty($row['jenis_absensi']) && $c->shift !== $row['jenis_absensi']) {
                                $c->update(['shift' => $row['jenis_absensi']]);
                                $c->shift = $row['jenis_absensi'];
                            }
                        } elseif (! empty($row['kelas'])) {
                            $classNameLower = strtolower(trim($row['kelas']));
                            $class = $classesByName->get($classNameLower);
                            if (! $class) {
                                $class = $this->findOrCreateClass(trim($row['kelas']), $row['jenis_absensi'] ?? null, $activePeriod);
                                $classesByName->put($classNameLower, $class);
                                $classesById->put($class->id, $class);
                            } elseif (! empty($row['jenis_absensi']) && $class->shift !== $row['jenis_absensi']) {
                                $class->update(['shift' => $row['jenis_absensi']]);
                                $class->shift = $row['jenis_absensi'];
                            }
                            $classId = $class->id;
                        }

                        $identifier = ! empty($row['nisn']) ? trim($row['nisn']) : trim($row['nis'] ?? '');
                        $dob = ! empty($row['tanggal_lahir']) ? Carbon::parse($row['tanggal_lahir'])->toDateString() : null;

                        $user = $this->createStudentAccount(
                            fullName: trim($row['nama_lengkap'] ?? ''),
                            identifier: $identifier,
                            dateOfBirth: $dob,
                            existingEmails: $existingEmails,
                            studentRole: $studentRole,
                            passwordHashCache: $passwordHashCache
                        );

                        $student = Student::create([
                            'user_id' => $user->id,
                            'class_id' => $classId,
                            'nis' => trim($row['nis'] ?? ''),
                            'nisn' => ! empty($row['nisn']) ? trim($row['nisn']) : null,
                            'full_name' => trim($row['nama_lengkap'] ?? ''),
                            'date_of_birth' => $dob,
                            'gender' => trim($row['jenis_kelamin'] ?? 'male'),
                            'parent_name' => ! empty($row['nama_orang_tua']) ? trim($row['nama_orang_tua']) : (! empty($row['nama_ortu']) ? trim($row['nama_ortu']) : null),
                            'parent_phone' => ! empty($row['no_wa_orang_tua']) ? trim($row['no_wa_orang_tua']) : (! empty($row['no_w_a_orang_tua']) ? trim($row['no_w_a_orang_tua']) : null),
                        ]);

                        $sequence++;
                        $cardNumber = date('Y').'-'.str_pad($sequence, 4, '0', STR_PAD_LEFT);
                        $rfidUid = ! empty($row['rfid_uid']) ? trim($row['rfid_uid']) : 'RFID-'.$student->nis;
                        $rfidLower = strtolower($rfidUid);
                        if (isset($existingRfids[$rfidLower])) {
                            $rfidUid = 'RFID-'.$student->nis.'-'.rand(10, 99);
                        }
                        $existingRfids[strtolower($rfidUid)] = true;

                        StudentCard::create([
                            'student_id' => $student->id,
                            'rfid_uid' => $rfidUid,
                            'card_number' => $cardNumber,
                            'status' => 'aktif',
                            'issued_date' => now(),
                            'valid_until' => now()->addYears(3),
                            'academic_period_id' => $activePeriod?->id,
                        ]);

                        $pointService->initializeForStudent($student, $activeYear, $activePeriod, $defaultStageCode);
                    } catch (\Throwable $e) {
                        throw new \Exception("Error pada Baris ke-{$rowNum} (NIS: ".($row['nis'] ?? '-').' - Nama: '.($row['nama_lengkap'] ?? '-').'): '.$e->getMessage());
                    }
                }
            }, 5);
        } catch (\Throwable $e) {
            $failMsg = 'Gagal menyimpan ke database! '.$e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $failMsg], 422);
            }

            return redirect()->route('students.upload')->with('error', $failMsg);
        } finally {
            $lock->release();
        }

        if ($storageKey && Storage::exists($storageKey)) {
            Storage::delete($storageKey);
        }
        if (Storage::exists($jsonPath)) {
            Storage::delete($jsonPath);
        }
        session()->forget("import_file_tokens.student.{$token}");

        $successMsg = count($parsed['rows']).' data siswa berhasil diimpor!';
        if ($request->ajax() || $request->wantsJson()) {
            session()->flash('success', $successMsg);

            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'redirect' => route('students.index'),
            ]);
        }

        return redirect()->route('students.index')->with('success', $successMsg);
    }

    private function parseExcelRows(string $filePath): array
    {
        $sheets = Excel::toArray(new class implements ToArray
        {
            public function array(array $array): void {}
        }, $filePath);
        if (empty($sheets) || ! isset($sheets[0]) || count($sheets[0]) === 0) {
            return ['header' => [], 'rows' => []];
        }

        $sheet = $sheets[0];
        $header = array_map(fn ($column) => trim((string) $column), $sheet[0]);
        $normalizedHeader = array_map(function ($column) {
            $key = Str::of($column)->trim()->snake()->toString();

            return match ($key) {
                'n_i_s', 'nis' => 'nis',
                'n_i_s_n', 'nisn' => 'nisn',
                'no_w_a_orang_tua', 'no_wa_orang_tua', 'no_wa', 'no_hp_orang_tua', 'no_hp_ortu', 'wa_orang_tua', 'telepon_orang_tua', 'hp_orang_tua', 'no_telp_orang_tua', 'no_whatsapp' => 'no_wa_orang_tua',
                'nama_orang_tua', 'nama_ortu', 'nama_orangtua', 'orang_tua', 'ortu' => 'nama_orang_tua',
                'r_f_i_d', 'rfid', 'uid_rfid', 'r_f_i_d_u_i_d', 'rfid_uid' => 'rfid_uid',
                'tgl_lahir', 'tanggal_lahir_siswa' => 'tanggal_lahir',
                default => $key,
            };
        }, $header);

        $rows = [];
        for ($i = 1; $i < count($sheet); $i++) {
            $line = $sheet[$i];
            if (count(array_filter($line, fn ($value) => $value !== null && $value !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($normalizedHeader as $index => $column) {
                $val = isset($line[$index]) ? trim((string) $line[$index]) : null;
                if ($val === '') {
                    $val = null;
                }

                // Strip trailing .0 from numeric/text fields (e.g. Excel converting 1001 to 1001.0)
                if ($val !== null && preg_match('/^(\d+)\.0+$/', $val, $m)) {
                    $val = $m[1];
                }

                if ($val !== null && (str_contains($column, 'tanggal') || str_contains($column, 'tgl') || str_contains($column, 'lahir') || str_contains($column, 'date'))) {
                    if (is_numeric($val) && $val > 10000 && $val < 100000) {
                        try {
                            $dateObj = Date::excelToDateTimeObject($val);
                            if ($dateObj) {
                                $val = $dateObj->format('Y-m-d');
                            }
                        } catch (\Throwable $e) {
                            // ignore
                        }
                    } else {
                        try {
                            if (preg_match('/^(\d{1,2})[\/\.-](\d{1,2})[\/\.-](\d{2,4})$/', $val, $matches)) {
                                $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                                $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                                $year = $matches[3];
                                if (strlen($year) === 2) {
                                    $year = (int) $year > 50 ? "19$year" : "20$year";
                                }
                                if (checkdate((int) $month, (int) $day, (int) $year)) {
                                    $val = "$year-$month-$day";
                                }
                            } else {
                                $val = \Carbon\Carbon::parse($val)->format('Y-m-d');
                            }
                        } catch (\Throwable $e) {
                            // ignore
                        }
                    }
                }

                // Normalize gender (male / female)
                if ($column === 'jenis_kelamin' && $val !== null) {
                    $jkLower = strtolower(trim((string) $val));
                    if (in_array($jkLower, ['l', 'laki', 'laki-laki', 'laki - laki', 'pria', 'male', 'm'])) {
                        $val = 'male';
                    } elseif (in_array($jkLower, ['p', 'perempuan', 'wanita', 'female', 'f'])) {
                        $val = 'female';
                    }
                }

                // Normalize attendance shift (full / pagi / sore)
                if ($column === 'jenis_absensi' && $val !== null) {
                    $jaLower = strtolower(trim((string) $val));
                    if (in_array($jaLower, ['full', 'sehari', 'sehari penuh', 'full day', 'fullday'])) {
                        $val = 'full';
                    } elseif (in_array($jaLower, ['pagi', 'morning'])) {
                        $val = 'pagi';
                    } elseif (in_array($jaLower, ['sore', 'siang', 'afternoon'])) {
                        $val = 'sore';
                    }
                }

                $row[$column] = $val;
            }

            $rows[] = $row;
        }

        return ['header' => $header, 'rows' => $rows];
    }

    private function validateStudentImportRows(array $rows): array
    {
        ini_set('memory_limit', '512M');
        set_time_limit(600);

        $errors = [];
        // Pre-fetch into hash maps for O(1) in-memory lookups instead of running queries or in_array inside the loop
        $existingNis = array_flip(Student::pluck('nis')->map(fn ($value) => strtolower(trim($value)))->toArray());
        $existingNisn = array_flip(Student::pluck('nisn')->filter()->map(fn ($value) => strtolower(trim($value)))->toArray());
        $existingRfids = array_flip(StudentCard::pluck('rfid_uid')->filter()->map(fn ($value) => strtolower(trim($value)))->toArray());
        $existingClassIds = array_flip(ClassRoom::pluck('id')->toArray());

        $seenNis = [];
        $seenNisn = [];
        $seenRfid = [];

        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, [
                'class_id' => 'nullable|string|max:100',
                'kelas' => 'nullable|string|max:150',
                'nis' => 'required|string|max:20',
                'nisn' => 'nullable|string|max:24',
                'nama_lengkap' => 'required|string|max:240',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'required|in:male,female',
                'rfid_uid' => 'nullable|string|max:50',
                'jenis_absensi' => 'nullable|in:full,pagi,sore',
                'nama_orang_tua' => 'nullable|string|max:200',
                'no_wa_orang_tua' => 'nullable|string|max:25',
            ], [
                'required' => ':attribute wajib diisi.',
                'max' => ':attribute maksimal :max karakter.',
                'date' => 'Format :attribute tidak valid.',
                'in' => ':attribute yang dipilih tidak valid.',
            ], [
                'class_id' => 'ID Kelas',
                'kelas' => 'Kelas',
                'nis' => 'NIS',
                'nisn' => 'NISN',
                'nama_lengkap' => 'Nama Lengkap',
                'tanggal_lahir' => 'Tanggal Lahir',
                'jenis_kelamin' => 'Jenis Kelamin',
                'rfid_uid' => 'RFID UID',
                'jenis_absensi' => 'Jenis Absensi',
                'nama_orang_tua' => 'Nama Orang Tua',
                'no_wa_orang_tua' => 'No WA Orang Tua',
            ]);

            $rowErrors = [];
            if ($validator->fails()) {
                $rowErrors = $validator->errors()->all();
            }

            $nis = isset($row['nis']) ? strtolower(trim($row['nis'])) : null;
            if ($nis !== null && $nis !== '') {
                if (isset($existingNis[$nis])) {
                    $rowErrors[] = 'NIS sudah terdaftar di sistem.';
                }
                if (isset($seenNis[$nis])) {
                    $rowErrors[] = 'NIS duplikat dalam file.';
                }
                $seenNis[$nis] = true;
            }

            $nisn = isset($row['nisn']) ? strtolower(trim($row['nisn'])) : null;
            if ($nisn !== null && $nisn !== '') {
                if (isset($existingNisn[$nisn])) {
                    $rowErrors[] = 'NISN sudah terdaftar di sistem.';
                }
                if (isset($seenNisn[$nisn])) {
                    $rowErrors[] = 'NISN duplikat dalam file.';
                }
                $seenNisn[$nisn] = true;
            }

            $rfid = isset($row['rfid_uid']) ? strtolower(trim($row['rfid_uid'])) : null;
            if ($rfid !== null && $rfid !== '') {
                if (isset($existingRfids[$rfid])) {
                    $rowErrors[] = 'RFID UID sudah terdaftar di sistem.';
                }
                if (isset($seenRfid[$rfid])) {
                    $rowErrors[] = 'RFID UID duplikat dalam file.';
                }
                $seenRfid[$rfid] = true;
            }

            if (! empty($row['class_id']) && ! isset($existingClassIds[$row['class_id']])) {
                $rowErrors[] = 'ID Kelas tidak valid.';
            }

            if (! empty($rowErrors)) {
                $errors[$index] = array_values(array_unique($rowErrors));
            }
        }

        return $errors;
    }

    private function findOrCreateClass(string $name, ?string $shift = null, ?AcademicPeriod $activePeriod = null): ClassRoom
    {
        $class = ClassRoom::where('name', $name)->first();

        if ($class) {
            if ($shift) {
                $class->update(['shift' => $shift]);
            }

            return $class;
        }

        $activePeriod = $activePeriod ?? AcademicPeriod::current();

        if (! $activePeriod) {
            $activePeriod = AcademicPeriod::latest()->first();
        }

        $grade = $this->parseGradeFromClassName($name);

        return ClassRoom::create([
            'name' => $name,
            'grade' => $grade,
            'academic_period_id' => $activePeriod?->id,
            'capacity' => 32,
            'shift' => $shift ?? 'full',
        ]);
    }

    private function parseGradeFromClassName(string $name): int
    {
        $name = strtoupper(trim($name));

        $romanMap = [
            'XII' => 12, 'XI' => 11, 'X' => 10,
            'IX' => 9, 'VIII' => 8, 'VII' => 7,
            'VI' => 6, 'V' => 5, 'IV' => 4,
            'III' => 3, 'II' => 2, 'I' => 1,
        ];

        foreach ($romanMap as $roman => $grade) {
            if (str_starts_with($name, $roman)) {
                return $grade;
            }
        }

        if (preg_match('/(\d{1,2})/', $name, $matches)) {
            return (int) $matches[1];
        }

        return 10;
    }

    private function createStudentAccount(
        string $fullName,
        string $identifier,
        ?string $dateOfBirth = null,
        ?array &$existingEmails = null,
        ?Role $studentRole = null,
        array &$passwordHashCache = []
    ): User {
        $baseEmail = strtolower(trim($identifier)).'@siswa.local';
        $email = $baseEmail;

        if ($existingEmails !== null) {
            $counter = 1;
            while (isset($existingEmails[$email])) {
                $email = strtolower(trim($identifier)).'_'.$counter.'@siswa.local';
                $counter++;
            }
            $existingEmails[$email] = true;
        } else {
            $existingCount = User::where('email', $email)->count();
            if ($existingCount > 0) {
                $email = strtolower(trim($identifier)).'_'.$existingCount.'@siswa.local';
            }
        }

        $password = $dateOfBirth
            ? Carbon::parse($dateOfBirth)->format('Ymd')
            : 'password';

        $hashedPassword = $passwordHashCache[$password] ??= Hash::make($password);

        $studentRole ??= Role::where('name', 'student')->first();

        $user = User::create([
            'name' => $fullName,
            'email' => $email,
            'password' => $hashedPassword,
            'role_id' => $studentRole?->id,
            'role' => 'student',
            'is_active' => true,
        ]);

        if ($studentRole) {
            $user->roles()->attach($studentRole->id);
        }

        return $user;
    }

    private function createStudentUser(Student $student, int $rounds = 10, ?array &$existingEmails = null, ?Role $studentRole = null): void
    {
        $identifier = $student->nisn ?? $student->nis;
        $dob = $student->date_of_birth ? Carbon::parse($student->date_of_birth)->toDateString() : null;

        $user = $this->createStudentAccount(
            fullName: $student->full_name,
            identifier: $identifier,
            dateOfBirth: $dob,
            existingEmails: $existingEmails,
            studentRole: $studentRole,
        );

        $student->update(['user_id' => $user->id]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'uuid',
        ]);

        DB::transaction(function () use ($request) {
            $students = Student::whereIn('id', $request->ids)->get(['id', 'user_id', 'photo_path']);
            $userIds = $students->pluck('user_id')->filter()->unique()->values()->all();

            foreach ($students as $student) {
                if ($student->photo_path) {
                    Storage::disk('public')->delete($student->photo_path);
                }
            }

            Student::whereIn('id', $request->ids)->delete();

            if (! empty($userIds)) {
                User::whereIn('id', $userIds)->delete();
            }
        });

        return redirect()->route('students.index')->with('success', count($request->ids).' siswa berhasil dihapus!');
    }

    public function deleteAll(Request $request)
    {
        $currentUserId = auth()->id();

        DB::transaction(function () use ($currentUserId) {
            $studentUserIds = Student::whereNotNull('user_id')->pluck('user_id')->all();
            $roleStudentUserIds = User::where('role', 'student')->pluck('id')->all();

            $allUserIdsToDelete = collect($studentUserIds)
                ->merge($roleStudentUserIds)
                ->filter()
                ->unique()
                ->reject(fn ($id) => $id === $currentUserId)
                ->values()
                ->all();

            $photoPaths = Student::whereNotNull('photo_path')->pluck('photo_path')->filter()->all();
            if (! empty($photoPaths)) {
                foreach (array_chunk($photoPaths, 200) as $chunk) {
                    Storage::disk('public')->delete($chunk);
                }
            }

            Student::query()->delete();

            if (! empty($allUserIdsToDelete)) {
                foreach (array_chunk($allUserIdsToDelete, 500) as $chunk) {
                    User::whereIn('id', $chunk)->delete();
                }
            }
        });

        return redirect()->route('students.index')->with('success', 'Seluruh data siswa dan akun pengguna terkait berhasil dihapus!');
    }

    public function academicHistory(Student $student)
    {
        $enrollments = $student->enrollments()
            ->with(['academicPeriod.academicYear', 'classRoom'])
            ->orderBy('academic_period_id')
            ->get();

        $academicPeriods = AcademicPeriod::with('academicYear')
            ->whereIn('id', $enrollments->pluck('academic_period_id'))
            ->orderBy('start_date')
            ->get()
            ->keyBy('id');

        $history = $enrollments->map(function ($enr) use ($academicPeriods, $student) {
            $ap = $academicPeriods[$enr->academic_period_id] ?? null;

            // Points for this semester
            $points = StudentPoint::where('student_id', $student->id)
                ->where('academic_period_id', $enr->academic_period_id)
                ->first();

            // Violations for this semester
            $violations = Violation::where('student_id', $student->id)
                ->where('academic_period_id', $enr->academic_period_id)
                ->with('category')
                ->get();

            // Sanctions for this semester
            $sanctions = Sanction::where('student_id', $student->id)
                ->whereHas('violation', fn ($q) => $q->where('academic_period_id', $enr->academic_period_id))
                ->with('violation.category')
                ->get();

            // Home visits for this semester
            $homeVisits = HomeVisit::where('student_id', $student->id)
                ->where('academic_period_id', $enr->academic_period_id)
                ->get();

            // Counselings for this semester
            $counselings = Counseling::where('student_id', $student->id)
                ->where('academic_period_id', $enr->academic_period_id)
                ->with('counselor')
                ->get();

            return [
                'enrollment' => $enr,
                'academic_year' => $ap?->academicYear,
                'academic_period' => $ap,
                'class_room' => $enr->classRoom,
                'points' => $points,
                'violations' => $violations,
                'sanctions' => $sanctions,
                'home_visits' => $homeVisits,
                'counselings' => $counselings,
            ];
        });

        return view('students.academic-history', compact('student', 'history'));
    }
}
