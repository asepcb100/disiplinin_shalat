<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function index(Request $request): View
    {
        $query = Scholarship::withCount('recipients')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('source', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $scholarships = $query->paginate(15)->withQueryString();
        $totalPrograms = Scholarship::count();
        $activePrograms = Scholarship::where('is_active', true)->count();

        $categories = [
            'prestasi' => 'Prestasi Akademik / Non-Akademik',
            'afirmasi_kip' => 'Afirmasi / KIP / PIP Kemendikbud',
            'tahfidz' => 'Tahfidz Al-Qur\'an',
            'lazismu' => 'Lazismu / Muhammadiyah',
            'yayasan' => 'Yayasan / Sekolah',
            'alumni' => 'Alumni / Donatur Perorangan',
            'lainnya' => 'Lainnya',
        ];

        return view('scholarships.programs.index', compact(
            'scholarships',
            'totalPrograms',
            'activePrograms',
            'categories'
        ));
    }

    public function create(): View
    {
        $categories = [
            'prestasi' => 'Prestasi Akademik / Non-Akademik',
            'afirmasi_kip' => 'Afirmasi / KIP / PIP Kemendikbud',
            'tahfidz' => 'Tahfidz Al-Qur\'an',
            'lazismu' => 'Lazismu / Muhammadiyah',
            'yayasan' => 'Yayasan / Sekolah',
            'alumni' => 'Alumni / Donatur Perorangan',
            'lainnya' => 'Lainnya',
        ];

        return view('scholarships.programs.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:50', 'unique:scholarships,code'],
            'category' => ['required', 'string', 'max:60'],
            'source' => ['required', 'string', 'max:100'],
            'default_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Scholarship::create($validated);

        return redirect()->route('scholarship-programs.index')
            ->with('success', 'Program beasiswa baru berhasil ditambahkan.');
    }

    public function show(Scholarship $scholarship): View
    {
        $scholarship->load(['recipients.student.classRoom', 'recipients.academicYear']);
        $totalRecipients = $scholarship->recipients->count();
        $totalDisbursed = $scholarship->recipients->sum('amount');

        return view('scholarships.programs.show', compact('scholarship', 'totalRecipients', 'totalDisbursed'));
    }

    public function edit(Scholarship $scholarship): View
    {
        $categories = [
            'prestasi' => 'Prestasi Akademik / Non-Akademik',
            'afirmasi_kip' => 'Afirmasi / KIP / PIP Kemendikbud',
            'tahfidz' => 'Tahfidz Al-Qur\'an',
            'lazismu' => 'Lazismu / Muhammadiyah',
            'yayasan' => 'Yayasan / Sekolah',
            'alumni' => 'Alumni / Donatur Perorangan',
            'lainnya' => 'Lainnya',
        ];

        return view('scholarships.programs.edit', compact('scholarship', 'categories'));
    }

    public function update(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:50', 'unique:scholarships,code,'.$scholarship->id],
            'category' => ['required', 'string', 'max:60'],
            'source' => ['required', 'string', 'max:100'],
            'default_amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $scholarship->update($validated);

        return redirect()->route('scholarship-programs.index')
            ->with('success', 'Program beasiswa berhasil diperbarui.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        if ($scholarship->recipients()->exists()) {
            return redirect()->back()
                ->with('error', 'Program beasiswa tidak dapat dihapus karena sudah memiliki data riwayat penerima.');
        }

        $scholarship->delete();

        return redirect()->route('scholarship-programs.index')
            ->with('success', 'Program beasiswa berhasil dihapus.');
    }
}
