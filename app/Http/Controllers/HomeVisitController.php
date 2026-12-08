<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\HomeVisit;
use App\Models\HomeVisitAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HomeVisitController extends Controller
{
    public function index(Request $request)
    {
        $homeVisits = HomeVisit::with(['student.classRoom', 'conductor'])
            ->latest('planned_date')
            ->get();

        $totalVisits = $homeVisits->count();
        $totalCompleted = $homeVisits->where('status', 'dilaksanakan')->count();
        $totalPlanned = $homeVisits->where('status', 'direncanakan')->count();

        return view('home_visits.index', compact('homeVisits', 'totalVisits', 'totalCompleted', 'totalPlanned'));
    }

    public function create()
    {
        $classes = ClassRoom::with(['students' => function ($q) {
            $q->orderBy('full_name');
        }])->orderBy('name')->get();

        return view('home_visits.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'trigger_reason' => ['required', Rule::in(['poin_ambang', 'permintaan_ortu', 'kasus_khusus', 'tindak_lanjut_sanksi', 'rutin', 'lainnya'])],
            'planned_date' => ['required', 'date'],
            'companion_names' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['conducted_by'] = auth()->id();
        $validated['status'] = 'direncanakan';

        HomeVisit::create($validated);

        return redirect()->route('home-visits.index')->with('success', 'Rencana kunjungan rumah berhasil dijadwalkan.');
    }

    public function edit(HomeVisit $homeVisit)
    {
        $classes = ClassRoom::with(['students' => function ($q) {
            $q->orderBy('full_name');
        }])->orderBy('name')->get();
        $homeVisit->load(['student', 'attachments']);

        return view('home_visits.edit', compact('homeVisit', 'classes'));
    }

    public function update(Request $request, HomeVisit $homeVisit)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'trigger_reason' => ['required', Rule::in(['poin_ambang', 'permintaan_ortu', 'kasus_khusus', 'tindak_lanjut_sanksi', 'rutin', 'lainnya'])],
            'planned_date' => ['required', 'date'],
            'companion_names' => ['nullable', 'string', 'max:255'],
            'visit_date' => ['nullable', 'date'],
            'address_visited' => ['nullable', 'string'],
            'family_met' => ['nullable', 'string', 'max:150'],
            'findings' => ['nullable', 'string'],
            'parent_response' => ['nullable', 'string'],
            'follow_up_plan' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['direncanakan', 'dilaksanakan', 'dibatalkan'])],
            'attachments.*' => ['nullable', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:5120'], // max 5MB
        ]);

        DB::transaction(function () use ($validated, $homeVisit, $request) {
            // Update main data
            $homeVisit->update([
                'student_id' => $validated['student_id'],
                'trigger_reason' => $validated['trigger_reason'],
                'planned_date' => $validated['planned_date'],
                'companion_names' => $validated['companion_names'] ?? null,
                'visit_date' => $validated['visit_date'] ?? null,
                'address_visited' => $validated['address_visited'] ?? null,
                'family_met' => $validated['family_met'] ?? null,
                'findings' => $validated['findings'] ?? null,
                'parent_response' => $validated['parent_response'] ?? null,
                'follow_up_plan' => $validated['follow_up_plan'] ?? null,
                'status' => $validated['status'],
            ]);

            // Handle file uploads
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('home_visits', 'public');
                    HomeVisitAttachment::create([
                        'home_visit_id' => $homeVisit->id,
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'file_type' => $file->getClientMimeType(),
                    ]);
                }
            }
        });

        return redirect()->route('home-visits.index')->with('success', 'Laporan kunjungan rumah berhasil diperbarui.');
    }

    public function show(HomeVisit $homeVisit)
    {
        $homeVisit->load(['student', 'conductor', 'attachments', 'sanction', 'violation']);

        return view('home_visits.show', compact('homeVisit'));
    }

    public function exportPdf(HomeVisit $homeVisit)
    {
        $homeVisit->load(['student', 'conductor']);

        return view('home_visits.pdf', compact('homeVisit'));
    }

    public function destroy(HomeVisit $homeVisit)
    {
        if ($homeVisit->status === 'dilaksanakan') {
            return redirect()->route('home-visits.index')->with('error', 'Kunjungan rumah yang sudah dilaksanakan tidak dapat dihapus.');
        }

        $homeVisit->delete();

        return redirect()->route('home-visits.index')->with('success', 'Kunjungan rumah berhasil dihapus.');
    }
}
