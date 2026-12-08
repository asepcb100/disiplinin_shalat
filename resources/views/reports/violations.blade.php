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
                    <span class="text-rose-600">Kedisiplinan Siswa</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">Laporan Kedisiplinan</h1>
                <p class="text-xs sm:text-sm font-semibold text-gray-500 mt-0.5">
                    Rekapitulasi catatan pelanggaran dan pemotongan poin kedisiplinan siswa per periode.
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
                <input type="hidden" name="tab" value="pelanggaran">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition-all">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition-all">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Rombongan Belajar (Kelas)</label>
                        <select name="class_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:bg-white focus:border-rose-500 focus:ring-1 focus:ring-rose-200 transition-all">
                            <option value="">Semua Rombel Kelas</option>
                            @foreach($classRooms as $cr)
                                <option value="{{ $cr->id }}" {{ $classId == $cr->id ? 'selected' : '' }}>{{ $cr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-2">
                        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white rounded-xl px-4 py-2.5 text-xs font-black shadow-md shadow-rose-500/20 transition-all flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            <span>Filter</span>
                        </button>
                        @if($classId || $startDate != now()->startOfMonth()->format('Y-m-d') || $endDate != now()->endOfMonth()->format('Y-m-d'))
                            <a href="{{ route('reports.discipline', ['tab' => 'pelanggaran']) }}" class="p-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition-colors" title="Reset Filter">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Metric Cards (Pastel Tone) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
            <!-- Total Pelanggaran -->
            <div class="bg-white rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">TOTAL PELANGGARAN</span>
                    <div class="w-8 h-8 rounded-xl bg-gray-100 text-gray-600 flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">{{ number_format($violationStats['total']) }}</h3>
                    <p class="text-[11px] font-semibold text-gray-400 mt-0.5">Kasus terdata</p>
                </div>
            </div>

            <!-- Kategori Ringan -->
            <div class="bg-[#f0fdf4] rounded-3xl p-4 sm:p-5 border border-[#bbf7d0]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#166534] uppercase tracking-wider">KATEGORI RINGAN</span>
                    <div class="w-8 h-8 rounded-xl bg-[#dcfce7] text-[#15803d] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#14532d] tracking-tight">{{ number_format($violationStats['ringan']) }}</h3>
                    <p class="text-[11px] font-semibold text-[#166534] mt-0.5">Teguran & refleksi</p>
                </div>
            </div>

            <!-- Kategori Sedang -->
            <div class="bg-[#fffbeb] rounded-3xl p-4 sm:p-5 border border-[#fde68a]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#92400e] uppercase tracking-wider">KATEGORI SEDANG</span>
                    <div class="w-8 h-8 rounded-xl bg-[#fef3c7] text-[#b45309] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#78350f] tracking-tight">{{ number_format($violationStats['sedang']) }}</h3>
                    <p class="text-[11px] font-semibold text-[#92400e] mt-0.5">SP 1 & Panggilan BK</p>
                </div>
            </div>

            <!-- Kategori Berat -->
            <div class="bg-[#fff1f2] rounded-3xl p-4 sm:p-5 border border-[#fecdd3]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#9f1239] uppercase tracking-wider">KATEGORI BERAT</span>
                    <div class="w-8 h-8 rounded-xl bg-[#ffe4e6] text-[#be123c] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#881337] tracking-tight">{{ number_format($violationStats['berat']) }}</h3>
                    <p class="text-[11px] font-semibold text-[#9f1239] mt-0.5">Wakasis & Skorsing</p>
                </div>
            </div>

            <!-- Total Poin Berkurang -->
            <div class="col-span-2 sm:col-span-1 bg-[#f5f3ff] rounded-3xl p-4 sm:p-5 border border-[#ddd6fe]/70 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-black text-[#5b21b6] uppercase tracking-wider">TOTAL PENGURANGAN</span>
                    <div class="w-8 h-8 rounded-xl bg-[#ede9fe] text-[#6d28d9] flex items-center justify-center font-black">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#4c1d95] tracking-tight">-{{ number_format($violationStats['total_poin']) }}</h3>
                    <p class="text-[11px] font-semibold text-[#5b21b6] mt-0.5">Poin modal berkurang</p>
                </div>
            </div>
        </div>

        <!-- Table Card Section -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <!-- Table Header Toolbar -->
            <div class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-black text-gray-900 tracking-tight">Data Pelanggaran Siswa</h2>
                        <p class="text-xs font-semibold text-gray-400 mt-0.5">
                            Menampilkan data periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s.d. {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-end sm:self-auto">
                    <a href="{{ route('reports.export.violations', ['start_date' => $startDate, 'end_date' => $endDate, 'class_id' => $classId]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#057a55] hover:bg-[#046c4e] text-white rounded-xl text-xs font-black shadow-sm transition-all shadow-[#057a55]/20">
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
                            <th class="py-3.5 px-4">TANGGAL</th>
                            <th class="py-3.5 px-4">NAMA SISWA & NIS</th>
                            <th class="py-3.5 px-3 text-center">KELAS</th>
                            <th class="py-3.5 px-4">KASUS PELANGGARAN</th>
                            <th class="py-3.5 px-4">TINGKAT & TAHAPAN (SOP)</th>
                            <th class="py-3.5 px-4 text-center">POIN</th>
                            <th class="py-3.5 px-4 text-right">STATUS & AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($violations as $v)
                            @php
                                $studentPoint = $v->student?->currentPoint;
                                $accumulatedPoints = $studentPoint?->points_deducted ?? (int) $v->point_deducted;
                                $stage = $studentPoint?->stage ?? \App\Models\DisciplineStage::forPoints($accumulatedPoints);
                                $stageColor = $stage?->badge_color ?? 'gray';
                                $stageBadgeClasses = match($stageColor) {
                                    'emerald', 'green' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'amber', 'yellow' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'rose', 'red' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    default => 'bg-gray-100 text-gray-700 border-gray-200',
                                };

                                $sevClass = match($v->category->severity ?? null) {
                                    'ringan' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'sedang' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'berat' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-gray-50 text-gray-700 border-gray-200',
                                };
                                $sevLabel = match($v->category->severity ?? null) {
                                    'ringan' => 'Ringan',
                                    'sedang' => 'Sedang',
                                    'berat' => 'Berat',
                                    default => '-',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-bold text-gray-800 block text-xs">{{ $v->date?->format('d M Y') }}</span>
                                    <span class="text-[10px] text-gray-400 font-semibold">{{ $v->date?->format('H:i') ?? '-' }} WIB</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <a href="{{ route('students.show', $v->student_id) }}" class="font-extrabold text-gray-900 hover:text-purple-600 transition-colors block text-xs">
                                        {{ $v->student->full_name ?? '-' }}
                                    </a>
                                    <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                        <span class="text-[10px] font-bold text-gray-400 font-mono">NIS: {{ $v->student->nis ?? '-' }}</span>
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
                                        {{ $v->student->classRoom->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 max-w-[240px]">
                                    <a href="{{ route('violations.show', $v) }}" class="font-bold text-gray-900 hover:text-rose-600 transition-colors block text-xs">
                                        {{ $v->category->name ?? '-' }}
                                    </a>
                                    @if($v->description)
                                        <p class="text-[10px] text-gray-400 font-medium truncate mt-0.5" title="{{ $v->description }}">
                                            {{ $v->description }}
                                        </p>
                                    @endif
                                    @if($v->reporter)
                                        <span class="text-[9px] text-gray-400 font-semibold block mt-0.5">Oleh: {{ $v->reporter->name }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black border w-max {{ $sevClass }}">
                                            {{ $sevLabel }}
                                        </span>
                                        @if($stage)
                                            <a href="{{ route('discipline-stages.show', $stage) }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-purple-700 hover:underline" title="SOP: {{ $stage->handler_role }}">
                                                <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                                <span>{{ $stage->name }}</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="text-sm font-black text-rose-600 block">-{{ $v->point_deducted }} pts</span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @php
                                        $vStatus = strtolower($v->status ?? '');
                                    @endphp
                                    @if($vStatus === 'selesai')
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Selesai
                                        </span>
                                    @elseif($vStatus === 'ditindaklanjuti')
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-100">
                                            Diproses
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-600 border border-rose-100">
                                            Perlu Tindakan
                                        </span>
                                    @endif
                                    <div class="mt-1">
                                        <a href="{{ route('violations.show', $v) }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-gray-500 hover:text-gray-800">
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
                                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <h4 class="text-sm font-black text-gray-800">Tidak Ada Data Pelanggaran</h4>
                                        <p class="text-xs text-gray-400 font-semibold mt-1 text-center">
                                            Tidak ditemukan catatan pelanggaran kedisiplinan pada filter tanggal atau kelas yang dipilih.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($violations->hasPages())
                <div class="p-4 sm:p-5 border-t border-gray-100 bg-gray-50/30">
                    {{ $violations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
