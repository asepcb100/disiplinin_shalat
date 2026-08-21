<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extracurricular;
use App\Models\ExtracurricularSession;
use Carbon\Carbon;

class ExtracurricularAttendanceDashboardController extends Controller
{
    public function index(Request $request)
    {
        $activeAcademic = \App\Models\AcademicYear::where('is_active', true)->first();
        $user = auth()->user();
        $isAdmin = $user->hasRole('admin');
        
        // Cek apakah user memiliki role pembina_eskul atau pembina
        $isPembina = $user->hasRole('pembina_eskul') || $user->hasRole('pembina');
        
        if (!$isAdmin && !$isPembina) {
            abort(403, 'Akses ditolak. Anda bukan pembina ekstrakurikuler.');
        }

        $teacher = $user->teacher;

        $extracurricularsQuery = Extracurricular::with(['coach.user'])
            ->where('is_active', true);
            
        if ($activeAcademic) {
            $extracurricularsQuery->where('academic_year_id', $activeAcademic->id);
        }

        // Jika bukan admin dan merupakan guru/pembina, filter ekskul yang diampu saja
        if (!$isAdmin && $teacher) {
            $extracurricularsQuery->where('coach_teacher_id', $teacher->id);
        }

        $extracurriculars = $extracurricularsQuery->get();
        $ekskulIds = $extracurriculars->pluck('id');

        $todaySessions = ExtracurricularSession::with(['extracurricular', 'attendances'])
            ->whereIn('extracurricular_id', $ekskulIds)
            ->whereDate('date', Carbon::today())
            ->orderBy('created_at', 'desc')
            ->get();
            
        $pastSessions = ExtracurricularSession::with(['extracurricular', 'attendances'])
            ->whereIn('extracurricular_id', $ekskulIds)
            ->whereDate('date', '<', Carbon::today())
            ->orderBy('date', 'desc')
            ->limit(20)
            ->get();

        return view('extracurriculars.attendances.index', compact('extracurriculars', 'todaySessions', 'pastSessions', 'isAdmin', 'teacher'));
    }

    public function storeSession(Request $request)
    {
        $request->validate([
            'extracurricular_id' => 'required|exists:extracurriculars,id',
            'date' => 'required|date',
            'agenda' => 'nullable|string|max:255',
        ]);

        $extracurricular = Extracurricular::findOrFail($request->extracurricular_id);

        $session = $extracurricular->sessions()->create([
            'date' => $request->date,
            'agenda' => $request->agenda,
        ]);

        return redirect()->route('extracurriculars.sessions.show', [$extracurricular->id, $session->id, 'from' => 'dashboard'])
            ->with('success', 'Sesi pertemuan berhasil dibuat. Silakan isi presensi.');
    }
}
