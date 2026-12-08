<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Extracurricular;
use App\Models\ExtracurricularAttendance;
use App\Models\ExtracurricularSession;
use App\Models\ExtracurricularSessionImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExtracurricularSessionController extends Controller
{
    public function store(Request $request, Extracurricular $extracurricular)
    {
        $request->validate([
            'date' => 'required|date',
            'agenda' => 'nullable|string|max:255',
        ]);

        $session = $extracurricular->sessions()->create([
            'date' => $request->date,
            'agenda' => $request->agenda,
        ]);

        return redirect()->route('extracurriculars.sessions.show', [$extracurricular, $session])
            ->with('success', 'Sesi pertemuan berhasil dibuat. Silakan isi presensi.');
    }

    public function show(Extracurricular $extracurricular, ExtracurricularSession $session)
    {
        $activePeriod = AcademicPeriod::current();

        $extracurricular->load(['students' => function ($q) use ($activePeriod) {
            $q->with('classRoom')
                ->when($activePeriod, fn ($q) => $q->where('student_extracurriculars.academic_period_id', $activePeriod->id))
                ->orderBy('full_name', 'asc');
        }]);

        $attendances = $session->attendances()->get()->keyBy('student_id');
        $images = $session->images()->latest()->get();

        return view('extracurriculars.sessions.show', compact('extracurricular', 'session', 'attendances', 'images', 'activePeriod') + [
            // Blade still reads $activeAcademic; converted in the view pass.
            'activeAcademic' => $activePeriod?->academicYear,
        ]);
    }

    public function update(Request $request, Extracurricular $extracurricular, ExtracurricularSession $session)
    {
        $request->validate([
            'date' => 'required|date',
            'agenda' => 'nullable|string|max:255',
        ]);

        $session->update([
            'date' => $request->date,
            'agenda' => $request->agenda,
        ]);

        return back()->with('success', 'Detail sesi berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular, ExtracurricularSession $session)
    {
        $session->delete();

        return redirect()->route('extracurriculars.show', $extracurricular)->with('success', 'Sesi pertemuan berhasil dihapus.');
    }

    public function saveAttendances(Request $request, Extracurricular $extracurricular, ExtracurricularSession $session)
    {
        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.status' => 'required|in:hadir,izin,sakit,alpa',
            'attendances.*.notes' => 'nullable|string',
        ]);

        foreach ($request->attendances as $studentId => $data) {
            ExtracurricularAttendance::updateOrCreate(
                [
                    'session_id' => $session->id,
                    'student_id' => $studentId,
                ],
                [
                    'status' => $data['status'],
                    'notes' => $data['notes'] ?? null,
                    'recorded_by' => auth()->id(),
                ]
            );
        }

        return back()->with('success', 'Data presensi berhasil disimpan.');
    }

    public function uploadImage(Request $request, Extracurricular $extracurricular, ExtracurricularSession $session)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('extracurricular_images', 'public');
                $session->images()->create([
                    'image_path' => '/storage/'.$path,
                ]);
            }
        }

        return back()->with('success', 'Dokumentasi berhasil diunggah.');
    }

    public function destroyImage(Extracurricular $extracurricular, ExtracurricularSession $session, ExtracurricularSessionImage $image)
    {
        if (str_starts_with($image->image_path, '/storage/')) {
            $storagePath = substr($image->image_path, 9);
            Storage::disk('public')->delete($storagePath);
        }

        $image->delete();

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }
}
