<?php

namespace App\Http\Controllers;

use App\Models\RewardCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RewardCategoryController extends Controller
{
    /**
     * Display a listing of reward categories.
     */
    public function index(Request $request): View
    {
        $totalCategories = RewardCategory::count();
        $activeCategories = RewardCategory::where('is_active', true)->count();
        $autoCategories = RewardCategory::where('is_automatic', true)->count();
        $manualCategories = RewardCategory::where('is_automatic', false)->count();

        return view('reward-categories.index', compact(
            'totalCategories',
            'activeCategories',
            'autoCategories',
            'manualCategories'
        ));
    }

    /**
     * Server-side DataTables endpoint for reward categories.
     */
    public function data(Request $request): JsonResponse
    {
        $query = RewardCategory::withCount('rewards');
        $totalRecords = RewardCategory::count();

        // Search filter
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('code', 'like', "%{$searchValue}%")
                    ->orWhere('description', 'like', "%{$searchValue}%")
                    ->orWhere('type', 'like', "%{$searchValue}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $filteredRecords = (clone $query)->count();

        // Sorting
        $columns = ['id', 'name', 'point_value', 'type', 'is_automatic', 'rewards_count', 'is_active', 'id'];
        $orderColIndex = $request->input('order.0.column', 1);
        $orderDir = $request->input('order.0.dir', 'asc');
        $orderCol = $columns[$orderColIndex] ?? 'name';
        $query->orderBy($orderCol, $orderDir);

        // Pagination
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 20);
        if ($length > 0) {
            $query->skip($start)->take($length);
        }

        $categories = $query->get();

        $data = [];
        $no = $start + 1;

        foreach ($categories as $cat) {
            $editJson = htmlspecialchars(json_encode([
                'id' => $cat->id,
                'code' => $cat->code,
                'name' => $cat->name,
                'point_value' => $cat->point_value,
                'type' => $cat->type,
                'description' => $cat->description ?? '',
                'is_automatic' => (bool) $cat->is_automatic,
                'is_active' => (bool) $cat->is_active,
            ]), ENT_QUOTES, 'UTF-8');

            $categoryHtml = '<div class="min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-black bg-emerald-50 text-emerald-800 border border-emerald-200/80 shrink-0">'.e($cat->code).'</span>
                    <span class="font-black text-slate-800 text-xs sm:text-sm leading-tight">'.e($cat->name).'</span>
                </div>
                <span class="text-[11px] text-slate-400 font-medium line-clamp-1 block">'.e($cat->description ?? '-').'</span>
            </div>';

            $pointHtml = '<span class="px-2.5 py-1 rounded-xl bg-emerald-100/80 text-emerald-800 text-xs font-black shadow-xs inline-flex items-center gap-1">
                <span>+'.$cat->point_value.'</span>
                <span class="text-[10px] text-emerald-600 uppercase">Pts</span>
            </span>';

            $typeLabel = match ($cat->type) {
                'attendance' => 'Kehadiran',
                'achievement' => 'Prestasi',
                'duty' => 'Petugas',
                'behavior' => 'Karakter',
                default => ucfirst($cat->type),
            };
            $typeHtml = '<span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">'.e($typeLabel).'</span>';

            $triggerHtml = $cat->is_automatic
                ? '<span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">Auto (Presensi)</span>'
                : '<span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-600">Manual Input</span>';

            $usageHtml = '<span class="text-xs font-black text-slate-700 tabular-nums">'.number_format($cat->rewards_count).' <span class="text-[10px] text-slate-400 font-bold">Kali</span></span>';

            $statusHtml = $cat->is_active
                ? '<span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-emerald-100 text-emerald-800 inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                   </span>'
                : '<span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-slate-100 text-slate-500 inline-flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
                   </span>';

            $actionsHtml = '<div class="flex items-center justify-end gap-1.5">
                <button type="button" onclick=\'openEditCategoryModal('.$editJson.')\' class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition" title="Edit Kategori">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>';

            if ($cat->rewards_count === 0) {
                $destroyUrl = route('reward-categories.destroy', $cat->id);
                $csrf = csrf_field();
                $method = method_field('DELETE');
                $actionsHtml .= '<form action="'.$destroyUrl.'" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus kategori reward ini?\');" class="inline m-0">
                    '.$csrf.'
                    '.$method.'
                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Hapus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>';
            }

            $actionsHtml .= '</div>';

            $data[] = [
                $no++,
                $categoryHtml,
                $pointHtml,
                $typeHtml,
                $triggerHtml,
                $usageHtml,
                $statusHtml,
                $actionsHtml,
            ];
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    /**
     * Store a newly created reward category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:reward_categories,code'],
            'name' => ['required', 'string', 'max:100'],
            'point_value' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'is_automatic' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_automatic'] = $request->boolean('is_automatic', false);
        $validated['is_active'] = $request->boolean('is_active', true);

        RewardCategory::create($validated);

        return redirect()->route('reward-categories.index')->with('success', 'Kategori reward berhasil ditambahkan.');
    }

    /**
     * Update the specified reward category.
     */
    public function update(Request $request, RewardCategory $rewardCategory): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:reward_categories,code,'.$rewardCategory->id],
            'name' => ['required', 'string', 'max:100'],
            'point_value' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'is_automatic' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_automatic'] = $request->boolean('is_automatic', false);
        $validated['is_active'] = $request->boolean('is_active', true);

        $rewardCategory->update($validated);

        return redirect()->route('reward-categories.index')->with('success', 'Kategori reward berhasil diperbarui.');
    }

    /**
     * Remove the specified reward category.
     */
    public function destroy(RewardCategory $rewardCategory): RedirectResponse
    {
        if ($rewardCategory->rewards()->exists()) {
            return redirect()->route('reward-categories.index')->with('error', 'Kategori tidak dapat dihapus karena sudah memiliki riwayat reward siswa.');
        }

        $rewardCategory->delete();

        return redirect()->route('reward-categories.index')->with('success', 'Kategori reward berhasil dihapus.');
    }
}
