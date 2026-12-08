<?php

namespace App\Http\Controllers;

use App\Http\Requests\ElectionCandidateRequest;
use App\Models\ElectionCandidate;
use App\Models\ElectionCandidateProgram;
use App\Models\ElectionPeriod;
use App\Models\Student;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ElectionCandidateController extends Controller
{
    public function create(ElectionPeriod $electionPeriod)
    {
        $students = Student::with('classRoom')->orderBy('full_name')->get();

        return view('election_candidates.create', compact('electionPeriod', 'students'));
    }

    public function store(ElectionCandidateRequest $request, ElectionPeriod $electionPeriod)
    {
        $data = $request->validated();

        unset($data['chairman_photo'], $data['vice_chairman_photo'], $data['pair_photo'], $data['document'], $data['programs']);

        if ($request->hasFile('chairman_photo')) {
            $data['chairman_photo_path'] = $request->file('chairman_photo')->store('election/candidates', 'public');
        }
        if ($request->hasFile('vice_chairman_photo')) {
            $data['vice_chairman_photo_path'] = $request->file('vice_chairman_photo')->store('election/candidates', 'public');
        }
        if ($request->hasFile('pair_photo')) {
            $data['pair_photo_path'] = $request->file('pair_photo')->store('election/candidates', 'public');
        }
        if ($request->hasFile('document')) {
            $data['document_path'] = $request->file('document')->store('election/documents', 'public');
        }

        $data['election_period_id'] = $electionPeriod->id;

        $candidate = ElectionCandidate::create($data);

        $this->syncPrograms($candidate, $request->input('programs', []));

        return redirect()->route('election-periods.show', $electionPeriod)
            ->with('success', 'Paslon berhasil ditambahkan.');
    }

    public function edit(ElectionPeriod $electionPeriod, ElectionCandidate $candidate)
    {
        $students = Student::with('classRoom')->orderBy('full_name')->get();

        return view('election_candidates.edit', compact('electionPeriod', 'candidate', 'students'));
    }

    public function update(ElectionCandidateRequest $request, ElectionPeriod $electionPeriod, ElectionCandidate $candidate)
    {
        $data = $request->validated();

        unset($data['chairman_photo'], $data['vice_chairman_photo'], $data['pair_photo'], $data['document'], $data['programs']);

        if ($request->hasFile('chairman_photo')) {
            $this->deleteFile($candidate->chairman_photo_path);
            $data['chairman_photo_path'] = $request->file('chairman_photo')->store('election/candidates', 'public');
        }
        if ($request->hasFile('vice_chairman_photo')) {
            $this->deleteFile($candidate->vice_chairman_photo_path);
            $data['vice_chairman_photo_path'] = $request->file('vice_chairman_photo')->store('election/candidates', 'public');
        }
        if ($request->hasFile('pair_photo')) {
            $this->deleteFile($candidate->pair_photo_path);
            $data['pair_photo_path'] = $request->file('pair_photo')->store('election/candidates', 'public');
        }
        if ($request->hasFile('document')) {
            $this->deleteFile($candidate->document_path);
            $data['document_path'] = $request->file('document')->store('election/documents', 'public');
        }

        $candidate->update($data);

        $this->syncPrograms($candidate, $request->input('programs', []));

        return redirect()->route('election-periods.show', $electionPeriod)
            ->with('success', 'Paslon berhasil diperbarui.');
    }

    public function destroy(ElectionPeriod $electionPeriod, ElectionCandidate $candidate)
    {
        $candidate->delete();

        return redirect()->route('election-periods.show', $electionPeriod)
            ->with('success', 'Paslon berhasil dihapus.');
    }

    protected function syncPrograms(ElectionCandidate $candidate, array $programs): void
    {
        $programs = array_values($programs);

        $candidate->programs()->delete();

        foreach ($programs as $index => $program) {
            if (empty($program['title'])) {
                continue;
            }

            ElectionCandidateProgram::create([
                'id' => Str::uuid(),
                'candidate_id' => $candidate->id,
                'title' => $program['title'],
                'description' => $program['description'] ?? null,
                'sort_order' => $index + 1,
            ]);
        }
    }

    protected function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
