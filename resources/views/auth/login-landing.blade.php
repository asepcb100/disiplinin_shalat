<x-layouts.landing>
    @php
        $schoolProfile = $schoolProfile ?? \App\Models\SchoolProfile::first();
        $schoolBackground = $schoolProfile && $schoolProfile->image_background && file_exists(public_path($schoolProfile->image_background))
            ? asset($schoolProfile->image_background)
            : (file_exists(public_path('images/bg_sekolah2.png')) ? asset('images/bg_sekolah2.png') : asset('images/bg_sekolah.png'));
        $hasLogo = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
        $schoolLogo = $hasLogo ? asset($schoolProfile->logo_path) : asset('images/logosmkn1-gunjat.png');
        $schoolName = $schoolProfile?->name ?? 'SMK Negeri 1 Contoh';
        $schoolAddress = $schoolProfile?->address 
            ? $schoolProfile->address . ($schoolProfile->city ? ', ' . $schoolProfile->city : '') 
            : 'Jl. Ki Gede Mayung Blok Dua No. 42, Kec. Gunung Jati, Kab. Cirebon, Jawa Barat';
        $schoolNpsn = $schoolProfile?->npsn ?? '20253891';
        $accreditation = $schoolProfile?->accreditation_level ?? 'A';
    @endphp

    <div class="relative w-full min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row bg-[#F8FAFC]" x-data="{ loginOpen: false }">
        
        {{-- ════════════════════════════════════════════════════════════
             LEFT HERO (Showcase, Branding & Value Proposition)
        ════════════════════════════════════════════════════════════ --}}
        <section class="relative lg:w-[54%] min-h-[460px] lg:min-h-0 lg:h-screen flex flex-col justify-between overflow-hidden shrink-0"
                 style="background-color: #06242B;">
            
            {{-- 1. School Photo Layer (Subtle, Clean, High-Contrast Texture) --}}
            <div class="absolute inset-0 bg-cover bg-center transition-all duration-700"
                 style="background-image: url('{{ $schoolBackground }}'); opacity: 0.18; filter: brightness(0.65) contrast(1.15); mix-blend-mode: luminosity;">
            </div>

            {{-- 2. Rich Deep Teal Gradient Overlays (Guaranteed Color Contrast) --}}
            <div class="absolute inset-0"
                 style="background: linear-gradient(145deg, rgba(6, 36, 43, 0.94) 0%, rgba(15, 76, 92, 0.88) 50%, rgba(10, 46, 54, 0.92) 100%);">
            </div>

            {{-- 3. Vignette Overlays for Crisp Reading --}}
            <div class="absolute inset-x-0 bottom-0 h-52 pointer-events-none"
                 style="background: linear-gradient(to top, #04181D 0%, rgba(4, 24, 29, 0.85) 40%, transparent 100%);">
            </div>
            <div class="absolute inset-x-0 top-0 h-36 pointer-events-none"
                 style="background: linear-gradient(to bottom, rgba(4, 24, 29, 0.85) 0%, transparent 100%);">
            </div>
            
            {{-- Ambient Decorative Glow --}}
            <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full blur-3xl pointer-events-none"
                 style="background: radial-gradient(circle, rgba(45, 212, 191, 0.12) 0%, transparent 70%);">
            </div>
            <div class="absolute bottom-10 right-10 w-80 h-80 rounded-full blur-3xl pointer-events-none"
                 style="background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, transparent 70%);">
            </div>

            {{-- 1. Top Bar / Brand Header --}}
            <div class="relative z-10 px-6 sm:px-10 pt-6 sm:pt-8 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-2 flex items-center justify-center shadow-lg shadow-teal-950/20">
                        <img src="{{ asset('images/logo_disiplin.png') }}" 
                             onerror="this.src='{{ asset('images/logosmkn1-gunjat.png') }}'" 
                             class="w-full h-full object-contain drop-shadow" 
                             alt="Logo Disiplin.in">
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-white font-black text-xl sm:text-2xl tracking-tight leading-none">
                                Disiplin<span class="text-orange-400">.in</span>
                            </span>
                        </div>
                        <p class="text-teal-200/80 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-widest mt-1">
                            Sistem Terpadu Presensi & Disiplin
                        </p>
                    </div>
                </div>

                {{-- Status / Version Badge --}}
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-white text-xs font-bold shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                    <span class="tracking-wide">v4.2.0</span>
                    <span class="hidden sm:inline text-teal-200/60 font-normal">|</span>
                    <span class="hidden sm:inline text-teal-200/90 text-[11px]">Portal Aktif</span>
                </div>
            </div>

            {{-- 2. Center Hero Copy & Core Features --}}
            <div class="relative z-10 px-6 sm:px-10 py-8 lg:py-4 flex-1 flex flex-col justify-center max-w-2xl">
                
                {{-- Platform Tagline Pill --}}
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-teal-100 text-xs font-extrabold mb-4 sm:mb-6 w-fit shadow-sm">
                    <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span>Transformasi Digital Sekolah Terpadu</span>
                </div>

                {{-- Main Headline --}}
                <h1 class="text-2xl sm:text-4xl lg:text-[2.6rem] xl:text-[2.9rem] font-black tracking-tight text-white leading-[1.14] mb-4 sm:mb-5">
                    Pantau <span class="text-orange-400">Presensi</span>, Tata Tertib &amp; Jadwal <span class="relative whitespace-nowrap">Real-Time<span class="absolute -bottom-1 left-0 w-full h-1.5 bg-orange-400/80 rounded-full"></span></span>
                </h1>

                {{-- Subtitle --}}
                <p class="text-teal-100/90 text-xs sm:text-sm lg:text-[15px] font-medium leading-relaxed max-w-xl mb-6 lg:mb-8">
                    Sistem pemantauan kedisiplinan modern dengan dukungan multi-terminal gerbang presensi (RFID, QR Code, Geofence GPS), monitoring arus siswa real-time, dan rekapitulasi terintegrasi.
                </p>

                {{-- Feature Highlights Cards (Pastel Glass) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full">
                    
                    {{-- Feature 1: Multi-Terminal Presensi --}}
                    <div class="p-3.5 rounded-2xl hover:bg-white/15 transition-all"
                         style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); backdrop-filter: blur(8px);">
                        <div class="w-8 h-8 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center mb-2.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                        </div>
                        <h2 class="text-xs font-black text-white leading-tight">Presensi Multi-Metode</h2>
                        <p class="text-[10.5px] font-medium text-teal-100/90 mt-1 leading-snug">
                            Kartu RFID, QR Code Dinamis, &amp; Titik Geofence GPS
                        </p>
                    </div>

                    {{-- Feature 2: Monitoring & Peta GPS --}}
                    <div class="p-3.5 rounded-2xl hover:bg-white/15 transition-all"
                         style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); backdrop-filter: blur(8px);">
                        <div class="w-8 h-8 rounded-xl bg-blue-400/20 text-blue-300 flex items-center justify-center mb-2.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                        </div>
                        <h2 class="text-xs font-black text-white leading-tight">Live Radar &amp; Peta</h2>
                        <p class="text-[10.5px] font-medium text-teal-100/90 mt-1 leading-snug">
                            Pantau log arus siswa &amp; titik gerbang interaktif
                        </p>
                    </div>

                    {{-- Feature 3: Disiplin & Tata Tertib --}}
                    <div class="p-3.5 rounded-2xl hover:bg-white/15 transition-all"
                         style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16); backdrop-filter: blur(8px);">
                        <div class="w-8 h-8 rounded-xl bg-orange-400/20 text-orange-300 flex items-center justify-center mb-2.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h2 class="text-xs font-black text-white leading-tight">Pembinaan Siswa</h2>
                        <p class="text-[10.5px] font-medium text-teal-100/90 mt-1 leading-snug">
                            Pencatatan poin tertib, sanksi, &amp; kunjungan BK
                        </p>
                    </div>
                </div>
            </div>

            {{-- 3. Bottom Trust Bar --}}
            <div class="relative z-10 px-6 sm:px-10 pb-6 sm:pb-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-4">
                <div class="flex items-center gap-4 text-[11px] font-extrabold text-teal-200/90">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Data Terenkripsi
                    </span>
                    <span class="text-white/20">•</span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Notifikasi WhatsApp
                    </span>
                    <span class="text-white/20 hidden sm:inline">•</span>
                    <span class="hidden sm:flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Multi-Device Cloud
                    </span>
                </div>

                <div class="text-[11px] font-mono text-teal-200/70">
                    {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                </div>
            </div>
        </section>

        {{-- ════════════════════════════════════════════════════════════
             RIGHT PANEL (School Profile, Public Services & Login)
        ════════════════════════════════════════════════════════════ --}}
        <main class="flex-1 lg:w-[46%] lg:h-screen lg:min-h-0 flex flex-col bg-white relative overflow-y-auto">
            
            <div class="w-full max-w-xl mx-auto px-5 sm:px-8 lg:px-10 py-7 lg:py-9 flex flex-col justify-between min-h-full">
                
                <div class="space-y-6">
                    
                    {{-- 1. School Identity Card --}}
                    <div class="w-full bg-gradient-to-br from-white to-slate-50 rounded-3xl border border-gray-200/80 shadow-sm p-4 sm:p-5 flex items-start gap-4 transition-all hover:shadow-md">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-slate-100 p-2 flex items-center justify-center shrink-0 border border-gray-200/80 shadow-inner">
                            <img src="{{ $schoolLogo }}" 
                                 class="w-full h-full object-contain" 
                                 alt="Logo {{ $schoolName }}"
                                 onerror="this.src='{{ asset('images/logosmkn1-gunjat.png') }}'">
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-teal-100/70 text-teal-800 text-[10px] font-black uppercase tracking-wider border border-teal-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                                    Portal Resmi
                                </span>
                                @if($accreditation)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-100/80 text-emerald-800 text-[10px] font-black border border-emerald-200">
                                        Akreditasi {{ $accreditation }}
                                    </span>
                                @endif
                                <span class="text-[10px] font-mono text-gray-400 font-bold">
                                    NPSN: {{ $schoolNpsn }}
                                </span>
                            </div>

                            <h2 class="text-base sm:text-lg font-black text-gray-900 tracking-tight leading-snug truncate" title="{{ $schoolName }}">
                                {{ $schoolName }}
                            </h2>

                            <p class="text-[11px] font-bold text-gray-500 mt-1 flex items-start gap-1.5 leading-relaxed line-clamp-2">
                                <svg class="w-3.5 h-3.5 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $schoolAddress }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- 2. Section Divider: Layanan & Terminal Publik --}}
                    <div class="flex items-center gap-3">
                        <div class="h-px flex-1 bg-gray-200"></div>
                        <span class="text-[10.5px] font-black text-gray-400 uppercase tracking-widest px-1">
                            Layanan &amp; Terminal Publik
                        </span>
                        <div class="h-px flex-1 bg-gray-200"></div>
                    </div>

                    {{-- 3. Public Service Features (Grid 3x2) --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 w-full">
                        
                        {{-- 1: Scan Kartu RFID --}}
                        <a href="{{ route('public.gate-scan') }}" 
                           class="group flex flex-col p-3.5 rounded-2xl border border-emerald-200/70 bg-emerald-50/40 hover:bg-emerald-50 hover:border-emerald-300 hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center group-hover:scale-105 transition-transform mb-2.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>
                                </svg>
                            </div>
                            <div class="text-xs font-black text-gray-900 group-hover:text-emerald-800 transition-colors">
                                Scan RFID Gate
                            </div>
                            <div class="text-[10px] font-bold text-gray-500 mt-0.5">
                                Terminal kartu siswa
                            </div>
                        </a>

                        {{-- 2: Scan QR Code --}}
                        <a href="{{ route('public.qr-scan') }}" 
                           class="group flex flex-col p-3.5 rounded-2xl border border-sky-200/70 bg-sky-50/40 hover:bg-sky-50 hover:border-sky-300 hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center group-hover:scale-105 transition-transform mb-2.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <div class="text-xs font-black text-gray-900 group-hover:text-sky-800 transition-colors">
                                Scan QR Code
                            </div>
                            <div class="text-[10px] font-bold text-gray-500 mt-0.5">
                                Presensi via kamera
                            </div>
                        </a>

                        {{-- 3: Rekap Absensi & Maps --}}
                        <a href="{{ route('public.absensi') }}" 
                           class="group flex flex-col p-3.5 rounded-2xl border border-teal-200/70 bg-teal-50/40 hover:bg-teal-50 hover:border-teal-300 hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center group-hover:scale-105 transition-transform mb-2.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="text-xs font-black text-gray-900 group-hover:text-teal-800 transition-colors">
                                Rekap Absen &amp; Maps
                            </div>
                            <div class="text-[10px] font-bold text-gray-500 mt-0.5">
                                Cek kehadiran &amp; GPS
                            </div>
                        </a>

                        {{-- 4: Jadwal Pelajaran --}}
                        <a href="{{ route('public.jadwal') }}" 
                           class="group flex flex-col p-3.5 rounded-2xl border border-indigo-200/70 bg-indigo-50/40 hover:bg-indigo-50 hover:border-indigo-300 hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center group-hover:scale-105 transition-transform mb-2.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="text-xs font-black text-gray-900 group-hover:text-indigo-800 transition-colors">
                                Jadwal Pelajaran
                            </div>
                            <div class="text-[10px] font-bold text-gray-500 mt-0.5">
                                Jadwal kelas mingguan
                            </div>
                        </a>

                        {{-- 5: Data Pelanggaran --}}
                        <a href="{{ route('public.pelanggaran') }}" 
                           class="group flex flex-col p-3.5 rounded-2xl border border-rose-200/70 bg-rose-50/40 hover:bg-rose-50 hover:border-rose-300 hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center group-hover:scale-105 transition-transform mb-2.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="text-xs font-black text-gray-900 group-hover:text-rose-800 transition-colors">
                                Tata Tertib
                            </div>
                            <div class="text-[10px] font-bold text-gray-500 mt-0.5">
                                Data poin pelanggaran
                            </div>
                        </a>

                        {{-- 6: Kunjungan Rumah --}}
                        <a href="{{ route('public.kunjungan') }}" 
                           class="group flex flex-col p-3.5 rounded-2xl border border-purple-200/70 bg-purple-50/40 hover:bg-purple-50 hover:border-purple-300 hover:shadow-md transition-all">
                            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center group-hover:scale-105 transition-transform mb-2.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1m-6 0h6"/>
                                </svg>
                            </div>
                            <div class="text-xs font-black text-gray-900 group-hover:text-purple-800 transition-colors">
                                Kunjungan Rumah
                            </div>
                            <div class="text-[10px] font-bold text-gray-500 mt-0.5">
                                Sinergi BK &amp; Orang tua
                            </div>
                        </a>
                    </div>

                    {{-- 4. Featured Live Monitoring Presensi Banner --}}
                    <a href="{{ route('live-monitoring.index') }}" 
                       class="group relative flex items-center justify-between p-4 rounded-3xl bg-gradient-to-r from-[#0F4C5C] to-[#136F7A] text-white hover:from-[#0A333E] hover:to-[#0F4C5C] transition-all shadow-md shadow-teal-900/10 hover:shadow-lg hover:-translate-y-0.5">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-11 h-11 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center shrink-0 border border-white/20 group-hover:scale-105 transition-transform">
                                <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                                    </span>
                                    <h3 class="text-xs sm:text-sm font-black tracking-tight leading-tight">
                                        Live Monitoring Presensi
                                    </h3>
                                </div>
                                <p class="text-[11px] font-bold text-teal-100/80 truncate mt-0.5">
                                    Pantau log kehadiran masuk dan pulang secara realtime
                                </p>
                            </div>
                        </div>

                        <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center text-teal-100 group-hover:bg-white group-hover:text-teal-800 transition-all shrink-0 ml-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>

                    <x-auth-session-status class="w-full" :status="session('status')" />

                    {{-- 5. Primary Login CTA --}}
                    <div>
                        @if(auth()->check())
                            <a href="{{ route('dashboard') }}" 
                               class="w-full py-4 px-6 bg-teal-700 hover:bg-teal-800 text-white font-black text-sm rounded-2xl shadow-lg shadow-teal-700/20 hover:shadow-xl transition-all flex items-center justify-center gap-2 group">
                                <span>Buka Dashboard Utama</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        @else
                            <button type="button" 
                                    @click="loginOpen = true" 
                                    class="w-full py-4 px-6 bg-[#0F4C5C] hover:bg-[#0A333E] text-white font-black text-sm rounded-2xl shadow-lg shadow-teal-900/20 hover:shadow-xl transition-all flex items-center justify-center gap-2.5 group">
                                <svg class="w-5 h-5 text-teal-200 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                <span>Masuk ke Portal Sistem</span>
                            </button>
                        @endif
                    </div>
                </div>

                {{-- 6. Footer Information --}}
                <footer class="pt-6 mt-6 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs font-bold text-gray-400">
                    <div class="flex items-center gap-2">
                        <span>v4.2.0 · Disiplin.in</span>
                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                        <span>SMK Bisa Hebat</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('public.docs') }}" class="text-teal-700 hover:text-teal-800 hover:underline">
                            Panduan &amp; Dokumentasi
                        </a>
                    </div>
                </footer>
            </div>
        </main>

        {{-- ════════════════════════════════════════════════════════════
             MODAL: PILIH AKSES LOGIN (ROLE SELECTOR)
        ════════════════════════════════════════════════════════════ --}}
        <div x-show="loginOpen" 
             x-transition.opacity.duration.250ms 
             @keydown.escape.window="loginOpen = false" 
             style="display: none;" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4">
            
            {{-- Backdrop --}}
            <div @click="loginOpen = false" 
                 class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            {{-- Dialog Window --}}
            <div @click.outside="loginOpen = false" 
                 x-show="loginOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 style="display: none;"
                 class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 sm:p-7 border border-gray-100 z-10">
                
                {{-- Close Button --}}
                <button type="button" 
                        @click="loginOpen = false" 
                        class="absolute top-5 right-5 w-9 h-9 rounded-xl bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-gray-400 flex items-center justify-center transition-colors"
                        title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                {{-- Modal Header --}}
                <div class="text-center mb-6">
                    <div class="w-14 h-14 mx-auto mb-3.5 rounded-2xl bg-gradient-to-br from-[#0F4C5C] to-[#136F7A] text-white flex items-center justify-center shadow-lg shadow-teal-900/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-gray-900 tracking-tight">
                        Pilih Akses Masuk
                    </h3>
                    <p class="text-xs font-bold text-gray-400 mt-1">
                        Silakan pilih gerbang portal sesuai dengan peran Anda
                    </p>
                </div>

                {{-- Role Options --}}
                <div class="space-y-3">
                    
                    {{-- 1: Portal Siswa --}}
                    <a href="{{ route('login.student') }}" 
                       class="group flex items-center gap-4 p-4 rounded-2xl border-2 border-gray-100 bg-white hover:border-teal-500 hover:bg-teal-50/50 hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center shrink-0 group-hover:bg-teal-600 group-hover:text-white group-hover:scale-105 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="flex-1 text-left min-w-0">
                            <h4 class="text-sm font-black text-gray-900 group-hover:text-teal-800 transition-colors">
                                Masuk sebagai Siswa
                            </h4>
                            <p class="text-[11px] font-bold text-gray-400 group-hover:text-teal-600/80 transition-colors truncate">
                                Cek riwayat absensi, jadwal &amp; kartu digital
                            </p>
                        </div>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-teal-600 group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    {{-- 2: Portal Guru / Staff / Admin --}}
                    <a href="{{ route('login') }}" 
                       class="group flex items-center gap-4 p-4 rounded-2xl border-2 border-gray-100 bg-white hover:border-orange-500 hover:bg-orange-50/50 hover:shadow-md hover:-translate-y-0.5 transition-all">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center shrink-0 group-hover:bg-orange-600 group-hover:text-white group-hover:scale-105 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 text-left min-w-0">
                            <h4 class="text-sm font-black text-gray-900 group-hover:text-orange-800 transition-colors">
                                Masuk sebagai Guru / Staff
                            </h4>
                            <p class="text-[11px] font-bold text-gray-400 group-hover:text-orange-600/80 transition-colors truncate">
                                Kelola absensi, kelas, BK, &amp; laporan
                            </p>
                        </div>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-orange-600 group-hover:translate-x-1 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                </div>

                {{-- Modal Footer --}}
                <div class="mt-6 text-center">
                    <p class="text-[11px] font-bold text-gray-400">
                        Memerlukan bantuan teknis? Hubungi tim administrator sekolah.
                    </p>
                </div>
            </div>
        </div>

    </div>
</x-layouts.landing>
