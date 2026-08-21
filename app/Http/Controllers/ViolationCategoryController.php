<?php

namespace App\Http\Controllers;

use App\Models\ViolationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ViolationCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ViolationCategory::withCount('violations');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $categories = $query->orderBy('severity')->get();

        if ($request->ajax()) {
            return response()->view('violation-categories.partials.list', compact('categories'))
                ->header('X-Count', $categories->count());
        }

        return view('violation-categories.index', compact('categories'));
    }

    public function create()
    {
        $lastCodes = ViolationCategory::selectRaw("MAX(CAST(SUBSTRING(code, 2) AS UNSIGNED)) as max_num, SUBSTRING(code, 1, 1) as prefix")
            ->groupBy('prefix')
            ->pluck('max_num', 'prefix');

        return view('violation-categories.create', compact('lastCodes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categories'                         => ['required', 'array', 'min:1'],
            'categories.*.name'                  => ['required', 'string', 'max:255'],
            'categories.*.severity'              => ['required', 'in:ringan,sedang,berat'],
            'categories.*.point_value'           => ['required', 'integer', 'min:1'],
            'categories.*.is_late'               => ['sometimes', 'boolean'],
        ]);

        $lastCodes = ViolationCategory::selectRaw("MAX(CAST(SUBSTRING(code, 2) AS UNSIGNED)) as max_num, SUBSTRING(code, 1, 1) as prefix")
            ->groupBy('prefix')
            ->pluck('max_num', 'prefix')
            ->toArray();

        $counters = [
            'R' => (int) ($lastCodes['R'] ?? 0),
            'S' => (int) ($lastCodes['S'] ?? 0),
            'B' => (int) ($lastCodes['B'] ?? 0),
        ];

        $prefixMap = [
            'ringan'  => 'R',
            'sedang'  => 'S',
            'berat'   => 'B',
        ];

        foreach ($request->categories as $item) {
            $prefix = $prefixMap[$item['severity']];
            $counters[$prefix]++;
            $code = $prefix . str_pad($counters[$prefix], 2, '0', STR_PAD_LEFT);

            ViolationCategory::create([
                'id'           => Str::uuid(),
                'code'         => $code,
                'name'         => $item['name'],
                'severity'     => $item['severity'],
                'point_value'  => $item['point_value'],
                'is_late'      => $item['is_late'] ?? false,
            ]);
        }

        $total = count($request->categories);
        return redirect()->route('violation-categories.index')->with('success', "{$total} kategori pelanggaran berhasil ditambahkan.");
    }

    public function edit(ViolationCategory $violationCategory)
    {
        return view('violation-categories.edit', compact('violationCategory'));
    }

    public function update(Request $request, ViolationCategory $violationCategory)
    {
        $request->validate([
            'name'       => ['required', 'string'],
            'severity'   => ['required', 'in:ringan,sedang,berat'],
            'point_value' => ['required', 'integer', 'min:1'],
            'is_late'    => ['sometimes', 'boolean'],
        ]);

        $data = $request->only(['name', 'severity', 'point_value']);
        $data['is_late'] = $request->boolean('is_late');

        if ($violationCategory->severity !== $request->severity) {
            $prefixMap = ['ringan' => 'R', 'sedang' => 'S', 'berat' => 'B'];
            $newPrefix = $prefixMap[$request->severity];
            $maxNum = ViolationCategory::where('code', 'like', $newPrefix . '%')
                ->selectRaw("MAX(CAST(SUBSTRING(code, 2) AS UNSIGNED)) as max_num")
                ->value('max_num') ?? 0;
            $data['code'] = $newPrefix . str_pad($maxNum + 1, 2, '0', STR_PAD_LEFT);
        }

        $violationCategory->update($data);

        return redirect()->route('violation-categories.index')->with('success', 'Kategori pelanggaran berhasil diperbarui.');
    }

    public function destroy(ViolationCategory $violationCategory)
    {
        $violationCategory->delete();
        return redirect()->route('violation-categories.index')->with('success', 'Kategori pelanggaran berhasil dihapus.');
    }
}
