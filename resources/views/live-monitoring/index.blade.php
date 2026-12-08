<x-layouts.monitor>
    @push('styles')
    <style>
        @keyframes lm-slide-in {
            0% { opacity: 0; transform: translateY(-8px) scale(.98); }
            100% { opacity: 1; transform: none; }
        }
        @keyframes lm-flash {
            0% { background-color: rgba(16, 185, 129, .22); }
            100% { background-color: transparent; }
        }
        @keyframes lm-pulse-ring {
            0% { transform: scale(.7); opacity: .8; }
            100% { transform: scale(1.8); opacity: 0; }
        }
        .lm-log-new { animation: lm-slide-in .45s cubic-bezier(.22,1,.36,1) both, lm-flash 1.6s ease-out both; }
        .lm-pulse-ring { animation: lm-pulse-ring 1.8s ease-out infinite; }
        .lm-row-enter { animation: lm-slide-in .3s ease both; }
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

        /* Ticker Marquee Animation */
        @keyframes marquee {
            0%   { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: inline-flex;
            white-space: nowrap;
            width: max-content;
            animation: marquee 25s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
    </style>
    @endpush

    <div class="min-h-screen flex flex-col select-none antialiased bg-[#f8fafc]" x-data="liveMonitor({{ Js::from($initial) }})">

        {{-- ===== TOP NAVIGATION BAR (Matches /scan Header) ===== --}}
        <header class="bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm sticky top-0 z-30">
            <div class="w-full px-2 sm:px-3 h-16 flex items-center justify-between gap-3">
                
                {{-- Brand & School Badge --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('landing') }}" class="w-9 h-9 bg-gray-50 hover:bg-gray-100 border border-gray-200/80 rounded-xl flex items-center justify-center text-gray-500 hover:text-gray-900 transition-colors" title="Kembali">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    
                    <div class="flex items-center gap-2.5">
                        <div class="text-xl font-black tracking-tight leading-none">
                            <span class="text-orange-500">Disiplin</span><span class="text-teal-500">.in</span>
                        </div>
                        @if(isset($schoolProfile) && $schoolProfile?->name)
                            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 bg-gray-50 border border-gray-200/80 rounded-full text-xs font-bold text-gray-600">
                                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span>{{ $schoolProfile->name }}</span>
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Center: Terminal Status Pill --}}
                <div class="hidden sm:flex items-center gap-2">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full text-xs font-bold shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Live Monitoring Presensi</span>
                    </span>
                </div>

                {{-- Right: Actions & Digital Clock --}}
                <div class="flex items-center gap-3">
                    {{-- Shortcut: Peta GPS --}}
                    <a href="{{ route('live-monitoring.maps') }}" 
                       class="h-10 px-3 bg-teal-50 hover:bg-teal-100 border border-teal-200 text-teal-800 rounded-2xl flex items-center gap-1.5 text-xs font-black transition-all shadow-sm">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Peta GPS</span>
                    </a>

                    {{-- Fullscreen Toggle Button --}}
                    <button type="button" 
                        @click="toggleFullscreen()" 
                        class="h-10 px-3.5 bg-gray-50 hover:bg-gray-100 border border-gray-200 hover:border-gray-300 text-gray-700 rounded-2xl flex items-center gap-2 transition-all shadow-sm active:scale-95 group" 
                        title="Layar Penuh (Fullscreen Mode)">
                        <svg class="w-4 h-4 text-gray-600 group-hover:text-teal-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!isFullscreen">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0 0l-5-5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                        </svg>
                        <svg class="w-4 h-4 text-teal-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="isFullscreen" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9L4 4m0 0h4m-4 0v4m11 5l5 5m0 0v-4m0 4h-4m-11 0l-5-5m0 0v4m0-4h4m11-11l5-5m0 0h-4m4 0v4"/>
                        </svg>
                        <span class="text-xs font-black hidden sm:inline" x-text="isFullscreen ? 'Kecilkan' : 'Layar Penuh'">Layar Penuh</span>
                    </button>

                    {{-- Clock Widget --}}
                    <div class="pl-3 border-l border-gray-200 text-right">
                        <div class="text-[10px] font-bold text-gray-400 uppercase leading-none" x-text="dateStr.split(',')[0] || '{{ now()->locale('id')->isoFormat('dddd') }}'"></div>
                        <div class="text-sm font-mono font-black text-gray-800 leading-tight mt-0.5" id="clock-top" x-text="clock">00:00:00</div>
                    </div>
                </div>

            </div>
        </header>

        {{-- ===== ACTIVE SHIFT SCHEDULE MARQUEE STRIP ===== --}}
        @php
            $todayName = \Carbon\Carbon::now()->locale('id')->translatedFormat('l');
            $rules = \App\Models\AttendanceRule::where('day_name', $todayName)->where('is_active', true)->get();
        @endphp
        @if(isset($rules) && $rules->isNotEmpty())
        <div class="bg-gradient-to-r from-[#0F4C5C] to-[#136F7A] text-white py-1.5 px-2 sm:px-3 shadow-inner overflow-hidden relative w-full">
            <div class="w-full flex items-center overflow-hidden relative">
                
                {{-- Pinned Badge on the Left --}}
                <div class="flex items-center gap-1.5 px-3 py-1 bg-[#0F4C5C] text-teal-200 font-extrabold uppercase text-[10px] shrink-0 z-20 shadow-md rounded-lg mr-3 border border-teal-500/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="whitespace-nowrap tracking-wider">JADWAL OPERASIONAL:</span>
                </div>

                {{-- Faded edge masks --}}
                <div class="pointer-events-none absolute left-[142px] top-0 bottom-0 w-6 bg-gradient-to-r from-[#0F4C5C] to-transparent z-10 hidden sm:block"></div>
                <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-[#136F7A] to-transparent z-10"></div>

                {{-- Running Marquee Track --}}
                <div class="flex-1 overflow-hidden relative flex items-center">
                    <div class="animate-marquee flex items-center gap-3">
                        @foreach($rules as $rule)
                        <div class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-lg text-[10px] font-medium shrink-0 transition-colors">
                            <span class="font-black text-teal-300 uppercase tracking-tight">Shift {{ ucfirst($rule->shift) }}</span>
                            <span class="text-white/40">&bull;</span>
                            <span>Masuk: <b class="font-bold text-white">{{ substr($rule->checkin_start_time, 0, 5) }}</b></span>
                            <span class="text-white/40">&bull;</span>
                            <span class="text-rose-200">Batas Telat: <b class="font-bold text-white">{{ substr($rule->late_threshold_time, 0, 5) }}</b> (Tol: {{ $rule->late_tolerance_minutes }}m)</span>
                            <span class="text-white/40">&bull;</span>
                            <span>Pulang: <b class="font-bold text-white">{{ substr($rule->checkout_start_time, 0, 5) }}&ndash;{{ substr($rule->checkout_end_time, 0, 5) }}</b></span>
                        </div>
                        @endforeach
                        @foreach($rules as $rule)
                        <div class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-lg text-[10px] font-medium shrink-0 transition-colors" aria-hidden="true">
                            <span class="font-black text-teal-300 uppercase tracking-tight">Shift {{ ucfirst($rule->shift) }}</span>
                            <span class="text-white/40">&bull;</span>
                            <span>Masuk: <b class="font-bold text-white">{{ substr($rule->checkin_start_time, 0, 5) }}</b></span>
                            <span class="text-white/40">&bull;</span>
                            <span class="text-rose-200">Batas Telat: <b class="font-bold text-white">{{ substr($rule->late_threshold_time, 0, 5) }}</b> (Tol: {{ $rule->late_tolerance_minutes }}m)</span>
                            <span class="text-white/40">&bull;</span>
                            <span>Pulang: <b class="font-bold text-white">{{ substr($rule->checkout_start_time, 0, 5) }}&ndash;{{ substr($rule->checkout_end_time, 0, 5) }}</b></span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ════════════════════════════════════════════════════════════
             MAIN CONTENT WRAPPER (Full width edge-to-edge)
        ════════════════════════════════════════════════════════════ --}}
        <main class="flex-1 w-full px-1.5 sm:px-2.5 py-2.5 space-y-3">

            {{-- 2-COLUMN GRID (KOLOM KIRI & KOLOM KANAN) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 items-start w-full">

                {{-- ════════════════════════════════════════════════════════════
                     KOLOM KIRI:
                     1. Realtime Banner (Tingkat Kehadiran & Jam Digital)
                     2. Count Cards (Seharusnya, Hadir, Terlambat, Belum Absen)
                     3. Matrix Kehadiran per Kelas
                ════════════════════════════════════════════════════════════ --}}
                <div class="space-y-3 min-w-0">

                    {{-- 1. SERVER CLOCK & ATTENDANCE PROGRESS BANNER --}}
                    <section class="bg-gradient-to-br from-[#0F4C5C] to-[#136F7A] rounded-2xl sm:rounded-3xl p-4 sm:p-5 text-white shadow-lg shadow-teal-950/15 relative overflow-hidden">
                        {{-- Ambient Circles --}}
                        <div class="absolute -right-8 -top-8 w-44 h-44 bg-white/5 rounded-full pointer-events-none"></div>
                        <div class="absolute right-12 bottom-2 w-24 h-24 bg-white/5 rounded-full pointer-events-none"></div>

                        <div class="relative z-10 space-y-3">
                            {{-- Top: Status Pill --}}
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="relative flex h-2.5 w-2.5">
                                        <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75 lm-pulse-ring"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-300"></span>
                                    </span>
                                    <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-widest text-teal-100" 
                                          x-text="isLive ? 'Realtime Monitoring · Terhubung Aktif' : 'Menghubungkan ke Server...'"></span>
                                </div>
                            </div>

                            {{-- Middle: Split Progress vs Big Digital Clock --}}
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                                <div class="sm:col-span-7 space-y-1">
                                    <h2 class="text-sm sm:text-base font-black text-white tracking-tight leading-tight">
                                        Tingkat Kehadiran Siswa Hari Ini
                                    </h2>
                                    <p class="text-[10.5px] font-medium text-teal-200/80" x-text="dateStr"></p>
                                    <div class="flex items-baseline gap-1.5 font-mono pt-1">
                                        <span class="text-2xl sm:text-3xl font-black text-emerald-300 tabular-nums" x-text="stats.hadir">0</span>
                                        <span class="text-xs text-teal-200/80">/ <span x-text="stats.total">0</span> Siswa</span>
                                    </div>
                                </div>

                                {{-- Big Server Clock Widget --}}
                                <div class="sm:col-span-5 bg-white/10 backdrop-blur-md rounded-2xl p-2.5 sm:p-3 border border-white/15 text-center sm:text-right">
                                    <div class="text-[9.5px] font-black text-teal-200 uppercase tracking-widest" x-text="dateStr.split(',')[0] || 'HARI INI'"></div>
                                    <div class="text-xl sm:text-2xl font-black font-mono text-white tracking-tight tabular-nums mt-0.5">
                                        <span x-text="clock">00:00:00</span>
                                        <span class="text-[10px] font-sans font-black text-teal-200 ml-0.5">WIB</span>
                                    </div>
                                    <div class="text-[9px] font-medium text-teal-200/80 mt-0.5">Waktu Server Presensi</div>
                                </div>
                            </div>

                            {{-- Progress Bar --}}
                            <div class="pt-1">
                                <div class="h-2.5 sm:h-3 bg-black/20 rounded-full overflow-hidden p-0.5 border border-white/10">
                                    <div class="h-full bg-gradient-to-r from-emerald-400 via-teal-300 to-lime-300 rounded-full transition-all duration-700 shadow-sm"
                                         :style="'width:' + (stats.total ? Math.round(stats.hadir/stats.total*100) : 0) + '%'"></div>
                                </div>

                                <div class="flex justify-between items-center mt-1.5 text-xs font-bold text-teal-100/90 tabular-nums">
                                    <span class="flex items-center gap-1 font-black text-emerald-300 text-[11px] sm:text-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                        </svg>
                                        <span x-text="(stats.total ? Math.round(stats.hadir/stats.total*100) : 0) + '% Terdata Hadir'"></span>
                                    </span>
                                    <span class="text-[11px] sm:text-xs" x-text="stats.belum + ' siswa belum tercatat presensi'"></span>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 2. 4 COUNT CARDS (Seharusnya, Hadir, Terlambat, Belum Absen) --}}
                    <section class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
                        
                        {{-- Card 1: Total Siswa Seharusnya (Blue Pastel) --}}
                        <div class="bg-gradient-to-br from-blue-50/90 to-blue-100/40 rounded-2xl p-3.5 sm:p-4 border border-blue-200/60 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10.5px] font-black uppercase tracking-wider text-blue-800">
                                    Seharusnya
                                </span>
                                <div class="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-600 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-blue-900 tracking-tight tabular-nums" x-text="stats.total">0</div>
                            <p class="text-[10.5px] font-bold text-blue-600/90 mt-0.5 truncate">Siswa aktif</p>
                        </div>

                        {{-- Card 2: Hadir Hari Ini (Emerald Pastel) --}}
                        <div class="bg-gradient-to-br from-emerald-50/90 to-emerald-100/40 rounded-2xl p-3.5 sm:p-4 border border-emerald-200/60 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10.5px] font-black uppercase tracking-wider text-emerald-800">
                                    Hadir
                                </span>
                                <div class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-emerald-700 tracking-tight tabular-nums" x-text="stats.hadir">0</div>
                            <p class="text-[10.5px] font-bold text-emerald-600/90 mt-0.5 truncate">Sudah masuk</p>
                        </div>

                        {{-- Card 3: Terlambat (Amber Pastel) --}}
                        <div class="bg-gradient-to-br from-amber-50/90 to-amber-100/40 rounded-2xl p-3.5 sm:p-4 border border-amber-200/60 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10.5px] font-black uppercase tracking-wider text-amber-800">
                                    Terlambat
                                </span>
                                <div class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-600 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-amber-700 tracking-tight tabular-nums" x-text="stats.terlambat">0</div>
                            <p class="text-[10.5px] font-bold text-amber-600/90 mt-0.5 truncate">Lewat toleransi</p>
                        </div>

                        {{-- Card 4: Belum Hadir (Rose Pastel) --}}
                        <div class="bg-gradient-to-br from-rose-50/90 to-rose-100/40 rounded-2xl p-3.5 sm:p-4 border border-rose-200/60 shadow-sm relative overflow-hidden group hover:shadow-md transition-all">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[10.5px] font-black uppercase tracking-wider text-rose-800">
                                    Belum Absen
                                </span>
                                <div class="w-7 h-7 rounded-lg bg-rose-500/10 text-rose-600 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-rose-700 tracking-tight tabular-nums" x-text="stats.belum">0</div>
                            <p class="text-[10.5px] font-bold text-rose-600/90 mt-0.5 truncate">Belum tercatat</p>
                        </div>

                    </section>

                    {{-- 3. MATRIX KEHADIRAN PER KELAS --}}
                    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-4 sm:p-5">
                        
                        {{-- Header Matrix --}}
                        <div class="flex items-center justify-between pb-3.5 mb-3.5 border-b border-gray-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 tracking-tight">
                                        Matrix Kehadiran per Kelas
                                    </h3>
                                    <p class="text-[11px] font-bold text-gray-400">
                                        Urutan aktivitas presensi terbaru
                                    </p>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex items-center gap-2 flex-wrap justify-end">
                                <span class="text-[10px] font-black text-teal-700 bg-teal-50 border border-teal-200 px-2.5 py-1 rounded-full uppercase tracking-wider"
                                      x-text="classMatrix.length + ' Kelas'"></span>
                                <a href="{{ route('live-monitoring.export-matrix') }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition-colors shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span>Export Excel</span>
                                </a>
                                <button type="button"
                                        @click="showAllClasses = !showAllClasses"
                                        class="text-xs font-bold text-gray-500 hover:text-teal-700 underline decoration-dotted">
                                    <span x-text="showAllClasses ? 'Top 5' : 'Lihat Semua'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Table Matrix --}}
                        <div class="overflow-x-auto max-h-[500px] overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left">
                                <thead class="sticky top-0 bg-white z-10 shadow-sm">
                                    <tr class="text-[10px] font-black uppercase tracking-wider text-gray-400 border-b border-gray-100">
                                        <th class="pb-3 pl-2">Kelas</th>
                                        <th class="pb-3 text-center">Target</th>
                                        <th class="pb-3 text-center">Hadir</th>
                                        <th class="pb-3 text-center">Telat</th>
                                        <th class="pb-3 text-center">Belum</th>
                                        <th class="pb-3 text-right pr-2 w-28">% Hadir</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 text-xs">
                                    <template x-for="row in displayedClasses" :key="row.class_name">
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="py-2.5 pl-2 font-black text-gray-900">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-2 h-2 rounded-full"
                                                         :class="row.persentase >= 80 ? 'bg-emerald-500' : (row.persentase >= 50 ? 'bg-amber-500' : 'bg-rose-500')"></div>
                                                    <span x-text="row.class_name"></span>
                                                </div>
                                            </td>
                                            <td class="py-2.5 text-center font-bold text-gray-400 tabular-nums" x-text="row.total">0</td>
                                            <td class="py-2.5 text-center font-black text-emerald-600 tabular-nums" x-text="row.hadir">0</td>
                                            <td class="py-2.5 text-center font-black text-amber-600 tabular-nums" x-text="row.terlambat">0</td>
                                            <td class="py-2.5 text-center font-bold text-rose-500 tabular-nums" x-text="row.belum">0</td>
                                            <td class="py-2.5 text-right pr-2">
                                                <div class="flex items-center justify-end gap-2">
                                                    <div class="w-16 h-2 bg-slate-100 rounded-full overflow-hidden shrink-0 border border-slate-200/60">
                                                        <div class="h-full rounded-full transition-all duration-700"
                                                             :class="row.persentase >= 80 ? 'bg-emerald-500' : (row.persentase >= 50 ? 'bg-amber-500' : 'bg-rose-500')"
                                                             :style="'width:' + row.persentase + '%'"></div>
                                                    </div>
                                                    <span class="text-[11px] font-black text-gray-700 tabular-nums w-8 text-right" 
                                                          x-text="row.persentase + '%'"></span>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div x-show="classMatrix.length === 0" class="py-12 text-center text-xs font-bold text-gray-400">
                            Belum ada data kelas yang tercatat pada semester aktif ini.
                        </div>
                    </div>

                </div>

                {{-- ════════════════════════════════════════════════════════════
                     KOLOM KANAN:
                     1. Badge Kanal Presensi Masuk (RFID, QR, GPS Maps, Manual)
                     2. Log Presensi Realtime
                ════════════════════════════════════════════════════════════ --}}
                <div class="space-y-3 min-w-0">

                    {{-- 1. BADGE KANAL PRESENSI MASUK --}}
                    <section class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-3.5 sm:px-4 sm:py-3 flex flex-wrap items-center justify-between gap-2.5">
                        <div class="flex items-center gap-2">
                            <div class="w-1.5 h-4 bg-teal-600 rounded-full"></div>
                            <span class="text-xs font-black text-gray-900 tracking-tight">Kanal Presensi Masuk:</span>
                        </div>

                        <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                            {{-- RFID Button --}}
                            <button type="button" 
                                    @click="selectedSource = selectedSource === 'rfid' ? 'all' : 'rfid'" 
                                    class="px-2.5 py-1.5 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border"
                                    :class="selectedSource === 'rfid' ? 'bg-teal-700 text-white border-teal-700 shadow-sm' : 'bg-teal-50 text-teal-800 border-teal-200/80 hover:bg-teal-100'">
                                <span class="w-2 h-2 rounded-full bg-teal-500" :class="selectedSource === 'rfid' ? 'bg-white' : ''"></span>
                                <span>Kartu RFID:</span>
                                <span class="font-mono tabular-nums font-black" x-text="stats.by_source.rfid">0</span>
                            </button>

                            {{-- QR Button --}}
                            <button type="button" 
                                    @click="selectedSource = selectedSource === 'qr' ? 'all' : 'qr'" 
                                    class="px-2.5 py-1.5 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border"
                                    :class="selectedSource === 'qr' ? 'bg-indigo-700 text-white border-indigo-700 shadow-sm' : 'bg-indigo-50 text-indigo-800 border-indigo-200/80 hover:bg-indigo-100'">
                                <span class="w-2 h-2 rounded-full bg-indigo-500" :class="selectedSource === 'qr' ? 'bg-white' : ''"></span>
                                <span>Scan QR:</span>
                                <span class="font-mono tabular-nums font-black" x-text="stats.by_source.qr">0</span>
                            </button>

                            {{-- GPS Button --}}
                            <button type="button" 
                                    @click="selectedSource = selectedSource === 'gps' ? 'all' : 'gps'" 
                                    class="px-2.5 py-1.5 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border"
                                    :class="selectedSource === 'gps' ? 'bg-sky-700 text-white border-sky-700 shadow-sm' : 'bg-sky-50 text-sky-800 border-sky-200/80 hover:bg-sky-100'">
                                <span class="w-2 h-2 rounded-full bg-sky-500" :class="selectedSource === 'gps' ? 'bg-white' : ''"></span>
                                <span>GPS Maps:</span>
                                <span class="font-mono tabular-nums font-black" x-text="stats.by_source.gps">0</span>
                            </button>

                            {{-- Manual Button --}}
                            <button type="button" 
                                    @click="selectedSource = selectedSource === 'manual' ? 'all' : 'manual'" 
                                    class="px-2.5 py-1.5 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border"
                                    :class="selectedSource === 'manual' ? 'bg-purple-700 text-white border-purple-700 shadow-sm' : 'bg-purple-50 text-purple-800 border-purple-200/80 hover:bg-purple-100'">
                                <span class="w-2 h-2 rounded-full bg-purple-500" :class="selectedSource === 'manual' ? 'bg-white' : ''"></span>
                                <span>Manual:</span>
                                <span class="font-mono tabular-nums font-black" x-text="stats.by_source.manual">0</span>
                            </button>

                            {{-- Reset Filter Button --}}
                            <button type="button" 
                                    x-show="selectedSource !== 'all'" 
                                    @click="selectedSource = 'all'" 
                                    class="px-2 py-1.5 rounded-xl text-[11px] font-bold text-gray-500 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 transition-all"
                                    x-cloak>
                                Reset
                            </button>
                        </div>
                    </section>

                    {{-- 2. LOG PRESENSI REALTIME --}}
                    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden p-4 sm:p-5">
                        
                        {{-- Header Log --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 mb-3.5 border-b border-gray-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm sm:text-base font-black text-gray-900 tracking-tight">
                                            Log Presensi Realtime
                                        </h3>
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                        </span>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-400">
                                        Auto-refresh sinkronisasi data per 2 detik
                                    </p>
                                </div>
                            </div>

                            {{-- Search Input in Log Feed --}}
                            <div class="relative w-full sm:w-56">
                                <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       x-model="searchLog" 
                                       placeholder="Filter nama/kelas..." 
                                       class="w-full bg-slate-50 border border-gray-200 text-xs font-bold text-gray-700 rounded-xl pl-8 pr-7 py-2 focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 transition-all">
                                <button type="button" 
                                        x-show="searchLog.length > 0" 
                                        @click="searchLog = ''" 
                                        class="absolute inset-y-0 right-2 flex items-center text-gray-400 hover:text-gray-600"
                                        x-cloak>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Live Log Items Container --}}
                        <div class="divide-y divide-gray-50 max-h-[640px] overflow-y-auto custom-scrollbar">
                            
                            {{-- Loading Skeleton --}}
                            <template x-if="logsLoading">
                                <div>
                                    <template x-for="i in 6" :key="'s'+i">
                                        <div class="flex items-center gap-3 px-2 py-3">
                                            <div class="w-9 h-9 rounded-xl bg-gray-100 animate-pulse shrink-0"></div>
                                            <div class="flex-1 space-y-1.5">
                                                <div class="h-3.5 bg-gray-100 rounded animate-pulse w-3/4"></div>
                                                <div class="h-2.5 bg-gray-50 rounded animate-pulse w-1/2"></div>
                                            </div>
                                            <div class="h-6 w-16 bg-gray-100 rounded-lg animate-pulse"></div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            {{-- Log Rows --}}
                            <template x-for="(log, i) in searchedLogs" :key="log.id">
                                <div class="flex items-center gap-3 px-2 py-2.5 rounded-2xl hover:bg-slate-50/80 transition-colors"
                                     :class="newLogIds.has(log.id) ? 'lm-log-new' : (i < 5 ? 'lm-row-enter' : '')">
                                    
                                    {{-- Student Info --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="text-xs sm:text-sm font-black text-gray-900 truncate" x-text="log.name"></span>
                                            <span class="text-[9px] font-black px-1.5 py-0.5 rounded-full shrink-0 border"
                                                  :class="{
                                                      'bg-teal-50 text-teal-700 border-teal-200': log.source === 'rfid',
                                                      'bg-sky-50 text-sky-700 border-sky-200': log.source === 'gps',
                                                      'bg-indigo-50 text-indigo-700 border-indigo-200': log.source === 'qr',
                                                      'bg-purple-50 text-purple-700 border-purple-200': log.source === 'manual'
                                                  }" x-text="log.source_label"></span>
                                        </div>
                                        <div class="text-[10px] text-gray-400 font-bold mt-0.5" 
                                             x-text="log.class_name + ' · NIS: ' + (log.nis || '-')"></div>
                                    </div>

                                    {{-- Status & Time Badge --}}
                                    <div class="flex flex-col items-end gap-1 shrink-0">
                                        <span class="inline-flex items-center gap-1 text-[9.5px] font-black px-2 py-0.5 rounded-full border"
                                              :class="{
                                                  'bg-emerald-100/70 text-emerald-800 border-emerald-200': log.status === 'present',
                                                  'bg-amber-100/70 text-amber-800 border-amber-200': log.status === 'late',
                                                  'bg-blue-100/70 text-blue-800 border-blue-200': log.type === 'out',
                                                  'bg-rose-100/70 text-rose-800 border-rose-200': log.status === 'absent'
                                              }">
                                            <span class="w-1.5 h-1.5 rounded-full"
                                                  :class="{
                                                      'bg-emerald-500': log.status === 'present',
                                                      'bg-amber-500': log.status === 'late',
                                                      'bg-blue-500': log.type === 'out',
                                                      'bg-rose-500': log.status === 'absent'
                                                  }"></span>
                                            <span x-text="log.badge"></span>
                                        </span>
                                        <span class="text-[10.5px] font-mono font-bold text-gray-600 tabular-nums bg-slate-100 px-1.5 py-0.5 rounded-md" 
                                              x-text="log.time"></span>
                                    </div>
                                </div>
                            </template>

                            {{-- Empty State --}}
                            <div x-show="!logsLoading && searchedLogs.length === 0" class="flex flex-col items-center py-14 text-center px-4">
                                <div class="w-12 h-12 bg-slate-100 text-gray-400 rounded-2xl flex items-center justify-center mb-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>
                                    </svg>
                                </div>
                                <p class="text-xs font-black text-gray-600">Belum ada aktivitas presensi masuk</p>
                                <p class="text-[11px] text-gray-400 font-medium mt-0.5">
                                    Log arus presensi akan muncul secara otomatis ketika siswa melakukan scan kartu, QR, atau GPS.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            {{-- ════════════════════════════════════════════════════════════
                 FOOTER SERVER TIMESTAMP & SYNCHRONIZATION NOTE
            ════════════════════════════════════════════════════════════ --}}
            <footer class="pt-2 pb-3 text-center text-xs font-bold text-gray-400 flex items-center justify-center gap-2 flex-wrap">
                <span>Sistem Terhubung</span>
                <span>•</span>
                <span x-text="'Waktu Sinkronisasi Server: ' + serverTime"></span>
                <span>•</span>
                <a href="{{ route('landing') }}" class="text-teal-700 hover:text-teal-800 hover:underline">
                    Portal Disiplin.in
                </a>
            </footer>

        </main>
    </div>

    @push('scripts')
    <script>
        function liveMonitor(initial) {
            return {
                stats: { total: 0, hadir: 0, terlambat: 0, belum: 0, sudah_pulang: 0, by_source: { rfid: 0, gps: 0, qr: 0, manual: 0 } },
                classMatrix: [],
                logs: [],
                logsLoading: true,
                selectedSource: 'all',
                searchLog: '',
                showAllClasses: false,
                newLogIds: new Set(),
                clock: '--:--:--',
                dateStr: '',
                serverTime: '',
                isLive: false,
                isFullscreen: false,
                _timer: null,
                _poll: null,

                init() {
                    this.applyData(initial, false);
                    this.logsLoading = false;
                    this.updateClock();
                    this._timer = setInterval(() => this.updateClock(), 1000);
                    this._poll = setInterval(() => this.refresh(), 2000);
                    document.addEventListener('fullscreenchange', () => {
                        this.isFullscreen = !!document.fullscreenElement;
                    });
                },

                destroy() {
                    clearInterval(this._timer);
                    clearInterval(this._poll);
                },

                toggleFullscreen() {
                    if (document.fullscreenElement) {
                        document.exitFullscreen();
                    } else {
                        document.documentElement.requestFullscreen();
                    }
                },

                get filteredLogs() {
                    if (this.selectedSource === 'all') return this.logs;
                    return this.logs.filter(l => l.source === this.selectedSource);
                },

                get searchedLogs() {
                    let list = this.filteredLogs;
                    const q = this.searchLog.trim().toLowerCase();
                    if (!q) return list;
                    return list.filter(l => 
                        (l.name && l.name.toLowerCase().includes(q)) || 
                        (l.class_name && l.class_name.toLowerCase().includes(q)) ||
                        (l.nis && String(l.nis).toLowerCase().includes(q))
                    );
                },

                get displayedClasses() {
                    const sorted = [...this.classMatrix].sort((a, b) => (b.last_activity || '').localeCompare(a.last_activity || ''));
                    if (this.showAllClasses) return sorted;
                    return sorted.slice(0, 5);
                },

                // Keep getter topClasses for backward-compatibility if needed
                get topClasses() {
                    return this.displayedClasses;
                },

                applyData(data, animate) {
                    if (!data) return;
                    this.stats = data.stats || this.stats;
                    this.classMatrix = data.classMatrix || [];
                    this.serverTime = data.server_time || '';

                    const newIds = new Set();
                    if (animate && Array.isArray(data.logs)) {
                        const oldIds = new Set(this.logs.map(l => l.id));
                        data.logs.forEach(l => { if (!oldIds.has(l.id)) newIds.add(l.id); });
                    }
                    this.logs = data.logs || [];
                    if (animate && newIds.size) {
                        this.newLogIds = newIds;
                        setTimeout(() => { this.newLogIds = new Set(); }, 2500);
                    } else if (!animate) {
                        this.newLogIds = new Set();
                    }
                },

                async refresh() {
                    try {
                        const res = await fetch('{{ route("live-monitoring.data") }}');
                        const data = await res.json();
                        this.applyData(data, true);
                        this.isLive = true;
                    } catch (e) {
                        this.isLive = false;
                        console.warn('Live monitoring fetch gagal:', e);
                    }
                },

                updateClock() {
                    const now = new Date();
                    const p = n => String(n).padStart(2, '0');
                    this.clock = `${p(now.getHours())}:${p(now.getMinutes())}:${p(now.getSeconds())}`;
                    this.dateStr = now.toLocaleDateString('id-ID', {
                        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
                    });
                }
            };
        }
    </script>
    @endpush
</x-layouts.monitor>
