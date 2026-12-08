<x-layouts.docs :title="$article->title ?? 'Dokumentasi'" :slug="$slug" :categories="$categories" :searchIndex="$searchIndex">
    
    @if($article)
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-1.5 text-[11px] font-bold text-gray-400 mb-6 flex-wrap">
            <a href="{{ route('landing') }}" class="hover:text-teal-600 transition-colors">Beranda</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('public.docs') }}" class="hover:text-teal-600 transition-colors">Docs</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-500 uppercase tracking-wider">{{ $article->category?->name ?? 'Modul' }}</span>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-[#136F7A] font-black truncate max-w-xs">{{ $article->title }}</span>
        </nav>

        <!-- Page Hero Header (UI Style Baru dengan Logo Resmi) -->
        <header class="relative mb-8 rounded-3xl border border-teal-100/80 bg-gradient-to-br from-white via-teal-50/30 to-emerald-50/20 p-6 sm:p-7 shadow-sm overflow-hidden">
            <!-- Decorative Subtle Accent Glow -->
            <div class="absolute -right-8 -bottom-8 w-44 h-44 bg-teal-200/25 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-8 -top-8 w-32 h-32 bg-orange-100/30 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <!-- Top Row: Logo Badge & Title -->
                <div class="flex flex-col sm:flex-row sm:items-start gap-4 sm:gap-5 mb-4">
                    
                    <!-- Logo Badge Container -->
                    <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl bg-white p-2.5 shadow-sm border border-gray-100/90 flex items-center justify-center shrink-0 group hover:shadow-md transition-shadow">
                        <img src="{{ asset('images/logo_disiplin.png') }}" 
                             onerror="this.src='{{ asset('images/logosmkn1-gunjat.png') }}'" 
                             alt="Logo Disiplin.in" 
                             class="w-full h-full object-contain drop-shadow-xs">
                    </div>

                    <!-- Title & Badges -->
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-teal-600 text-white shadow-xs">
                                {{ $article->category?->name ?? 'MODUL DOKUMENTASI' }}
                            </span>
                            
                            @if($article->effective_badge)
                                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider {{ in_array(strtolower($article->effective_badge), ['baru', 'new']) ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-orange-100 text-orange-800 border border-orange-200' }}">
                                    {{ $article->effective_badge }}
                                </span>
                            @endif

                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-white/90 border border-gray-200 text-gray-600">
                                {{ $article->target_role === 'semua' ? 'Semua Pengguna' : 'Akses ' . ucfirst($article->target_role) }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 tracking-tight leading-tight mb-2">
                            {{ $article->title }}
                        </h1>

                        @if($article->summary)
                            <p class="text-xs sm:text-sm font-medium text-gray-600 leading-relaxed max-w-2xl">
                                {{ $article->summary }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Bottom Row: Metadata & Quick Actions -->
                <div class="pt-3.5 border-t border-teal-100/60 flex flex-wrap items-center justify-between gap-3 text-[11px] font-bold text-gray-500">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-1.5 text-gray-500">
                            <svg class="w-3.5 h-3.5 text-[#136F7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Terakhir Diperbarui: <strong class="text-gray-800">{{ $article->updated_at?->translatedFormat('d F Y') }}</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5 text-gray-500">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Disiplin.in Official Docs</span>
                        </div>
                    </div>

                    @auth
                        @if(in_array(auth()->user()->role ?? '', ['admin', 'superadmin', 'bk', 'guru']))
                            <a href="{{ route('admin.docs.edit', $article->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white hover:bg-orange-50 text-orange-600 border border-orange-200/80 text-[11px] font-black shadow-xs transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit Dokumen Ini</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <!-- Featured Screenshot / Cover Hero (Jika Ada) -->
        @if($article->featured_image)
            <div class="mb-10 rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-gray-50 group relative cursor-pointer"
                 @click="zoomImage = '{{ asset('storage/' . $article->featured_image) }}'">
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-auto object-cover max-h-[420px] rounded-xl transition-transform group-hover:scale-[1.01]">
                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-black gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                    <span>Klik untuk memperbesar screenshot</span>
                </div>
            </div>
        @endif

        <!-- Article Content (Markdown Rendered) -->
        <article class="docs-content prose prose-teal max-w-none space-y-6 text-gray-700 font-normal leading-relaxed text-sm sm:text-base prose-headings:font-black prose-headings:tracking-tight prose-headings:text-gray-900 prose-h2:text-xl prose-h2:border-b prose-h2:border-gray-100 prose-h2:pb-2 prose-h3:text-lg prose-a:text-[#136F7A] prose-a:font-bold hover:prose-a:underline prose-code:text-[#136F7A] prose-code:bg-teal-50/70 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded-md prose-code:font-mono prose-code:before:content-none prose-code:after:content-none prose-blockquote:border-l-4 prose-blockquote:border-teal-500 prose-blockquote:bg-teal-50/40 prose-blockquote:p-4 prose-blockquote:rounded-r-2xl prose-blockquote:font-medium prose-table:border prose-table:border-gray-100 prose-th:bg-gray-50 prose-th:p-3 prose-td:p-3">
            {!! $article->rendered_content !!}
        </article>

        <!-- Galeri Tangkapan Layar / Visual Step-by-Step (Jika Tersedia) -->
        @if($article->images->isNotEmpty())
            <div class="mt-12 pt-8 border-t border-gray-100">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-8 h-8 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-gray-900">Panduan Visual & Screenshot Antarmuka</h3>
                        <p class="text-xs text-gray-400 font-semibold">Tangkapan layar langkah penggunaan fitur ini</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($article->images as $idx => $img)
                        <div class="bg-gray-50/70 border border-gray-100 rounded-2xl p-3 group hover:border-teal-200 transition-all cursor-pointer"
                             @click="zoomImage = '{{ asset('storage/' . $img->image_path) }}'">
                            <div class="relative overflow-hidden rounded-xl border border-gray-200/80 bg-white aspect-video flex items-center justify-center">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $img->caption ?: 'Screenshot ' . ($idx + 1) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <span>Perbesar</span>
                                </div>
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-lg bg-black/60 backdrop-blur-xs text-white text-[10px] font-black">
                                    Langkah {{ $idx + 1 }}
                                </span>
                            </div>
                            @if($img->caption)
                                <p class="text-xs font-bold text-gray-700 mt-2.5 px-1 leading-snug">
                                    {{ $img->caption }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Page Navigation Footer (Previous / Next) -->
        <footer class="mt-14 pt-8 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @if($prevArticle)
                <a href="{{ route('public.docs', $prevArticle->slug) }}" 
                   class="group flex flex-col p-4 sm:p-5 rounded-2xl border border-gray-100 bg-gray-50/40 hover:bg-white hover:border-teal-200 hover:shadow-md transition-all">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover:text-teal-600 transition-colors">&larr; Sebelumnya</span>
                    <span class="text-xs sm:text-[13px] font-black text-gray-800 group-hover:text-[#136F7A] transition-colors line-clamp-1">{{ $prevArticle->title }}</span>
                </a>
            @else
                <div></div>
            @endif

            @if($nextArticle)
                <a href="{{ route('public.docs', $nextArticle->slug) }}" 
                   class="group flex flex-col items-end text-right p-4 sm:p-5 rounded-2xl border border-gray-100 bg-gray-50/40 hover:bg-white hover:border-teal-200 hover:shadow-md transition-all sm:col-start-2">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 group-hover:text-teal-600 transition-colors">Selanjutnya &rarr;</span>
                    <span class="text-xs sm:text-[13px] font-black text-gray-800 group-hover:text-[#136F7A] transition-colors line-clamp-1">{{ $nextArticle->title }}</span>
                </a>
            @endif
        </footer>
    @else
        <div class="py-16 text-center">
            <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-3 text-gray-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h2 class="text-base font-black text-gray-800">Dokumentasi Belum Tersedia</h2>
            <p class="text-xs text-gray-400 mt-1">Silakan jalankan database seeder atau tambahkan artikel panduan baru.</p>
        </div>
    @endif

</x-layouts.docs>
