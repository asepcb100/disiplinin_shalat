<x-app-layout>
    <div class="p-5 pt-4 w-full">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('scholarship-programs.index') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">{{ $scholarship->name }}</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        {{ $scholarship->source }} &bull; {{ ucfirst($scholarship->category) }} &bull; {{ $totalRecipients }} Penerima
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('scholarships.create') }}?scholarship_id={{ $scholarship->id }}"
                    class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-orange-500/25">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Catat Siswa Penerima</span>
                </a>
                <a href="{{ route('scholarship-programs.edit', $scholarship->id) }}"
                    class="px-3.5 py-2.5 bg-white hover:bg-gray-50 text-gray-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Edit Program</span>
                </a>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6 w-full">
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Penerima</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalRecipients) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Siswa Terdata</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Total Bantuan</p>
                    <p class="text-xl font-black text-emerald-900 leading-tight tabular-nums">Rp {{ number_format($totalDisbursed, 0, ',', '.') }}</p>
                    <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">Tersalurkan</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-blue-700">Nominal Acuan</p>
                    <p class="text-xl font-black text-blue-900 leading-tight tabular-nums">Rp {{ number_format($scholarship->default_amount, 0, ',', '.') }}</p>
                    <p class="text-[10px] font-bold text-blue-600 truncate mt-0.5">Per Siswa</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl {{ $scholarship->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Status Program</p>
                    <p class="text-base font-black {{ $scholarship->is_active ? 'text-emerald-700' : 'text-gray-600' }} leading-tight mt-0.5">
                        {{ $scholarship->is_active ? 'Aktif' : 'Non-Aktif' }}
                    </p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Status Penyaluran</p>
                </div>
            </div>
        </div>

        <!-- Program Overview Info -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-sm mb-6 w-full">
            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                Tentang Program Beasiswa
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                <div class="p-3.5 rounded-2xl bg-gray-50">
                    <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider">Kode Program</span>
                    <span class="text-xs font-mono font-bold text-gray-800 mt-1 block">{{ $scholarship->code ?: '-' }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-gray-50">
                    <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider">Sumber Dana / Instansi</span>
                    <span class="text-xs font-bold text-gray-800 mt-1 block">{{ $scholarship->source }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-gray-50">
                    <span class="block text-[10px] font-black text-gray-400 uppercase tracking-wider">Kategori Program</span>
                    <span class="text-xs font-bold text-gray-800 mt-1 block">{{ ucfirst(str_replace('_', ' ', $scholarship->category)) }}</span>
                </div>
            </div>
            @if($scholarship->description)
                <div class="p-4 rounded-2xl bg-gray-50/70 border border-gray-100 text-xs font-medium text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $scholarship->description }}
                </div>
            @endif
        </div>

        <!-- Recipient List Table -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm w-full">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">Daftar Siswa Penerima</h3>
                    <p class="text-[11px] font-bold text-gray-400 mt-0.5">Semua riwayat penerimaan beasiswa program ini</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-black uppercase tracking-wider text-gray-400">
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 px-3">Siswa</th>
                            <th class="py-3 px-3">Tahun Pelajaran</th>
                            <th class="py-3 px-3">Bentuk Bantuan</th>
                            <th class="py-3 px-3 text-right">Nominal</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs font-semibold text-gray-700">
                        @forelse($scholarship->recipients as $rec)
                            <tr class="hover:bg-gray-50/60 transition-colors">
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="font-extrabold text-gray-900 block">
                                        {{ \Carbon\Carbon::parse($rec->received_date)->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3">
                                    <a href="{{ route('students.show', $rec->student_id) }}" class="font-black text-gray-900 hover:text-orange-600 transition-colors block">
                                        {{ $rec->student?->full_name ?? '-' }}
                                    </a>
                                    <span class="text-[10px] font-bold text-gray-400">
                                        Kelas {{ $rec->student?->classRoom?->name ?? 'Tanpa Kelas' }} &bull; NIS: {{ $rec->student?->nis ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-lg bg-gray-100 text-[10px] font-black text-gray-700">
                                        {{ $rec->academicYear?->year_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="text-[10px] font-black uppercase text-gray-600">
                                        {{ ucfirst(str_replace('_', ' ', $rec->assistance_type)) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <span class="font-mono font-black text-emerald-700">
                                        Rp {{ number_format($rec->amount, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <a href="{{ route('scholarships.show', $rec->id) }}" class="p-1.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-600 inline-flex items-center gap-1 text-[10px] font-black transition-colors" title="Lihat Detail">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-xs font-bold text-gray-400">
                                    Belum ada siswa yang dicatat menerima beasiswa dari program ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>

