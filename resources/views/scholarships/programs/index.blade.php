<x-app-layout>
    <div class="p-5 pt-4">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('scholarships.index') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Master Program Beasiswa</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Daftar Program & Sumber Dana Beasiswa &bull; {{ number_format($totalPrograms) }} Program
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('scholarships.index') }}"
                    class="px-3.5 py-2.5 bg-white hover:bg-orange-50 text-orange-600 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100" title="Ke Daftar Penerima Beasiswa">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                    <span>Riwayat Penerima Siswa</span>
                </a>
                <a href="{{ route('scholarship-programs.create') }}"
                    class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-orange-500/25" title="Tambah Program Beasiswa Baru">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Program Beasiswa</span>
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

        @if(session('error'))
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm">
                <div class="w-7 h-7 bg-red-100 rounded-xl flex items-center justify-center shrink-0 text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Overview Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3.5 mb-6">
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Program</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalPrograms) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Program Beasiswa</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Program Aktif</p>
                    <p class="text-xl font-black text-emerald-900 leading-tight tabular-nums">{{ number_format($activePrograms) }}</p>
                    <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">Siap Disalurkan</p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm mb-6">
            <form method="GET" action="{{ route('scholarship-programs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Kategori</label>
                    <select name="category" onchange="this.form.submit()" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 focus:bg-white focus:ring-1 focus:ring-orange-300">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $key => $lbl)
                            <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end gap-2">
                    <div class="flex-1">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Cari Program</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama program beasiswa, kode, atau sumber dana..." class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-xl text-xs font-black transition-colors shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['category', 'search']))
                        <a href="{{ route('scholarship-programs.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-xs font-bold transition-colors shrink-0">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="overflow-x-auto -mx-5 px-5">
                <table class="w-full text-left text-xs min-w-[760px]">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                            <th class="py-3 px-3">KODE & NAMA PROGRAM</th>
                            <th class="py-3 px-3">KATEGORI</th>
                            <th class="py-3 px-3">SUMBER DANA</th>
                            <th class="py-3 px-3 text-right">DEFAULT NOMINAL</th>
                            <th class="py-3 px-3 text-center">STATUS</th>
                            <th class="py-3 px-3 text-center">TOTAL PENERIMA</th>
                            <th class="py-3 px-3 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($scholarships as $p)
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <!-- Nama & Kode -->
                                <td class="py-3.5 px-3">
                                    <a href="{{ route('scholarship-programs.show', $p->id) }}" class="font-extrabold text-gray-900 hover:text-orange-600 transition-colors block text-xs">
                                        {{ $p->name }}
                                    </a>
                                    <span class="text-[10px] font-mono font-bold text-gray-400">{{ $p->code ?? 'Tanpa Kode' }}</span>
                                </td>

                                <!-- Kategori -->
                                <td class="py-3.5 px-3">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-100">
                                        {{ $categories[$p->category] ?? ucfirst($p->category) }}
                                    </span>
                                </td>

                                <!-- Sumber Dana -->
                                <td class="py-3.5 px-3">
                                    <span class="font-bold text-gray-800">{{ $p->source }}</span>
                                </td>

                                <!-- Default Nominal -->
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <span class="font-black font-mono text-emerald-700">
                                        Rp {{ number_format($p->default_amount, 0, ',', '.') }}
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $p->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $p->is_active ? 'Aktif' : 'Non-Aktif' }}
                                    </span>
                                </td>

                                <!-- Total Penerima -->
                                <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                    <a href="{{ route('scholarships.index', ['scholarship_id' => $p->id]) }}" class="inline-flex items-center gap-1 font-mono font-black text-xs text-orange-600 hover:text-orange-700">
                                        <span>{{ $p->recipients_count }}</span>
                                        <span class="text-[10px] font-bold text-gray-400">Siswa &rarr;</span>
                                    </a>
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('scholarship-programs.show', $p->id) }}" class="p-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-600 transition-colors" title="Lihat Detail Program">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <a href="{{ route('scholarship-programs.edit', $p->id) }}" class="p-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 transition-colors" title="Edit Program">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form method="POST" action="{{ route('scholarship-programs.destroy', $p->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program beasiswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 transition-colors" title="Hapus Program">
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
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    </div>
                                    <p class="text-xs font-bold text-gray-600">Belum ada master program beasiswa.</p>
                                    <a href="{{ route('scholarship-programs.create') }}" class="inline-block mt-2 text-xs font-black text-orange-600 hover:text-orange-700">
                                        + Tambah Program Beasiswa Baru
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($scholarships->hasPages())
                <div class="mt-5 pt-4 border-t border-gray-100">
                    {{ $scholarships->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>

