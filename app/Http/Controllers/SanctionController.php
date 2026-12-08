<?php

namespace App\Http\Controllers;

use App\Models\Sanction;
use Illuminate\Http\Request;

class SanctionController extends Controller
{
    public function index(Request $request)
    {
        $sanctions = Sanction::with(['student.classRoom', 'violation', 'handler'])
            ->orderByDesc('sanction_date')
            ->get();

        $totalSanctions = $sanctions->count();

        return view('sanctions.index', compact('sanctions', 'totalSanctions'));
    }

    public function create(Request $request)
    {
        $student_id = $request->get('student_id');
        $violation_id = $request->get('violation_id');

        return view('sanctions.create', compact('student_id', 'violation_id'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_id' => 'nullable|exists:violations,id',
            'sanction_type' => 'required|in:teguran_lisan,teguran_tertulis,panggilan_ortu,skorsing,dikeluarkan',
            'sanction_date' => 'required|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:diproses,selesai',
        ]);

        $validated['handled_by'] = auth()->id();

        Sanction::create($validated);

        return redirect()->route('sanctions.index')->with('success', 'Sanction created successfully.');
    }

    public function edit(Sanction $sanction)
    {
        return view('sanctions.edit', compact('sanction'));
    }

    public function update(Request $request, Sanction $sanction)
    {
        $validated = $request->validate([
            'sanction_type' => 'required|in:teguran_lisan,teguran_tertulis,panggilan_ortu,skorsing,dikeluarkan',
            'sanction_date' => 'required|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:diproses,selesai',
        ]);

        $sanction->update($validated);

        return redirect()->route('sanctions.index')->with('success', 'Sanction updated successfully.');
    }

    public function destroy(Sanction $sanction)
    {
        $sanction->delete();

        return redirect()->route('sanctions.index')->with('success', 'Sanction deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:sanctions,id',
        ]);

        Sanction::whereIn('id', $request->ids)->delete();

        return redirect()->route('sanctions.index')->with('success', count($request->ids).' data sanksi berhasil dihapus!');
    }
}
