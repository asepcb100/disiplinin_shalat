<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamTypeController extends Controller
{
    /**
     * Display a listing of exam types.
     */
    public function index(Request $request): View
    {
        $totalTypes = ExamType::count();
        $activeTypes = ExamType::where('is_active', true)->count();
        $inactiveTypes = ExamType::where('is_active', false)->count();
        $totalExams = Exam::count();

        return view('exam-types.index', compact(
            'totalTypes',
            'activeTypes',
            'inactiveTypes',
            'totalExams'
        ));
    }

    /**
     * Server-side DataTables JSON endpoint.
     */
    public function data(Request $request): JsonResponse
    {
        $draw = (int) $request->input('draw', 1);
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $searchValue = $request->input('search.value');
        $statusFilter = $request->input('is_active');

        $query = ExamType::withCount('exams');

        $recordsTotal = (clone $query)->count();

        if (! empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('code', 'like', "%{$searchValue}%")
                    ->orWhere('description', 'like', "%{$searchValue}%");
            });
        }

        if ($statusFilter !== null && $statusFilter !== '') {
            $query->where('is_active', (bool) $statusFilter);
        }

        $recordsFiltered = (clone $query)->count();

        // Ordering
        $orderColumnIndex = $request->input('order.0.column');
        $orderDirection = $request->input('order.0.dir', 'asc');
        $columns = [0 => 'code', 1 => 'code', 2 => 'name', 3 => 'weight_percentage', 4 => 'exams_count', 5 => 'is_active'];
        $orderColumn = $columns[$orderColumnIndex] ?? 'name';

        $types = $query->orderBy($orderColumn, $orderDirection)
            ->skip($start)
            ->take($length)
            ->get();

        $data = [];
        $index = $start + 1;

        foreach ($types as $type) {
            $jsonType = htmlspecialchars(json_encode([
                'id' => $type->id,
                'code' => $type->code,
                'name' => $type->name,
                'weight_percentage' => $type->weight_percentage,
                'description' => $type->description,
                'is_active' => (bool) $type->is_active,
            ]), ENT_QUOTES, 'UTF-8');

            $actions = '<div class="flex items-center justify-center gap-1.5">';
            $actions .= '<button type="button" onclick="openEditExamTypeModal('.$jsonType.')" class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition shadow-sm" title="Edit Jenis Ujian">';
            $actions .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>';
            $actions .= '</button>';

            if ($type->exams_count === 0) {
                $deleteRoute = route('exam-types.destroy', $type->id);
                $csrf = csrf_token();
                $actions .= '<form action="'.$deleteRoute.'" method="POST" onsubmit="return confirm(\'Yakin ingin menghapus jenis ujian ini?\');" class="inline">';
                $actions .= '<input type="hidden" name="_token" value="'.$csrf.'">';
                $actions .= '<input type="hidden" name="_method" value="DELETE">';
                $actions .= '<button type="submit" class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition shadow-sm" title="Hapus Jenis Ujian">';
                $actions .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';
                $actions .= '</button></form>';
            } else {
                $actions .= '<span class="w-8 h-8 rounded-xl bg-gray-100 text-gray-300 flex items-center justify-center cursor-not-allowed" title="Sedang digunakan pada '.$type->exams_count.' sesi ujian">';
                $actions .= '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0H10m4-11a4 4 0 00-8 0v3h8V4z"/></svg>';
                $actions .= '</span>';
            }
            $actions .= '</div>';

            $codeBadge = '<span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black bg-indigo-50 text-indigo-700 border border-indigo-100 shadow-sm">'.e($type->code).'</span>';

            $nameHtml = '<div><p class="font-extrabold text-gray-900 text-xs sm:text-sm">'.e($type->name).'</p>';
            if ($type->description) {
                $nameHtml .= '<p class="text-[11px] font-medium text-gray-400 mt-0.5 line-clamp-1">'.e($type->description).'</p>';
            }
            $nameHtml .= '</div>';

            $weightBadge = '<span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black bg-purple-50 text-purple-700 border border-purple-100">'.e($type->weight_percentage).'%</span>';

            $examsBadge = '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-black bg-slate-50 text-slate-700 border border-slate-200"><svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>'.e($type->exams_count).' Sesi</span>';

            $statusBadge = $type->is_active
                ? '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-black bg-emerald-100 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif</span>'
                : '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-black bg-gray-100 text-gray-500"><span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Nonaktif</span>';

            $data[] = [
                '<span class="font-bold text-gray-400 text-xs">'.$index++.'</span>',
                $codeBadge,
                $nameHtml,
                $weightBadge,
                $examsBadge,
                $statusBadge,
                $actions,
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Store a newly created exam type.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:exam_types,code'],
            'name' => ['required', 'string', 'max:100'],
            'weight_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        ExamType::create($validated);

        return redirect()->route('exam-types.index')->with('success', 'Jenis ujian berhasil ditambahkan.');
    }

    /**
     * Update the specified exam type.
     */
    public function update(Request $request, ExamType $examType): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:exam_types,code,'.$examType->id],
            'name' => ['required', 'string', 'max:100'],
            'weight_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $examType->update($validated);

        return redirect()->route('exam-types.index')->with('success', 'Jenis ujian berhasil diperbarui.');
    }

    /**
     * Remove the specified exam type.
     */
    public function destroy(ExamType $examType): RedirectResponse
    {
        if ($examType->exams()->exists()) {
            return redirect()->route('exam-types.index')->with('error', 'Jenis ujian tidak dapat dihapus karena masih digunakan pada data ujian.');
        }

        $examType->delete();

        return redirect()->route('exam-types.index')->with('success', 'Jenis ujian berhasil dihapus.');
    }
}
