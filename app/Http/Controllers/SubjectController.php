<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $subjects = $query->get();

        if ($request->ajax()) {
            return view('subjects.partials.list', compact('subjects'))->render();
        }

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal berisi :max karakter.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal bernilai :min.',
        ];

        $attributes = [
            'code' => 'Kode Mata Pelajaran',
            'name' => 'Nama Mata Pelajaran',
            'hours_per_week' => 'Jam Per Minggu',
            'color_hex' => 'Warna Tema',
        ];

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:subjects',
            'name' => 'required|string|max:255',
            'hours_per_week' => 'required|integer|min:1|max:40',
            'color_hex' => 'nullable|string|max:7',
        ], $messages, $attributes);

        $validated['is_active'] = $request->has('is_active');

        Subject::create($validated);

        return redirect()->route('subjects.index')->with('success', 'Data mata pelajaran berhasil ditambahkan!');
    }

    public function show(Subject $subject)
    {
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $messages = [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal berisi :max karakter.',
            'unique' => ':attribute sudah terdaftar di sistem.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal bernilai :min.',
        ];

        $attributes = [
            'code' => 'Kode Mata Pelajaran',
            'name' => 'Nama Mata Pelajaran',
            'hours_per_week' => 'Jam Per Minggu',
            'color_hex' => 'Warna Tema',
        ];

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('subjects')->ignore($subject->id)],
            'name' => 'required|string|max:255',
            'hours_per_week' => 'required|integer|min:1|max:40',
            'color_hex' => 'nullable|string|max:7',
        ], $messages, $attributes);

        $validated['is_active'] = $request->has('is_active');

        $subject->update($validated);

        return redirect()->route('subjects.index')->with('success', 'Data mata pelajaran berhasil diperbarui!');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Data mata pelajaran berhasil dihapus!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'uuid',
        ]);

        Subject::whereIn('id', $request->ids)->delete();

        return redirect()->route('subjects.index')->with('success', count($request->ids) . ' mata pelajaran berhasil dihapus!');
    }
}
