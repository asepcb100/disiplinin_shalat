<?php

namespace App\Http\Controllers;

use App\Exports\TeacherImportTemplate;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

        if ($request->ajax()) {
            return view('teachers.partials.list', compact('teachers'))->render();
        }

        // Get unique specializations for the filter dropdown
        $specializations = Teacher::whereNotNull('specialization')
            ->distinct()
            ->pluck('specialization');

        return view('teachers.index', compact('teachers', 'specializations'));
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
                $actions
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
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
            'nip' => 'NIP',
            'employee_number' => 'NUPTK / ID Pegawai',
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

        $roleGuru = \App\Models\Role::where('name', 'teacher')->first();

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



    public function show(Teacher $teacher)
    {
        $teacher->load(['user', 'teachingLoads.subject', 'teachingLoads.classRoom', 'homeroomClass']);
        $availableSubjects = \App\Models\Subject::orderBy('name')->get();
        $classRooms = \App\Models\ClassRoom::orderBy('name')->get();

        // Jadwal Mengajar Hari Ini
        $dayOfWeek = date('N'); // 1 (for Monday) through 7 (for Sunday)
        $todaySchedules = \App\Models\ScheduleEntry::with(['schedule.classRoom', 'subject', 'timeSlot', 'room'])
            ->where('teacher_id', $teacher->id)
            ->where('day_of_week', $dayOfWeek)
            ->get()
            ->sortBy(function ($entry) {
                return $entry->timeSlot->sequence ?? 999;
            });

        // Presensi Terakhir
        $latestAttendance = null;
        if (class_exists(\App\Models\TeacherAttendance::class)) {
            $latestAttendance = \App\Models\TeacherAttendance::where('teacher_user_id', $teacher->user_id)
                ->orderBy('created_at', 'desc')
                ->first();
        }

        // Jurnal Terakhir dan Riwayat Aktivitas Mengajar
        $latestJournal = null;
        $recentJournals = collect();
        if (class_exists(\App\Models\TeachingJournal::class)) {
            $latestJournal = \App\Models\TeachingJournal::where('teacher_id', $teacher->id)
                ->orderBy('created_at', 'desc')
                ->first();
                
            $recentJournals = \App\Models\TeachingJournal::with(['subject', 'classRoom'])
                ->where('teacher_id', $teacher->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        }

        return view('teachers.show', compact(
            'teacher', 
            'availableSubjects', 
            'classRooms', 
            'todaySchedules', 
            'latestAttendance', 
            'latestJournal',
            'recentJournals'
        ));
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
            'employee_number' => 'NUPTK / ID Pegawai',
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

        if (!empty($validated['password'])) {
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
        // Deleting the user will cascade and delete the teacher record
        if ($teacher->user) {
            $teacher->user->delete();
        } else {
            $teacher->delete();
        }

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil dihapus!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:teachers,id'
        ]);

        $teachers = Teacher::with('user')->whereIn('id', $request->ids)->get();
        foreach ($teachers as $teacher) {
            if ($teacher->user) {
                $teacher->user->delete();
            } else {
                $teacher->delete();
            }
        }

        return redirect()->route('teachers.index')->with('success', count($request->ids) . ' data guru berhasil dihapus!');
    }

    public function upload()
    {
        return view('teachers.upload');
    }

    public function downloadTemplate()
    {
        return Excel::download(new TeacherImportTemplate(), 'teacher-import-template.xlsx');
    }

    public function previewUpload(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $uploadedFile = $request->file('file');
        $storedPath = Storage::putFileAs('imports/tmp', $uploadedFile, Str::random(40) . '.' . $uploadedFile->extension());
        $token = Str::random(40);
        session()->put("import_file_tokens.teacher.$token", $storedPath);

        $parsed = $this->parseExcelRows(Storage::path($storedPath));
        $rowErrors = $this->validateTeacherImportRows($parsed['rows']);

        return view('teachers.upload', [
            'previewHeader' => $parsed['header'],
            'previewRows' => $parsed['rows'],
            'previewErrors' => $rowErrors,
            'previewToken' => $token,
            'previewFileName' => $uploadedFile->getClientOriginalName(),
        ]);
    }

    public function importUpload(Request $request)
    {
        $validated = $request->validate([
            'preview_token' => 'required|string',
            'removed_indices' => 'nullable|string',
        ]);

        $storageKey = session()->pull("import_file_tokens.teacher.{$validated['preview_token']}");
        if (!$storageKey || !Storage::exists($storageKey)) {
            return redirect()->route('teachers.upload')->with('error', 'File preview tidak ditemukan. Silakan unggah ulang.');
        }

        $parsed = $this->parseExcelRows(Storage::path($storageKey));

        // Filter out rows that were removed in the preview
        $removedIndices = [];
        if (!empty($validated['removed_indices'])) {
            $removedIndices = json_decode($validated['removed_indices'], true) ?? [];
        }

        $filteredRows = [];
        foreach ($parsed['rows'] as $index => $row) {
            if (!in_array($index, $removedIndices)) {
                $filteredRows[] = $row;
            }
        }
        $parsed['rows'] = $filteredRows;

        $rowErrors = $this->validateTeacherImportRows($parsed['rows']);
        if (count($rowErrors) > 0) {
            Storage::delete($storageKey);
            $errList = [];
            foreach ($rowErrors as $idx => $errs) {
                $rowNum = $idx + 2;
                $errList[] = "Baris ke-{$rowNum}: " . implode(', ', $errs);
            }
            $errorSummary = "Gagal impor! Terdapat error pada " . count($rowErrors) . " baris data -> " . implode(" | ", array_slice($errList, 0, 5));
            if (count($errList) > 5) {
                $errorSummary .= " (dan " . (count($errList) - 5) . " baris error lainnya)";
            }
            return redirect()->route('teachers.upload')->with('error', $errorSummary);
        }

        try {
            DB::transaction(function () use ($parsed) {
                $roleGuru = \App\Models\Role::where('name', 'teacher')->first();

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
                            'employee_number' => $row['employee_number'] ? trim($row['employee_number']) : null,
                            'specialization' => $row['specialization'] ? trim($row['specialization']) : null,
                            'max_hours_per_week' => intval($row['max_hours_per_week']),
                        ]);
                    } catch (\Throwable $e) {
                        throw new \Exception("Error pada Baris ke-{$rowNum} (Email: " . ($row['alamat_email'] ?? '-') . " - Nama: " . ($row['nama_lengkap'] ?? '-') . "): " . $e->getMessage());
                    }
                }
            });
        } catch (\Throwable $e) {
            Storage::delete($storageKey);
            return redirect()->route('teachers.upload')->with('error', 'Gagal menyimpan ke database! ' . $e->getMessage());
        }

        Storage::delete($storageKey);

        return redirect()->route('teachers.index')->with('success', count($parsed['rows']) . ' data guru berhasil diimpor!');
    }

    private function parseExcelRows(string $filePath): array
    {
        $sheets = Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray {
            public function array(array $array): void
            {
            }
        }, $filePath);
        if (empty($sheets) || !isset($sheets[0]) || count($sheets[0]) === 0) {
            return ['header' => [], 'rows' => []];
        }

        $sheet = $sheets[0];
        $header = array_map(fn($column) => trim((string) $column), $sheet[0]);
        $normalizedHeader = array_map(fn($column) => Str::of($column)->trim()->snake()->toString(), $header);

        $rows = [];
        for ($i = 1; $i < count($sheet); $i++) {
            $line = $sheet[$i];
            if (count(array_filter($line, fn($value) => $value !== null && $value !== '')) === 0) {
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

    private function validateTeacherImportRows(array $rows): array
    {
        $errors = [];
        $existingEmails = User::pluck('email')->map(fn($email) => strtolower($email))->all();
        $existingNips = Teacher::pluck('employee_number')->filter()->map(fn($value) => strtolower($value))->all();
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

            $email = isset($row['alamat_email']) ? strtolower($row['alamat_email']) : null;
            if ($email) {
                if (in_array($email, $existingEmails, true)) {
                    $rowErrors[] = 'Alamat email sudah terdaftar di sistem.';
                }
                if (isset($seenEmails[$email])) {
                    $rowErrors[] = 'Alamat email duplikat dalam file.';
                }
                $seenEmails[$email] = true;
            }

            $nip = isset($row['employee_number']) ? strtolower($row['employee_number']) : null;
            if ($nip) {
                if (in_array($nip, $existingNips, true)) {
                    $rowErrors[] = 'NIP sudah terdaftar di sistem.';
                }
                if (isset($seenNips[$nip])) {
                    $rowErrors[] = 'NIP duplikat dalam file.';
                }
                $seenNips[$nip] = true;
            }

            if (!empty($rowErrors)) {
                $errors[$index] = array_values(array_unique($rowErrors));
            }
        }

        return $errors;
    }
}
