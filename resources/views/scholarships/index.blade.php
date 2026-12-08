<x-app-layout>
    <div class="p-5 pt-4">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ auth()->user()->getRoleModelAttribute()?->name === 'bk' ? route('dashboard') : route('master') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Data Beasiswa Siswa</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Buku Register & Rekapitulasi Penerima &bull; {{ number_format($totalRecords) }} Catatan
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('scholarship-programs.index') }}"
                    class="px-3.5 py-2.5 bg-white hover:bg-orange-50 text-orange-600 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100" title="Kelola Master Program Beasiswa">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Master Beasiswa ({{ $activeProgramsCount }})</span>
                </a>
                <a href="{{ route('scholarships.create') }}"
                    class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-orange-500/25" title="Catat Penerima Beasiswa Baru">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Catat Beasiswa Baru</span>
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

        {{-- Overview Cards (Statistik Beasiswa Siswa) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
            {{-- Card 1: Total Siswa Penerima --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Siswa Penerima</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalBeneficiaries) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Siswa Terdata</p>
                </div>
            </div>

            {{-- Card 2: Total Dana Tersalurkan --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Total Bantuan</p>
                    <p class="text-xl font-black text-emerald-900 leading-tight tabular-nums">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>
                    <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">Tersalurkan</p>
                </div>
            </div>

            {{-- Card 3: Program Beasiswa Aktif --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-purple-700">Program Beasiswa</p>
                    <p class="text-xl font-black text-purple-900 leading-tight tabular-nums">{{ $activeProgramsCount }}</p>
                    <p class="text-[10px] font-bold text-purple-600 truncate mt-0.5">Program Aktif</p>
                </div>
            </div>

            {{-- Card 4: Total Catatan Transaksi --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-blue-700">Total Transaksi</p>
                    <p class="text-xl font-black text-blue-900 leading-tight tabular-nums">{{ number_format($totalRecords) }}</p>
                    <p class="text-[10px] font-bold text-blue-600 truncate mt-0.5">Catatan Bantuan</p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm mb-6">
            <form method="GET" action="{{ route('scholarships.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Tahun Pelajaran -->
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Tahun Pelajaran</label>
                    <select name="academic_year_id" onchange="this.form.submit()" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 focus:bg-white focus:ring-1 focus:ring-orange-300">
                        <option value="all" {{ $selectedYearId === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                        @foreach($academicYears as $y)
                            <option value="{{ $y->id }}" {{ $selectedYearId === $y->id ? 'selected' : '' }}>
                                {{ $y->year_label }} {{ $y->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Kelas -->
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Kelas</label>
                    <select name="class_id" onchange="this.form.submit()" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 focus:bg-white focus:ring-1 focus:ring-orange-300">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ request('class_id') === $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Program Beasiswa -->
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Program Beasiswa</label>
                    <select name="scholarship_id" onchange="this.form.submit()" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 focus:bg-white focus:ring-1 focus:ring-orange-300">
                        <option value="">Semua Program</option>
                        @foreach($availableScholarships as $sch)
                            <option value="{{ $sch->id }}" {{ request('scholarship_id') === $sch->id ? 'selected' : '' }}>
                                {{ $sch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Search Input -->
                <div class="sm:col-span-2 lg:col-span-2 flex items-end gap-2">
                    <div class="flex-1">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1">Pencarian Siswa / No. Ref</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, NIS, atau no. referensi..." class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white rounded-xl text-xs font-black transition-colors shrink-0">
                        Cari
                    </button>
                    @if(request()->anyFilled(['academic_year_id', 'class_id', 'scholarship_id', 'search']))
                        <a href="{{ route('scholarships.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-xs font-bold transition-colors shrink-0" title="Reset Filter">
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
                            <th class="py-3 px-3">TANGGAL</th>
                            <th class="py-3 px-3">NAMA SISWA & KELAS</th>
                            <th class="py-3 px-3">PROGRAM BEASISWA</th>
                            <th class="py-3 px-3">SUMBER & KATEGORI</th>
                            <th class="py-3 px-3">BENTUK</th>
                            <th class="py-3 px-3 text-right">NOMINAL</th>
                            <th class="py-3 px-3 text-center">BUKTI</th>
                            <th class="py-3 px-3 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($scholarships as $s)
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <!-- Tanggal -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="font-bold text-gray-900 block font-mono">{{ $s->received_date?->format('d/m/Y') }}</span>
                                    <span class="text-[10px] font-semibold text-gray-400">TP {{ $s->academicYear?->year_label ?? '-' }}</span>
                                </td>

                                <!-- Siswa -->
                                <td class="py-3.5 px-3">
                                    <a href="{{ route('students.show', $s->student_id) }}" class="font-extrabold text-gray-900 hover:text-orange-600 transition-colors block text-xs">
                                        {{ $s->student?->full_name ?? '-' }}
                                    </a>
                                    <div class="flex items-center gap-1.5 text-[10px] font-semibold text-gray-400 mt-0.5">
                                        <span class="font-mono">NIS: {{ $s->student?->nis ?? '-' }}</span>
                                        <span>&bull;</span>
                                        <span class="px-1.5 py-0.2 rounded bg-gray-100 font-bold text-gray-700">{{ $s->student?->classRoom?->name ?? 'Tanpa Kelas' }}</span>
                                    </div>
                                </td>

                                <!-- Program Beasiswa -->
                                <td class="py-3.5 px-3">
                                    <a href="{{ route('scholarship-programs.show', $s->scholarship_id) }}" class="font-black text-gray-900 hover:text-orange-600 transition-colors block">
                                        {{ $s->scholarship?->name ?? '-' }}
                                    </a>
                                    @if($s->reference_number)
                                        <span class="text-[10px] font-bold text-gray-400 font-mono block">No. Ref: {{ $s->reference_number }}</span>
                                    @endif
                                </td>

                                <!-- Sumber & Kategori -->
                                <td class="py-3.5 px-3">
                                    <span class="font-bold text-gray-800 block">{{ $s->scholarship?->source ?? '-' }}</span>
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-100">
                                        {{ ucfirst($s->scholarship?->category ?? 'Lainnya') }}
                                    </span>
                                </td>

                                <!-- Bentuk -->
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider bg-gray-100 text-gray-700">
                                        {{ ucfirst(str_replace('_', ' ', $s->assistance_type)) }}
                                    </span>
                                </td>

                                <!-- Nominal -->
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <span class="text-sm font-black font-mono text-emerald-700 block">
                                        Rp {{ number_format($s->amount, 0, ',', '.') }}
                                    </span>
                                </td>

                                <!-- Bukti File -->
                                <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                    @if($s->proof_file_path)
                                        <a href="{{ asset('storage/' . $s->proof_file_path) }}" target="_blank" class="p-1.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 transition-colors inline-flex items-center gap-1 text-[10px] font-bold" title="Lihat Bukti Berkas">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>Lihat</span>
                                        </a>
                                    @else
                                        <span class="text-[10px] font-semibold text-gray-400 italic">-</span>
                                    @endif
                                </td>

                                <!-- Aksi (Bukan Modal, Menggunakan Halaman Dedikasi) -->
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('scholarships.show', $s->id) }}" class="p-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-600 transition-colors" title="Lihat Detail Beasiswa">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <a href="{{ route('scholarships.edit', $s->id) }}" class="p-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 transition-colors" title="Edit Catatan Beasiswa">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form method="POST" action="{{ route('scholarships.destroy', $s->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan beasiswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 transition-colors" title="Hapus Catatan">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center">
                                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-2 text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                                    </div>
                                    <p class="text-xs font-bold text-gray-600">Belum ada catatan beasiswa siswa.</p>
                                    <a href="{{ route('scholarships.create') }}" class="inline-block mt-2 text-xs font-black text-orange-600 hover:text-orange-700">
                                        + Catat Beasiswa Baru Sekarang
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
