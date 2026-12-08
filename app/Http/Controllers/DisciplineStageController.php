<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\DisciplineStage;
use App\Models\StudentPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisciplineStageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $activeYear = AcademicYear::active();

        $stages = DisciplineStage::orderBy('order')->orderBy('min_points')->get();

        // Calculate student count per stage
        $studentCounts = StudentPoint::selectRaw('stage_code, count(*) as total')
            ->when($activeYear, fn ($q) => $q->where('academic_year_id', $activeYear->id))
            ->groupBy('stage_code')
            ->pluck('total', 'stage_code')
            ->toArray();

        $totalStudentsWithPoints = array_sum($studentCounts);

        return view('discipline-stages.index', compact('stages', 'studentCounts', 'totalStudentsWithPoints', 'activeYear'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $nextOrder = (DisciplineStage::max('order') ?? 0) + 1;

        return view('discipline-stages.create', compact('nextOrder'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'stage_code' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:discipline_stages,stage_code'],
            'name' => ['required', 'string', 'max:100'],
            'min_points' => ['required', 'integer', 'min:0'],
            'max_points' => ['nullable', 'integer', 'gte:min_points'],
            'handler_role' => ['required', 'string', 'max:150'],
            'counseling_action' => ['required', 'string'],
            'sanction_recommendation' => ['nullable', 'string', 'max:150'],
            'badge_color' => ['required', 'string', 'in:emerald,amber,rose,purple,blue,indigo,slate'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['order'] = $validated['order'] ?? ((DisciplineStage::max('order') ?? 0) + 1);

        DisciplineStage::create($validated);

        return redirect()
            ->route('discipline-stages.index')
            ->with('success', 'Tahapan pembinaan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DisciplineStage $disciplineStage): View
    {
        $activeYear = AcademicYear::active();

        $students = StudentPoint::with(['student.classRoom'])
            ->where('stage_code', $disciplineStage->stage_code)
            ->when($activeYear, fn ($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('remaining_point')
            ->paginate(25);

        return view('discipline-stages.show', compact('disciplineStage', 'students', 'activeYear'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DisciplineStage $disciplineStage): View
    {
        return view('discipline-stages.edit', ['stage' => $disciplineStage]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DisciplineStage $disciplineStage): RedirectResponse
    {
        $validated = $request->validate([
            'stage_code' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:discipline_stages,stage_code,'.$disciplineStage->id],
            'name' => ['required', 'string', 'max:100'],
            'min_points' => ['required', 'integer', 'min:0'],
            'max_points' => ['nullable', 'integer', 'gte:min_points'],
            'handler_role' => ['required', 'string', 'max:150'],
            'counseling_action' => ['required', 'string'],
            'sanction_recommendation' => ['nullable', 'string', 'max:150'],
            'badge_color' => ['required', 'string', 'in:emerald,amber,rose,purple,blue,indigo,slate'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $disciplineStage->update($validated);

        return redirect()
            ->route('discipline-stages.index')
            ->with('success', 'Tahapan pembinaan "'.$disciplineStage->name.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DisciplineStage $disciplineStage): RedirectResponse
    {
        $count = StudentPoint::where('stage_code', $disciplineStage->stage_code)->count();

        if ($count > 0) {
            return redirect()
                ->route('discipline-stages.index')
                ->with('error', 'Tidak dapat menghapus tahapan "'.$disciplineStage->name.'" karena masih ada '.$count.' siswa yang berada dalam tahapan ini.');
        }

        $disciplineStage->delete();

        return redirect()
            ->route('discipline-stages.index')
            ->with('success', 'Tahapan pembinaan berhasil dihapus.');
    }
}
