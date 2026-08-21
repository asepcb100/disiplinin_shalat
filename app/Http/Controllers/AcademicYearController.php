<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AcademicYear::latest('year_label');

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function($q) use ($search) {
                $q->where('year_label', 'like', "%{$search}%");
                
                if (str_contains('ganjil', $search)) {
                    $q->orWhere('semester', 1);
                } elseif (str_contains('genap', $search)) {
                    $q->orWhere('semester', 2);
                }
            });
        }

        if ($request->filled('semester')) {
            $semesterValue = strtolower($request->semester) === 'ganjil' ? 1 : 2;
            $query->where('semester', $semesterValue);
        }

        $academicYears = $query->get();

        if ($request->ajax()) {
            return view('academic_years.partials.list', compact('academicYears'))->render();
        }

        return view('academic_years.index', compact('academicYears'));
    }

    public function create()
    {
        return view('academic_years.create');
    }

    private function getValidationMessages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'date' => 'Format :attribute tidak valid.',
            'in' => ':attribute yang dipilih tidak valid.',
            'unique' => ':attribute sudah terdaftar di sistem.',
        ];
    }

    private function getValidationAttributes()
    {
        return [
            'year_label' => 'Tahun Pelajaran',
            'semester' => 'Semester',
            'start_date' => 'Tanggal Mulai',
            'end_date' => 'Tanggal Selesai',
            'is_active' => 'Status Aktif',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year_label' => 'required|string|max:50',
            'semester' => 'required|in:Ganjil,Genap',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        if (!empty($validated['is_active'])) {
            // If this is set to active, deactivate others
            AcademicYear::where('is_active', true)->update(['is_active' => false]);
        }

        AcademicYear::create([
            'year_label' => $validated['year_label'],
            'semester' => $validated['semester'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('academic-years.index')->with('success', 'Tahun pelajaran berhasil ditambahkan!');
    }

    public function show(AcademicYear $academicYear)
    {
        //
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('academic_years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $validated = $request->validate([
            'year_label' => 'required|string|max:50',
            'semester' => 'required|in:Ganjil,Genap',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        if ($request->has('is_active') && !$academicYear->is_active) {
            AcademicYear::where('id', '!=', $academicYear->id)->update(['is_active' => false]);
        }

        $academicYear->update([
            'year_label' => $validated['year_label'],
            'semester' => $validated['semester'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('academic-years.index')->with('success', 'Tahun pelajaran berhasil diperbarui!');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();
        return redirect()->route('academic-years.index')->with('success', 'Tahun pelajaran berhasil dihapus!');
    }
}
