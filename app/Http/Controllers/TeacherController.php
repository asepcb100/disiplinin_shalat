<?php

namespace App\Http\Controllers;

use App\Exports\TeacherImportTemplate;
use App\Models\ClassRoom;
use App\Models\Role;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TeachingJournal;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Facades\Excel;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('employee_number', 'like', "%{$search}%");
        }

        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        $teachers = $query->get();
        $totalTeachers = Teacher::count();

        if ($request->ajax()) {
            return view('teachers.partials.list', compact('teachers'))->render();
        }

        // Get unique specializations for the filter dropdown
        $specializations = Teacher::whereNotNull('specialization')
            ->distinct()
            ->pluck('specialization');

        return view('teachers.index', compact('teachers', 'specializations', 'totalTeachers'));
    }

    public function data(Request $request)
    {
        $query = Teacher::with(['user', 'homeroomClass']);

        // Search
        if ($request->has('search') && $request->input('search.value')) {
            $searchValue = $request->input('search.value');
            $query->whereHas('user', function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%");
            })->orWhere('employee_number', 'like', "%{$searchValue}%")
                ->orWhere('specialization', 'like', "%{$searchValue}%");
        }

        // Specialization filter
        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        $totalRecords = Teacher::count();
        $filteredRecords = $query->count();

        // Order
        if ($request->has('order')) {
            $orderColumnIndex = $request->input('order.0.column');
            $orderDirection = $request->input('order.0.dir');

            if ($orderColumnIndex == 1) {
                $query->join('users', 'teachers.user_id', '=', 'users.id')
                    ->orderBy('users.name', $orderDirection)
                    ->select('teachers.*');
            } elseif ($orderColumnIndex == 2) {
                $query->orderBy('employee_number', $orderDirection);
            } elseif ($orderColumnIndex == 3) {
                $query->orderBy('specialization', $orderDirection);
            } elseif ($orderColumnIndex == 5) {
                $query->orderBy('max_hours_per_week', $orderDirection);
            }
        } else {
            $query->latest();
        }

        // Pagination
        if ($request->has('start') && $request->input('length') != -1) {
            $query->skip($request->input('start'))->take($request->input('length'));
        }

        $teachers = $query->get();

        $data = [];
        foreach ($teachers as $teacher) {
            $showUrl = route('teachers.show', $teacher);
            $editUrl = route('teachers.edit', $teacher);
            $deleteUrl = route('teachers.destroy', $teacher);
            $csrf = csrf_token();

            $actions = '
                <div class="flex items-center gap-1 justify-end">
                    <a href="'.$showUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </a>
                    <a href="'.$editUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </a>
                    <form action="'.$deleteUrl.'" method="POST" class="inline" id="delete-form-'.$teacher->id.'">
                        <input type="hidden" name="_token" value="'.$csrf.'">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="button" onclick="confirmDelete(\'delete-form-'.$teacher->id.'\')" class="w-8 h-8 rounded-full bg-transparent flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
            ';

            $data[] = [
                '<div class="flex items-center justify-center"><input type="checkbox" class="teacher-checkbox w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer" value="'.$teacher->id.'"></div>',
                '<div class="font-bold text-xs text-gray-900 ml-2">'.($teacher->user->name ?? '-').'</div>',
                '<div class="text-xs font-bold text-gray-500">'.($teacher->employee_number ?? '-').'</div>',
                '<div class="text-xs font-medium text-gray-500">'.($teacher->user->email ?? '-').'</div>',
                '<div class="text-xs font-bold text-gray-500">'.($teacher->specialization ?? '-').'</div>',
                '<div class="text-xs font-bold text-gray-500">'.($teacher->homeroomClass->name ?? '-').'</div>',
                '<div class="text-center text-xs font-bold text-gray-500">'.($teacher->max_hours_per_week ?? '0').' Jam</div>',
                $actions,
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'min' => ':attribute minimal harus berisi :min karakter.',
            'max' => ':attribute maksimal berisi :max karakter.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'integer' => ':attribute harus berupa angka bulat.',
        ];

        $attributes = [
            'name' => 'Nama Lengkap',
            'email' => 'Alamat Email',
            'password' => 'Password',
            'employee_number' => 'NIP',
            'specialization' => 'Spesialisasi',
            'max_hours_per_week' => 'Max. Jam Mengajar',
        ];

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'employee_number' => 'nullable|string|max:30|unique:teachers',
            'specialization' => 'nullable|string|max:100',
            'max_hours_per_week' => 'required|integer|min:1|max:60',
        ], $messages, $attributes);

        $roleGuru = Role::where('name', 'teacher')->first();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $roleGuru?->id,
            'is_active' => true,
        ]);

        if ($roleGuru) {
            $user->roles()->sync([$roleGuru->id]);
        }

        $user->teacher()->create([
            'employee_number' => $validated['employee_number'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'max_hours_per_week' => $validated['max_hours_per_week'],
        ]);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function show(Request $request, Teacher $teacher)
    {
        $activePeriod = Teacher::workloadPeriod();
        $initialTab = in_array($request->input('tab'), ['mapel', 'jadwal', 'presensi', 'riwayat', 'dokumen'], true)
            ? $request->input('tab')
            : null;

        $teacher->load(['user', 'homeroomClass']);
        $teacher->setRelation('teachingLoads', $teacher->teachingLoadsForPeriod($activePeriod));

        $availableSubjects = Subject::orderBy('name')->get();
        $classRooms = ClassRoom::query()
            ->when($activePeriod, fn ($query) => $query->where('academic_period_id', $activePeriod->id))
            ->orderBy('name')
            ->get();

        $totalTeachingHours = $teacher->weeklyTeachingHours($activePeriod);
        $scheduledTeachingHours = $teacher->scheduledWeeklyHours($activePeriod);

        // Jadwal Mengajar Mingguan (grid hari x jam, sama dengan halaman Jadwal)
        $timeSlots = TimeSlot::orderBy('sequence')->orderBy('start_time')->get();
        $scheduleDays = Teacher::SCHEDULE_DAYS;
        $weeklyTeachingGrid = $teacher->weeklyTeachingGrid($activePeriod);

        // Presensi Terakhir
        $latestAttendance = null;
        $attendanceRecords = collect();
        $attendanceStatus = $request->input('attendance_status');
        $attendanceDateFrom = $request->input('attendance_date_from');
        $attendanceDateTo = $request->input('attendance_date_to');

        if (class_exists(TeacherAttendance::class)) {
            $latestAttendance = TeacherAttendance::where('teacher_user_id', $teacher->user_id)
                ->orderBy('created_at', 'desc')
                ->first();

            // Rekap presensi mengikuti filter halaman Rekap Presensi Guru
            $attendanceQuery = TeacherAttendance::with(['location'])
                ->where('teacher_user_id', $teacher->user_id);

            match ($attendanceStatus) {
                'belum_pulang' => $attendanceQuery->whereNotNull('check_in_time')->whereNull('check_out_time'),
                'selesai' => $attendanceQuery->whereNotNull('check_in_time')->whereNotNull('check_out_time'),
                default => $attendanceQuery->whereNotNull('check_in_time'),
            };

            if ($attendanceDateFrom) {
                $attendanceQuery->whereDate('date', '>=', $attendanceDateFrom);
            }

            if ($attendanceDateTo) {
                $attendanceQuery->whereDate('date', '<=', $attendanceDateTo);
            }

            $attendanceRecords = $attendanceQuery
                ->orderByDesc('date')
                ->orderByDesc('created_at')
                ->paginate(10)
                ->withQueryString();
        }

        // Jurnal Terakhir dan Riwayat Aktivitas Mengajar
        $latestJournal = null;
        $recentJournals = collect();
        $journalTotal = 0;
        $journalSearch = $request->input('journal_search');
        $journalDateFrom = $request->input('journal_date_from');
        $journalDateTo = $request->input('journal_date_to');

        if (class_exists(TeachingJournal::class)) {
            $latestJournal = TeachingJournal::where('teacher_id', $teacher->id)
                ->orderBy('created_at', 'desc')
                ->first();

            // Riwayat Mengajar mengikuti kolom, urutan, dan filter halaman Jurnal Mengajar
            $journalQuery = TeachingJournal::with(['subject', 'classRoom', 'timeSlot', 'assignments'])
                ->where('teacher_id', $teacher->id);

            if ($journalSearch) {
                $journalQuery->where(function ($query) use ($journalSearch) {
                    $query->whereHas('subject', fn ($subjectQuery) => $subjectQuery->where('name', 'like', "%{$journalSearch}%"))
                        ->orWhereHas('classRoom', fn ($classQuery) => $classQuery->where('name', 'like', "%{$journalSearch}%"))
                        ->orWhere('materi', 'like', "%{$journalSearch}%");
                });
            }

            if ($journalDateFrom) {
                $journalQuery->whereDate('date', '>=', $journalDateFrom);
            }

            if ($journalDateTo) {
                $journalQuery->whereDate('date', '<=', $journalDateTo);
            }

            $journalTotal = (clone $journalQuery)->count();

            $recentJournals = $journalQuery
                ->orderBy('date', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString();
        }

        return view('teachers.show', compact(
            'teacher',
            'availableSubjects',
            'classRooms',
            'activePeriod',
            'initialTab',
            'totalTeachingHours',
            'scheduledTeachingHours',
            'timeSlots',
            'scheduleDays',
            'weeklyTeachingGrid',
            'latestAttendance',
            'attendanceRecords',
            'attendanceStatus',
            'attendanceDateFrom',
            'attendanceDateTo',
            'latestJournal',
            'recentJournals',
            'journalTotal',
            'journalSearch',
            'journalDateFrom',
            'journalDateTo'
        ) + [
            // Blade still reads $activeYear for the year label; the owning agent
            // switches the view over to the period.
            'activeYear' => $activePeriod?->academicYear,
        ]);
    }

    public function attachSubject(Request $request, Teacher $teacher)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_room_id' => 'required|exists:classes,id',
            'hours' => 'required|integer|min:1|max:40',
        ]);

        $exists = $teacher->teachingLoads()
            ->where('subject_id', $request->subject_id)
            ->where('class_room_id', $request->class_room_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['subject_id' => 'Guru ini sudah diatur untuk mengajar mata pelajaran tersebut di kelas ini.']);
        }

        $teacher->teachingLoads()->create([
            'subject_id' => $request->subject_id,
            'class_room_id' => $request->class_room_id,
            'hours' => $request->hours,
        ]);

        return redirect()->route('teachers.show', $teacher)->with('success', 'Beban mengajar berhasil ditambahkan!');
    }

    public function updateSubject(Request $request, Teacher $teacher, $teachingLoadId)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_room_id' => 'required|exists:classes,id',
            'hours' => 'required|integer|min:1|max:40',
        ]);

        $exists = $teacher->teachingLoads()
            ->where('subject_id', $request->subject_id)
            ->where('class_room_id', $request->class_room_id)
            ->where('id', '!=', $teachingLoadId)
            ->exists();

        if ($exists) {
            return back()->withErrors(['subject_id' => 'Guru ini sudah diatur untuk mengajar mata pelajaran tersebut di kelas ini.']);
        }

        $teacher->teachingLoads()->where('id', $teachingLoadId)->update([
            'subject_id' => $request->subject_id,
            'class_room_id' => $request->class_room_id,
            'hours' => $request->hours,
        ]);

        return redirect()->route('teachers.show', $teacher)->with('success', 'Beban mengajar berhasil diperbarui!');
    }

    public function detachSubject(Teacher $teacher, $teachingLoadId)
    {
        $teacher->teachingLoads()->where('id', $teachingLoadId)->delete();

        return redirect()->route('teachers.show', $teacher)->with('success', 'Beban mengajar berhasil dihapus!');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $messages = [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'min' => ':attribute minimal harus berisi :min karakter.',
            'max' => ':attribute maksimal berisi :max karakter.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'integer' => ':attribute harus berupa angka bulat.',
        ];

        $attributes = [
            'name' => 'Nama Lengkap',
            'email' => 'Alamat Email',
            'password' => 'Password',
            'employee_number' => 'NIP',
            'specialization' => 'Spesialisasi',
            'max_hours_per_week' => 'Max. Jam Mengajar',
            'is_active' => 'Status Aktif',
        ];

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($teacher->user_id)],
            'password' => 'nullable|string|min:8',
            'employee_number' => ['nullable', 'string', 'max:30', Rule::unique('teachers')->ignore($teacher->id)],
            'specialization' => 'nullable|string|max:100',
            'max_hours_per_week' => 'required|integer|min:1|max:60',
        ], $messages, $attributes);

        $teacher->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (! empty($validated['password'])) {
            $teacher->user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        $teacher->update([
            'employee_number' => $validated['employee_number'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'max_hours_per_week' => $validated['max_hours_per_week'],
        ]);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $userId = $teacher->user_id;

            ClassRoom::where('homeroom_teacher_id', $teacher->id)->update(['homeroom_teacher_id' => null]);

            $teacher->delete();

            if ($userId) {
                User::where('id', $userId)->delete();
            }
        });

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:teachers,id',
        ]);

        DB::transaction(function () use ($request) {
            $teachers = Teacher::whereIn('id', $request->ids)->get(['id', 'user_id']);
            $userIds = $teachers->pluck('user_id')->filter()->unique()->values()->all();

            ClassRoom::whereIn('homeroom_teacher_id', $request->ids)->update(['homeroom_teacher_id' => null]);

            Teacher::whereIn('id', $request->ids)->delete();

            if (! empty($userIds)) {
                User::whereIn('id', $userIds)->delete();
            }
        });

        return redirect()->route('teachers.index')->with('success', count($request->ids).' data guru berhasil dihapus!');
    }

    public function upload()
    {
        return view('teachers.upload');
    }

    public function downloadTemplate()
    {
        return Excel::download(new TeacherImportTemplate, 'teacher-import-template.xlsx');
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
        session()->put("import_file_tokens.teacher.$token", $storedPath);

        $parsed = $this->parseExcelRows(Storage::path($storedPath));
        $rowErrors = $this->validateTeacherImportRows($parsed['rows']);

        Storage::put("imports/tmp/{$token}.json", json_encode([
            'header' => $parsed['header'],
            'rows' => $parsed['rows'],
            'errors' => $rowErrors,
            'fileName' => $uploadedFile->getClientOriginalName(),
        ]));

        return view('teachers.upload', [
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
            $storageKey = session()->get("import_file_tokens.teacher.{$token}");
            if ($storageKey && Storage::exists($storageKey)) {
                $parsed = $this->parseExcelRows(Storage::path($storageKey));
                $rowErrors = $this->validateTeacherImportRows($parsed['rows']);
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

        $handSvg = '<svg class="w-4 h-4 text-purple-600 shrink-0 pointer-events-none hand-hover-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" />
        </svg>';

        $data = [];
        foreach ($pagedRows as $pagedIndex => $row) {
            $displayIndex = $start + $pagedIndex + 1;
            $origIdx = $row['_orig_idx'];
            $rowErrors = $row['_errors'];

            $rowData = [];

            // 1. Index column with hover hand SVG icon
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
        set_time_limit(600);

        $validated = $request->validate([
            'preview_token' => 'required|string',
            'removed_indices' => 'nullable|string',
        ]);

        $token = $validated['preview_token'];
        $storageKey = session()->pull("import_file_tokens.teacher.{$token}");
        $jsonPath = "imports/tmp/{$token}.json";

        if (! $storageKey || ! Storage::exists($storageKey)) {
            if (Storage::exists($jsonPath)) {
                Storage::delete($jsonPath);
            }

            return redirect()->route('teachers.upload')->with('error', 'File preview tidak ditemukan. Silakan unggah ulang.');
        }

        $parsed = $this->parseExcelRows(Storage::path($storageKey));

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

        $rowErrors = $this->validateTeacherImportRows($parsed['rows']);
        if (count($rowErrors) > 0) {
            Storage::delete($storageKey);
            if (Storage::exists($jsonPath)) {
                Storage::delete($jsonPath);
            }
            $errList = [];
            foreach ($rowErrors as $idx => $errs) {
                $rowNum = $idx + 2;
                $errList[] = "Baris ke-{$rowNum}: ".implode(', ', $errs);
            }
            $errorSummary = 'Gagal impor! Terdapat error pada '.count($rowErrors).' baris data -> '.implode(' | ', array_slice($errList, 0, 5));
            if (count($errList) > 5) {
                $errorSummary .= ' (dan '.(count($errList) - 5).' baris error lainnya)';
            }

            return redirect()->route('teachers.upload')->with('error', $errorSummary);
        }

        $lock = Cache::lock("import_teacher_{$token}", 120);
        if (! $lock->get()) {
            return redirect()->route('teachers.index')->with('info', 'Proses impor data guru sedang berlangsung. Silakan tunggu.');
        }

        try {
            DB::transaction(function () use ($parsed) {
                $roleGuru = Role::where('name', 'teacher')->first();

                foreach ($parsed['rows'] as $index => $row) {
                    $rowNum = $index + 2;
                    try {
                        $user = User::create([
                            'name' => trim($row['nama_lengkap']),
                            'email' => trim($row['alamat_email']),
                            'password' => Hash::make(trim($row['password'])),
                            'role_id' => $roleGuru?->id,
                            'is_active' => true,
                        ]);

                        if ($roleGuru) {
                            $user->roles()->sync([$roleGuru->id]);
                        }

                        $user->teacher()->create([
                            'employee_number' => $this->normalizeEmployeeNumber($row['employee_number'] ?? null),
                            'specialization' => $row['specialization'] ? trim($row['specialization']) : null,
                            'max_hours_per_week' => intval($row['max_hours_per_week']),
                        ]);
                    } catch (\Throwable $e) {
                        throw new \Exception("Error pada Baris ke-{$rowNum} (Email: ".($row['alamat_email'] ?? '-').' - Nama: '.($row['nama_lengkap'] ?? '-').'): '.$e->getMessage());
                    }
                }
            }, 5);
        } catch (\Throwable $e) {
            Storage::delete($storageKey);
            if (Storage::exists($jsonPath)) {
                Storage::delete($jsonPath);
            }

            return redirect()->route('teachers.upload')->with('error', 'Gagal menyimpan ke database! '.$e->getMessage());
        } finally {
            $lock->release();
        }

        Storage::delete($storageKey);
        if (Storage::exists($jsonPath)) {
            Storage::delete($jsonPath);
        }

        return redirect()->route('teachers.index')->with('success', count($parsed['rows']).' data guru berhasil diimpor!');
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
        $normalizedHeader = array_map(fn ($column) => Str::of($column)->trim()->snake()->toString(), $header);

        $rows = [];
        for ($i = 1; $i < count($sheet); $i++) {
            $line = $sheet[$i];
            if (count(array_filter($line, fn ($value) => $value !== null && $value !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($normalizedHeader as $index => $column) {
                $row[$column] = isset($line[$index]) ? trim((string) $line[$index]) : null;
            }

            $rows[] = $row;
        }

        return ['header' => $header, 'rows' => $rows];
    }

    private function normalizeEmployeeNumber(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string) $value);
        if ($trimmed === '' || $trimmed === '0') {
            return null;
        }

        return $trimmed;
    }

    private function validateTeacherImportRows(array $rows): array
    {
        $errors = [];
        $existingEmails = array_fill_keys(User::pluck('email')->map(fn ($email) => strtolower($email))->all(), true);
        $existingNips = array_fill_keys(Teacher::pluck('employee_number')->filter()->map(fn ($value) => strtolower($value))->all(), true);
        $seenEmails = [];
        $seenNips = [];

        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, [
                'nama_lengkap' => 'required|string|max:255',
                'alamat_email' => 'required|email|max:255',
                'password' => 'required|string|min:8',
                'employee_number' => 'nullable|string|max:30',
                'specialization' => 'nullable|string|max:100',
                'max_hours_per_week' => 'required|integer|min:1|max:60',
            ], [
                'required' => ':attribute wajib diisi.',
                'email' => 'Format :attribute tidak valid.',
                'min' => ':attribute minimal :min karakter atau nilai.',
                'max' => ':attribute maksimal :max karakter.',
                'integer' => ':attribute harus berupa angka bulat.',
            ], [
                'nama_lengkap' => 'Nama Lengkap',
                'alamat_email' => 'Alamat Email',
                'password' => 'Password',
                'employee_number' => 'NIP',
                'specialization' => 'Spesialisasi',
                'max_hours_per_week' => 'Max. Jam per Minggu',
            ]);

            $rowErrors = [];
            if ($validator->fails()) {
                $rowErrors = $validator->errors()->all();
            }

            $email = isset($row['alamat_email']) ? strtolower(trim((string) $row['alamat_email'])) : null;
            if ($email) {
                if (isset($existingEmails[$email])) {
                    $rowErrors[] = 'Alamat email sudah terdaftar di sistem.';
                }
                if (isset($seenEmails[$email])) {
                    $rowErrors[] = 'Alamat email duplikat dalam file.';
                }
                $seenEmails[$email] = true;
            }

            $rawNip = $row['employee_number'] ?? null;
            // Normalize: treat empty string, '0', or whitespace-only as null (no NIP provided)
            $nip = $rawNip !== null && trim((string) $rawNip) !== '' && trim((string) $rawNip) !== '0'
                ? strtolower(trim((string) $rawNip))
                : null;
            if ($nip) {
                if (isset($existingNips[$nip])) {
                    $rowErrors[] = 'NIP sudah terdaftar di sistem.';
                }
                if (isset($seenNips[$nip])) {
                    $rowErrors[] = 'NIP duplikat dalam file.';
                }
                $seenNips[$nip] = true;
            }

            if (! empty($rowErrors)) {
                $errors[$index] = array_values(array_unique($rowErrors));
            }
        }

        return $errors;
    }
}
