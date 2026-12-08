<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Holiday::orderBy('date', 'desc');

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereDate('date', 'like', "%{$search}%")
                    ->orWhereDate('end_date', 'like', "%{$search}%");
            });
        }

        $holidays = $query->get();

        if ($request->ajax()) {
            return view('holidays.partials.list', compact('holidays'))->render();
        }

        return view('holidays.index', compact('holidays'));
    }

    public function create()
    {
        return view('holidays.create');
    }

    private function getValidationMessages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'date' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'after_or_equal' => ':attribute harus setelah atau sama dengan tanggal mulai.',
        ];
    }

    private function getValidationAttributes()
    {
        return [
            'name' => 'Nama Hari Libur',
            'date' => 'Tanggal Libur',
            'end_date' => 'Tanggal Selesai',
            'description' => 'Keterangan',
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:date',
            'description' => 'nullable|string|max:1000',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        Holiday::create($validated);

        return redirect()->route('holidays.index')->with('success', 'Hari libur berhasil ditambahkan!');
    }

    public function show(Holiday $holiday)
    {
        //
    }

    public function edit(Holiday $holiday)
    {
        return view('holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:date',
            'description' => 'nullable|string|max:1000',
        ], $this->getValidationMessages(), $this->getValidationAttributes());

        $holiday->update($validated);

        return redirect()->route('holidays.index')->with('success', 'Hari libur berhasil diperbarui!');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();

        return redirect()->route('holidays.index')->with('success', 'Hari libur berhasil dihapus!');
    }
}
