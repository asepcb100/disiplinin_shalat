<x-app-layout>
    <div class="p-5 pt-4 w-full">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('master') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Manajemen Dokumentasi Fitur</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Kelola Panduan Penggunaan & Tangkapan Layar &bull; {{ number_format($totalArticles) }} Artikel
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('public.docs') }}" target="_blank"
                    class="px-3.5 py-2.5 bg-white hover:bg-teal-50 text-[#136F7A] rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Buka Portal Docs &rarr;</span>
                </a>
                <a href="{{ route('admin.docs.create') }}"
                    class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-orange-500/25">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Panduan Baru</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm">
                <div class="w-7 h-7 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Overview Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-teal-50 text-[#136F7A] flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Panduan</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalArticles) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Artikel Terdata</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Status Tayang</p>
                    <p class="text-xl font-black text-emerald-900 leading-tight tabular-nums">{{ number_format($publishedCount) }}</p>
                    <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">Siap Dibaca Publik</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-purple-700">Kategori Menu</p>
                    <p class="text-xl font-black text-purple-900 leading-tight tabular-nums">{{ $categories->count() }}</p>
                    <p class="text-[10px] font-bold text-purple-600 truncate mt-0.5">Seksi Sidebar</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-orange-700">Media Screenshot</p>
                    <p class="text-xl font-black text-orange-900 leading-tight tabular-nums">{{ \App\Models\DocArticleImage::count() }}</p>
                    <p class="text-[10px] font-bold text-orange-600 truncate mt-0.5">Tangkapan Layar</p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm mb-6">
            <form method="GET" action="{{ route('admin.docs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Filter Kategori</label>
                    <select name="category_id" onchange="this.form.submit()" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 focus:bg-white focus:ring-1 focus:ring-orange-300">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') === $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end gap-2">
                    <div class="flex-1">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Cari Dokumen</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul panduan, slug, atau ringkasan..." class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-xl text-xs font-black transition-colors shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['category_id', 'search']))
                        <a href="{{ route('admin.docs.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition-colors shrink-0">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Dokumentasi -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-black uppercase tracking-wider text-gray-400">
                            <th class="py-3 px-3">JUDUL & SLUG</th>
                            <th class="py-3 px-3">KATEGORI</th>
                            <th class="py-3 px-3">TARGET PERAN</th>
                            <th class="py-3 px-3">BADGE</th>
                            <th class="py-3 px-3 text-center">SCREENSHOT</th>
                            <th class="py-3 px-3 text-center">STATUS</th>
                            <th class="py-3 px-3 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs font-semibold text-gray-700">
                        @forelse($articles as $art)
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <!-- Judul & Slug -->
                                <td class="py-3.5 px-3">
                                    <a href="{{ route('public.docs', $art->slug) }}" target="_blank" class="font-extrabold text-gray-900 hover:text-orange-600 transition-colors block text-xs">
                                        {{ $art->title }}
                                    </a>
                                    <div class="flex items-center gap-1.5 text-[10px] font-bold text-gray-400 font-mono mt-0.5">
                                        <span>/docs/{{ $art->slug }}</span>
                                    </div>
                                </td>

                                <!-- Kategori -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-teal-50 text-teal-700 border border-teal-100">
                                        {{ $art->category?->name ?? '-' }}
                                    </span>
                                </td>

                                <!-- Target Peran -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="inline-block px-2 py-0.5 rounded-lg text-[10px] font-bold capitalize bg-gray-100 text-gray-600">
                                        {{ $art->target_role }}
                                    </span>
                                </td>

                                <!-- Badge -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    @if($art->effective_badge)
                                        <span class="inline-block px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider {{ in_array(strtolower($art->effective_badge), ['baru', 'new']) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-orange-50 text-orange-700 border border-orange-200' }}">
                                            {{ $art->effective_badge }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 font-semibold italic text-[10px]">-</span>
                                    @endif
                                </td>

                                <!-- Screenshot Count -->
                                <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-orange-50 text-orange-600 text-[10px] font-black">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ ($art->featured_image ? 1 : 0) + $art->images->count() }}</span>
                                    </div>
                                </td>

                                <!-- Status -->
                                <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $art->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $art->is_published ? 'Tayang' : 'Draft' }}
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('public.docs', $art->slug) }}" target="_blank" class="p-1.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-700 transition-colors" title="Lihat di Portal Docs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <a href="{{ route('admin.docs.edit', $art->id) }}" class="p-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 transition-colors" title="Edit Dokumen">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.docs.destroy', $art->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumentasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 transition-colors" title="Hapus Dokumen">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center">
                                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-2 text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <p class="text-xs font-bold text-gray-600">Belum ada artikel dokumentasi yang sesuai.</p>
                                    <a href="{{ route('admin.docs.create') }}" class="inline-block mt-2 text-xs font-black text-orange-600 hover:text-orange-700">
                                        + Tambah Panduan Fitur Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($articles->hasPages())
                <div class="mt-5 pt-4 border-t border-gray-100">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>

