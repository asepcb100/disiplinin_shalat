<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#136F7A">
    <title>{{ $title ?? 'Dokumentasi' }} – Disiplin.in Docs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #ffffff;
            color: #1f2937;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
    </style>
</head>
<body x-data="{ sidebarOpen: false, searchOpen: false, zoomImage: null }"
      @keydown.window.prevent.ctrl.k="searchOpen = true"
      @keydown.window.prevent.cmd.k="searchOpen = true"
      @keydown.escape="searchOpen = false; sidebarOpen = false; zoomImage = null"
      class="min-h-screen flex flex-col bg-white">

    <!-- Top Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 h-16 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between gap-4">
            
            <!-- Left: Logo & Mobile Toggle -->
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" type="button" class="lg:hidden p-2 rounded-xl text-gray-500 hover:text-gray-900 hover:bg-gray-100 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                
                <a href="{{ route('public.docs') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo_disiplin.png') }}" onerror="this.src='{{ asset('images/logosmkn1-gunjat.png') }}'" class="w-9 h-9 object-contain drop-shadow-xs group-hover:scale-105 transition-transform" alt="Logo Disiplin.in">
                    <div class="flex flex-col">
                        <div class="flex items-center gap-1.5">
                            <span class="font-black text-gray-900 text-sm tracking-tight group-hover:text-[#136F7A] transition-colors">Disiplin.in</span>
                            <span class="bg-teal-50 text-teal-700 text-[9px] font-bold px-1.5 py-0.5 rounded-md border border-teal-100 uppercase tracking-wider">Docs</span>
                        </div>
                        <span class="text-[10px] font-medium text-gray-400 leading-none">Dokumentasi Fitur & Panduan</span>
                    </div>
                </a>
            </div>

            <!-- Center: Search Bar Trigger (DocSearch Style) -->
            <div class="flex-1 max-w-md mx-2 sm:mx-4">
                <button @click="searchOpen = true" type="button" 
                        class="w-full flex items-center justify-between gap-3 bg-gray-50 hover:bg-gray-100 border border-gray-200/60 hover:border-gray-300 rounded-xl px-3.5 py-2 text-xs text-gray-400 transition-all group shadow-sm">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <svg class="w-4 h-4 text-gray-300 group-hover:text-gray-400 shrink-0 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span class="truncate text-gray-400">Cari panduan fitur, modul, atau kata kunci...</span>
                    </div>
                    <div class="hidden sm:flex items-center gap-1 bg-white border border-gray-200 rounded-lg px-1.5 py-0.5 text-[10px] font-bold text-gray-400 shadow-xs">
                        <span>Ctrl</span>
                        <span>K</span>
                    </div>
                </button>
            </div>

            <!-- Right: Action Links -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    @if(in_array(auth()->user()->role ?? '', ['admin', 'superadmin', 'bk', 'guru']))
                        <a href="{{ route('admin.docs.index') }}" class="inline-flex items-center gap-1.5 text-xs font-black text-orange-600 bg-orange-50 hover:bg-orange-100 border border-orange-200/80 px-3 py-1.5 rounded-xl transition-all shadow-xs" title="Kelola Isi Dokumentasi">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Kelola Docs</span>
                        </a>
                    @endif
                @endauth

                <a href="{{ route('landing') }}" class="hidden md:inline-flex items-center gap-1.5 text-xs font-bold text-gray-500 hover:text-[#136F7A] transition-colors px-3 py-1.5 rounded-xl hover:bg-gray-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Beranda</span>
                </a>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 bg-gray-900 hover:bg-gray-800 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition-all shadow-sm">
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-[#136F7A] to-teal-500 hover:from-[#0f5c65] hover:to-teal-600 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-md shadow-teal-500/20 hover:shadow-lg transition-all">
                        <span>Login</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 flex">
        
        <!-- Desktop Left Sidebar -->
        <aside class="w-64 shrink-0 border-r border-gray-100 hidden lg:block py-8 pr-5 sticky top-16 self-start max-h-[calc(100vh-4rem)] overflow-y-auto space-y-6">
            @foreach($categories as $category)
                @if($category->publishedArticles->isNotEmpty())
                    <div>
                        <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 px-2.5">
                            {{ $category->name }}
                        </h3>
                        <ul class="space-y-1">
                            @foreach($category->publishedArticles as $item)
                                @php
                                    $isActive = ($slug ?? '') === $item->slug;
                                @endphp
                                <li>
                                    <a href="{{ route('public.docs', $item->slug) }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-bold transition-all {{ $isActive ? 'bg-teal-50/90 text-[#136F7A] ring-1 ring-teal-200/60 shadow-xs' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                                        <span class="truncate mr-1.5">{{ $item->title }}</span>
                                        <div class="flex items-center gap-1 shrink-0">
                                            @if($item->effective_badge)
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider {{ in_array(strtolower($item->effective_badge), ['baru', 'new']) ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700' }}">
                                                    {{ $item->effective_badge }}
                                                </span>
                                            @endif
                                            @if($isActive)
                                                <svg class="w-3.5 h-3.5 text-[#136F7A] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                            @endif
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach

            <!-- Support Box in Sidebar -->
            <div class="mt-8 p-4 rounded-2xl bg-gradient-to-br from-gray-50 to-teal-50/40 border border-teal-100/70">
                <div class="flex items-center gap-2 text-teal-800 font-black text-xs mb-1.5">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Butuh Bantuan?</span>
                </div>
                <p class="text-[12px] font-medium text-gray-500 mb-3 leading-relaxed">Hubungi admin sekolah atau tim IT untuk bantuan kendala sistem.</p>
                <a href="{{ route('public.docs', 'help-support') }}" class="inline-flex items-center gap-1 text-[12px] font-black text-teal-700 hover:text-teal-800 transition-colors">
                    <span>Kontak IT Support &rarr;</span>
                </a>
            </div>
        </aside>

        <!-- Mobile Off-Canvas Drawer -->
        <div x-show="sidebarOpen" style="display: none;" class="fixed inset-0 z-50 lg:hidden" aria-modal="true">
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 @click="sidebarOpen = false" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm"></div>

            <div class="fixed inset-y-0 left-0 flex max-w-xs w-full">
                <div x-show="sidebarOpen"
                     x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                     class="w-full bg-white shadow-2xl flex flex-col justify-between">
                    
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ asset('images/logo_disiplin.png') }}" onerror="this.src='{{ asset('images/logosmkn1-gunjat.png') }}'" class="w-8 h-8 object-contain" alt="Logo Disiplin.in">
                            <div>
                                <span class="font-black text-gray-800 text-sm block leading-tight">Disiplin.in Docs</span>
                                <span class="text-[10px] font-bold text-gray-400">Panduan Penggunaan</span>
                            </div>
                        </div>
                        <button @click="sidebarOpen = false" class="p-2 rounded-xl text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-5 overflow-y-auto flex-1 space-y-6">
                        @foreach($categories as $category)
                            @if($category->publishedArticles->isNotEmpty())
                                <div>
                                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 px-2">{{ $category->name }}</h3>
                                    <ul class="space-y-1">
                                        @foreach($category->publishedArticles as $item)
                                            @php
                                                $isActive = ($slug ?? '') === $item->slug;
                                            @endphp
                                            <li>
                                                <a href="{{ route('public.docs', $item->slug) }}"
                                                   class="flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-bold transition-all {{ $isActive ? 'bg-teal-50 text-[#136F7A] ring-1 ring-teal-200/60' : 'text-gray-600 hover:bg-gray-50' }}">
                                                    <span class="truncate">{{ $item->title }}</span>
                                                    @if($item->effective_badge)
                                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider {{ in_array(strtolower($item->effective_badge), ['baru', 'new']) ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700' }}">
                                                            {{ $item->effective_badge }}
                                                        </span>
                                                    @endif
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="p-5 border-t border-gray-100 bg-gray-50/50">
                        <a href="{{ route('landing') }}" class="w-full flex items-center justify-center gap-2 py-2.5 bg-white border border-gray-200 rounded-xl text-xs font-black text-gray-700 shadow-xs hover:bg-gray-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            <span>Kembali ke Beranda</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <main class="flex-1 py-8 lg:px-10 min-w-0 max-w-3xl">
            {{ $slot }}
        </main>

        <!-- Desktop Right Sidebar (Table of Contents) -->
        <aside class="w-64 shrink-0 hidden xl:block py-8 pl-8 sticky top-16 self-start max-h-[calc(100vh-4rem)] overflow-y-auto">
            <div class="border-l border-gray-100 pl-4 space-y-3">
                <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Di Halaman Ini</h4>
                <nav id="toc-nav" class="space-y-1.5 text-[13px] font-semibold text-gray-500">
                    <p class="text-gray-300 italic text-[12px]">Memuat daftar isi...</p>
                </nav>
            </div>

            <!-- Quick Action Box -->
            <div class="mt-8 p-4 rounded-2xl bg-orange-50/60 border border-orange-100/80">
                <div class="flex items-center gap-2 text-orange-800 font-black text-xs mb-1">
                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Lapor Kendala / Bug</span>
                </div>
                <p class="text-[12px] font-medium text-gray-600 mb-2.5 leading-relaxed">Menemukan kesalahan sistem atau pertanyaan terkait fitur?</p>
                <a href="{{ route('public.docs', 'help-support') }}" class="inline-flex items-center gap-1 text-[12px] font-black text-orange-600 hover:text-orange-700">
                    <span>Pusat Bantuan &rarr;</span>
                </a>
            </div>
        </aside>
    </div>

    <!-- Footer -->
    <footer class="mt-auto border-t border-gray-100 bg-gray-50/30 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs font-bold text-gray-400">
            <div>&copy; {{ date('Y') }} Disiplin.in &mdash; Sistem Informasi Terpadu Kedisiplinan Sekolah.</div>
            <div class="flex items-center gap-5">
                <a href="{{ route('landing') }}" class="hover:text-gray-600 transition-colors">Beranda</a>
                <a href="{{ route('public.jadwal') }}" class="hover:text-gray-600 transition-colors">Jadwal</a>
                <a href="{{ route('public.absensi') }}" class="hover:text-gray-600 transition-colors">Absensi</a>
                <a href="{{ route('public.docs') }}" class="text-[#136F7A] font-black">Dokumentasi</a>
            </div>
        </div>
    </footer>

    <!-- Zoom Lightbox Modal for Screenshots -->
    <div x-show="zoomImage" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm" @click="zoomImage = null">
        <div class="relative max-w-5xl w-full bg-transparent p-2 text-center" @click.stop>
            <button @click="zoomImage = null" class="absolute -top-10 right-0 p-2 text-white/80 hover:text-white text-sm font-bold flex items-center gap-1">
                <span>Tutup</span> &times;
            </button>
            <img :src="zoomImage" alt="Screenshot Detail" class="w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl mx-auto border border-white/10">
        </div>
    </div>

    <!-- Include Search Modal Partials -->
    @include('docs.partials.search-modal', ['searchIndex' => $searchIndex ?? []])

    <!-- TOC Auto-Generation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const content = document.querySelector('.docs-content');
            const tocNav = document.getElementById('toc-nav');
            if (!content || !tocNav) return;

            const headings = content.querySelectorAll('h2, h3');
            if (headings.length === 0) {
                tocNav.innerHTML = '<span class="text-gray-300 italic text-[11px]">Tidak ada subjudul</span>';
                return;
            }

            tocNav.innerHTML = '';
            headings.forEach((heading, idx) => {
                if (!heading.id) {
                    heading.id = 'heading-' + idx + '-' + heading.innerText.toLowerCase().replace(/[^a-z0-9]/g, '-').replace(/-+/g, '-');
                }
                const link = document.createElement('a');
                link.href = '#' + heading.id;
                link.innerText = heading.innerText;
                link.className = 'block transition-colors hover:text-teal-600 truncate ' + (heading.tagName === 'H3' ? 'pl-3 text-[12px] text-gray-400 font-medium' : 'text-gray-600 font-bold');
                tocNav.appendChild(link);
            });
        });
    </script>
</body>
</html>
