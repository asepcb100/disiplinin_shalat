<?php

namespace App\Http\Controllers;

use App\Models\DocArticle;
use App\Models\DocArticleImage;
use App\Models\DocCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = DocArticle::with(['category', 'images'])
            ->orderBy('category_id')
            ->orderBy('order');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(15)->withQueryString();
        $categories = DocCategory::orderBy('order')->get();
        $totalArticles = DocArticle::count();
        $publishedCount = DocArticle::where('is_published', true)->count();

        return view('admin.docs.index', compact('articles', 'categories', 'totalArticles', 'publishedCount'));
    }

    public function create(): View
    {
        $categories = DocCategory::orderBy('order')->get();
        $roles = [
            'semua' => 'Semua Pengguna',
            'admin' => 'Administrator',
            'guru' => 'Guru & Staf',
            'siswa' => 'Siswa',
        ];

        return view('admin.docs.create', compact('categories', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:doc_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', 'unique:doc_articles,slug'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'target_role' => ['required', 'string', 'max:50'],
            'badge' => ['nullable', 'string', 'max:30'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'screenshots.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            $count = DocArticle::where('slug', 'like', $validated['slug'].'%')->count();
            if ($count > 0) {
                $validated['slug'] .= '-'.($count + 1);
            }
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('docs/covers', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['order'] = $validated['order'] ?? 0;

        $article = DocArticle::create($validated);

        // Upload gallery screenshots jika ada
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $index => $file) {
                $path = $file->store('docs/screenshots', 'public');
                $caption = $request->captions[$index] ?? null;

                DocArticleImage::create([
                    'doc_article_id' => $article->id,
                    'image_path' => $path,
                    'caption' => $caption,
                    'order' => $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.docs.index')
            ->with('success', 'Dokumentasi fitur baru berhasil ditambahkan.');
    }

    public function edit(DocArticle $docs_management): View
    {
        $article = $docs_management;
        $article->load(['category', 'images' => fn ($q) => $q->orderBy('order')]);
        $categories = DocCategory::orderBy('order')->get();
        $roles = [
            'semua' => 'Semua Pengguna',
            'admin' => 'Administrator',
            'guru' => 'Guru & Staf',
            'siswa' => 'Siswa',
        ];

        return view('admin.docs.edit', compact('article', 'categories', 'roles'));
    }

    public function update(Request $request, DocArticle $docs_management): RedirectResponse
    {
        $article = $docs_management;

        $validated = $request->validate([
            'category_id' => ['required', 'exists:doc_categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', 'unique:doc_articles,slug,'.$article->id],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'target_role' => ['required', 'string', 'max:50'],
            'badge' => ['nullable', 'string', 'max:30'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'screenshots.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'captions.*' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('featured_image')) {
            if ($article->featured_image) {
                Storage::disk('public')->delete($article->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('docs/covers', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published');
        $validated['order'] = $validated['order'] ?? 0;

        $article->update($validated);

        // Upload additional screenshots jika ada
        if ($request->hasFile('screenshots')) {
            $lastOrder = $article->images()->max('order') ?? 0;
            foreach ($request->file('screenshots') as $index => $file) {
                $path = $file->store('docs/screenshots', 'public');
                $caption = $request->captions[$index] ?? null;

                DocArticleImage::create([
                    'doc_article_id' => $article->id,
                    'image_path' => $path,
                    'caption' => $caption,
                    'order' => $lastOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.docs.index')
            ->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(DocArticle $docs_management): RedirectResponse
    {
        $article = $docs_management;

        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }

        foreach ($article->images as $img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }

        $article->delete();

        return redirect()->route('admin.docs.index')
            ->with('success', 'Dokumentasi berhasil dihapus.');
    }

    public function destroyImage(DocArticleImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return redirect()->back()
            ->with('success', 'Screenshot berhasil dihapus.');
    }
}
