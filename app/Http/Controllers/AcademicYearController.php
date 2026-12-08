<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Services\AcademicPeriodCloner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AcademicYear::with(['periods' => fn ($query) => $query->orderBy('semester')])
            ->withCount('periods')
            ->orderByDesc('year_label');

        if ($request->filled('search')) {
            $search = strtolower($request->search);

            $query->where('year_label', 'like', "%{$search}%");
        }

        $academicYears = $query->get();

        if ($request->ajax()) {
            return view('academic_years.partials.list', compact('academicYears'))->render();
        }

        return view('academic_years.index', [
            'academicYears' => $academicYears,
            'currentPeriod' => AcademicPeriod::current(),
        ]);
    }

    public function create()
    {
        return view('academic_years.create');
    }

    /**
     * @return array<string, string>
     */
    private function getValidationMessages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'date' => 'Format :attribute tidak valid.',
            'in' => ':attribute yang dipilih tidak valid.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'after_or_equal' => ':attribute harus setelah atau sama dengan tanggal sebelumnya.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function getValidationAttributes(): array
    {
        return [
            'year_label' => 'Tahun Pelajaran',
            'ganjil_start' => 'Ganjil Mulai',
            'ganjil_end' => 'Ganjil Selesai',
            'genap_start' => 'Genap Mulai',
            'genap_end' => 'Genap Selesai',
            'is_active' => 'Status Aktif',
            'source_period_id' => 'Semester Sumber',
            'move_students' => 'Pindahkan Siswa',
        ];
    }

    public function store(Request $request)
    {
        $validated = $this->validateYear($request);

        DB::transaction(function () use ($validated): void {
            $isActive = $this->resolveIsActive($validated);

            if ($isActive) {
                AcademicYear::where('is_active', true)->update(['is_active' => false]);
            }

            $year = AcademicYear::create($this->yearAttributes($validated, $isActive));

            $this->syncPeriods($year, $validated);

            $this->activateGanjil($year, $isActive);
        });

        return redirect()->route('academic-years.index')->with('success', 'Tahun pelajaran berhasil ditambahkan!');
    }

    public function show(AcademicYear $academicYear)
    {
        return view('academic_years.show', compact('academicYear'));
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('academic_years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $validated = $this->validateYear($request, $academicYear);

        DB::transaction(function () use ($validated, $academicYear): void {
            $isActive = $this->resolveIsActive($validated);

            if ($isActive) {
                AcademicYear::where('id', '!=', $academicYear->getKey())
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $academicYear->update($this->yearAttributes($validated, $isActive));

            $this->syncPeriods($academicYear, $validated);

            $this->activateGanjil($academicYear, $isActive);
        });

        return redirect()->route('academic-years.index')->with('success', 'Tahun pelajaran berhasil diperbarui!');
    }

    /**
     * A year carries both semester windows, so the label alone identifies a row.
     *
     * @return array<string, mixed>
     */
    private function validateYear(Request $request, ?AcademicYear $ignore = null): array
    {
        return $request->validate([
            'year_label' => [
                'required',
                'string',
                'max:20',
                Rule::unique((new AcademicYear)->getTable(), 'year_label')->ignore($ignore?->getKey()),
            ],
            'ganjil_start' => ['required', 'date'],
            'ganjil_end' => ['required', 'date', 'after_or_equal:ganjil_start'],
            'genap_start' => ['required', 'date', 'after:ganjil_end'],
            'genap_end' => ['required', 'date', 'after_or_equal:genap_start'],
            'is_active' => ['boolean'],
        ], $this->getValidationMessages(), $this->getValidationAttributes());
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function yearAttributes(array $validated, bool $isActive): array
    {
        return [
            'year_label' => $validated['year_label'],
            'ganjil_start' => $validated['ganjil_start'],
            'ganjil_end' => $validated['ganjil_end'],
            'genap_start' => $validated['genap_start'],
            'genap_end' => $validated['genap_end'],
            // The year-wide bounds mirror the two semesters, so anything that only
            // needs "which year is this" can keep reading start_date/end_date.
            'start_date' => $validated['ganjil_start'],
            'end_date' => $validated['genap_end'],
            'is_active' => $isActive,
        ];
    }

    /**
     * Keep both semesters in step with the year's own windows.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncPeriods(AcademicYear $year, array $validated): void
    {
        foreach ([1, 2] as $semester) {
            $attributes = $semester === 1
                ? ['start_date' => $validated['ganjil_start'], 'end_date' => $validated['ganjil_end']]
                : ['start_date' => $validated['genap_start'], 'end_date' => $validated['genap_end']];

            $period = $year->periods()->where('semester', $semester)->first();

            if ($period) {
                $period->update($attributes);

                continue;
            }

            $year->periods()->create(['semester' => $semester, ...$attributes, 'is_current' => false]);
        }
    }

    /**
     * A newly activated year starts on its Ganjil period.
     */
    private function activateGanjil(AcademicYear $year, bool $isActive): void
    {
        if (! $isActive) {
            return;
        }

        $current = AcademicPeriod::current();

        if ($current === null || $current->academic_year_id !== $year->getKey()) {
            $year->ganjil()->first()?->markAsCurrent();
        }
    }

    /**
     * Read the checkbox from the validated payload, not from request->has().
     *
     * An unchecked box is simply absent, but a crafted payload can still send
     * is_active=0. Presence alone must not be read as "activate this year".
     *
     * @param  array<string, mixed>  $validated
     */
    private function resolveIsActive(array $validated): bool
    {
        return (bool) ($validated['is_active'] ?? false);
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return redirect()->route('academic-years.index')->with('success', 'Tahun pelajaran berhasil dihapus!');
    }

    /**
     * Show the form for copying another semester's structure into this one.
     */
    public function cloneForm(AcademicPeriod $period)
    {
        return view('academic_years.clone', [
            'period' => $period,
            'sourcePeriods' => AcademicPeriod::where('id', '!=', $period->getKey())
                ->with('academicYear')
                ->withCount('classRooms')
                ->orderByDesc('start_date')
                ->get(),
        ]);
    }

    /**
     * Copy classes, schedules, schedule entries and teaching loads.
     */
    public function clonePeriod(Request $request, AcademicPeriod $period, AcademicPeriodCloner $cloner)
    {
        $validated = $request->validate([
            'source_period_id' => ['required', 'uuid', 'exists:'.(new AcademicPeriod)->getTable().',id'],
            'move_students' => ['boolean'],
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        $source = AcademicPeriod::findOrFail($validated['source_period_id']);

        if ($source->is($period)) {
            return back()->with('error', 'Semester sumber tidak boleh sama dengan semester tujuan.');
        }

        $summary = $cloner->copyFrom($source, $period, $request->boolean('move_students'));

        return redirect()
            ->route('academic-years.index')
            ->with('success', $this->cloneSummaryMessage($source, $period, $summary));
    }

    /**
     * @param  array{classes: int, schedules: int, entries: int, teaching_loads: int, students: int, skipped_classes: int}  $summary
     */
    private function cloneSummaryMessage(AcademicPeriod $source, AcademicPeriod $target, array $summary): string
    {
        $parts = [
            $summary['classes'].' kelas',
            $summary['schedules'].' jadwal',
            $summary['entries'].' jam pelajaran',
            $summary['teaching_loads'].' beban mengajar',
        ];

        if ($summary['students'] > 0) {
            $parts[] = $summary['students'].' siswa dipindahkan';
        }

        if ($summary['skipped_classes'] > 0) {
            $parts[] = $summary['skipped_classes'].' kelas dilewati (sudah ada)';
        }

        return 'Struktur '.$source->name.' disalin ke '.$target->name.': '.implode(', ', $parts).'.';
    }
}
