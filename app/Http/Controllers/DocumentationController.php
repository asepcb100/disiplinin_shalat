<?php

namespace App\Http\Controllers;

use App\Models\DocArticle;
use App\Models\DocCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    /**
     * Show the documentation page.
     */
    public function show(Request $request, ?string $page = null): View
    {
        // 1. Ambil kategori aktif beserta artikel yang dipublish
        $categories = DocCategory::with(['publishedArticles' => function ($query) {
            $query->orderBy('order');
        }])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        // 2. Ambil semua artikel untuk urutan navigasi & live search
        $allArticles = DocArticle::where('is_published', true)
            ->join('doc_categories', 'doc_articles.category_id', '=', 'doc_categories.id')
            ->where('doc_categories.is_active', true)
            ->orderBy('doc_categories.order')
            ->orderBy('doc_articles.order')
            ->select('doc_articles.*')
            ->get();

        // 3. Tentukan artikel aktif
        $slug = $page ?: ($allArticles->first()?->slug ?? 'introduction');

        $article = DocArticle::with(['category', 'images' => function ($q) {
            $q->orderBy('order');
        }])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        // Jika tidak ditemukan, fallback ke artikel pertama
        if (! $article && $allArticles->isNotEmpty()) {
            $article = $allArticles->first();
            $article->load(['category', 'images' => function ($q) {
                $q->orderBy('order');
            }]);
        }

        // 4. Hitung Previous & Next Article
        $prevArticle = null;
        $nextArticle = null;

        if ($article) {
            $currentIndex = $allArticles->search(fn ($item) => $item->id === $article->id);
            if ($currentIndex !== false) {
                $prevArticle = $currentIndex > 0 ? $allArticles->get($currentIndex - 1) : null;
                $nextArticle = $currentIndex < $allArticles->count() - 1 ? $allArticles->get($currentIndex + 1) : null;
            }
        }

        // 5. Search Index untuk Live Search Modal
        $searchIndex = $allArticles->map(function ($item) {
            return [
                'title' => $item->title,
                'slug' => $item->slug,
                'url' => route('public.docs', $item->slug),
                'summary' => $item->summary,
                'keywords' => $item->keywords,
                'badge' => $item->effective_badge,
            ];
        })->values();

        return view('docs.index', [
            'categories' => $categories,
            'article' => $article,
            'slug' => $article?->slug ?? $slug,
            'prevArticle' => $prevArticle,
            'nextArticle' => $nextArticle,
            'searchIndex' => $searchIndex,
        ]);
    }
}
