<?php

namespace App\Http\Controllers;

use App\Http\Requests\ElectionPeriodRequest;
use App\Models\AcademicPeriod;
use App\Models\AcademicYear;
use App\Models\ElectionPeriod;
use Illuminate\Http\Request;

class ElectionPeriodController extends Controller
{
    public function index(Request $request)
    {
        $query = ElectionPeriod::with('academicYear')
            ->withCount('candidates')
            ->latest();

        if ($request->has('search') && is_string($request->search) && $request->search !== '') {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->ajax()) {
            $periods = $query->paginate(10);

            return view('election_periods.partials.list', compact('periods'))->render();
        }

        $periods = $query->paginate(10);
        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('election_periods.index', compact('periods', 'academicYears'));
    }

    public function create()
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('election_periods.create', compact('academicYears'));
    }

    public function store(ElectionPeriodRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        if (! empty($data['academic_year_id']) && empty($data['academic_period_id'])) {
            $year = AcademicYear::find($data['academic_year_id']);
            $period = $year?->currentPeriod ?? $year?->periods()->first();
            if (! $period && $year) {
                $period = AcademicPeriod::create([
                    'academic_year_id' => $year->id,
                    'semester' => 1,
                    'start_date' => $year->ganjil_start ?? $year->start_date,
                    'end_date' => $year->ganjil_end ?? $year->end_date,
                    'is_current' => (bool) $year->is_active,
                ]);
            }
            $data['academic_period_id'] = $period?->id;
        }
        unset($data['academic_year_id']);

        ElectionPeriod::create($data);

        return redirect()->route('election-periods.index')->with('success', 'Periode pemilihan berhasil dibuat.');
    }

    public function show(ElectionPeriod $electionPeriod)
    {
        $electionPeriod->load(['candidates.programs', 'votes']);

        return view('election_periods.show', compact('electionPeriod'));
    }

    public function edit(ElectionPeriod $electionPeriod)
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('election_periods.edit', compact('electionPeriod', 'academicYears'));
    }

    public function update(ElectionPeriodRequest $request, ElectionPeriod $electionPeriod)
    {
        $data = $request->validated();

        if (array_key_exists('academic_year_id', $data)) {
            if (! empty($data['academic_year_id'])) {
                $year = AcademicYear::find($data['academic_year_id']);
                $period = $year?->currentPeriod ?? $year?->periods()->first();
                if (! $period && $year) {
                    $period = AcademicPeriod::create([
                        'academic_year_id' => $year->id,
                        'semester' => 1,
                        'start_date' => $year->ganjil_start ?? $year->start_date,
                        'end_date' => $year->ganjil_end ?? $year->end_date,
                        'is_current' => (bool) $year->is_active,
                    ]);
                }
                $data['academic_period_id'] = $period?->id;
            } else {
                $data['academic_period_id'] = null;
            }
            unset($data['academic_year_id']);
        }

        $electionPeriod->update($data);

        return redirect()->route('election-periods.index')->with('success', 'Periode pemilihan berhasil diperbarui.');
    }

    public function destroy(ElectionPeriod $electionPeriod)
    {
        $electionPeriod->delete();

        return redirect()->route('election-periods.index')->with('success', 'Periode pemilihan berhasil dihapus.');
    }
}
