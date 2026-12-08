<x-app-layout>
    @php
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $currentYear = now()->year;
        $years = range($currentYear - 3, $currentYear + 2);
    @endphp

    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-5">
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Laporan Absensi Global</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                    {{ $activeYear?->year_label ?? 'Tidak ada tahun aktif' }} &middot; Semester {{ $activeYear?->semester }}
                </p>
            </div>
        </div>

        @include('reports._attendance_tabs')

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('reports.attendance') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5">
            <input type="hidden" name="tab" value="global">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Bulan</label>
                    <select name="month" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                        @foreach($months as $num => $name)
                            <option value="{{ $num }}" {{ (int)$month === $num ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Tahun</label>
                    <select name="year" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ (int)$year === $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Kelas</label>
                    <select name="class_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                        <option value="">Semua Kelas</option>
                        @foreach($classRooms as $cr)
                            <option value="{{ $cr->id }}" {{ $classId == $cr->id ? 'selected' : '' }}>{{ $cr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Tampilkan</label>
                    <select name="per_page" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                        <option value="25" {{ ($perPage ?? 50) == 25 ? 'selected' : '' }}>25 Siswa / Halaman</option>
                        <option value="50" {{ ($perPage ?? 50) == 50 ? 'selected' : '' }}>50 Siswa / Halaman</option>
                        <option value="100" {{ ($perPage ?? 50) == 100 ? 'selected' : '' }}>100 Siswa / Halaman</option>
                        <option value="all" {{ ($perPage ?? 50) === 'all' ? 'selected' : '' }}>Semua Siswa</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-purple-600 text-white rounded-xl px-4 py-2 text-xs font-black shadow-md shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                        Tampilkan
                    </button>
                    <a href="{{ route('reports.export.attendance', ['month' => $month, 'year' => $year, 'class_id' => $classId]) }}" 
                       class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl px-3.5 py-2 text-xs font-black shadow-md shadow-emerald-500/20 transition-colors shrink-0"
                       title="Download Rekap Bulanan Excel">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Export Excel</span>
                    </a>
                </div>
            </div>
        </form>

        <!-- Statistik periode -->
        <div class="grid grid-cols-2 sm:grid-cols-6 gap-3 mb-5">
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Total Siswa</p>
                <p class="text-xl font-black text-purple-600 mt-1">{{ number_format($stats['siswa']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Hadir (H)</p>
                <p class="text-xl font-black text-emerald-600 mt-1">{{ number_format($stats['hadir']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Terlambat (T)</p>
                <p class="text-xl font-black text-orange-500 mt-1">{{ number_format($stats['terlambat']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Sakit (S)</p>
                <p class="text-xl font-black text-sky-600 mt-1">{{ number_format($stats['sakit']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Izin (I)</p>
                <p class="text-xl font-black text-amber-500 mt-1">{{ number_format($stats['izin']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Alpa (A)</p>
                <p class="text-xl font-black text-rose-600 mt-1">{{ number_format($stats['alpa']) }}</p>
            </div>
        </div>

        <!-- Petunjuk Geser / Drag Tabel -->
        <div class="mb-3 px-4 py-3 bg-purple-50/80 border border-purple-200/80 rounded-2xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-purple-900 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-purple-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-purple-500/20">
                    <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" />
                    </svg>
                </div>
                <div>
                    <p class="font-black text-gray-900 text-xs flex items-center gap-1.5">
                        <span>Petunjuk Navigasi Tabel</span>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700">Drag to Scroll</span>
                    </p>
                    <p class="text-[11px] font-medium text-gray-600 mt-0.5">
                        Arahkan mouse ke tabel (ikon tangan muncul), lalu <span class="font-bold text-purple-700">klik & tahan mouse kemudian geser ke kiri atau kanan</span> untuk melihat seluruh tanggal presensi dan kolom rekap.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-[11px] font-bold text-purple-700 bg-white/90 border border-purple-200 px-3 py-1.5 rounded-xl shadow-xs shrink-0 self-end sm:self-auto">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                <span>Geser Kiri / Kanan Aktif</span>
            </div>
        </div>

        <!-- Matriks Rekap Presensi Bulanan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-4">
            <!-- Header bar table -->
            <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 bg-gradient-to-r from-gray-50 to-white">
                <div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                        Presensi : Bulan {{ $monthName }} {{ $year }}
                    </h3>
                    <p class="text-xs text-gray-500 font-medium mt-0.5">
                        Kelas: <span class="font-bold text-gray-700">{{ $classRooms->firstWhere('id', $classId)?->name ?? 'Semua Kelas' }}</span>
                        &middot; Total Ditampilkan: <span class="font-bold text-gray-700">{{ $students instanceof \Illuminate\Pagination\LengthAwarePaginator ? $students->total() : $students->count() }} Siswa</span>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="hidden md:inline-flex items-center gap-1 text-[11px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg border border-gray-200">
                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" /></svg>
                        Hover & Geser
                    </span>
                    <a href="{{ route('reports.export.attendance', ['month' => $month, 'year' => $year, 'class_id' => $classId]) }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 rounded-xl text-xs font-black transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Export Excel
                    </a>
                </div>
            </div>

            <div 
                x-data="{
                    isDown: false,
                    startX: 0,
                    scrollLeft: 0,
                    startDragging(e) {
                        this.isDown = true;
                        this.startX = e.pageX - this.$el.offsetLeft;
                        this.scrollLeft = this.$el.scrollLeft;
                    },
                    stopDragging() {
                        this.isDown = false;
                    },
                    drag(e) {
                        if (!this.isDown) return;
                        e.preventDefault();
                        const x = e.pageX - this.$el.offsetLeft;
                        const walk = (x - this.startX) * 1.5;
                        this.$el.scrollLeft = this.scrollLeft - walk;
                    }
                }"
                @mousedown="startDragging($event)"
                @mouseleave="stopDragging()"
                @mouseup="stopDragging()"
                @mousemove="drag($event)"
                :class="isDown ? 'cursor-grabbing select-none' : 'cursor-grab'"
                class="overflow-x-auto select-none transition-colors"
                title="Klik dan tahan untuk menggeser tabel"
            >
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-100 text-gray-800 border-b border-gray-300">
                            <th rowspan="3" class="px-2 py-2.5 text-center font-black uppercase tracking-wider border border-gray-300 w-10">No</th>
                            <th rowspan="3" class="px-3 py-2.5 text-center font-black uppercase tracking-wider border border-gray-300 min-w-[90px]">NISN</th>
                            <th rowspan="3" class="px-3 py-2.5 text-center font-black uppercase tracking-wider border border-gray-300 min-w-[80px]">NIS</th>
                            <th rowspan="3" class="px-3.5 py-2.5 font-black uppercase tracking-wider border border-gray-300 min-w-[190px]">Nama Siswa</th>
                            <th rowspan="3" class="px-3 py-2.5 text-center font-black uppercase tracking-wider border border-gray-300 min-w-[70px]">Kelas</th>
                            <th colspan="{{ $daysInMonth * 2 }}" class="px-2 py-2 text-center font-black uppercase tracking-wider border border-gray-300 bg-gray-200 text-gray-900">
                                Bulan {{ $monthName }} {{ $year }}
                            </th>
                            <th colspan="5" rowspan="2" class="px-2 py-2 text-center font-black uppercase tracking-wider border border-gray-300 bg-purple-100 text-purple-900">
                                Rekap
                            </th>
                        </tr>
                        <tr class="bg-gray-50 text-gray-700 border-b border-gray-300">
                            @for($d = 1; $d <= $daysInMonth; $d++)
                                @php
                                    $dateObj = \Carbon\Carbon::createFromDate($year, $month, $d);
                                    $isSunday = $dateObj->isSunday();
                                @endphp
                                <th colspan="2" class="px-1 py-1.5 text-center font-bold border border-gray-300 min-w-[52px] {{ $isSunday ? 'bg-rose-100 text-rose-700 font-black' : 'bg-gray-50 text-gray-700' }}" title="{{ $dateObj->locale('id')->translatedFormat('l, d F Y') }}">
                                    {{ $d }}
                                </th>
                            @endfor
                        </tr>
                        <tr class="bg-gray-50 text-gray-700 border-b border-gray-300">
                            @for($d = 1; $d <= $daysInMonth; $d++)
                                @php
                                    $isSunday = \Carbon\Carbon::createFromDate($year, $month, $d)->isSunday();
                                @endphp
                                <th class="px-1 py-1 text-center text-[10px] font-black border border-gray-300 {{ $isSunday ? 'bg-rose-100 text-rose-700' : 'bg-gray-50 text-gray-600' }}">M</th>
                                <th class="px-1 py-1 text-center text-[10px] font-black border border-gray-300 {{ $isSunday ? 'bg-rose-100 text-rose-700' : 'bg-gray-50 text-gray-600' }}">P</th>
                            @endfor
                            <th class="px-1.5 py-1.5 text-center font-black border border-gray-300 bg-emerald-100 text-emerald-800 min-w-[30px]" title="Hadir">H</th>
                            <th class="px-1.5 py-1.5 text-center font-black border border-gray-300 bg-sky-100 text-sky-800 min-w-[30px]" title="Sakit">S</th>
                            <th class="px-1.5 py-1.5 text-center font-black border border-gray-300 bg-amber-100 text-amber-800 min-w-[30px]" title="Izin">I</th>
                            <th class="px-1.5 py-1.5 text-center font-black border border-gray-300 bg-rose-100 text-rose-800 min-w-[30px]" title="Alpa">A</th>
                            <th class="px-1.5 py-1.5 text-center font-black border border-gray-300 bg-orange-100 text-orange-800 min-w-[30px]" title="Terlambat">T</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($students as $index => $student)
                            @php
                                $rowNum = ($students instanceof \Illuminate\Pagination\LengthAwarePaginator) 
                                    ? $index + $students->firstItem() 
                                    : $index + 1;
                            @endphp
                            <tr class="hover:bg-purple-50/20 transition-colors">
                                <td class="px-2 py-1.5 text-center text-gray-500 font-bold border border-gray-200">{{ $rowNum }}</td>
                                <td class="px-2.5 py-1.5 text-center font-mono text-gray-500 border border-gray-200 whitespace-nowrap">{{ $student->nisn ?? '-' }}</td>
                                <td class="px-2.5 py-1.5 text-center font-mono text-gray-500 border border-gray-200 whitespace-nowrap">{{ $student->nis ?? '-' }}</td>
                                <td class="px-3 py-1.5 font-bold text-gray-900 border border-gray-200 whitespace-nowrap">
                                    {{ $student->full_name }}
                                </td>
                                <td class="px-2.5 py-1.5 text-center font-semibold text-gray-600 border border-gray-200 whitespace-nowrap">{{ $student->classRoom?->name ?? '-' }}</td>
                                
                                @for($d = 1; $d <= $daysInMonth; $d++)
                                    @php
                                        $dateObj = \Carbon\Carbon::createFromDate($year, $month, $d);
                                        $isSunday = $dateObj->isSunday();
                                        $day = $matrix[$student->id][$d] ?? null;
                                        $code = is_array($day) ? ($day['code'] ?? null) : $day;
                                        $icon = match ($code) {
                                            'H' => '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>',
                                            'T' => '<svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v3m0 4h.01M10.29 3.86l-7.15 12.4A2 2 0 004.87 19h14.26a2 2 0 001.73-2.74l-7.15-12.4a2 2 0 00-3.42 0z"/></svg>',
                                            'I' => '<svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>',
                                            'S' => '<svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m4-4H8m10 0a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>',
                                            'A' => '',
                                            default => null,
                                        };
                                        $cellClass = $code === 'A' ? 'bg-rose-100' : ($isSunday ? 'bg-rose-50/50' : '');
                                    @endphp
                                    <td class="px-0.5 py-1 text-center border border-gray-200 {{ $cellClass }}">
                                        @if($icon !== null)
                                            <span class="inline-flex items-center justify-center w-5 h-5" title="{{ $code }}">{{ $icon ? '' : '' }}{!! $icon !!}</span>
                                        @else
                                            <span class="text-gray-300 {{ $isSunday ? 'text-rose-300 font-bold' : '' }}">&middot;</span>
                                        @endif
                                    </td>
                                    <td class="px-0.5 py-1 text-center border border-gray-200 {{ $cellClass }}">
                                        @if($icon !== null)
                                            <span class="inline-flex items-center justify-center w-5 h-5" title="{{ $code }}">{!! $icon !!}</span>
                                        @else
                                            <span class="text-gray-300 {{ $isSunday ? 'text-rose-300 font-bold' : '' }}">&middot;</span>
                                        @endif
                                    </td>
                                @endfor

                                <td class="px-1.5 py-1.5 text-center font-black border border-gray-200 bg-emerald-50/60 text-emerald-800">{{ $studentRecap[$student->id]['H'] ?? 0 }}</td>
                                <td class="px-1.5 py-1.5 text-center font-black border border-gray-200 bg-sky-50/60 text-sky-800">{{ $studentRecap[$student->id]['S'] ?? 0 }}</td>
                                <td class="px-1.5 py-1.5 text-center font-black border border-gray-200 bg-amber-50/60 text-amber-800">{{ $studentRecap[$student->id]['I'] ?? 0 }}</td>
                                <td class="px-1.5 py-1.5 text-center font-black border border-gray-200 bg-rose-50/60 text-rose-800">{{ $studentRecap[$student->id]['A'] ?? 0 }}</td>
                                <td class="px-1.5 py-1.5 text-center font-black border border-gray-200 bg-orange-50/60 text-orange-800">{{ $studentRecap[$student->id]['T'] ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 5 + ($daysInMonth * 2) + 5 }}" class="px-4 py-8 text-center text-xs font-bold text-gray-400">
                                    Tidak ada data siswa untuk filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Keterangan / Legend -->
        <div class="flex flex-wrap items-center gap-4 text-xs font-bold text-gray-600 bg-white p-3.5 rounded-2xl border border-gray-100 mb-4 shadow-sm">
            <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Keterangan:</span>
            <div class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded text-[11px] font-black bg-emerald-100 text-emerald-800">H</span>
                <span>Hadir</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded text-[11px] font-black bg-sky-100 text-sky-800">S</span>
                <span>Sakit</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded text-[11px] font-black bg-amber-100 text-amber-800">I</span>
                <span>Izin</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded text-[11px] font-black bg-rose-100 text-rose-800">A</span>
                <span>Alpa</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded text-[11px] font-black bg-orange-100 text-orange-800">T</span>
                <span>Terlambat</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="inline-block w-4 h-4 rounded bg-rose-100 border border-rose-300"></span>
                <span class="text-rose-600">Hari Minggu</span>
            </div>
        </div>

        @if($students instanceof \Illuminate\Pagination\LengthAwarePaginator && $students->hasPages())
            <div class="mt-4">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</x-app-layout>