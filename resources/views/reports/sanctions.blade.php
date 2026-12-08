<x-app-layout>
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto space-y-6">
        <!-- Breadcrumb & Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-gray-400 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-600 transition-colors">Dashboard</a>
                    <span>&bull;</span>
                    <a href="{{ route('reports.index') }}" class="hover:text-gray-600 transition-colors">Laporan</a>
                    <span>&bull;</span>
                    <span class="text-amber-600">Pembinaan Siswa</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">Laporan Kedisiplinan</h1>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 mt-0.5">
                    Rekapitulasi pelaksanaan tindakan pembinaan dan bimbingan kedisiplinan siswa per periode.
                </p>
            </div>

            <!-- Active Year / Semester Badge -->
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-white border border-gray-100 shadow-sm shrink-0 self-start sm:self-auto">
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider block">Tahun Pelajaran</span>
                    <span class="text-xs font-black text-gray-800">{{ $activeYear?->year_label ?? 'Tidak ada tahun aktif' }} &bull; Sem. {{ $activePeriod?->semester ?? $activeYear?->semester ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        @include('reports._discipline_tabs')

        <!-- Filter Bar -->
        <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm">
            <form method="GET" action="{{ route('reports.discipline') }}" class="space-y-4">
                <input type="hidden" name="tab" value="sanksi">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:bg-white focus:border-amber-500 focus:ring-1 focus:ring-amber-200 transition-all">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:bg-white focus:border-amber-500 focus:ring-1 focus:ring-amber-200 transition-all">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Rombongan Belajar (Kelas)</label>
                        <select name="class_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:bg-white focus:border-amber-500 focus:ring-1 focus:ring-amber-200 transition-all">
                            <option value="">Semua Rombel Kelas</option>
                            @foreach($classRooms as $cr)
                                <option value="{{ $cr->id }}" {{ $classId == $cr->id ? 'selected' : '' }}>{{ $cr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-2">
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white rounded-xl px-4 py-2.5 text-xs font-black shadow-md shadow-amber-500/20 transition-all flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            <span>Filter</span>
                        </button>
                        @if($classId || $startDate != now()->startOfMonth()->format('Y-m-d') || $endDate != now()->endOfMonth()->format('Y-m-d'))
                            <a href="{{ route('reports.discipline', ['tab' => 'sanksi']) }}" class="p-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition-colors" title="Reset Filter">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Metric Cards (Pastel Tone) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
            <!-- Total Pembinaan -->
            <div class="bg-white rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">TOTAL TINDAKAN</span>
                    <div class="w-8 h-8 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">{{ number_format($sanctionStats['total']) }}</h3>
                    <p class="text-[11px] font-semibold text-gray-400 mt-0.5">Siswa dibina</p>
                </div>
            </div>

            <!-- Teguran Lisan -->
            <div class="bg-[#eff6ff] rounded-3xl p-4 sm:p-5 border border-[#bfdbfe]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#1e40af] uppercase tracking-wider">TEGURAN LISAN</span>
                    <div class="w-8 h-8 rounded-xl bg-[#dbeafe] text-[#2563eb] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#1e3a8a] tracking-tight">{{ number_format($sanctionStats['teguran_lisan']) }}</h3>
                    <p class="text-[11px] font-semibold text-[#1e40af] mt-0.5">Tahap Piket & Walas</p>
                </div>
            </div>

            <!-- Teguran Tertulis / SP -->
            <div class="bg-[#eef2ff] rounded-3xl p-4 sm:p-5 border border-[#c7d2fe]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#3730a3] uppercase tracking-wider">TEG. TERTULIS (SP)</span>
                    <div class="w-8 h-8 rounded-xl bg-[#e0e7ff] text-[#4f46e5] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#312e81] tracking-tight">{{ number_format($sanctionStats['teguran_tertulis']) }}</h3>
                    <p class="text-[11px] font-semibold text-[#3730a3] mt-0.5">Surat Peringatan</p>
                </div>
            </div>

            <!-- Panggilan Ortu -->
            <div class="bg-[#fffbeb] rounded-3xl p-4 sm:p-5 border border-[#fde68a]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#92400e] uppercase tracking-wider">PANGGILAN ORTU</span>
                    <div class="w-8 h-8 rounded-xl bg-[#fef3c7] text-[#d97706] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#78350f] tracking-tight">{{ number_format($sanctionStats['panggilan_ortu']) }}</h3>
                    <p class="text-[11px] font-semibold text-[#92400e] mt-0.5">Sesi Konseling BK</p>
                </div>
            </div>

            <!-- Skorsing / Kasus Berat -->
            <div class="bg-[#fff7ed] rounded-3xl p-4 sm:p-5 border border-[#fed7aa]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#9a3412] uppercase tracking-wider">SKORSING / BERAT</span>
                    <div class="w-8 h-8 rounded-xl bg-[#ffedd5] text-[#ea580c] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#7c2d12] tracking-tight">{{ number_format(($sanctionStats['skorsing'] ?? 0) + ($sanctionStats['dikeluarkan'] ?? 0)) }}</h3>
                    <p class="text-[11px] font-semibold text-[#9a3412] mt-0.5">Kesiswaan & Pleno</p>
                </div>
            </div>

            <!-- Selesai Dibina -->
            <div class="bg-[#f0fdf4] rounded-3xl p-4 sm:p-5 border border-[#bbf7d0]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#166534] uppercase tracking-wider">SELESAI DIBINA</span>
                    <div class="w-8 h-8 rounded-xl bg-[#dcfce7] text-[#15803d] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#14532d] tracking-tight">{{ number_format($sanctionStats['selesai'] ?? 0) }}</h3>
                    <p class="text-[11px] font-semibold text-[#166534] mt-0.5">Tuntas terbina</p>
                </div>
            </div>
        </div>

        <!-- Table Card Section -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <!-- Table Header Toolbar -->
            <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-gray-900 tracking-tight">Data Pembinaan & Sanksi Siswa</h2>
                        <p class="text-xs font-semibold text-gray-400 mt-0.5">
                            Menampilkan data tindakan bimbingan periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s.d. {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-end sm:self-auto">
                    <a href="{{ route('reports.export.sanctions', ['start_date' => $startDate, 'end_date' => $endDate, 'class_id' => $classId]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#057a55] hover:bg-[#046c4e] text-white rounded-xl text-xs font-black shadow-sm transition-all shadow-[#057a55]/20">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Export Excel</span>
                    </a>
                </div>
            </div>

            <!-- Table Responsive -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs min-w-[760px]">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/50 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                            <th class="py-3.5 px-4">TANGGAL TINDAKAN</th>
                            <th class="py-3.5 px-4">NAMA SISWA & NIS</th>
                            <th class="py-3.5 px-3 text-center">KELAS</th>
                            <th class="py-3.5 px-4">BENTUK PEMBINAAN</th>
                            <th class="py-3.5 px-4">KASUS PELANGGARAN</th>
                            <th class="py-3.5 px-4">GURU PEMBINA</th>
                            <th class="py-3.5 px-4 text-right">STATUS & AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($sanctions as $s)
                            @php
                                $studentPoint = $s->student?->currentPoint;
                                $stClass = match($s->sanction_type) {
                                    'teguran_lisan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'teguran_tertulis' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'panggilan_ortu' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'skorsing' => 'bg-orange-50 text-orange-700 border-orange-200',
                                    'dikeluarkan' => 'bg-red-50 text-red-700 border-red-200',
                                    default => 'bg-gray-50 text-gray-700 border-gray-200',
                                };
                                $stLabel = match($s->sanction_type) {
                                    'teguran_lisan' => 'Teguran Lisan / Refleksi',
                                    'teguran_tertulis' => 'Teguran Tertulis (SP)',
                                    'panggilan_ortu' => 'Panggilan Orang Tua',
                                    'skorsing' => 'Skorsing Akademik',
                                    'dikeluarkan' => 'Dikeluarkan / Pindah',
                                    default => ucwords(str_replace('_', ' ', $s->sanction_type)),
                                };
                            @endphp
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-bold text-gray-800 block text-xs">{{ $s->sanction_date?->format('d M Y') }}</span>
                                    <span class="text-[10px] text-gray-400 font-semibold">{{ $s->created_at?->diffForHumans() }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('students.show', $s->student_id) }}" class="font-extrabold text-gray-900 hover:text-purple-600 transition-colors block text-xs">
                                        {{ $s->student->full_name ?? '-' }}
                                    </a>
                                    <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                        <span class="text-[10px] font-bold text-gray-400 font-mono">NIS: {{ $s->student->nis ?? '-' }}</span>
                                        @if($studentPoint)
                                            @php
                                                $rem = $studentPoint->remaining_point;
                                                $pBadge = $rem >= 70 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($rem >= 40 ? 'bg-amber-50 text-amber-700 border-amber-200' : ($rem > 0 ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-red-600 text-white border-red-600'));
                                            @endphp
                                            <span class="text-[9px] font-black px-1.5 py-0.2 rounded-md border {{ $pBadge }}">
                                                Sisa: {{ $rem }} pts
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-3 text-center">
                                    <span class="inline-flex px-2 py-1 rounded-xl bg-gray-100 text-gray-700 font-black text-xs">
                                        {{ $s->student->classRoom->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black border {{ $stClass }}">
                                        {{ $stLabel }}
                                    </span>
                                    @if($s->notes)
                                        <p class="text-[10px] text-gray-400 font-medium truncate max-w-[200px] mt-0.5" title="{{ $s->notes }}">
                                            {{ $s->notes }}
                                        </p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 max-w-[220px]">
                                    @if($s->violation)
                                        <a href="{{ route('violations.show', $s->violation) }}" class="font-bold text-gray-800 hover:text-rose-600 transition-colors block text-xs">
                                            {{ $s->violation->category->name ?? 'Kasus Pelanggaran' }}
                                        </a>
                                        <span class="text-[10px] font-bold text-rose-600 mt-0.5 block">-{{ $s->violation->point_deducted }} pts</span>
                                    @else
                                        <span class="text-xs font-bold text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-xs font-bold text-gray-700 block">{{ $s->handler?->name ?? 'Tim Kesiswaan / BK' }}</span>
                                    <span class="text-[10px] text-gray-400 font-semibold">{{ $s->handler?->role ?? 'Pembina' }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if(strtolower($s->status ?? '') === 'selesai')
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-100">
                                            Diproses
                                        </span>
                                    @endif
                                    <div class="mt-1">
                                        <a href="{{ route('sanctions.show', $s) }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-gray-500 hover:text-gray-800">
                                            <span>Detail</span>
                                            <span>&rarr;</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-14 text-center px-4">
                                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        </div>
                                        <h4 class="text-sm font-black text-gray-800">Tidak Ada Data Pembinaan</h4>
                                        <p class="text-xs text-gray-400 font-semibold mt-1 text-center">
                                            Tidak ditemukan catatan tindakan pembinaan siswa pada filter tanggal atau kelas yang dipilih.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($sanctions->hasPages())
                <div class="p-4 sm:p-5 border-t border-gray-100 bg-gray-50/30">
                    {{ $sanctions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
