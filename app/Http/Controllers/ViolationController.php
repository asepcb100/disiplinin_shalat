<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use App\Models\ViolationCategory;
use App\Models\Student;
use App\Models\ViolationImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ViolationController extends Controller
{
    public function index(Request $request)
    {
        $query = Violation::with(['student', 'category', 'reporter'])
            ->orderByDesc('date');

        if (auth()->user()->hasRole('teacher')) {
            $query->where('reported_by', auth()->id());
        }

        if ($search = $request->search) {
            $query->whereHas('student', fn($q) => $q->where('full_name', 'like', "%{$search}%"));
        }

        $selectedCategory = null;
        if ($categoryId = $request->category_id) {
            $query->where('violation_category_id', $categoryId);
            $selectedCategory = ViolationCategory::withCount('violations')->find($categoryId);
        }

        if ($dateFrom = $request->date_from) {
            $query->where('date', '>=', $dateFrom);
        }

        if ($dateTo = $request->date_to) {
            $query->where('date', '<=', $dateTo);
        }

        if ($classId = $request->class_id) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $classId));
        }

        $violations = $query->paginate(25)->withQueryString();

        $totalViolations = Violation::count();
        $violationsThisMonth = Violation::whereMonth('date', now()->month)
                                        ->whereYear('date', now()->year)
                                        ->count();
        $topCategory = ViolationCategory::withCount('violations')
            ->orderByDesc('violations_count')
            ->first();
            
        $categories = ViolationCategory::orderBy('name')->get();

        if ($request->ajax()) {
            return view('violations.partials.list', compact('violations', 'totalViolations', 'violationsThisMonth', 'topCategory', 'selectedCategory', 'categories'))->render();
        }

        return view('violations.index', compact('violations', 'totalViolations', 'violationsThisMonth', 'topCategory', 'selectedCategory', 'categories'));
    }

    public function create()
    {
        $categories = ViolationCategory::orderBy('name')->get();
        $students   = Student::with('classRoom')->orderBy('full_name')->get();
        return view('violations.create', compact('categories', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'violation_category_id' => ['required', 'exists:violation_categories,id'],
            'date'                  => ['required', 'date'],
            'violations'            => ['required', 'array', 'min:1'],
            'violations.*.student_id' => ['required', 'exists:students,id'],
            'violations.*.description' => ['nullable', 'string'],
            'violations.*.images'   => ['nullable', 'array'],
            'violations.*.images.*' => ['image', 'max:2048'],
        ]);

        $category = ViolationCategory::findOrFail($request->violation_category_id);
        $count = 0;

        foreach ($request->violations as $item) {
            $violation = Violation::create([
                'student_id'            => $item['student_id'],
                'violation_category_id' => $request->violation_category_id,
                'reported_by'           => auth()->id(),
                'date'                  => $request->date,
                'point_deducted'        => $category->point_value,
                'description'           => $item['description'] ?? null,
                'status'                => 'tercatat',
            ]);

            if (isset($item['images']) && is_array($item['images'])) {
                foreach ($item['images'] as $image) {
                    $path = $this->convertToWebp($image, 'violations');
                    ViolationImage::create([
                        'violation_id' => $violation->id,
                        'image_path'   => $path,
                    ]);
                }
            }
            $count++;
        }

        $redirect = auth()->user()->hasRole('teacher')
            ? redirect()->route('dashboard')
            : redirect()->route('violations.index');

        return $redirect->with('success', "$count catatan pelanggaran berhasil disimpan.");
    }

    public function show(Violation $violation)
    {
        $violation->load(['student', 'category', 'reporter', 'images']);
        return view('violations.show', compact('violation'));
    }

    public function edit(Violation $violation)
    {
        $violation->load(['student', 'category', 'images']);
        $categories = ViolationCategory::orderBy('name')->get();
        return view('violations.edit', compact('violation', 'categories'));
    }

    public function update(Request $request, Violation $violation)
    {
        $request->validate([
            'violation_category_id' => ['required', 'exists:violation_categories,id'],
            'date'                  => ['required', 'date'],
            'description'           => ['nullable', 'string'],
            'status'                => ['required', 'in:tercatat,diverifikasi,ditindaklanjuti'],
            'images'                => ['nullable', 'array'],
            'images.*'              => ['image', 'max:2048'],
            'delete_images'         => ['nullable', 'array'],
            'delete_images.*'       => ['exists:violation_images,id'],
        ]);

        $category = ViolationCategory::findOrFail($request->violation_category_id);

        $violation->update([
            'violation_category_id' => $request->violation_category_id,
            'date'                  => $request->date,
            'point_deducted'        => $category->point_value,
            'description'           => $request->description,
            'status'                => $request->status,
        ]);

        if ($request->filled('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $img = ViolationImage::find($imageId);
                if ($img && $img->violation_id === $violation->id) {
                    Storage::disk('public')->delete($img->image_path);
                    $img->delete();
                }
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $this->convertToWebp($image, 'violations');
                ViolationImage::create([
                    'violation_id' => $violation->id,
                    'image_path'   => $path,
                ]);
            }
        }

        return redirect()->route('violations.index')->with('success', 'Catatan pelanggaran berhasil diperbarui.');
    }

    public function destroy(Violation $violation)
    {
        foreach ($violation->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $violation->delete();
        return redirect()->route('violations.index')->with('success', 'Catatan pelanggaran berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:violations,id',
        ]);

        foreach (Violation::whereIn('id', $request->ids)->with('images')->get() as $violation) {
            foreach ($violation->images as $img) {
                Storage::disk('public')->delete($img->image_path);
            }
            $violation->delete();
        }

        return redirect()->route('violations.index')->with('success', count($request->ids) . ' data pelanggaran berhasil dihapus!');
    }

    private function convertToWebp(UploadedFile $file, string $directory): string
    {
        $original = $file->getRealPath();
        $imageInfo = @getimagesize($original);

        if ($imageInfo === false) {
            return $file->store($directory, 'public');
        }

        $mime = $imageInfo['mime'];

        return match ($mime) {
            'image/jpeg' => $this->processGd($original, 'imagecreatefromjpeg', $directory),
            'image/png'  => $this->processGd($original, 'imagecreatefrompng', $directory),
            'image/gif'  => $this->processGd($original, 'imagecreatefromgif', $directory),
            'image/webp' => $file->store($directory, 'public'),
            default      => $file->store($directory, 'public'),
        };
    }

    private function processGd(string $path, string $createFunc, string $directory): string
    {
        $gd = $createFunc($path);
        $webpPath = Str::uuid() . '.webp';
        $fullPath = Storage::disk('public')->path($directory . '/' . $webpPath);

        @mkdir(dirname($fullPath), 0755, true);
        imagewebp($gd, $fullPath, 85);
        imagedestroy($gd);

        return $directory . '/' . $webpPath;
    }
}
