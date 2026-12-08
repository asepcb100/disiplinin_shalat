<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Scholarship;
use App\Models\Student;
use App\Models\StudentScholarship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentScholarshipController extends Controller
{
    public function index(Request $request): View
    {
        $activeYear = AcademicYear::active();
        $selectedYearId = $request->get('academic_year_id', $activeYear?->id ?? 'all');

        $query = StudentScholarship::with(['scholarship', 'student.classRoom', 'academicYear', 'recorder'])
            ->orderByDesc('received_date')
            ->orderByDesc('created_at');

        if ($selectedYearId && $selectedYearId !== 'all') {
            $query->where('academic_year_id', $selectedYearId);
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        if ($request->filled('scholarship_id')) {
            $query->where('scholarship_id', $request->scholarship_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('scholarship', function ($sq) use ($search) {
                        $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('source', 'like', "%{$search}%");
                    })
                    ->orWhereHas('student', function ($sq) use ($search) {
                        $sq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%")
                            ->orWhere('nisn', 'like', "%{$search}%");
                    });
            });
        }

        $scholarships = $query->paginate(20)->withQueryString();

        // Calculate metrics
        $metricsQuery = StudentScholarship::query();
        if ($selectedYearId && $selectedYearId !== 'all') {
            $metricsQuery->where('academic_year_id', $selectedYearId);
        }
        if ($request->filled('class_id')) {
            $metricsQuery->whereHas('student', function ($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }
        if ($request->filled('scholarship_id')) {
            $metricsQuery->where('scholarship_id', $request->scholarship_id);
        }

        $totalRecords = (clone $metricsQuery)->count();
        $totalBeneficiaries = (clone $metricsQuery)->distinct('student_id')->count('student_id');
        $totalAmount = (clone $metricsQuery)->sum('amount');
        $activeProgramsCount = Scholarship::where('is_active', true)->count();

        $academicYears = AcademicYear::orderByDesc('year_label')->get();
        $classes = ClassRoom::orderBy('name')->get();
        $availableScholarships = Scholarship::orderBy('name')->get();

        return view('scholarships.index', compact(
            'scholarships',
            'totalRecords',
            'totalBeneficiaries',
            'totalAmount',
            'activeProgramsCount',
            'academicYears',
            'selectedYearId',
            'classes',
            'availableScholarships'
        ));
    }

    public function create(): View
    {
        $activeYear = AcademicYear::active();
        $academicYears = AcademicYear::orderByDesc('year_label')->get();
        $students = Student::with('classRoom')->orderBy('full_name')->get();
        $scholarshipPrograms = Scholarship::where('is_active', true)->orderBy('name')->get();

        $assistanceTypes = [
            'tunai' => 'Uang Tunai',
            'potongan_spp' => 'Potongan / Pembebasan SPP',
            'seragam_buku' => 'Seragam & Perlengkapan Belajar',
            'biaya_ujian' => 'Biaya Ujian / Kelulusan',
            'lainnya' => 'Lainnya',
        ];

        return view('scholarships.create', compact(
            'activeYear',
            'academicYears',
            'students',
            'scholarshipPrograms',
            'assistanceTypes'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'scholarship_id' => ['required', 'exists:scholarships,id'],
            'student_id' => ['required', 'exists:students,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'assistance_type' => ['required', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:0'],
            'received_date' => ['required', 'date'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'proof_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
        ]);

        if ($request->hasFile('proof_file')) {
            $validated['proof_file_path'] = $request->file('proof_file')->store('scholarships', 'public');
        }

        $validated['recorded_by'] = auth()->id();

        StudentScholarship::create($validated);

        return redirect()->route('scholarships.index')
            ->with('success', 'Catatan beasiswa siswa berhasil disimpan.');
    }

    public function show(StudentScholarship $scholarship): View
    {
        $scholarship->load(['scholarship', 'student.classRoom', 'academicYear', 'recorder']);

        return view('scholarships.show', compact('scholarship'));
    }

    public function edit(StudentScholarship $scholarship): View
    {
        $scholarship->load(['scholarship', 'student', 'academicYear']);
        $academicYears = AcademicYear::orderByDesc('year_label')->get();
        $students = Student::with('classRoom')->orderBy('full_name')->get();
        $scholarshipPrograms = Scholarship::orderBy('name')->get();

        $assistanceTypes = [
            'tunai' => 'Uang Tunai',
            'potongan_spp' => 'Potongan / Pembebasan SPP',
            'seragam_buku' => 'Seragam & Perlengkapan Belajar',
            'biaya_ujian' => 'Biaya Ujian / Kelulusan',
            'lainnya' => 'Lainnya',
        ];

        return view('scholarships.edit', compact(
            'scholarship',
            'academicYears',
            'students',
            'scholarshipPrograms',
            'assistanceTypes'
        ));
    }

    public function update(Request $request, StudentScholarship $scholarship): RedirectResponse
    {
        $validated = $request->validate([
            'scholarship_id' => ['required', 'exists:scholarships,id'],
            'student_id' => ['required', 'exists:students,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'assistance_type' => ['required', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:0'],
            'received_date' => ['required', 'date'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'proof_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:3072'],
        ]);

        if ($request->hasFile('proof_file')) {
            if ($scholarship->proof_file_path) {
                Storage::disk('public')->delete($scholarship->proof_file_path);
            }
            $validated['proof_file_path'] = $request->file('proof_file')->store('scholarships', 'public');
        }

        $scholarship->update($validated);

        return redirect()->route('scholarships.index')
            ->with('success', 'Catatan beasiswa siswa berhasil diperbarui.');
    }

    public function destroy(StudentScholarship $scholarship): RedirectResponse
    {
        if ($scholarship->proof_file_path) {
            Storage::disk('public')->delete($scholarship->proof_file_path);
        }

        $scholarship->delete();

        return redirect()->route('scholarships.index')
            ->with('success', 'Catatan beasiswa berhasil dihapus.');
    }
}
