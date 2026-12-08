<x-layouts.landing>
    @push('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .leaflet-container {
            font-family: 'Nunito', 'Plus Jakarta Sans', sans-serif;
            z-index: 10;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @endpush

    <div class="min-h-screen bg-[#F8FAFC] flex flex-col" x-data="publicAttendanceApp({{ Js::from($locations) }})">

        {{-- ════════════ TOP NAVBAR / HEADER ════════════ --}}
        <header class="bg-[#0F4C5C] text-white shadow-md sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                {{-- Brand & School Info --}}
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('landing') }}" 
                       class="w-10 h-10 bg-white/10 hover:bg-white/20 text-white rounded-2xl flex items-center justify-center transition-all shadow-sm shrink-0" 
                       title="Kembali ke Beranda">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    
                    <div class="flex items-center gap-3">
                        @php
                            $logoSrc = ($schoolProfile && $schoolProfile->logo_path) 
                                ? asset($schoolProfile->logo_path) 
                                : asset('images/logosmkn1-gunjat.png');
                        @endphp
                        <img src="{{ $logoSrc }}" 
                             alt="Logo Sekolah" 
                             class="w-10 h-10 object-contain rounded-xl bg-white/10 p-1 shrink-0"
                             onerror="this.src='{{ asset('images/logosmkn1-gunjat.png') }}'">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[10px] font-black uppercase tracking-wider bg-teal-500/30 text-teal-200 px-2 py-0.5 rounded-md border border-teal-400/30">
                                    Informasi Publik
                                </span>
                                @if($activeAcademic)
                                    <span class="text-[10px] font-bold text-teal-100/80">
                                        {{ $activeAcademic->name }} @if($activePeriod) - {{ $activePeriod->name }} @endif
                                    </span>
                                @endif
                            </div>
                            <h1 class="text-base sm:text-lg font-black tracking-tight leading-tight">
                                Rekap Absensi Siswa & Lokasi GPS
                            </h1>
                        </div>
                    </div>
                </div>

                {{-- Live Clock & Quick Navigation Links --}}
                <div class="flex items-center justify-between md:justify-end gap-3 pt-2 md:pt-0 border-t border-white/10 md:border-t-0">
                    {{-- Clock Badge --}}
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl px-4 py-2 flex items-center gap-3 border border-white/10">
                        <div class="flex flex-col text-left">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-teal-200/90 leading-none">
                                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                            </span>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                                </span>
                                <span class="text-sm font-black font-mono tracking-tight leading-none text-white clock-top">
                                    {{ \Carbon\Carbon::now()->format('H:i:s') }}
                                </span>
                                <span class="text-[10px] font-bold text-teal-200">WIB</span>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Action Buttons --}}
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('public.gate-scan') }}" 
                           class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 bg-teal-600/60 hover:bg-teal-600 text-white rounded-xl text-xs font-black transition-all border border-teal-400/30"
                           title="Buka Terminal Scan Kartu RFID">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            <span>Scan RFID</span>
                        </a>
                        <a href="{{ route('public.qr-scan') }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-black transition-all border border-white/10"
                           title="Buka Terminal Scan QR">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            <span class="hidden sm:inline">Scan QR</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- ════════════ MAIN CONTENT ════════════ --}}
        <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">

            {{-- 1. Filter Bar & Quick Tools --}}
            <section class="bg-white rounded-3xl p-4 sm:p-5 border border-gray-200/80 shadow-sm">
                <form action="{{ route('public.absensi') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
                    {{-- Class Selector --}}
                    <div class="lg:col-span-4 relative">
                        <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Pilih Kelas
                        </label>
                        <select name="class_id" 
                                class="w-full bg-slate-50 border border-gray-200 text-sm font-black text-gray-800 rounded-2xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all cursor-pointer" 
                                onchange="this.form.submit()">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $selectedClass?->id == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date Picker --}}
                    <div class="lg:col-span-4 relative">
                        <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Tanggal Presensi
                        </label>
                        <input type="date" 
                               name="date" 
                               value="{{ $selectedDate }}" 
                               class="w-full bg-slate-50 border border-gray-200 text-sm font-black text-gray-800 rounded-2xl px-4 py-2.5 focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all cursor-pointer" 
                               onchange="this.form.submit()">
                    </div>

                    {{-- Quick Action Buttons --}}
                    <div class="lg:col-span-4 flex items-end gap-2 pt-1 sm:pt-0">
                        <a href="{{ route('public.absensi', ['class_id' => $selectedClass?->id, 'date' => now()->toDateString()]) }}" 
                           class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-gray-700 text-xs font-black rounded-2xl transition-all border border-gray-200">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Hari Ini</span>
                        </a>

                        @if($selectedClass)
                            <div class="px-4 py-2.5 bg-teal-50 border border-teal-200/60 rounded-2xl text-center">
                                <div class="text-[10px] font-bold text-teal-600 uppercase tracking-wider">Total Siswa</div>
                                <div class="text-sm font-black text-teal-800">{{ $attendances->count() }} Terdata</div>
                            </div>
                        @endif
                    </div>
                </form>
            </section>

            {{-- 2. Two-Column Desktop Layout: Left = Attendance List, Right = GPS Map & Locations --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                {{-- ════════ LEFT COLUMN: REKAP ABSENSI SISWA ════════ --}}
                <div class="lg:col-span-7 space-y-4">

                    {{-- Card Count (Hanya Hadir & Terlambat diatas card Daftar Rekap Siswa) --}}
                    @if($selectedClass)
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            {{-- Hadir --}}
                            <div class="bg-gradient-to-br from-emerald-50/90 to-emerald-100/40 rounded-3xl p-4 sm:p-5 border border-emerald-200/60 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-black uppercase tracking-wider text-emerald-800">
                                        Hadir
                                    </span>
                                    <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="text-3xl font-black text-emerald-700 tracking-tight">
                                    {{ $summary['hadir'] }}
                                </div>
                                <p class="text-[11px] font-bold text-emerald-600/90 mt-1">
                                    Tepat waktu di sekolah
                                </p>
                            </div>

                            {{-- Terlambat --}}
                            <div class="bg-gradient-to-br from-amber-50/90 to-amber-100/40 rounded-3xl p-4 sm:p-5 border border-amber-200/60 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-black uppercase tracking-wider text-amber-800">
                                        Terlambat
                                    </span>
                                    <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="text-3xl font-black text-amber-700 tracking-tight">
                                    {{ $summary['terlambat'] }}
                                </div>
                                <p class="text-[11px] font-bold text-amber-600/90 mt-1">
                                    Melewati batas jam
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-5 sm:p-6">
                        
                        {{-- Header & Search --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-gray-100">
                            <div>
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-4 bg-teal-600 rounded-full"></div>
                                    <h2 class="text-base font-black text-gray-900 tracking-tight">
                                        Daftar Rekap Siswa
                                    </h2>
                                </div>
                                <p class="text-[11px] font-bold text-gray-400 mt-0.5">
                                    @if($selectedClass)
                                        Kelas {{ $selectedClass->name }} · {{ \Carbon\Carbon::parse($selectedDate)->locale('id')->isoFormat('D MMMM YYYY') }}
                                    @else
                                        Silakan pilih kelas terlebih dahulu
                                    @endif
                                </p>
                            </div>

                            @if($selectedClass && $attendances->isNotEmpty())
                                {{-- Realtime Filter Input --}}
                                <div class="relative w-full sm:w-64">
                                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           x-model="search" 
                                           placeholder="Cari nama atau NISN..." 
                                           class="w-full bg-slate-50 border border-gray-200 text-xs font-bold text-gray-700 rounded-xl pl-9 pr-8 py-2.5 focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all">
                                    <button type="button" 
                                            x-show="search.length > 0" 
                                            @click="search = ''" 
                                            class="absolute inset-y-0 right-2.5 flex items-center text-gray-400 hover:text-gray-600"
                                            x-cloak>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            @endif
                        </div>

                        {{-- Attendance List Content --}}
                        @if(!$selectedClass)
                            <div class="text-center py-16 px-4">
                                <div class="w-16 h-16 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-inner">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <h3 class="text-sm font-black text-gray-800 mb-1">Pilih Kelas Terlebih Dahulu</h3>
                                <p class="text-xs text-gray-400 max-w-sm mx-auto font-medium">
                                    Gunakan dropdown di bagian atas untuk memilih kelas dan menampilkan rekap presensi siswa pada tanggal terkait.
                                </p>
                            </div>
                        @elseif($attendances->isEmpty())
                            <div class="text-center py-16 px-4">
                                <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <h3 class="text-sm font-black text-gray-800 mb-1">Belum Ada Catatan Presensi</h3>
                                <p class="text-xs text-gray-400 max-w-xs mx-auto font-medium">
                                    Tidak ada data kehadiran yang tercatat untuk kelas ini pada {{ \Carbon\Carbon::parse($selectedDate)->locale('id')->isoFormat('D MMMM YYYY') }}.
                                </p>
                            </div>
                        @else
                            {{-- Attendance Items Table / List --}}
                            <div class="overflow-x-auto custom-scrollbar">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="text-[10px] font-black uppercase tracking-wider text-gray-400 border-b border-gray-100">
                                            <th class="pb-3 pl-2">Siswa</th>
                                            <th class="pb-3 text-center">Status</th>
                                            <th class="pb-3 text-center">Waktu Masuk</th>
                                            <th class="pb-3 text-right pr-2">Metode</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50 text-xs">
                                        @foreach($attendances as $att)
                                            @php
                                                $studentName = $att->student?->full_name ?? 'Tanpa Nama';
                                                $studentNisn = $att->student?->nisn ?? $att->student?->nis ?? '-';
                                            @endphp
                                            <tr class="hover:bg-slate-50/80 transition-colors"
                                                x-show="search === '' || '{{ strtolower(addslashes($studentName)) }}'.includes(search.toLowerCase()) || '{{ strtolower(addslashes($studentNisn)) }}'.includes(search.toLowerCase())">
                                                
                                                {{-- Siswa info --}}
                                                <td class="py-3 pl-2">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-8 h-8 rounded-xl bg-slate-100 text-teal-800 font-black text-xs flex items-center justify-center shrink-0 border border-slate-200/60">
                                                            {{ strtoupper(substr($studentName, 0, 1)) }}
                                                        </div>
                                                        <div class="min-w-0">
                                                            <div class="font-black text-gray-900 truncate">
                                                                {{ $studentName }}
                                                            </div>
                                                            <div class="text-[10px] font-bold text-gray-400">
                                                                NISN: {{ $studentNisn }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- Status Badge --}}
                                                <td class="py-3 text-center">
                                                    @if($att->status === 'hadir')
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-100/70 text-emerald-800 border border-emerald-200">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                            Hadir
                                                        </span>
                                                    @elseif($att->status === 'terlambat')
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-100/70 text-amber-800 border border-amber-200">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                            Terlambat
                                                        </span>
                                                    @elseif(in_array($att->status, ['sakit', 'izin']))
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-blue-100/70 text-blue-800 border border-blue-200">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                            {{ ucfirst($att->status) }}
                                                        </span>
                                                    @elseif($att->status === 'alpa')
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-100/70 text-rose-800 border border-rose-200">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                            Alpa
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-gray-100 text-gray-700">
                                                            {{ ucfirst($att->status) }}
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Waktu Masuk --}}
                                                <td class="py-3 text-center">
                                                    @if($att->check_in_time)
                                                        <span class="font-mono font-bold text-gray-700 bg-slate-100 px-2 py-0.5 rounded-md text-[11px]">
                                                            {{ $att->check_in_time->format('H:i') }} WIB
                                                        </span>
                                                    @else
                                                        <span class="text-gray-300 font-bold">-</span>
                                                    @endif
                                                </td>

                                                {{-- Metode Presensi --}}
                                                <td class="py-3 text-right pr-2">
                                                    @php
                                                        $sourceName = strtoupper($att->source ?? 'MANUAL');
                                                    @endphp
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-black tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                                        {{ $sourceName }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- ════════ RIGHT COLUMN: PETA TITIK GPS PRESENSI ════════ --}}
                <div class="lg:col-span-5 space-y-5">
                    
                    {{-- GPS Map Card (Matches /absen-gps/locations style) --}}
                    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-5 md:p-6 space-y-4">
                        
                        {{-- Card Header --}}
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-teal-100/80 rounded-2xl flex items-center justify-center text-teal-700 shrink-0 border border-teal-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-black text-gray-900 tracking-tight">
                                        Peta Titik Presensi GPS
                                    </h2>
                                    <p class="text-[11px] font-bold text-gray-400">
                                        Area Geofence & Titik Gerbang Sekolah
                                    </p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                {{ $locations->count() }} Titik Aktif
                            </span>
                        </div>

                        {{-- Leaflet Map Container --}}
                        <div class="relative w-full rounded-2xl overflow-hidden border border-gray-200 shadow-inner">
                            <div id="public-gps-map" class="w-full h-[320px] md:h-[360px] bg-slate-100"></div>

                            {{-- Floating Map Controls / Reset Zoom --}}
                            <div class="absolute bottom-3 right-3 z-[400] flex gap-1.5">
                                <button type="button" 
                                        @click="fitAllLocations()" 
                                        class="px-2.5 py-1.5 bg-white/95 backdrop-blur-sm text-gray-700 hover:text-teal-700 text-[10px] font-black rounded-xl shadow-md border border-gray-200 transition-all flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                    </svg>
                                    <span>Reset Zoom</span>
                                </button>
                            </div>
                        </div>

                        {{-- Map Legend & Guidance --}}
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] font-bold text-gray-500 border-t border-gray-100">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-full border-2 border-teal-600 bg-teal-200/50 inline-block"></span>
                                <span>Radius Geofence</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600 inline-block"></span>
                                <span>Titik Koordinat Gerbang</span>
                            </div>
                        </div>
                    </div>

                    {{-- List of GPS Points (Matches /absen-gps/locations) --}}
                    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-5 space-y-3">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-4 bg-blue-600 rounded-full"></div>
                                <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Titik GPS</h3>
                            </div>
                            <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">
                                Terdaftar di Sistem
                            </span>
                        </div>

                        <div class="space-y-2.5">
                            @forelse($locations as $index => $loc)
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-gray-200/80 hover:bg-teal-50/50 hover:border-teal-200 transition-all flex items-start justify-between gap-3 group">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <div class="w-9 h-9 bg-blue-100/80 rounded-xl flex items-center justify-center text-blue-600 shrink-0 border border-blue-200 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h4 class="text-xs font-black text-gray-900 truncate">
                                                    {{ $loc->name }}
                                                </h4>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-black bg-teal-100 text-teal-800 border border-teal-200">
                                                    Radius: {{ $loc->radius_meters }}m
                                                </span>
                                            </div>
                                            <p class="text-[11px] font-bold text-gray-500 mt-0.5 line-clamp-2">
                                                {{ $loc->address }}
                                            </p>
                                            <div class="text-[10px] font-mono text-gray-400 mt-1">
                                                {{ $loc->latitude }}, {{ $loc->longitude }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Focus Location on Map Button --}}
                                    <button type="button" 
                                            @click="focusLocation({{ $loc->latitude }}, {{ $loc->longitude }}, '{{ addslashes($loc->name) }}')"
                                            class="shrink-0 p-2 text-gray-400 hover:text-teal-700 hover:bg-white rounded-xl transition-all border border-transparent hover:border-gray-200"
                                            title="Fokuskan peta ke lokasi ini">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <div class="text-center py-6 text-gray-400">
                                    <p class="text-xs font-bold">Belum ada titik GPS yang aktif.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Geolocation Distance Tester --}}
                    <div class="bg-gradient-to-br from-teal-50 to-emerald-50 rounded-3xl border border-teal-200/60 p-4 sm:p-5">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-teal-600 text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-xs font-black text-teal-900">
                                    Cek Jarak Anda ke Sekolah
                                </h4>
                                <p class="text-[11px] font-bold text-teal-700/80 mt-0.5">
                                    Periksa apakah posisi Anda saat ini sudah berada di dalam radius gerbang presensi GPS sekolah.
                                </p>
                                
                                <div class="mt-3 flex items-center gap-2">
                                    <button type="button" 
                                            @click="checkUserDistance()" 
                                            :disabled="checkingLocation"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-teal-700 hover:bg-teal-800 text-white text-xs font-black rounded-xl transition-all shadow-sm disabled:opacity-50">
                                        <template x-if="checkingLocation">
                                            <svg class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </template>
                                        <template x-if="!checkingLocation">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </template>
                                        <span x-text="checkingLocation ? 'Mendeteksi Posisi...' : 'Uji Posisi Saya'"></span>
                                    </button>

                                    <template x-if="userStatusMessage">
                                        <span class="text-[11px] font-black px-2.5 py-1 rounded-lg"
                                              :class="isInsideAnyGeofence ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                              x-text="userStatusMessage">
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </main>
    </div>

    @push('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        function publicAttendanceApp(locationsData) {
            return {
                search: '',
                locations: locationsData || [],
                map: null,
                markers: [],
                circles: [],
                userMarker: null,
                checkingLocation: false,
                userStatusMessage: '',
                isInsideAnyGeofence: false,

                init() {
                    this.$nextTick(() => {
                        this.initMap();
                    });
                },

                initMap() {
                    const defaultLat = -6.7011470;
                    const defaultLng = 108.5340350;

                    let initialLat = defaultLat;
                    let initialLng = defaultLng;

                    if (this.locations.length > 0) {
                        initialLat = parseFloat(this.locations[0].latitude);
                        initialLng = parseFloat(this.locations[0].longitude);
                    }

                    this.map = L.map('public-gps-map', {
                        zoomControl: true,
                        attributionControl: false
                    }).setView([initialLat, initialLng], 17);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19
                    }).addTo(this.map);

                    const bounds = [];

                    this.locations.forEach(loc => {
                        const lat = parseFloat(loc.latitude);
                        const lng = parseFloat(loc.longitude);
                        const radius = parseFloat(loc.radius_meters) || 20;

                        if (!isNaN(lat) && !isNaN(lng)) {
                            bounds.push([lat, lng]);

                            // Circle for geofence radius
                            const circle = L.circle([lat, lng], {
                                radius: radius,
                                color: '#0F4C5C',
                                fillColor: '#10B981',
                                fillOpacity: 0.25,
                                weight: 2
                            }).addTo(this.map);

                            // Marker
                            const marker = L.marker([lat, lng]).addTo(this.map);
                            marker.bindPopup(`
                                <div style="font-family: inherit; padding: 4px;">
                                    <div style="font-weight: 800; font-size: 13px; color: #0F4C5C; margin-bottom: 2px;">
                                        ${loc.name}
                                    </div>
                                    <div style="font-size: 11px; color: #4B5563; margin-bottom: 4px;">
                                        ${loc.address || '-'}
                                    </div>
                                    <div style="font-size: 10px; font-weight: 700; color: #059669; background: #ECFDF5; padding: 2px 6px; border-radius: 4px; display: inline-block;">
                                        Radius: ${radius} meter
                                    </div>
                                </div>
                            `);

                            this.markers.push({ locId: loc.id, lat, lng, marker, circle });
                        }
                    });

                    if (bounds.length > 1) {
                        this.map.fitBounds(bounds, { padding: [40, 40] });
                    }
                },

                fitAllLocations() {
                    if (!this.map || this.locations.length === 0) return;
                    const bounds = this.markers.map(m => [m.lat, m.lng]);
                    if (bounds.length === 1) {
                        this.map.setView(bounds[0], 17);
                    } else if (bounds.length > 1) {
                        this.map.fitBounds(bounds, { padding: [40, 40] });
                    }
                },

                focusLocation(lat, lng, name) {
                    if (!this.map) return;
                    this.map.flyTo([lat, lng], 18, { duration: 1.2 });
                    const match = this.markers.find(m => Math.abs(m.lat - lat) < 0.0001 && Math.abs(m.lng - lng) < 0.0001);
                    if (match && match.marker) {
                        setTimeout(() => {
                            match.marker.openPopup();
                        }, 1200);
                    }
                },

                checkUserDistance() {
                    if (!navigator.geolocation) {
                        alert('Browser Anda tidak mendukung deteksi lokasi (Geolocation).');
                        return;
                    }

                    this.checkingLocation = true;
                    this.userStatusMessage = '';

                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            this.checkingLocation = false;
                            const uLat = pos.coords.latitude;
                            const uLng = pos.coords.longitude;

                            if (this.userMarker) {
                                this.map.removeLayer(this.userMarker);
                            }

                            // User marker (Blue circle dot)
                            this.userMarker = L.circleMarker([uLat, uLng], {
                                radius: 8,
                                fillColor: '#2563EB',
                                color: '#FFFFFF',
                                weight: 2,
                                opacity: 1,
                                fillOpacity: 0.9
                            }).addTo(this.map);

                            this.userMarker.bindPopup(`
                                <div style="font-family: inherit; font-size: 11px; font-weight: 800; color: #1E40AF;">
                                    Posisi Anda Saat Ini
                                </div>
                            `).openPopup();

                            // Calculate distance to nearest location
                            let minDistance = Infinity;
                            let nearestLocation = null;
                            let isInside = false;

                            this.locations.forEach(loc => {
                                const lat = parseFloat(loc.latitude);
                                const lng = parseFloat(loc.longitude);
                                const radius = parseFloat(loc.radius_meters) || 20;

                                const dist = this.calculateDistanceMeters(uLat, uLng, lat, lng);
                                if (dist < minDistance) {
                                    minDistance = dist;
                                    nearestLocation = loc;
                                    if (dist <= radius) {
                                        isInside = true;
                                    }
                                }
                            });

                            this.isInsideAnyGeofence = isInside;
                            if (isInside) {
                                this.userStatusMessage = `✓ Berada di area ${nearestLocation.name}`;
                            } else {
                                this.userStatusMessage = `Di luar radius (${Math.round(minDistance)}m dari ${nearestLocation ? nearestLocation.name : 'sekolah'})`;
                            }

                            this.map.flyTo([uLat, uLng], 17, { duration: 1 });
                        },
                        (err) => {
                            this.checkingLocation = false;
                            this.userStatusMessage = 'Izin lokasi tidak diberikan atau GPS nonaktif.';
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                },

                calculateDistanceMeters(lat1, lon1, lat2, lon2) {
                    const R = 6371e3; // metres
                    const phi1 = lat1 * Math.PI / 180;
                    const phi2 = lat2 * Math.PI / 180;
                    const deltaPhi = (lat2 - lat1) * Math.PI / 180;
                    const deltaLambda = (lon2 - lon1) * Math.PI / 180;

                    const a = Math.sin(deltaPhi / 2) * Math.sin(deltaPhi / 2) +
                              Math.cos(phi1) * Math.cos(phi2) *
                              Math.sin(deltaLambda / 2) * Math.sin(deltaLambda / 2);
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

                    return R * c;
                }
            };
        }
    </script>
    @endpush
</x-layouts.landing>
