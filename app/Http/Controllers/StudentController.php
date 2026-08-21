<?php

namespace App\Http\Controllers;

use App\Exports\StudentImportTemplate;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\User;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with(['classRoom'])->orderBy('full_name', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('full_name', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%");
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $students = $query->get();
        $classes = ClassRoom::orderBy('grade')->orderBy('name')->get();
        $isAdmin = auth()->user()->hasRole('admin');

        if ($request->ajax()) {
            return view('students.partials.list', compact('students', 'isAdmin'))->render();
        }

        return view('students.index', compact('students', 'classes', 'isAdmin'));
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
        });

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */


    public function show(Student $student)
    {
        $student->load(['classRoom', 'violations', 'sanctions', 'homeVisits']);
        $isAdmin = auth()->user()->hasRole('admin');
        $schoolProfile = \App\Models\SchoolProfile::current();

        return view('students.show', compact('student', 'isAdmin', 'schoolProfile'));
    }

    public function previewCard(Student $student)
    {
        $student->load('classRoom');
        $schoolProfile = \App\Models\SchoolProfile::current();
        return view('students.card-pdf', compact('student', 'schoolProfile'));
    }

    public function printCard(Student $student)
    {
        $student->load('classRoom');
        $schoolProfile = \App\Models\SchoolProfile::current();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('students.card-pdf', compact('student', 'schoolProfile'))
            ->setPaper([0, 0, 153.07, 243.78], 'landscape'); // ID Card size: 54x86 mm
            
        return $pdf->download('Kartu_Pelajar_' . $student->nis . '.pdf');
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
            'nis' => 'required|string|max:20|unique:students,nis,' . $student->id,
            'nisn' => 'nullable|string|max:10|unique:students,nisn,' . $student->id,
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
                \Illuminate\Support\Facades\Storage::disk('public')->delete($student->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('students/photos', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($student->photo_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($student->photo_path);
            }
            $validated['photo_path'] = null;
        }

        $student->update($validated);

        if (! $student->user_id) {
            $this->createStudentUser($student);
        }

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        if ($student->photo_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($student->photo_path);
        }
        
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    public function upload()
    {
        return view('students.upload');
    }

    public function downloadTemplate()
    {
        return Excel::download(new StudentImportTemplate(), 'student-import-template.xlsx');
    }

    public function previewUpload(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $uploadedFile = $request->file('file');
        $storedPath = Storage::putFileAs('imports/tmp', $uploadedFile, Str::random(40) . '.' . $uploadedFile->extension());
        $token = Str::random(40);
        session()->put("import_file_tokens.student.$token", $storedPath);

        $parsed = $this->parseExcelRows(Storage::path($storedPath));
        $rowErrors = $this->validateStudentImportRows($parsed['rows']);

        return view('students.upload', [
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

        $storageKey = session()->pull("import_file_tokens.student.{$validated['preview_token']}");
        if (!$storageKey || !Storage::exists($storageKey)) {
            return redirect()->route('students.upload')->with('error', 'File preview tidak ditemukan. Silakan unggah ulang.');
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

        $rowErrors = $this->validateStudentImportRows($parsed['rows']);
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
            return redirect()->route('students.upload')->with('error', $errorSummary);
        }

        try {
            DB::transaction(function () use ($parsed) {
                $latestCard = \App\Models\StudentCard::whereYear('created_at', date('Y'))->orderBy('card_number', 'desc')->first();
                $sequence = $latestCard ? intval(substr($latestCard->card_number, -4)) : 0;
                $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
                
                foreach ($parsed['rows'] as $index => $row) {
                    $rowNum = $index + 2;
                    try {
                        $classId = null;
                        if (!empty($row['class_id'])) {
                            $classId = $row['class_id'];
                            if (!empty($row['jenis_absensi'])) {
                                $c = \App\Models\ClassRoom::find($classId);
                                if ($c) $c->update(['shift' => $row['jenis_absensi']]);
                            }
                        } elseif (!empty($row['kelas'])) {
                            $class = $this->findOrCreateClass(trim($row['kelas']), $row['jenis_absensi'] ?? null);
                            $classId = $class->id;
                        }

                        $student = Student::create([
                            'class_id' => $classId,
                            'nis' => trim($row['nis'] ?? ''),
                            'nisn' => !empty($row['nisn']) ? trim($row['nisn']) : null,
                            'full_name' => trim($row['nama_lengkap'] ?? ''),
                            'date_of_birth' => !empty($row['tanggal_lahir']) ? Carbon::parse($row['tanggal_lahir'])->toDateString() : null,
                            'gender' => trim($row['jenis_kelamin'] ?? 'male'),
                            'parent_name' => !empty($row['nama_orang_tua']) ? trim($row['nama_orang_tua']) : (!empty($row['nama_ortu']) ? trim($row['nama_ortu']) : null),
                            'parent_phone' => !empty($row['no_wa_orang_tua']) ? trim($row['no_wa_orang_tua']) : (!empty($row['no_w_a_orang_tua']) ? trim($row['no_w_a_orang_tua']) : null),
                        ]);

                        $this->createStudentUser($student);

                        $sequence++;
                        $cardNumber = date('Y') . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
                        $rfidUid = !empty($row['rfid_uid']) ? trim($row['rfid_uid']) : 'RFID-' . $student->nis;
                        if (\App\Models\StudentCard::where('rfid_uid', $rfidUid)->exists()) {
                            $rfidUid = 'RFID-' . $student->nis . '-' . rand(10, 99);
                        }

                        \App\Models\StudentCard::create([
                            'student_id' => $student->id,
                            'rfid_uid' => $rfidUid,
                            'card_number' => $cardNumber,
                            'status' => 'aktif',
                            'issued_date' => now(),
                            'valid_until' => now()->addYears(3),
                            'academic_year_id' => $activeYear?->id,
                        ]);
                    } catch (\Throwable $e) {
                        throw new \Exception("Error pada Baris ke-{$rowNum} (NIS: " . ($row['nis'] ?? '-') . " - Nama: " . ($row['nama_lengkap'] ?? '-') . "): " . $e->getMessage());
                    }
                }
            });
        } catch (\Throwable $e) {
            Storage::delete($storageKey);
            return redirect()->route('students.upload')->with('error', 'Gagal menyimpan ke database! ' . $e->getMessage());
        }

        Storage::delete($storageKey);

        return redirect()->route('students.index')->with('success', count($parsed['rows']) . ' data siswa berhasil diimpor!');
    }

    private function parseExcelRows(string $filePath): array
    {
        $sheets = Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray {
            public function array(array $array): void {}
        }, $filePath);
        if (empty($sheets) || !isset($sheets[0]) || count($sheets[0]) === 0) {
            return ['header' => [], 'rows' => []];
        }

        $sheet = $sheets[0];
        $header = array_map(fn ($column) => trim((string) $column), $sheet[0]);
        $normalizedHeader = array_map(function ($column) {
            $key = Str::of($column)->trim()->snake()->toString();
            return match($key) {
                'no_w_a_orang_tua', 'no_wa_orang_tua', 'no_wa', 'no_hp_orang_tua', 'no_hp_ortu', 'wa_orang_tua', 'telepon_orang_tua', 'hp_orang_tua', 'no_telp_orang_tua', 'no_whatsapp' => 'no_wa_orang_tua',
                'nama_orang_tua', 'nama_ortu', 'nama_orangtua', 'orang_tua', 'ortu' => 'nama_orang_tua',
                'rfid', 'uid_rfid' => 'rfid_uid',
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
                if ($val !== null && (str_contains($column, 'tanggal') || str_contains($column, 'tgl') || str_contains($column, 'lahir') || str_contains($column, 'date'))) {
                    if (is_numeric($val) && $val > 10000 && $val < 100000) {
                        try {
                            $dateObj = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($val);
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
                                    $year = (int)$year > 50 ? "19$year" : "20$year";
                                }
                                if (checkdate((int)$month, (int)$day, (int)$year)) {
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
                $row[$column] = $val;
            }

            $rows[] = $row;
        }

        return ['header' => $header, 'rows' => $rows];
    }

    private function validateStudentImportRows(array $rows): array
    {
        $errors = [];
        $existingNis = Student::pluck('nis')->map(fn ($value) => strtolower($value))->all();
        $existingNisn = Student::pluck('nisn')->filter()->map(fn ($value) => strtolower($value))->all();
        $seenNis = [];
        $seenNisn = [];

        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, [
                'class_id' => 'nullable|string|max:100',
                'kelas' => 'nullable|string|max:150',
                'nis' => 'required|string|max:20',
                'nisn' => 'nullable|string|max:24',
                'nama_lengkap' => 'required|string|max:240',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'required|in:male,female',
                'rfid_uid' => 'nullable|string|max:50|unique:student_cards,rfid_uid',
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

            $nis = isset($row['nis']) ? strtolower($row['nis']) : null;
            if ($nis) {
                if (in_array($nis, $existingNis, true)) {
                    $rowErrors[] = 'NIS sudah terdaftar di sistem.';
                }
                if (isset($seenNis[$nis])) {
                    $rowErrors[] = 'NIS duplikat dalam file.';
                }
                $seenNis[$nis] = true;
            }

            $nisn = isset($row['nisn']) ? strtolower($row['nisn']) : null;
            if ($nisn) {
                if (in_array($nisn, $existingNisn, true)) {
                    $rowErrors[] = 'NISN sudah terdaftar di sistem.';
                }
                if (isset($seenNisn[$nisn])) {
                    $rowErrors[] = 'NISN duplikat dalam file.';
                }
                $seenNisn[$nisn] = true;
            }

            if (!empty($row['class_id']) && !ClassRoom::where('id', $row['class_id'])->exists()) {
                $rowErrors[] = 'ID Kelas tidak valid.';
            }

            if (!empty($rowErrors)) {
                $errors[$index] = array_values(array_unique($rowErrors));
            }
        }

        return $errors;
    }

    private function findOrCreateClass(string $name, ?string $shift = null): ClassRoom
    {
        $class = ClassRoom::where('name', $name)->first();

        if ($class) {
            if ($shift) {
                $class->update(['shift' => $shift]);
            }
            return $class;
        }

        $activeYear = AcademicYear::where('is_active', true)->first();

        if (! $activeYear) {
            $activeYear = AcademicYear::latest()->first();
        }

        $grade = $this->parseGradeFromClassName($name);

        return ClassRoom::create([
            'name' => $name,
            'grade' => $grade,
            'academic_year_id' => $activeYear?->id,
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

    private function createStudentUser(Student $student): void
    {
        $identifier = $student->nisn ?? $student->nis;
        $email = strtolower(trim($identifier)) . '@siswa.local';

        $existingCount = User::where('email', $email)->count();
        if ($existingCount > 0) {
            $email = strtolower(trim($identifier)) . '_' . $existingCount . '@siswa.local';
        }

        $password = $student->date_of_birth
            ? Carbon::parse($student->date_of_birth)->format('Ymd')
            : 'password';

        $user = User::create([
            'name' => $student->full_name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'student',
            'is_active' => true,
        ]);

        $student->update(['user_id' => $user->id]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'uuid',
        ]);

        Student::whereIn('id', $request->ids)->delete();

        return redirect()->route('students.index')->with('success', count($request->ids) . ' siswa berhasil dihapus!');
    }
}
