<x-layouts.landing>
    <div class="relative w-full min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row bg-white" x-data="{ loginOpen: false }">

        {{-- ===== LEFT HERO (Showcase) ===== --}}
        <div class="relative lg:w-[54%] min-h-[16vh] lg:min-h-0 lg:h-screen flex flex-col justify-between overflow-hidden bg-cover bg-center"
             style="background-image: url('{{ asset('images/bg_sekolah.png') }}');">
            <div class="absolute inset-0 bg-gradient-to-br from-teal-950/95 via-teal-900/85 to-cyan-800/70"></div>
            <div class="absolute inset-x-0 bottom-0 h-24 sm:h-48 bg-gradient-to-t from-teal-950/90 to-transparent"></div>

            {{-- Brand --}}
            <div class="relative z-10 p-7 lg:p-10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo_disiplin.png') }}" onerror="this.style.display='none'" class="w-9 h-9 object-contain drop-shadow" alt="Logo Disiplin.in">
                    <div>
                        <p class="text-white font-black text-xl tracking-tight leading-none">Disiplin<span class="text-orange-400">.in</span></p>
                        <p class="text-teal-200/90 text-[10px] font-bold uppercase tracking-widest mt-1">Sistem Informasi Terpadu</p>
                    </div>
                </div>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur border border-white/20 text-teal-50 text-[11px] font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    v4.0.0
                </span>
            </div>

            {{-- Hero copy (hidden on mobile, tampil dari sm ke atas) --}}
            <div class="hidden sm:block relative z-10 p-5 sm:p-7 lg:p-10 lg:pb-12">
                <p class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-teal-50 text-xs font-bold mb-3 lg:mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Platform Sekolah Digital
                </p>
                <h1 class="text-xl sm:text-4xl lg:text-[2.5rem] xl:text-[2.8rem] font-black tracking-tight text-white leading-[1.12] mb-3 lg:mb-5">
                    Pantau <span class="text-orange-400">Disiplin</span>, Absensi &amp; Jadwal <span class="relative whitespace-nowrap">Realtime<span class="absolute -bottom-1 left-0 w-full h-1 bg-orange-400/70 rounded-full"></span></span>
                </h1>
                <p class="hidden sm:block text-teal-50/90 text-sm lg:text-[15px] font-medium leading-relaxed max-w-md mb-6 lg:mb-8">
                    Kelola presensi, pelanggaran, pembinaan, hingga laporan sekolah dalam satu sistem terintegrasi yang aman, akurat, dan mudah diakses.
                </p>

                {{-- Trust items --}}
                <div class="hidden sm:grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5 max-w-md">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <div>
                            <p class="text-white text-[13px] font-extrabold leading-tight">Aman &amp; Terpercaya</p>
                            <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Data terenkripsi</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <p class="text-white text-[13px] font-extrabold leading-tight">Realtime</p>
                            <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Terintegrasi penuh</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                        </span>
                        <div>
                            <p class="text-white text-[13px] font-extrabold leading-tight">Akses Mudah</p>
                            <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Kapan saja, di mana saja</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/10 backdrop-blur border border-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </span>
                        <div>
                            <p class="text-white text-[13px] font-extrabold leading-tight">Data Akurat</p>
                            <p class="text-teal-200/70 text-[11px] font-semibold leading-tight">Laporan terpercaya</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT PANEL (Akses Sistem) ===== --}}
        <div class="flex-1 lg:w-[46%] lg:h-screen lg:min-h-0 flex flex-col bg-white relative">
            @php
                $schoolProfile = \App\Models\SchoolProfile::first();
                $hasLogo = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
            @endphp

            {{-- Content --}}
            <div class="flex-1 lg:min-h-0 flex flex-col items-center justify-center px-5 lg:px-10 py-6 lg:overflow-y-auto">
                <div class="w-full max-w-md flex flex-col items-center">

                    {{-- School Identity Card --}}
                    <div class="w-full mb-5 bg-white rounded-2xl border border-gray-100 shadow-[0_1px_3px_rgba(16,24,40,0.06),0_10px_30px_rgba(16,24,40,0.05)] p-4 flex items-center gap-4">
                        <div class="shrink-0">
                            @if($hasLogo)
                                <img src="{{ asset($schoolProfile->logo_path) }}" class="w-14 h-14 object-contain" alt="Logo">
                            @else
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-teal-600 to-teal-800 text-white flex items-center justify-center shadow-sm">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                            @endif
                        </div>
                        <div class="text-left flex-1 min-w-0">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-700 text-[10px] font-bold mb-1.5 uppercase tracking-wide">
                                <span class="w-1 h-1 rounded-full bg-teal-500"></span>
                                Portal Resmi Sekolah
                            </div>
                            <h2 class="text-base font-black text-gray-900 uppercase tracking-tight leading-tight mb-1 truncate">
                                {{ $schoolProfile?->name ?? 'SMKN 1 GUNUNG JATI' }}
                            </h2>
                            <p class="text-[11px] font-medium text-gray-500 flex items-start gap-1.5 leading-snug">
                                <svg class="w-3.5 h-3.5 text-teal-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="flex-1 line-clamp-2">{{ $schoolProfile?->address ? $schoolProfile->address . ($schoolProfile->city ? ', ' . $schoolProfile->city : '') : 'Jl. Ki Gede Mayung Blok Dua No. 42, Kec. Gunung Jati, Kab. Cirebon, Jawa Barat' }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- Section label --}}
                    <div class="w-full mb-4 flex items-center gap-3">
                        <div class="h-px flex-1 bg-gray-100"></div>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Layanan Publik</span>
                        <div class="h-px flex-1 bg-gray-100"></div>
                    </div>

                    {{-- Features Grid (3x2) --}}
                    <div class="grid grid-cols-3 gap-3 w-full mb-6">
                        <a href="{{ route('public.gate-scan') }}" class="group flex flex-col items-center gap-2 p-2.5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-teal-200 hover:shadow-md transition-all">
                            <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center group-hover:scale-105 group-hover:bg-teal-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>
                            </div>
                            <div class="text-center">
                                <div class="text-xs font-extrabold text-gray-800 leading-tight group-hover:text-teal-700 transition-colors">Scan RFID</div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-0.5">Absen via kartu</div>
                            </div>
                        </a>

                        <a href="{{ route('public.qr-scan') }}" class="group flex flex-col items-center gap-2 p-2.5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-blue-200 hover:shadow-md transition-all">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center group-hover:scale-105 group-hover:bg-blue-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            </div>
                            <div class="text-center">
                                <div class="text-xs font-extrabold text-gray-800 leading-tight group-hover:text-blue-600 transition-colors">Scan QR Code</div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-0.5">Absen via kamera</div>
                            </div>
                        </a>

                        <a href="{{ route('public.absensi') }}" class="group flex flex-col items-center gap-2 p-2.5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-orange-200 hover:shadow-md transition-all">
                            <div class="w-9 h-9 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center group-hover:scale-105 group-hover:bg-orange-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="text-center">
                                <div class="text-xs font-extrabold text-gray-800 leading-tight group-hover:text-orange-600 transition-colors">Presensi Maps</div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-0.5">Absen via lokasi</div>
                            </div>
                        </a>

                        <a href="{{ route('public.jadwal') }}" class="group flex flex-col items-center gap-2 p-2.5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-indigo-200 hover:shadow-md transition-all">
                            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center group-hover:scale-105 group-hover:bg-indigo-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="text-center">
                                <div class="text-xs font-extrabold text-gray-800 leading-tight group-hover:text-indigo-600 transition-colors">Jadwal Pelajaran</div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-0.5">Lihat jadwal kelas</div>
                            </div>
                        </a>

                        <a href="{{ route('public.pelanggaran') }}" class="group flex flex-col items-center gap-2 p-2.5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-red-200 hover:shadow-md transition-all">
                            <div class="w-9 h-9 rounded-xl bg-red-50 text-red-500 flex items-center justify-center group-hover:scale-105 group-hover:bg-red-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <div class="text-center">
                                <div class="text-xs font-extrabold text-gray-800 leading-tight group-hover:text-red-600 transition-colors">Pelanggaran</div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-0.5">Data pelanggaran</div>
                            </div>
                        </a>

                        <a href="{{ route('public.kunjungan') }}" class="group flex flex-col items-center gap-2 p-2.5 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-white hover:border-emerald-200 hover:shadow-md transition-all">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 group-hover:bg-emerald-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1m-6 0h6"/></svg>
                            </div>
                            <div class="text-center">
                                <div class="text-xs font-extrabold text-gray-800 leading-tight group-hover:text-emerald-600 transition-colors">Kunjungan Rumah</div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-0.5">Sinergi orang tua</div>
                            </div>
                        </a>

                        {{-- Live Monitoring (full width) --}}
                        <a href="{{ route('live-monitoring.index') }}" class="group col-span-3 flex items-center gap-4 p-3 rounded-2xl bg-gradient-to-r from-teal-700 to-teal-600 text-white hover:from-teal-800 hover:to-teal-700 hover:shadow-lg hover:shadow-teal-600/20 hover:-translate-y-0.5 transition-all">
                            <span class="relative flex h-2.5 w-2.5 shrink-0 ml-1">
                                <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75 animate-ping"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-300"></span>
                            </span>
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="text-left min-w-0">
                                    <div class="text-xs font-black leading-tight">Live Monitoring Presensi</div>
                                    <div class="text-[10px] font-semibold text-teal-100/80 truncate">Pantau kehadiran siswa realtime · RFID · Kartu · Maps</div>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-teal-100 shrink-0 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <x-auth-session-status class="mb-5 w-full" :status="session('status')" />

                    {{-- Login CTA --}}
                    <div class="w-full mb-5">
                        @if(auth()->check())
                            <a href="{{ route('dashboard') }}" class="w-full flex items-center justify-center gap-2 py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-black text-sm rounded-xl shadow-md shadow-teal-600/20 transition-all">
                                Buka Dashboard
                            </a>
                        @else
                            <button @click="loginOpen = true" class="w-full flex items-center justify-center gap-2 py-3.5 bg-teal-600 hover:bg-teal-700 text-white font-black text-sm rounded-xl shadow-md shadow-teal-600/20 transition-all hover:-translate-y-0.5 active:translate-y-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Masuk
                            </button>
                        @endif
                    </div>

                    {{-- Footer --}}
                    <div class="w-full text-xs font-bold text-gray-400 flex items-center justify-center gap-2">
                        <span>v4.0.0 &middot; Disiplin.in</span>
                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                        <a href="{{ route('public.docs') }}" class="text-teal-600 hover:text-teal-700 hover:underline">Baca Dokumentasi</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== MODAL: Pilih Akses ===== --}}
        <div x-show="loginOpen" x-transition.opacity style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div @click="loginOpen = false" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

            <div @click.outside="loginOpen = false" x-show="loginOpen" x-transition.scale.origin.center
                style="display: none;"
                class="relative w-full max-w-sm bg-white rounded-3xl shadow-2xl shadow-gray-900/20 p-6">
                <button @click="loginOpen = false" class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-gray-50 hover:bg-red-50 hover:text-red-500 text-gray-400 flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="text-center mb-6">
                    <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-gradient-to-br from-teal-500 to-teal-700 text-white flex items-center justify-center shadow-lg shadow-teal-600/30">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-black text-gray-900 tracking-tight">Pilih Akses Login</h3>
                    <p class="text-xs font-semibold text-gray-400 mt-1">Masuk sesuai dengan peran Anda</p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('login.student') }}"
                        class="group flex items-center gap-4 p-4 rounded-2xl border-2 border-gray-100 bg-white hover:border-teal-500 hover:bg-teal-50/60 hover:shadow-lg hover:shadow-teal-500/10 hover:-translate-y-0.5 transition-all duration-200">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 group-hover:bg-teal-600 group-hover:text-white group-hover:scale-110 transition-all duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div class="flex-1 text-left">
                            <p class="text-sm font-black text-gray-800 group-hover:text-teal-700 transition-colors">Masuk sebagai Siswa</p>
                            <p class="text-xs font-semibold text-gray-400 group-hover:text-teal-500 transition-colors">Absensi, jadwal &amp; kartu digital</p>
                        </div>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-teal-500 group-hover:translate-x-1 transition-all duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('login') }}"
                        class="group flex items-center gap-4 p-4 rounded-2xl border-2 border-gray-100 bg-white hover:border-teal-500 hover:bg-teal-50/60 hover:shadow-lg hover:shadow-teal-500/10 hover:-translate-y-0.5 transition-all duration-200">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0 group-hover:bg-orange-500 group-hover:text-white group-hover:scale-110 transition-all duration-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <div class="flex-1 text-left">
                            <p class="text-sm font-black text-gray-800 group-hover:text-orange-600 transition-colors">Masuk sebagai Guru / Staff</p>
                            <p class="text-xs font-semibold text-gray-400 group-hover:text-orange-500 transition-colors">Kelola kelas, absensi &amp; laporan</p>
                        </div>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-orange-500 group-hover:translate-x-1 transition-all duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <p class="text-[11px] font-semibold text-gray-400 text-center mt-5">Butuh bantuan? Hubungi admin sekolah.</p>
            </div>
        </div>
    </div>
</x-layouts.landing>
