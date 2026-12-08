<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    /**
     * Display a listing of the parents.
     */
    public function index(Request $request)
    {
        $totalParents = Student::where(function ($q) {
            $q->whereNotNull('parent_name')->orWhereNotNull('parent_phone');
        })->count();

        $classes = ClassRoom::orderBy('grade')->orderBy('name')->get();

        return view('parents.index', compact('totalParents', 'classes'));
    }

    /**
     * Server-side DataTables endpoint for parents.
     */
    public function data(Request $request)
    {
        $query = Student::with('classRoom')
            ->where(function ($q) {
                $q->whereNotNull('parent_name')->orWhereNotNull('parent_phone');
            });

        $totalRecords = (clone $query)->count();

        // Search
        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '') {
            $query->where(function ($q) use ($searchValue) {
                $q->where('parent_name', 'like', "%{$searchValue}%")
                    ->orWhere('parent_phone', 'like', "%{$searchValue}%")
                    ->orWhere('full_name', 'like', "%{$searchValue}%")
                    ->orWhere('nis', 'like', "%{$searchValue}%")
                    ->orWhereHas('classRoom', function ($cq) use ($searchValue) {
                        $cq->where('name', 'like', "%{$searchValue}%");
                    });
            });
        }

        // Filter class_id
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $filteredRecords = (clone $query)->count();

        // Order
        if ($request->has('order.0.column')) {
            $colIdx = intval($request->input('order.0.column'));
            $colDir = $request->input('order.0.dir', 'asc') === 'desc' ? 'desc' : 'asc';

            if ($colIdx === 1) {
                $query->orderBy('parent_name', $colDir);
            } elseif ($colIdx === 2) {
                $query->orderBy('full_name', $colDir);
            } elseif ($colIdx === 3) {
                $query->orderBy('class_id', $colDir);
            } else {
                $query->orderBy('parent_name', 'asc');
            }
        } else {
            $query->orderBy('parent_name', 'asc');
        }

        // Pagination
        if ($request->has('start') && $request->input('length') != -1) {
            $query->skip(max(0, intval($request->input('start'))))
                ->take(max(1, intval($request->input('length', 20))));
        }

        $students = $query->get();
        $start = max(0, intval($request->input('start', 0)));
        $data = [];

        foreach ($students as $index => $student) {
            $displayIndex = $start + $index + 1;
            $studentUrl = route('students.show', $student);

            // No
            $noHtml = '<span class="text-[11px] font-bold text-gray-400">'.$displayIndex.'</span>';

            // Nama Orang Tua
            $parentNameHtml = '
                <div class="min-w-0">
                    <div class="text-xs font-black text-gray-900 truncate">
                        '.e($student->parent_name ?: 'Tidak Ada Nama').'
                    </div>
                    <div class="text-[10px] font-semibold text-gray-400 mt-0.5">
                        Wali dari: <span class="font-bold text-gray-700">'.e($student->full_name).'</span>
                    </div>
                </div>
            ';

            // Siswa (Nama + NIS + Link)
            $studentHtml = '
                <div class="min-w-0">
                    <a href="'.$studentUrl.'" class="text-xs font-black text-gray-900 hover:text-orange-600 transition-colors block truncate">
                        '.e($student->full_name).'
                    </a>
                    <div class="text-[10px] font-semibold text-gray-400 mt-0.5">
                        NIS: <span class="font-bold text-gray-600">'.e($student->nis ?: '-').'</span>'.($student->nisn ? ' &bull; NISN: <span class="font-bold text-gray-600">'.e($student->nisn).'</span>' : '').'
                    </div>
                </div>
            ';

            // Kelas
            $className = $student->classRoom?->name;
            $classHtml = $className ? '
                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold bg-orange-50 text-orange-700">
                    '.e($className).'
                </span>
            ' : '<span class="text-xs text-gray-400 italic">Belum Ada Kelas</span>';

            // WhatsApp / Telepon
            $cleanPhone = preg_replace('/[^0-9]/', '', (string) $student->parent_phone);
            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62'.substr($cleanPhone, 1);
            }

            if ($student->parent_phone) {
                $phoneHtml = '
                    <a href="https://wa.me/'.$cleanPhone.'" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.97.531 1.879.799 2.796.8 3.183 0 5.768-2.587 5.769-5.766.001-3.182-2.585-5.786-5.769-5.786zm3.376 8.204c-.149.418-.752.766-1.042.814-.282.046-.644.077-1.048-.052-.254-.081-.585-.205-1.015-.391-1.792-.777-2.955-2.577-3.045-2.698-.09-.12-1.02-1.356-1.02-2.587 0-1.231.644-1.838.872-2.088.228-.251.498-.314.664-.314.167 0 .334.002.48.009.153.007.359-.059.561.427.208.502.71 1.733.772 1.86.063.126.104.273.021.439-.083.167-.125.272-.25.418-.125.146-.263.327-.375.439-.125.125-.256.261-.11.512.146.251.649 1.07 1.391 1.732.954.851 1.758 1.115 2.008 1.24.25.125.396.105.543-.063.146-.167.625-.731.792-.981.167-.251.334-.209.563-.125.229.083 1.458.688 1.708.813.25.125.417.188.479.292.063.104.063.606-.086 1.024z"/></svg>
                        '.e($student->parent_phone).'
                    </a>
                ';
            } else {
                $phoneHtml = '<span class="text-xs text-gray-400 italic">Tidak ada nomor</span>';
            }

            // Aksi
            $actions = '
                <div class="flex items-center justify-end gap-1">
                    <a href="'.$studentUrl.'" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-orange-50 hover:text-orange-600 transition-colors" title="Lihat Profil Siswa">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
            ';
            if ($student->parent_phone) {
                $actions .= '
                    <a href="https://wa.me/'.$cleanPhone.'" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-xl flex items-center justify-center text-emerald-600 hover:bg-emerald-50 transition-colors" title="Kirim WhatsApp">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.97.531 1.879.799 2.796.8 3.183 0 5.768-2.587 5.769-5.766.001-3.182-2.585-5.786-5.769-5.786zm3.376 8.204c-.149.418-.752.766-1.042.814-.282.046-.644.077-1.048-.052-.254-.081-.585-.205-1.015-.391-1.792-.777-2.955-2.577-3.045-2.698-.09-.12-1.02-1.356-1.02-2.587 0-1.231.644-1.838.872-2.088.228-.251.498-.314.664-.314.167 0 .334.002.48.009.153.007.359-.059.561.427.208.502.71 1.733.772 1.86.063.126.104.273.021.439-.083.167-.125.272-.25.418-.125.146-.263.327-.375.439-.125.125-.256.261-.11.512.146.251.649 1.07 1.391 1.732.954.851 1.758 1.115 2.008 1.24.25.125.396.105.543-.063.146-.167.625-.731.792-.981.167-.251.334-.209.563-.125.229.083 1.458.688 1.708.813.25.125.417.188.479.292.063.104.063.606-.086 1.024z"/></svg>
                    </a>
                ';
            }
            $actions .= '</div>';

            $data[] = [
                $noHtml,
                $parentNameHtml,
                $studentHtml,
                $classHtml,
                $phoneHtml,
                $actions,
            ];
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }
}
