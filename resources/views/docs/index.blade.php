<x-layouts.docs :title="$currentPage['title'] ?? 'Dokumentasi'" :slug="$slug" :navigation="$navigation" :searchIndex="$searchIndex">
    
    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-1.5 text-[11px] font-bold text-gray-400 mb-6">
        <a href="{{ route('landing') }}" class="hover:text-teal-600 transition-colors">Beranda</a>
        <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('public.docs') }}" class="hover:text-teal-600 transition-colors">Docs</a>
        <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-[#136F7A] font-black">{{ $currentPage['title'] ?? 'Pengenalan' }}</span>
    </nav>

    <!-- Page Header -->
    <header class="mb-10 pb-8 border-b border-gray-100/80">
        <h1 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight mb-3">{{ $currentPage['title'] ?? '' }}</h1>
        <p class="text-base sm:text-lg font-medium text-gray-500 leading-relaxed max-w-3xl">{{ $currentPage['summary'] ?? '' }}</p>
    </header>

    <!-- Article Content (Dynamic Section) -->
    <article class="docs-content prose prose-teal max-w-none space-y-8 text-gray-700 font-normal leading-relaxed text-sm sm:text-base">
        @includeIf('docs.pages.' . $slug)
    </article>

    <!-- Page Navigation Footer (Previous / Next) -->
    <footer class="mt-16 pt-8 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @if($prevPage)
            <a href="{{ route('public.docs', $prevPage['slug']) }}" 
               class="group flex flex-col p-5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-teal-200 hover:shadow-md transition-all">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover:text-teal-600 transition-colors">&larr; Sebelumnya</span>
                <span class="text-[13px] font-bold text-gray-800 group-hover:text-[#136F7A] transition-colors">{{ $prevPage['title'] }}</span>
            </a>
        @else
            <div></div>
        @endif

        @if($nextPage)
            <a href="{{ route('public.docs', $nextPage['slug']) }}" 
               class="group flex flex-col items-end text-right p-5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-teal-200 hover:shadow-md transition-all sm:col-start-2">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover:text-teal-600 transition-colors">Selanjutnya &rarr;</span>
                <span class="text-[13px] font-bold text-gray-800 group-hover:text-[#136F7A] transition-colors">{{ $nextPage['title'] }}</span>
            </a>
        @endif
    </footer>

</x-layouts.docs>
