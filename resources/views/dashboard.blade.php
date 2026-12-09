<x-app-layout>
    @php
        $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
        $latestNotifs = auth()->user()->notifications()->latest()->take(5)->get();
        $activeAcademic = $stats['activeAcademic'] ?? null;
        $activePeriod = $stats['activePeriod'] ?? null;
    @endphp
    <div class="p-5 pt-4" x-data="{ showLogoutModal: false, showNotifPanel: false }">

        <!-- Header Navbar (KosKu Style) -->
        <div class="flex items-center justify-between mb-6">
<!-- Logo -->
            <div class="text-2xl font-black tracking-tighter">
                <span class="text-orange-500">Disiplin</span><span class="text-teal-500">.in</span>
            </div>
            
            <div class="flex items-center gap-2">
                <!-- Academic Period Label -->
                @php
                    $activePeriod = \App\Models\AcademicPeriod::current();
                @endphp
                @if($activePeriod)
                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-teal-50 rounded-full text-[10px] font-bold text-teal-700 border border-teal-100/60">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    {{ $activePeriod->name }}
                </div>
                @endif
                
                <!-- Logout Trigger Button -->
                <button type="button" @click="showLogoutModal = true" class="w-8 h-8 rounded-[10px] border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </div>
        </div>

        @php
            $isAdmin = in_array(strtolower($roleName ?? ''), ['admin', 'administrator', 'super_admin']) || (isset($user) && ($user->hasRole('admin') || $user->hasRole('administrator')));
        @endphp

        @if(!$isAdmin && !in_array($roleName, ['teacher', 'Wakasis', 'walikelas', 'Guru Piket', 'student', 'bk', 'parent']))
        <!-- Profile & Actions -->
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full border-[1.5px] border-gray-200 flex items-center justify-center bg-white shrink-0 overflow-hidden">
                    @if($user->avatar_url)
                        <img src="{{ asset($user->avatar_url) }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    @endif
                </div>
                <div>
                    <h2 class="text-sm font-black text-gray-900 tracking-tight">Hi, {{ $user->name }}!</h2>
                    @if(!empty($userRoles))
                        <p class="text-[10px] font-bold text-gray-400 mt-0.5">{!! implode(' &bull; ', $userRoles) !!}</p>
                    @endif
                </div>
            </a>

            <div class="flex items-center gap-5">
                <!-- Notification icon removed as requested -->
                </div>
            </div>

            <!-- Aksi Cepat: Input Pelanggaran -->
            <a href="{{ route('violations.create') }}" class="flex items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-red-200 transition-all group mb-6">
                <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-500 border border-red-100 group-hover:scale-105 transition-transform shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-black text-gray-900 leading-tight">Input Pelanggaran</p>
                    <p class="text-[10px] font-bold text-gray-500 mt-0.5">Catat pelanggaran siswa secara cepat</p>
                </div>
                <svg class="w-5 h-5 text-gray-300 group-hover:text-red-500 group-hover:translate-x-1 transition-all ml-auto shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        @endif

        {{-- â•â•â•â•â•â•â• ADMIN DASHBOARD â•â•â•â•â•â•â• --}}
        @if($isAdmin)
            <!-- Header Section (Matching Image) -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                <div>
                    <div class="flex flex-wrap items-center gap-3 mb-1.5">
                        <h1 class="text-xl sm:text-base font-black text-gray-900 tracking-tight">Dashboard Ringkasan Kedisiplinan</h1>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full text-[11px] font-bold shrink-0 shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</span>
                        </span>
                    </div>
                    <p class="text-[11px] font-semibold text-gray-500">
                        Monitoring kehadiran siswa, rekap tata tertib harian, dan tindak lanjut pembinaan siswa untuk <span class="font-bold text-gray-800">{{ $schoolProfile?->name ?? 'SMK Negeri 1 Contoh' }}</span>.
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('live-monitoring.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-teal-50 border border-teal-200 hover:bg-teal-100 text-teal-800 rounded-2xl text-[11px] font-black shadow-sm transition-all">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Live Monitoring</span>
                    </a>
                    <a href="{{ route('master') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-2xl text-[11px] font-bold shadow-sm transition-all">
                        <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Info & Update</span>
                    </a>
                </div>
            </div>

            <!-- Action Buttons Row (Matching Image) -->
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 mb-6">
                <!-- 1. Primary Solid Green Button -->
                <a href="{{ route('violations.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-[#057a55] hover:bg-[#046c4e] text-white rounded-2xl text-[11px] font-black shadow-sm transition-all shadow-[#057a55]/20">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Input Pelanggaran Baru</span>
                </a>

                <!-- 2. Reward Siswa (Cart) -->
                <a href="{{ route('student-rewards.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-[11px] font-black shadow-sm transition-all shadow-emerald-600/20" title="Beri Reward & Apresiasi Positif Siswa">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                    <span>Beri Reward Siswa</span>
                </a>

                <!-- 3. Leaderboard Siswa -->
                <a href="{{ route('student-rewards.leaderboard') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-gray-200 hover:bg-amber-50 text-amber-700 rounded-2xl text-[11px] font-bold shadow-sm transition-all" title="Leaderboard Siswa Berprestasi">
                    <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    <span>Leaderboard Prestasi</span>
                </a>

                <!-- 4. Penilaian & Nilai Ujian Guru -->
                <a href="{{ route('teacher.grades.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-gray-200 hover:bg-teal-50 text-teal-800 rounded-2xl text-[11px] font-bold shadow-sm transition-all" title="Monitoring Penilaian & Nilai Ujian Guru">
                    <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Ujian & Nilai Siswa</span>
                </a>

                <!-- 5. Outline Button: Rekap Presensi Harian -->
                <a href="{{ route('attendances.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-2xl text-[11px] font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Rekap Presensi Harian</span>
                </a>

                <!-- 6. Outline Button: Cek Pembinaan Siswa -->
                <a href="{{ route('sanctions.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-2xl text-[11px] font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span>Cek Pembinaan Siswa</span>
                </a>

                <!-- 7. Outline Button: Data Siswa & Poin Disiplin -->
                <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-2xl text-[11px] font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>Data Siswa & Poin</span>
                </a>

                <!-- 8. Outline Button: Pusat Laporan & Master -->
                <a href="{{ route('master') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-2xl text-[11px] font-bold shadow-sm transition-all">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>Pusat Laporan & Master</span>
                </a>
            </div>

            <!-- 4 Highlight Cards (Matching Image Pastel Styles) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Card 1: Mint/Green (Presensi Siswa Hari Ini) -->
                <div class="bg-[#eefbf4] border border-[#a7f3d0] rounded-2xl p-4 flex flex-col justify-between shadow-sm relative overflow-hidden group">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-black text-[#047857] uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                                <span>PRESENSI HARI INI</span>
                            </span>
                            <div class="w-8 h-8 rounded-xl bg-[#d1fae5] text-[#059669] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-xs font-extrabold text-[#065f46]">Total</span>
                                <h3 class="text-2xl sm:text-base font-black text-[#064e3b] tracking-tight leading-none">{{ number_format($stats['todayAttendanceCount'] ?? 0) }}</h3>
                            </div>
                            <p class="text-[11px] font-bold text-[#047857] mt-2 flex items-center gap-1.5">
                                <span>{{ $stats['todayHadir'] ?? 0 }} Hadir</span>
                                <span>&bull;</span>
                                <span>Terlambat: {{ $stats['todayTerlambat'] ?? 0 }}</span>
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('attendances.index') }}" class="pt-3 border-t border-[#a7f3d0]/70 flex items-center justify-between text-[11px] font-black text-[#047857] group-hover:text-[#065f46] transition-colors">
                        <span>Lihat Rincian & Waktu Hari Ini</span>
                        <svg class="w-3.5 h-3.5 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7v10"></path></svg>
                    </a>
                </div>

                <!-- Card 2: Soft Blue (Pelanggaran Bulan Ini) -->
                <div class="bg-[#f0f4ff] border border-[#c7d2fe] rounded-2xl p-4 flex flex-col justify-between shadow-sm relative overflow-hidden group">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-black text-[#3730a3] uppercase tracking-wider">
                                PELANGGARAN BULAN INI
                            </span>
                            <div class="w-8 h-8 rounded-xl bg-[#e0e7ff] text-[#4f46e5] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-xs font-extrabold text-[#3730a3]">Total</span>
                                <h3 class="text-2xl sm:text-base font-black text-[#1e1b4b] tracking-tight leading-none">{{ number_format($stats['violations'] ?? 0) }}</h3>
                            </div>
                            <p class="text-[11px] font-bold text-[#4f46e5] mt-2 flex items-center gap-1.5">
                                <span>{{ $stats['violations'] ?? 0 }} Kasus</span>
                                <span>&bull;</span>
                                <span>{{ \Carbon\Carbon::now()->isoFormat('MMMM YYYY') }}</span>
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('violations.index') }}" class="pt-3 border-t border-[#c7d2fe]/70 flex items-center justify-between text-[11px] font-black text-[#4f46e5] group-hover:text-[#3730a3] transition-colors">
                        <span>Buka Laporan Bulan Ini</span>
                        <svg class="w-3.5 h-3.5 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7v10"></path></svg>
                    </a>
                </div>

                <!-- Card 3: Soft Rose (Total Sisa Pembinaan) -->
                <div class="bg-[#fff1f2] border border-[#fecdd3] rounded-2xl p-4 flex flex-col justify-between shadow-sm relative overflow-hidden group">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-black text-[#9f1239] uppercase tracking-wider">
                                TOTAL SISA PEMBINAAN
                            </span>
                            <div class="w-8 h-8 rounded-xl bg-[#ffe4e6] text-[#e11d48] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-xs font-extrabold text-[#9f1239]">Sanksi</span>
                                <h3 class="text-2xl sm:text-base font-black text-[#e11d48] tracking-tight leading-none">{{ number_format($stats['sanctions'] ?? 0) }}</h3>
                            </div>
                            <p class="text-[11px] font-bold text-[#e11d48] mt-2 flex items-center gap-1.5">
                                <span>{{ $stats['sanctions'] ?? 0 }} Kasus Aktif</span>
                                <span>&bull;</span>
                                <span>Belum Selesai</span>
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('sanctions.index') }}" class="pt-3 border-t border-[#fecdd3]/70 flex items-center justify-between text-[11px] font-black text-[#e11d48] group-hover:text-[#9f1239] transition-colors">
                        <span>Kelola Semua Pembinaan</span>
                        <svg class="w-3.5 h-3.5 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7v10"></path></svg>
                    </a>
                </div>

                <!-- Card 4: Soft Amber (Siswa Terdaftar & Rombel) -->
                <div class="bg-[#fffbeb] border border-[#fde68a] rounded-2xl p-4 flex flex-col justify-between shadow-sm relative overflow-hidden group">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-black text-[#92400e] uppercase tracking-wider">
                                SISWA TERDAFTAR
                            </span>
                            <div class="w-8 h-8 rounded-xl bg-[#fef3c7] text-[#d97706] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-2xl sm:text-base font-black text-[#78350f] tracking-tight leading-none">{{ number_format($stats['students'] ?? 0) }}</h3>
                                <span class="text-[11px] font-black text-[#92400e]">Siswa</span>
                            </div>
                            <p class="text-[11px] font-bold text-[#b45309] mt-2 flex items-center gap-1.5">
                                <span>{{ $stats['classes'] ?? 0 }} Rombel Aktif</span>
                                <span>&bull;</span>
                                <span>{{ $stats['teachers'] ?? 0 }} Guru</span>
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('students.index') }}" class="pt-3 border-t border-[#fde68a]/70 flex items-center justify-between text-[11px] font-black text-[#92400e] group-hover:text-[#78350f] transition-colors">
                        <span>Lihat Data Siswa Terdaftar</span>
                        <svg class="w-3.5 h-3.5 shrink-0 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7v10"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Modul Baru: Reward Prestasi & Penilaian Nilai Ujian Guru -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <!-- Card 1: Reward & Apresiasi Siswa -->
                <div class="bg-gradient-to-br from-emerald-900 to-teal-950 text-white rounded-2xl p-4 border border-emerald-700/50 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[10px] font-black uppercase tracking-wider text-emerald-300 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>REWARD & APRESIASI SISWA</span>
                            </span>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                Modal 100 Pts
                            </span>
                        </div>
                        <h3 class="text-base font-black tracking-tight mb-1">Apresiasi & Penambahan Poin Siswa</h3>
                        <p class="text-xs text-emerald-100/80 mb-4">Penguatan perilaku positif siswa. Siswa aktif berprestasi dapat memiliki saldo poin melampaui 100 poin.</p>

                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <div class="bg-white/10 rounded-2xl p-2.5 text-center border border-white/10">
                                <span class="text-[10px] font-bold text-emerald-200 block uppercase">Reward Diberikan</span>
                                <span class="text-base font-black text-white">{{ number_format($stats['totalRewardsCount'] ?? 0) }}</span>
                            </div>
                            <div class="bg-white/10 rounded-2xl p-2.5 text-center border border-white/10">
                                <span class="text-[10px] font-bold text-emerald-200 block uppercase">Poin Tambahan</span>
                                <span class="text-base font-black text-emerald-300">+{{ number_format($stats['totalPointsAwarded'] ?? 0) }}</span>
                            </div>
                            <div class="bg-white/10 rounded-2xl p-2.5 text-center border border-white/10">
                                <span class="text-[10px] font-bold text-emerald-200 block uppercase">Siswa &gt; 100 Pts</span>
                                <span class="text-base font-black text-amber-300">{{ number_format($stats['topScoringStudentsCount'] ?? 0) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-emerald-700/50">
                        <a href="{{ route('student-rewards.create') }}" class="px-3.5 py-2 bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-black rounded-xl text-xs transition shadow-sm flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Beri Reward (Cart)</span>
                        </a>
                        <a href="{{ route('student-rewards.leaderboard') }}" class="px-3.5 py-2 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl text-xs transition flex items-center gap-1.5">
                            <span>Leaderboard Siswa &rarr;</span>
                        </a>
                        <a href="{{ route('reward-categories.index') }}" class="px-3 py-2 text-emerald-200 hover:text-white font-bold text-xs transition ml-auto">
                            Master Kategori
                        </a>
                    </div>
                </div>

                <!-- Card 2: Penilaian Ujian Guru -->
                <div class="bg-gradient-to-br from-indigo-900 to-slate-900 text-white rounded-2xl p-4 border border-indigo-700/50 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[10px] font-black uppercase tracking-wider text-indigo-300 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                                <span>PENILAIAN & NILAI UJIAN GURU</span>
                            </span>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                TP {{ $stats['activePeriod']?->academicYear?->year_label ?? '2026/2027' }}
                            </span>
                        </div>
                        <h3 class="text-base font-black tracking-tight mb-1">Pelaksanaan Ujian & Rekap Nilai</h3>
                        <p class="text-xs text-indigo-100/80 mb-4">Monitoring pengisian nilai ujian siswa (UH, UTS, UAS, Tugas, Praktik) berdasarkan mapel dan rombel kelas.</p>

                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <div class="bg-white/10 rounded-2xl p-2.5 text-center border border-white/10">
                                <span class="text-[10px] font-bold text-indigo-200 block uppercase">Sesi Ujian</span>
                                <span class="text-base font-black text-white">{{ number_format($stats['totalExamsCount'] ?? 0) }}</span>
                            </div>
                            <div class="bg-white/10 rounded-2xl p-2.5 text-center border border-white/10">
                                <span class="text-[10px] font-bold text-indigo-200 block uppercase">Ujian Terbit</span>
                                <span class="text-base font-black text-emerald-300">{{ number_format($stats['publishedExamsCount'] ?? 0) }}</span>
                            </div>
                            <div class="bg-white/10 rounded-2xl p-2.5 text-center border border-white/10">
                                <span class="text-[10px] font-bold text-indigo-200 block uppercase">Nilai Terinput</span>
                                <span class="text-base font-black text-indigo-300">{{ number_format($stats['totalGradesCount'] ?? 0) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-indigo-700/50">
                        <a href="{{ route('teacher.grades.index') }}" class="px-3.5 py-2 bg-indigo-500 hover:bg-indigo-400 text-white font-black rounded-xl text-xs transition shadow-sm flex items-center gap-1.5">
                            <span>Monitoring Nilai Ujian &rarr;</span>
                        </a>
                        <a href="{{ route('exam-types.index') }}" class="px-3.5 py-2 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl text-xs transition flex items-center gap-1.5">
                            <span>Master Jenis Ujian</span>
                        </a>
                        <a href="{{ route('teacher.grades.create') }}" class="px-3 py-2 text-indigo-200 hover:text-white font-bold text-xs transition ml-auto">
                            + Buat Sesi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Lower Section: Two-Column Layout (Matching Image) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8" x-data="{ searchKeyword: '' }">
                <!-- Left Card: Daftar Siswa Perlu Pembinaan & Pelanggaran Kritis (Span 8) -->
                <div class="lg:col-span-8 bg-white rounded-2xl p-4 border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <!-- Card Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3 pb-3 border-b border-gray-100">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-rose-50 border border-rose-100 text-rose-500 flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h2 class="text-base sm:text-base font-black text-gray-900 tracking-tight leading-snug">Daftar Siswa Perlu Pembinaan & Pelanggaran Kritis</h2>
                                    <p class="text-xs text-gray-500 font-semibold mt-0.5">Terintegrasi otomatis dengan SOP & Pihak Pembina pada <a href="{{ route('discipline-stages.index') }}" class="text-purple-600 font-bold hover:underline">Discipline Stages</a></p>
                                </div>
                            </div>

                            <a href="{{ route('discipline-stages.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-50 hover:bg-purple-100 border border-purple-200 text-purple-700 rounded-xl text-[11px] font-black transition-all shrink-0">
                                <svg class="w-3.5 h-3.5 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Aturan Discipline Stages</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <!-- Card Toolbar & Controls -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-1">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 border border-gray-200/80 text-gray-600 rounded-xl text-[10px] font-bold">
                                <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"></path></svg>
                                <span>Geser Tabel (Tahan & Tarik)</span>
                            </span>

                            <div class="flex items-center gap-2">
                                <div class="relative w-44 sm:w-56">
                                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    <input type="text" x-model="searchKeyword" placeholder="Cari siswa/kelas/tahapan..." class="w-full pl-8 pr-3 py-1.5 bg-gray-50 border border-gray-200 rounded-xl text-[11px] font-bold text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-1 focus:ring-purple-200 transition-all">
                                </div>
                                <a href="{{ route('violations.index') }}" class="px-3.5 py-1.5 bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-600 rounded-xl text-[11px] font-black flex items-center gap-1.5 transition-all shrink-0">
                                    <span>Semua ({{ $stats['violations'] ?? 0 }})</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>

                        <!-- Table Responsive -->
                        <div class="overflow-x-auto -mx-6 px-6">
                            <table class="w-full text-left text-xs min-w-[720px]">
                                <thead>
                                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                        <th class="py-3 px-3">NAMA SISWA & NIS</th>
                                        <th class="py-3 px-3 text-center">KELAS</th>
                                        <th class="py-3 px-3">TAHAPAN PEMBINAAN (SOP)</th>
                                        <th class="py-3 px-3">KASUS & PERIODE</th>
                                        <th class="py-3 px-3">TANGGAL</th>
                                        <th class="py-3 px-3 text-right">POIN & TINDAKAN</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($criticalViolations as $v)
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
                                            $stageDotColor = match($stageColor) {
                                                'emerald', 'green' => 'bg-emerald-500',
                                                'amber', 'yellow' => 'bg-amber-500',
                                                'purple' => 'bg-purple-500',
                                                default => 'bg-rose-500',
                                            };
                                        @endphp
                                        <tr class="hover:bg-gray-50/60 transition-colors" x-show="searchKeyword === '' || '{{ strtolower($v->student->full_name ?? '') }}'.includes(searchKeyword.toLowerCase()) || '{{ strtolower($v->student->classRoom->name ?? '') }}'.includes(searchKeyword.toLowerCase()) || '{{ strtolower($stage?->name ?? '') }}'.includes(searchKeyword.toLowerCase())">
                                            <td class="py-3.5 px-3">
                                                <a href="{{ route('students.show', $v->student_id) }}" class="font-extrabold text-gray-900 hover:text-purple-600 transition-colors block text-xs">
                                                    {{ $v->student->full_name ?? '-' }}
                                                </a>
                                                <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                                    <span class="text-[10px] font-bold text-gray-400 font-mono">NIS: {{ $v->student->nis ?? '-' }}</span>
                                                    @if($v->student && $v->student->currentPoint)
                                                        @php
                                                            $p = $v->student->currentPoint;
                                                            $rem = $p->remaining_point;
                                                            $badgeStyle = $rem >= 70 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($rem >= 40 ? 'bg-amber-50 text-amber-700 border-amber-200' : ($rem > 0 ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-red-600 text-white border-red-600 animate-pulse'));
                                                        @endphp
                                                        <span class="text-[9px] font-black px-1.5 py-0.2 rounded-md border {{ $badgeStyle }}">
                                                            Sisa: {{ $rem }} pts
                                                        </span>
                                                    @endif
                                                    @if(!empty($v->student?->parent_phone))
                                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $v->student->parent_phone) }}" target="_blank" title="Hubungi Ortu: {{ $v->student->parent_name ?? 'Wali Murid' }}" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700 inline-flex items-center gap-0.5">
                                                            <svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                                            <span>Ortu</span>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-3 text-center">
                                                <span class="inline-flex w-7 h-7 rounded-xl bg-gray-100 text-gray-700 items-center justify-center font-black text-xs">
                                                    {{ $v->student->classRoom->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-3">
                                                @if($stage)
                                                    <a href="{{ route('discipline-stages.show', $stage) }}" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg border text-[10px] font-black {{ $stageBadgeClasses }} hover:opacity-85 transition-opacity" title="Klik untuk lihat SOP tahapan pembinaan">
                                                        <span class="w-1.5 h-1.5 rounded-full {{ $stageDotColor }}"></span>
                                                        <span>{{ $stage->name }}</span>
                                                        <svg class="w-2.5 h-2.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                                    </a>
                                                    <div class="mt-1 text-[10px] text-gray-600">
                                                        <span class="font-bold text-gray-700">Pembina:</span> {{ $stage->handler_role ?? 'Wali Kelas / BK' }}
                                                    </div>
                                                    @if($stage->sanction_recommendation)
                                                        <div class="text-[9px] text-gray-400 font-semibold truncate max-w-[210px]" title="{{ $stage->sanction_recommendation }}">
                                                            <span class="font-bold text-gray-500">SOP:</span> {{ $stage->sanction_recommendation }}
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg border text-[10px] font-bold bg-gray-50 text-gray-600 border-gray-200">
                                                        Observasi Ringan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-3">
                                                <a href="{{ route('violations.show', $v) }}" class="font-bold text-gray-800 hover:text-purple-600 block text-xs">
                                                    {{ $v->category->name ?? '-' }}
                                                </a>
                                                <span class="text-[10px] text-gray-400 font-semibold">{{ $v->academicPeriod->name ?? \Carbon\Carbon::parse($v->date)->isoFormat('MMMM YYYY') }}</span>
                                            </td>
                                            <td class="py-3.5 px-3">
                                                <span class="text-[11px] font-bold text-gray-700 block">{{ \Carbon\Carbon::parse($v->date)->format('d M Y') }}</span>
                                                @php
                                                    $vStatus = strtolower($v->status ?? '');
                                                @endphp
                                                @if($vStatus === 'selesai')
                                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                        Selesai
                                                    </span>
                                                @elseif($vStatus === 'ditindaklanjuti')
                                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-100">
                                                        Diproses
                                                    </span>
                                                @else
                                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-600 border border-rose-100">
                                                        Perlu Pembinaan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-3 text-right">
                                                <span class="text-sm font-black text-rose-600 block">-{{ $v->point_deducted ?? 0 }} pts</span>
                                                <div class="flex items-center justify-end gap-1.5 mt-1">
                                                    <a href="{{ route('sanctions.create', ['student_id' => $v->student_id, 'violation_id' => $v->id]) }}" class="inline-flex items-center gap-1 px-2 py-0.5 bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 rounded-md text-[10px] font-black transition-colors" title="Bina Siswa & Berikan Sanksi">
                                                        <span>Bina</span>
                                                        <span>&rarr;</span>
                                                    </a>
                                                    @if($stage)
                                                        <a href="{{ route('discipline-stages.show', $stage) }}" class="inline-flex items-center gap-1 px-1.5 py-0.5 bg-purple-50 hover:bg-purple-100 border border-purple-200 text-purple-700 rounded-md text-[10px] font-bold transition-colors" title="Lihat Standar SOP Tahapan: {{ $stage->name }}">
                                                            <span>SOP</span>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-12 px-4">
                                                <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </div>
                                                    <h4 class="text-sm font-black text-gray-800">Tidak Ada Pelanggaran Aktif</h4>
                                                    <p class="text-xs text-gray-400 font-semibold mt-1 text-center">
                                                        Alhamdulillah, saat ini belum ada data pelanggaran siswa atau siswa yang memerlukan tindak lanjut pembinaan.
                                                    </p>
                                                    <div class="flex items-center gap-2 mt-4">
                                                        <a href="{{ route('violations.create') }}" class="px-3.5 py-2 bg-[#057a55] hover:bg-[#046c4e] text-white rounded-xl text-[11px] font-black shadow-sm transition-all shadow-[#057a55]/20 flex items-center gap-1.5">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                            <span>Input Pelanggaran</span>
                                                        </a>
                                                        <a href="{{ route('sanctions.index') }}" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-[11px] font-bold transition-all">
                                                            Cek Pembinaan Siswa
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Card: ARUS LOG PRESENSI (Span 4) -->
                <div class="lg:col-span-4 bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-gray-900 tracking-tight">ARUS LOG PRESENSI</h3>
                                    <p class="text-[10px] font-semibold text-gray-400">Aktivitas tap RFID & gate scan terverifikasi</p>
                                </div>
                            </div>
                            <a href="{{ route('attendances.index') }}" class="text-[11px] font-bold text-blue-600 hover:text-blue-700 shrink-0">
                                Lihat Hari Ini &rarr;
                            </a>
                        </div>

                        <!-- Activity Feed List (Matching Image) -->
                        <div class="divide-y divide-gray-100">
                            @forelse($recentAttendances as $att)
                                <div class="py-3.5 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="text-[11px] font-black text-gray-900 truncate">{{ $att->student->full_name ?? '-' }}</h4>
                                        <p class="text-[10px] font-semibold text-gray-400 mt-0.5">
                                            NIS: {{ $att->student->nis ?? '-' }} &bull; {{ $att->created_at->format('H:i') }} WIB
                                        </p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        @php
                                            $st = strtolower($att->status);
                                            $isHadir = $st === 'hadir';
                                        @endphp
                                        <span class="text-[11px] font-black block {{ $isHadir ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ strtoupper($att->status) }}
                                        </span>
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-amber-100 text-amber-800">
                                            {{ strtoupper($att->source ?? 'RFID') }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="py-6 text-center">
                                    <div class="w-10 h-10 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-2 text-gray-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-500">Belum ada tap kartu hari ini.</p>
                                    <a href="{{ route('gate-scan.index') }}" class="inline-flex items-center gap-1 mt-2 text-[11px] font-black text-purple-600 hover:text-purple-700">
                                        <span>Buka Terminal Scan</span>
                                        <span>&rarr;</span>
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-[11px] font-bold text-gray-500">
                        <span>Pintu Gerbang & Scanner</span>
                        <span class="text-emerald-600 font-black flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Online Aktif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Leaderboard 10 Siswa Teratas (Prestasi & Teladan) -->
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-100 shadow-sm mb-8 overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 21h8m-4-4v4M6 4h12v4a6 6 0 01-12 0V4zm0 2H4a1 1 0 00-1 1v1a3 3 0 003 3m12-5h2a1 1 0 011 1v1a3 3 0 01-3 3"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-base font-black text-gray-900 tracking-tight leading-snug">Leaderboard 10 Siswa Teratas</h2>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                    Prestasi
                                </span>
                            </div>
                            <p class="text-[11px] text-gray-500 font-semibold mt-0.5">Peringkat 10 siswa dengan akumulasi poin kedisiplinan dan apresiasi reward tertinggi</p>
                        </div>
                    </div>

                    <a href="{{ route('student-rewards.leaderboard') }}" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 rounded-xl text-[11px] font-black transition-all inline-flex items-center gap-1.5 self-start sm:self-auto shrink-0">
                        <span>Buka Leaderboard Lengkap</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>

                <!-- Table Leaderboard Top 10 (3 Kolom, Zebra Strip, Baris Rapat, Tanpa Icon Inisial) -->
                <div class="overflow-x-auto -mx-5 sm:-mx-6 px-5 sm:px-6">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50/80">
                            <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                <th class="py-2 px-3 w-16 text-center">PERINGKAT</th>
                                <th class="py-2 px-3">NAMA SISWA</th>
                                <th class="py-2 px-3 text-right w-36">TOTAL POIN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topStudentsLeaderboard as $index => $sp)
                                @php
                                    $rank = $index + 1;
                                    $student = $sp->student;
                                @endphp
                                <tr class="{{ $loop->odd ? 'bg-slate-50/70' : 'bg-white' }} hover:bg-amber-50/60 transition-colors border-b border-gray-100/60">
                                    <td class="py-1.5 px-3 text-center">
                                        @if($rank === 1)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-amber-600 text-xs">
                                                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/></svg>
                                                <span>1</span>
                                            </span>
                                        @elseif($rank === 2)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-slate-500 text-xs">
                                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>2</span>
                                            </span>
                                        @elseif($rank === 3)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-amber-700 text-xs">
                                                <svg class="w-4 h-4 text-amber-700 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>3</span>
                                            </span>
                                        @else
                                            <span class="text-[11px] font-black text-gray-500 tabular-nums">#{{ $rank }}</span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-3">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('students.show', $student?->id ?? '') }}" class="font-extrabold text-gray-900 hover:text-amber-600 transition-colors text-xs truncate">
                                                {{ $student?->full_name ?? '-' }}
                                            </a>
                                            <span class="text-[10px] font-bold text-gray-400 shrink-0">&bull; {{ $student?->classRoom?->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-1.5 px-3 text-right">
                                        @if($sp->remaining_point > 100)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 font-black text-xs tabular-nums shadow-xs">
                                                <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>{{ $sp->remaining_point }} Pts</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-slate-100 text-slate-800 font-black text-xs tabular-nums">
                                                {{ $sp->remaining_point }} Pts
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-6 text-gray-400 text-[11px] font-semibold">
                                        Belum ada data reward siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- â•â•â•â•â•â•â• TEACHER DASHBOARD (SIKEPO STYLE) â•â•â•â•â•â•â• --}}
        @if(in_array($roleName, ['teacher', 'Wakasis', 'walikelas', 'Guru Piket']))
            @php
                $isWk = $stats['isWalikelas'] ?? false;
                $isGp = $stats['isGuruPiket'] ?? false;
                $tSchedule = $stats['todaySchedule'] ?? collect();
                $todayAtt = $stats['todayAttendance'] ?? null;
                $targetMinutes = 300;
                $checkInTs = $todayAtt?->check_in_time?->timestamp;
                $checkOutTs = $todayAtt?->check_out_time?->timestamp;
                $workedMinutes = $checkInTs ? min($targetMinutes, max(0, (int) floor((($checkOutTs ?? time()) - $checkInTs) / 60))) : 0;
                $kinerjaPct = min(100, (int) round($workedMinutes / $targetMinutes * 100));
            @endphp
            <!-- SIKEPO Style Header for Teacher -->
            <div class="mb-6 -mt-2">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-14 h-14 rounded-2xl border border-gray-200 bg-white overflow-hidden shrink-0 flex items-center justify-center shadow-sm">
                        @if($user->avatar_url)
                            <img src="{{ asset($user->avatar_url) }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            <span class="text-lg font-black text-gray-500">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-[28px] font-black text-slate-800 leading-tight uppercase break-words">{{ $user->name }}</h1>
                        <p class="text-sm font-semibold text-slate-500 mt-1">
                            {!! !empty($userRoles) ? implode(' &bull; ', $userRoles) : 'Guru' !!}
                        </p>
                        <div class="inline-flex items-center gap-2 mt-3 bg-white/40 px-3 py-1.5 rounded-full border border-white/60 shadow-sm backdrop-blur-sm">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="text-xs font-bold text-slate-700">{{ $user->teacher?->employee_number ?? 'NIP Belum Diatur' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Bar for Teacher -->
                <div class="flex flex-wrap items-center gap-2 mt-4">
                    <!-- 1. Beri Reward Siswa (Cart) -->
                    <a href="{{ route('student-rewards.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black shadow-sm transition-all shadow-emerald-600/20" title="Beri Reward & Apresiasi Positif Siswa (Model Keranjang/Cart)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        <span>Beri Reward Siswa</span>
                    </a>

                    <!-- 2. Leaderboard Prestasi -->
                    <a href="{{ route('student-rewards.leaderboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-amber-50 text-amber-700 rounded-2xl text-xs font-bold shadow-sm transition-all" title="Leaderboard Siswa Berprestasi">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        <span>Leaderboard Prestasi</span>
                    </a>

                    <!-- 3. Penilaian & Nilai Ujian Guru -->
                    <a href="{{ route('teacher.grades.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-indigo-50 text-indigo-700 rounded-2xl text-xs font-bold shadow-sm transition-all" title="Kelola Nilai Ujian Siswa">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span>Nilai & Ujian</span>
                    </a>

                    <!-- 4. Catat Pelanggaran Baru -->
                    <a href="{{ route('violations.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-rose-50 text-rose-700 rounded-2xl text-xs font-bold shadow-sm transition-all" title="Catat Pelanggaran Siswa">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Input Pelanggaran</span>
                    </a>
                </div>
            </div>

            <!-- Presensi & Kinerja Card -->
            <div class="bg-white rounded-3xl p-5 mb-6 shadow-sm border border-slate-100">
                <div class="flex justify-between items-start mb-4 border-b border-slate-50 pb-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }} &bull; <span x-data="{ time: new Date().toLocaleTimeString() }" x-init="setInterval(() => time = new Date().toLocaleTimeString(), 1000)" x-text="time"></span></p>
                        <h2 class="text-lg font-black text-slate-800 tracking-tight">Presensi & Kinerja</h2>
                    </div>
                    <div class="bg-orange-50 px-2 py-1 rounded-md border border-orange-100">
                        <span class="text-[10px] font-black text-orange-600 tracking-wider">PSW 4</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Left: Absensi -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 id="kinerja-jam-datang" class="text-base font-black text-slate-800 leading-none">{{ $todayAtt?->check_in_time?->format('H:i:s') ?? '--:--:--' }}</h3>
                                <p class="text-[10px] font-semibold text-slate-400 mt-1">Jam Datang</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-red-50 border border-red-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 id="kinerja-jam-pulang" class="text-base font-black text-slate-800 leading-none">{{ $todayAtt?->check_out_time?->format('H:i:s') ?? '--:--:--' }}</h3>
                                <p class="text-[10px] font-semibold text-slate-400 mt-1">Jam Pulang</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right: Kinerja -->
                    <div class="flex flex-col items-center justify-center relative">
                        <!-- Simple semi-circle gauge representation -->
                        <div class="relative w-24 h-12 overflow-hidden mb-2 flex justify-center">
                            <div class="absolute top-0 w-24 h-24 border-[12px] border-slate-100 rounded-full border-b-transparent border-r-transparent transform -rotate-45"></div>
                        </div>
                        <div class="absolute bottom-1 text-center">
                            <h3 class="text-xl font-black text-slate-800 leading-none mb-1"><span id="kinerja-pct">{{ $kinerjaPct }}</span><span class="text-xs">%</span></h3>
                            <p class="text-[9px] font-bold text-slate-500"><span id="kinerja-menit">{{ $workedMinutes }}</span> / {{ $targetMinutes }}<br><span class="font-medium text-slate-400">Menit Kerja</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Pelajaran Saya Hari Ini -->
            <div class="flex justify-between items-end mb-4 px-1">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Jadwal Pelajaran Saya Hari Ini</h3>
            </div>

            @if($tSchedule->isEmpty())
                <div class="bg-white rounded-3xl p-8 mb-8 shadow-sm border border-slate-100 text-center">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400">Anda tidak ada jadwal mengajar hari ini.</p>
                </div>
            @else
                <div class="space-y-3 mb-8">
                    @foreach($tSchedule as $jadwal)
                        <a href="{{ route('teaching-journals.create', ['schedule_id' => $jadwal->id]) }}" class="block bg-white rounded-2xl p-4 shadow-sm border border-slate-100 hover:border-purple-200 hover:shadow-md transition-all group cursor-pointer">
                            <div class="flex justify-between items-center">
                                <div class="flex gap-4 items-center">
                                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex flex-col items-center justify-center shrink-0 border border-purple-100 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                                        <span class="text-[10px] font-bold">Jam</span>
                                        <span class="text-lg font-black leading-none">{{ $jadwal->timeSlot->sequence }}</span>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-black text-slate-800 group-hover:text-purple-700 transition-colors">{{ $jadwal->subject->name }}</h4>
                                        <p class="text-[11px] font-bold text-slate-500 flex items-center gap-1 mt-0.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                            Kelas {{ $jadwal->schedule->classRoom->name }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="hidden sm:inline-block text-[10px] font-bold text-purple-600 bg-purple-50 px-2 py-1 rounded-lg">Isi Jurnal</span>
                                    <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Layanan Lainnya -->
            <div class="flex justify-between items-end mb-4 px-1">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Layanan Lainnya</h3>
            </div>

            <div class="bg-white rounded-3xl p-5 mb-10 shadow-sm border border-slate-100">
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-y-6 gap-x-2">
                    <a href="{{ route('student-rewards.create') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Beri<br>Reward</span>
                    </a>

                    <a href="{{ route('teacher.grades.index') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Nilai &<br>Ujian</span>
                    </a>

                    <a href="{{ route('student-rewards.leaderboard') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 4h9v5.5a4.5 4.5 0 11-9 0V4zM7.5 5H5a1 1 0 00-1 1v1.5a3.5 3.5 0 003.5 3.5M16.5 5H19a1 1 0 011 1v1.5a3.5 3.5 0 01-3.5 3.5M12 14v7M8 21h8"/></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Leaderboard<br>Siswa</span>
                    </a>

                    <a href="{{ route('teacher.presensi-gps') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Presensi<br>Guru</span>
                    </a>

                    <a href="{{ route('teacher.my-subjects') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Mapel<br>Saya</span>
                    </a>

                    @if($isWk)
                    <a href="{{ route('walikelas.my-class') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-purple-50 border border-purple-100 flex items-center justify-center text-purple-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Kelas<br>Saya</span>
                    </a>
                    @endif

                    @if($stats['isPembinaEkskul'] ?? false)
                    <a href="{{ route('pembina.ekskul.mine') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-600 shadow-sm group-hover:scale-105 transition-transform relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            @if(($stats['myEkskulTodaySessions'] ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-teal-500 text-white text-[9px] font-black rounded-full flex items-center justify-center">{{ $stats['myEkskulTodaySessions'] }}</span>
                            @endif
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Ekskul<br>Saya</span>
                    </a>
                    @endif

                    <a href="{{ route('teacher.my-schedule') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Jadwal<br>Saya</span>
                    </a>

                    <a href="{{ route('teaching-journals.index') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Riwayat<br>Jurnal</span>
                    </a>

                    @if($isWk)
                    <a href="{{ route('attendances.index') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-orange-50 border border-orange-100 flex items-center justify-center text-orange-500 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Absensi<br>Saya</span>
                    </a>
                    @endif

                    <a href="{{ route('walikelas.my-class-violations') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-red-50 border border-red-100 flex items-center justify-center text-red-500 shadow-sm group-hover:scale-105 transition-transform relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            @if(($stats['myClassViolationsCount'] ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[9px] font-black rounded-full flex items-center justify-center">{{ $stats['myClassViolationsCount'] }}</span>
                            @endif
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Pelanggaran<br>Kelas</span>
                    </a>

                    <a href="{{ route('walikelas.my-class-sanctions') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-sm group-hover:scale-105 transition-transform relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            @if(($stats['myClassSanctionsCount'] ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-amber-500 text-white text-[9px] font-black rounded-full flex items-center justify-center">{{ $stats['myClassSanctionsCount'] }}</span>
                            @endif
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Pembinaan<br>Kelas</span>
                    </a>
                </div>
            </div>

            <!-- Aksi Cepat Pelanggaran -->
            <div class="grid grid-cols-2 gap-3 mb-6">
                <a href="{{ route('violations.index') }}" class="flex flex-col items-center gap-2 bg-white p-4 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-red-200 transition-all group text-center">
                    <div class="w-11 h-11 bg-red-50 rounded-xl flex items-center justify-center text-red-500 border border-red-100 group-hover:scale-105 transition-transform shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-gray-900 leading-tight">Data Pelanggaran</p>
                        <p class="text-[9px] font-bold text-gray-400 mt-0.5">Lihat riwayat pelanggaran</p>
                    </div>
                </a>
                <a href="{{ route('violations.create') }}" class="flex flex-col items-center gap-2 bg-white p-4 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-red-200 transition-all group text-center">
                    <div class="w-11 h-11 bg-red-50 rounded-xl flex items-center justify-center text-red-500 border border-red-100 group-hover:scale-105 transition-transform shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-black text-gray-900 leading-tight">Input Pelanggaran</p>
                        <p class="text-[9px] font-bold text-gray-400 mt-0.5">Catat pelanggaran baru</p>
                    </div>
                </a>
            </div>

            <!-- Leaderboard 10 Siswa Teratas (Prestasi & Teladan) -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm mb-6 overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 4h9v5.5a4.5 4.5 0 11-9 0V4zM7.5 5H5a1 1 0 00-1 1v1.5a3.5 3.5 0 003.5 3.5M16.5 5H19a1 1 0 011 1v1.5a3.5 3.5 0 01-3.5 3.5M12 14v7M8 21h8"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base font-black text-gray-900 tracking-tight leading-snug">Leaderboard 10 Siswa Teratas</h2>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                    Prestasi
                                </span>
                            </div>
                            <p class="text-[11px] text-gray-500 font-semibold mt-0.5">Peringkat 10 siswa dengan akumulasi poin kedisiplinan dan apresiasi reward tertinggi</p>
                        </div>
                    </div>

                    <a href="{{ route('student-rewards.leaderboard') }}" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 rounded-xl text-xs font-black transition-all inline-flex items-center gap-1.5 self-start sm:self-auto">
                        <span>Buka Leaderboard Lengkap</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <!-- Table Leaderboard Top 10 (3 Kolom, Zebra Strip, Baris Rapat, Tanpa Icon Inisial) -->
                <div class="overflow-x-auto -mx-5 sm:-mx-6 px-5 sm:px-6">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50/80">
                            <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                <th class="py-2 px-3 w-16 text-center">PERINGKAT</th>
                                <th class="py-2 px-3">NAMA SISWA</th>
                                <th class="py-2 px-3 text-right w-36">TOTAL POIN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topStudentsLeaderboard as $index => $sp)
                                @php
                                    $rank = $index + 1;
                                    $student = $sp->student;
                                @endphp
                                <tr class="{{ $loop->odd ? 'bg-slate-50/70' : 'bg-white' }} hover:bg-amber-50/60 transition-colors border-b border-gray-100/60">
                                    <td class="py-1.5 px-3 text-center">
                                        @if($rank === 1)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-amber-600 text-xs">
                                                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/></svg>
                                                <span>1</span>
                                            </span>
                                        @elseif($rank === 2)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-slate-500 text-xs">
                                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>2</span>
                                            </span>
                                        @elseif($rank === 3)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-amber-700 text-xs">
                                                <svg class="w-4 h-4 text-amber-700 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>3</span>
                                            </span>
                                        @else
                                            <span class="text-xs font-black text-gray-500 tabular-nums">#{{ $rank }}</span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-3">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('students.show', $student?->id ?? '') }}" class="font-extrabold text-gray-900 hover:text-amber-600 transition-colors text-xs truncate">
                                                {{ $student?->full_name ?? '-' }}
                                            </a>
                                            <span class="text-[10px] font-bold text-gray-400 shrink-0">&bull; {{ $student?->classRoom?->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-1.5 px-3 text-right">
                                        @if($sp->remaining_point > 100)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-amber-100 text-amber-900 border border-amber-300 font-black text-xs tabular-nums shadow-xs">
                                                <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>{{ $sp->remaining_point }} Pts</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-slate-100 text-slate-800 font-black text-xs tabular-nums">
                                                {{ $sp->remaining_point }} Pts
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-6 text-gray-400 text-xs font-semibold">
                                        Belum ada data reward siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- â•â•â•â•â•â•â• STUDENT DASHBOARD â•â•â•â•â•â•â• --}}
        @if($roleName === 'student')
            @php
                $student = $user->student;
                $summary = $stats['attendanceSummary'] ?? [];
                $sTodaySchedule = $stats['todaySchedule'] ?? collect();
                $todayRule = $stats['todayRule'] ?? null;
                $todayAtt = $stats['todayAttendance'] ?? null;

                $targetMinutes = 420; // 7 jam kegiatan sekolah
                $checkInTs = $todayAtt?->check_in_time?->timestamp;
                $checkOutTs = $todayAtt?->check_out_time?->timestamp;
                $workedMinutes = $checkInTs ? min($targetMinutes, max(0, (int) floor((($checkOutTs ?? time()) - $checkInTs) / 60))) : 0;
                $kinerjaPct = min(100, (int) round($workedMinutes / $targetMinutes * 100));

                $sRem = $stats['myRemainingPoints'] ?? 100;
                $sDeduct = $stats['myTotalPoints'] ?? 0;
                $sPoint = $stats['studentPoint'] ?? null;
                $sStage = $sPoint?->stage ?? \App\Models\DisciplineStage::forPoints($sDeduct);
                $isCritical = $sRem <= 0;
                $activeYear = \App\Models\AcademicYear::active();

                $stageColor = $sStage?->badge_color ?? 'emerald';
                $stageBadgeStyle = match($stageColor) {
                    'emerald', 'green' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'amber', 'yellow' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'rose', 'red' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
                    default => 'bg-gray-100 text-gray-700 border-gray-200',
                };
            @endphp

            <!-- Hero Student Profile Banner -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 mb-6 border border-gray-100 shadow-sm relative overflow-hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-tr from-purple-600 to-indigo-500 text-white flex items-center justify-center font-black text-xl sm:text-2xl shadow-md shadow-purple-500/20 shrink-0 overflow-hidden ring-4 ring-purple-100/80">
                            @if(!empty($student?->photo_path))
                                <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->full_name }}" class="w-full h-full object-cover rounded-full">
                            @elseif($user->avatar_url)
                                <img src="{{ asset($user->avatar_url) }}" alt="Avatar" class="w-full h-full object-cover rounded-full">
                            @else
                                <span class="select-none tracking-wider">{{ strtoupper(substr($student?->full_name ?? $user->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Siswa Aktif
                                </span>
                                <span class="text-xs font-bold text-gray-400">
                                    TP {{ $activeYear?->year_label ?? '2026/2027' }}
                                </span>
                            </div>
                            <h1 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight leading-snug flex items-center gap-2 flex-wrap">
                                <span>Halo, {{ $student?->full_name ?? $user->name }}!</span>
                                <svg class="w-6 h-6 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/></svg>
                            </h1>
                            <div class="flex items-center gap-2 flex-wrap text-xs font-semibold text-gray-500 mt-1">
                                <span class="font-mono text-gray-700">NIS: <strong class="text-gray-900">{{ $student?->nis ?? '-' }}</strong></span>
                                <span>&bull;</span>
                                <span class="font-mono text-gray-700">NISN: <strong class="text-gray-900">{{ $student?->nisn ?? '-' }}</strong></span>
                                <span>&bull;</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 font-bold text-[11px]">
                                    Kelas {{ $student?->classRoom?->name ?? 'Belum Ada Rombel' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0 self-start md:self-auto flex-wrap">
                        <a href="{{ route('student.reward') }}" class="px-3.5 py-2.5 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            <span>Reward (+{{ $stats['myRewardPoints'] ?? 0 }} Pts)</span>
                        </a>
                        <a href="{{ route('student.beasiswa') }}" class="px-3.5 py-2.5 bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700 rounded-2xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                            <span>Beasiswa ({{ $stats['myScholarshipsCount'] ?? 0 }})</span>
                        </a>
                        <a href="{{ route('student.kartu-digital') }}" class="px-3.5 py-2.5 bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-700 rounded-2xl text-xs font-bold transition-all flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                            <span>Kartu Digital</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Presensi & Kedisiplinan Card (SIKEPO Style) -->
            <div class="bg-white rounded-3xl p-5 mb-6 shadow-sm border border-slate-100">
                <div class="flex justify-between items-start mb-4 border-b border-slate-50 pb-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }} &bull; <span x-data="{ time: new Date().toLocaleTimeString() }" x-init="setInterval(() => time = new Date().toLocaleTimeString(), 1000)" x-text="time"></span></p>
                        <h2 class="text-lg font-black text-slate-800 tracking-tight">Presensi & Kedisiplinan</h2>
                    </div>
                    <div class="{{ !empty($todayAtt) ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-blue-50 text-blue-600 border-blue-100' }} px-2.5 py-1 rounded-md border text-[10px] font-black tracking-wider uppercase">
                        {{ $todayAtt?->status ? ucfirst($todayAtt->status) : 'Belum Absen' }}
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Left: Absensi -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 id="kinerja-jam-datang" class="text-base font-black text-slate-800 leading-none">{{ $todayAtt?->check_in_time?->format('H:i:s') ?? '--:--:--' }}</h3>
                                <p class="text-[10px] font-semibold text-slate-400 mt-1">Jam Datang</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-red-50 border border-red-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 id="kinerja-jam-pulang" class="text-base font-black text-slate-800 leading-none">{{ $todayAtt?->check_out_time?->format('H:i:s') ?? '--:--:--' }}</h3>
                                <p class="text-[10px] font-semibold text-slate-400 mt-1">Jam Pulang</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right: Kedisiplinan -->
                    <div class="flex flex-col items-center justify-center relative">
                        <!-- Simple semi-circle gauge representation -->
                        <div class="relative w-24 h-12 overflow-hidden mb-2 flex justify-center">
                            <div class="absolute top-0 w-24 h-24 border-[12px] border-slate-100 rounded-full border-b-transparent border-r-transparent transform -rotate-45"></div>
                        </div>
                        <div class="absolute bottom-1 text-center">
                            <h3 class="text-xl font-black text-slate-800 leading-none mb-1"><span id="kinerja-pct">{{ $kinerjaPct }}</span><span class="text-xs">%</span></h3>
                            <p class="text-[9px] font-bold text-slate-500"><span id="kinerja-menit">{{ $workedMinutes }}</span> / {{ $targetMinutes }}<br><span class="font-medium text-slate-400">Menit Sekolah</span></p>
                        </div>
                    </div>
                </div>

                @if(empty($todayAtt))
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500">Belum melakukan presensi hari ini.</span>
                        <a href="{{ route('student.gps') }}" class="px-3.5 py-1.5 bg-[#057a55] hover:bg-[#046c4e] text-white rounded-xl text-xs font-black shadow-sm transition-all flex items-center gap-1.5">
                            <span>Presensi GPS Sekarang</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Layanan Lainnya -->
            <div class="flex justify-between items-end mb-4 px-1">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Layanan Lainnya</h3>
            </div>

            <div class="bg-white rounded-3xl p-5 mb-6 shadow-sm border border-slate-100">
                <div class="grid grid-cols-3 sm:grid-cols-5 md:grid-cols-9 gap-y-6 gap-x-2">
                    <a href="{{ route('student.gps') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Presensi GPS</span>
                    </a>

                    <a href="{{ route('student.jadwal') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Jadwal</span>
                    </a>
                    
                    <a href="{{ route('student.absensi') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-cyan-50 border border-cyan-100 flex items-center justify-center text-cyan-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Absensi</span>
                    </a>

                    <a href="{{ route('student.reward') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Reward<br>Saya</span>
                    </a>

                    <a href="{{ route('student.beasiswa') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Beasiswa<br>Saya</span>
                    </a>

                    <a href="{{ route('student-rewards.leaderboard') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-yellow-50 border border-yellow-200 flex items-center justify-center text-yellow-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 4h9v5.5a4.5 4.5 0 11-9 0V4zM7.5 5H5a1 1 0 00-1 1v1.5a3.5 3.5 0 003.5 3.5M16.5 5H19a1 1 0 011 1v1.5a3.5 3.5 0 01-3.5 3.5M12 14v7M8 21h8"/></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Leaderboard<br>Siswa</span>
                    </a>

                    <a href="{{ route('student.pelanggaran') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-500 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Pelanggaran</span>
                    </a>

                    <a href="{{ route('student.sanksi') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Pembinaan</span>
                    </a>

                    <a href="{{ route('student.kartu-digital') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-purple-50 border border-purple-100 flex items-center justify-center text-purple-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Kartu Pelajar</span>
                    </a>
                </div>
            </div>

            <!-- Jadwal Hari Ini Section -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 mb-6 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-gray-900 tracking-tight">Jadwal Pelajaran Hari Ini</h3>
                            <p class="text-[11px] font-semibold text-gray-400">Kelas {{ $student?->classRoom?->name ?? '-' }} &bull; {{ \Carbon\Carbon::now()->isoFormat('dddd') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('student.jadwal') }}" class="text-xs font-black text-purple-600 hover:text-purple-700 transition-colors flex items-center gap-1">
                        <span>Lihat Semua Hari</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                @if($sTodaySchedule->isEmpty())
                    <div class="text-center py-8 px-4 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200">
                        <div class="w-10 h-10 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="text-xs font-bold text-gray-700">Tidak Ada Jadwal KBM Hari Ini</h4>
                        <p class="text-[11px] text-gray-400 font-medium mt-0.5">Hari ini libur atau belum ada jadwal pelajaran yang ditentukan untuk kelas Anda.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($sTodaySchedule as $entry)
                            @php
                                $slot = $entry->timeSlot;
                                $start = $slot?->start_time ? substr($slot->start_time, 0, 5) : '';
                                $end = $slot?->end_time ? substr($slot->end_time, 0, 5) : '';
                                $isBreak = $slot?->is_break ?? false;
                            @endphp
                            <div class="p-3.5 rounded-2xl border {{ $isBreak ? 'bg-gray-50 border-gray-200/70 text-gray-400' : 'bg-white border-gray-100 shadow-sm' }} flex items-start gap-3">
                                <div class="px-2 py-1.5 rounded-xl bg-gray-100 text-center shrink-0">
                                    <span class="text-[10px] font-black text-gray-700 block font-mono">{{ $start }}</span>
                                    <span class="text-[8px] font-bold text-gray-400 block">{{ $end }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    @if($isBreak)
                                        <h5 class="text-xs font-bold italic text-gray-500">{{ $slot->label ?? 'Istirahat' }}</h5>
                                        <p class="text-[10px] text-gray-400 mt-0.5">Waktu istirahat</p>
                                    @else
                                        <h5 class="text-xs font-black text-gray-900 truncate">{{ $entry->subject?->name ?? '-' }}</h5>
                                        <p class="text-[10px] font-semibold text-gray-500 truncate mt-0.5">{{ $entry->teacher?->user?->name ?? 'Guru Pengampu' }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Ringkasan Kehadiran Semester Ini (4 Pastel Cards) -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 mb-6 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <div>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider block">Rekapitulasi</span>
                        <h3 class="text-base font-black text-gray-900 tracking-tight mt-0.5">Presensi Semester Ini</h3>
                    </div>
                    <a href="{{ route('student.absensi') }}" class="text-xs font-black text-purple-600 hover:text-purple-700 transition-colors flex items-center gap-1">
                        <span>Detail Absensi</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Hadir -->
                    <div class="bg-[#f0fdf4] p-4 rounded-2xl border border-[#bbf7d0]/70 text-center">
                        <span class="text-[10px] font-black uppercase text-[#166534] tracking-wider block">Hadir</span>
                        <span class="text-2xl sm:text-3xl font-black font-mono text-[#14532d] mt-1 block">{{ $summary['hadir'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-[#166534] block mt-0.5">Hari Kehadiran</span>
                    </div>

                    <!-- Izin -->
                    <div class="bg-[#eff6ff] p-4 rounded-2xl border border-[#bfdbfe]/70 text-center">
                        <span class="text-[10px] font-black uppercase text-[#1e40af] tracking-wider block">Izin</span>
                        <span class="text-2xl sm:text-3xl font-black font-mono text-[#1e3a8a] mt-1 block">{{ $summary['izin'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-[#1e40af] block mt-0.5">Surat Izin</span>
                    </div>

                    <!-- Sakit -->
                    <div class="bg-[#fffbeb] p-4 rounded-2xl border border-[#fde68a]/70 text-center">
                        <span class="text-[10px] font-black uppercase text-[#92400e] tracking-wider block">Sakit</span>
                        <span class="text-2xl sm:text-3xl font-black font-mono text-[#78350f] mt-1 block">{{ $summary['sakit'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-[#92400e] block mt-0.5">Surat Dokter</span>
                    </div>

                    <!-- Alpa -->
                    <div class="bg-[#fff1f2] p-4 rounded-2xl border border-[#fecdd3]/70 text-center">
                        <span class="text-[10px] font-black uppercase text-[#9f1239] tracking-wider block">Alpa</span>
                        <span class="text-2xl sm:text-3xl font-black font-mono text-[#881337] mt-1 block">{{ $summary['alpa'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-[#9f1239] block mt-0.5">Tanpa Keterangan</span>
                    </div>
                </div>
            </div>

            <!-- Status Poin Kedisiplinan & Prestasi Siswa -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 mb-6 border border-gray-100 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-5 border-b border-gray-100">
                    <div class="space-y-2 max-w-xl">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-gray-900 tracking-tight">Status Poin Kedisiplinan & Prestasi</h3>
                                <p class="text-[11px] font-semibold text-gray-400">Tahun Pelajaran {{ $activeYear?->year_label ?? '2026/2027' }} &bull; Sistem Uncapped Positive Discipline</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-600 font-medium leading-relaxed">
                            Setiap siswa dibekali modal awal 100 poin kedisiplinan. Perilaku terpuji dan prestasi menambah poin tanpa batas (uncapped), sedangkan pelanggaran mengurangi poin sesuai SOP pembinaan.
                        </p>
                        <div class="flex items-center gap-2 flex-wrap pt-1">
                            <span class="text-xs font-bold text-gray-500">Peringkat Sekolah:</span>
                            <a href="{{ route('student-rewards.leaderboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-colors">
                                <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 4h9v5.5a4.5 4.5 0 11-9 0V4zM7.5 5H5a1 1 0 00-1 1v1.5a3.5 3.5 0 003.5 3.5M16.5 5H19a1 1 0 011 1v1.5a3.5 3.5 0 01-3.5 3.5M12 14v7M8 21h8"/></svg>
                                <span>Peringkat #{{ $stats['myRank'] ?? 1 }} dari {{ $stats['totalStudentsInLeaderboard'] ?? 0 }} Siswa</span>
                            </a>
                            <span class="text-xs font-bold text-gray-500 ml-2">Tahapan:</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black {{ $stageBadgeStyle }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ match($stageColor) { 'emerald', 'green' => 'bg-emerald-500', 'amber', 'yellow' => 'bg-amber-500', default => 'bg-rose-500' } }}"></span>
                                <span>{{ $sStage->name ?? ($sRem >= 70 ? 'Kategori I (Ringan / Aman)' : 'Kategori II (Sedang)') }}</span>
                            </span>
                        </div>
                    </div>

                    <!-- 4 Metric Pillars: Modal Awal, Reward, Terpotong, Poin Berjalan -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 shrink-0">
                        <!-- Modal Awal -->
                        <div class="bg-gray-50 rounded-2xl p-3 sm:p-4 text-center border border-gray-100">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-wider block">Modal Awal</span>
                            <span class="text-2xl sm:text-3xl font-black font-mono text-gray-900 mt-1 block">100</span>
                            <span class="text-[9px] font-bold text-gray-400 block mt-0.5">Poin Dasar</span>
                        </div>

                        <!-- Reward Diperoleh -->
                        <a href="{{ route('student.reward') }}" class="bg-amber-50 hover:bg-amber-100/70 transition-colors rounded-2xl p-3 sm:p-4 text-center border border-amber-200 block group" title="Lihat Riwayat Reward Saya">
                            <span class="text-[10px] font-black text-amber-700 uppercase tracking-wider block">Reward</span>
                            <span class="text-2xl sm:text-3xl font-black font-mono text-amber-600 mt-1 block">+{{ $stats['myRewardPoints'] ?? 0 }}</span>
                            <span class="text-[9px] font-bold text-amber-600 block mt-0.5 group-hover:underline">Apresiasi &rarr;</span>
                        </a>

                        <!-- Poin Terpotong -->
                        <a href="{{ route('student.pelanggaran') }}" class="bg-rose-50 hover:bg-rose-100/70 transition-colors rounded-2xl p-3 sm:p-4 text-center border border-rose-100 block group" title="Lihat Riwayat Pelanggaran">
                            <span class="text-[10px] font-black text-rose-600 uppercase tracking-wider block">Terpotong</span>
                            <span class="text-2xl sm:text-3xl font-black font-mono text-rose-600 mt-1 block">-{{ $sDeduct }}</span>
                            <span class="text-[9px] font-bold text-rose-500 block mt-0.5 group-hover:underline">Pelanggaran &rarr;</span>
                        </a>

                        <!-- Poin Berjalan (Net Total) -->
                        <div class="rounded-2xl p-3 sm:p-4 text-center border {{ $sRem >= 100 ? 'bg-gradient-to-b from-amber-50 to-emerald-50 border-emerald-300' : ($sRem >= 70 ? 'bg-emerald-50 border-emerald-200' : ($sRem >= 40 ? 'bg-amber-50 border-amber-200' : 'bg-rose-50 border-rose-200 animate-pulse')) }}">
                            <span class="text-[10px] font-black {{ $sRem >= 70 ? 'text-emerald-700' : ($sRem >= 40 ? 'text-amber-700' : 'text-rose-700') }} uppercase tracking-wider block">Poin Berjalan</span>
                            <span class="text-2xl sm:text-3xl font-black font-mono {{ $sRem >= 70 ? 'text-emerald-700' : ($sRem >= 40 ? 'text-amber-700' : 'text-rose-700') }} mt-1 block">{{ $sRem }}</span>
                            <span class="text-[9px] font-bold text-gray-500 block mt-0.5">Total Akumulasi</span>
                        </div>
                    </div>
                </div>

                <!-- Rumus & Link Leaderboard -->
                <div class="pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-gray-600">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-[11px] font-bold">Rumus Poin:</span>
                        <span class="font-mono text-[11px] bg-gray-100 px-2 py-0.5 rounded-md font-bold text-gray-700">100 (Modal) + {{ $stats['myRewardPoints'] ?? 0 }} (Reward) - {{ $sDeduct }} (Pelanggaran) = <span class="text-emerald-700 font-black">{{ $sRem }} Pts</span></span>
                    </div>
                    <div>
                        <a href="{{ route('student-rewards.leaderboard') }}" class="text-amber-700 hover:text-amber-800 font-black text-[11px] inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 4h9v5.5a4.5 4.5 0 11-9 0V4zM7.5 5H5a1 1 0 00-1 1v1.5a3.5 3.5 0 003.5 3.5M16.5 5H19a1 1 0 011 1v1.5a3.5 3.5 0 01-3.5 3.5M12 14v7M8 21h8"/></svg><span>Cek Posisi di Leaderboard Siswa</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Program Beasiswa & Bantuan Pendidikan Siswa -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 mb-6 border border-gray-100 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-2xl bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-black text-gray-900 tracking-tight">Program Beasiswa & Bantuan Pendidikan</h3>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-blue-100 text-blue-800 border border-blue-200">
                                    {{ $stats['myScholarshipsCount'] ?? 0 }} Program Aktif
                                </span>
                            </div>
                            <p class="text-[11px] text-gray-500 font-semibold mt-0.5">Informasi status beasiswa prestasi, bantuan sosial, dan keringanan pembiayaan sekolah Anda</p>
                        </div>
                    </div>

                    <a href="{{ route('student.beasiswa') }}" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700 rounded-xl text-xs font-black transition-all inline-flex items-center gap-1.5 self-start sm:self-auto">
                        <span>Detail Beasiswa Lengkap</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                @if(($stats['myScholarshipsCount'] ?? 0) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mb-2">
                        @foreach($stats['myScholarships'] as $sch)
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-50/50 to-indigo-50/30 border border-blue-100/80 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-2">
                                        <h4 class="font-black text-gray-900 text-xs line-clamp-1">{{ $sch->scholarship->name ?? 'Beasiswa Siswa' }}</h4>
                                        <span class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider bg-blue-100 text-blue-800 shrink-0">
                                            {{ $sch->assistance_type ?? 'Beasiswa' }}
                                        </span>
                                    </div>
                                    <p class="text-[10px] text-gray-500 mb-2 font-medium">
                                        TA {{ $sch->academicYear->name ?? '-' }} &bull; Ref: <span class="font-mono">{{ $sch->reference_number ?? '-' }}</span>
                                    </p>
                                </div>
                                <div class="pt-2 border-t border-blue-100/50 flex items-center justify-between">
                                    <span class="text-[10px] font-bold text-gray-400">Nominal:</span>
                                    <span class="text-sm font-black text-blue-700 font-mono">Rp {{ number_format($sch->amount ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-700">Belum Ada Program Beasiswa Terdaftar</p>
                                <p class="text-[11px] text-gray-400 font-medium">Tingkatkan terus prestasi akademik & poin kedisiplinan Anda untuk mendapatkan peluang beasiswa sekolah.</p>
                            </div>
                        </div>
                        <a href="{{ route('student.beasiswa') }}" class="px-3.5 py-1.5 bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold rounded-xl transition shrink-0">
                            Info & Ketentuan Beasiswa &rarr;
                        </a>
                    </div>
                @endif
            </div>

            <!-- Warning Alert jika poin turun di bawah 70 -->
            @if($sRem < 70)
                <div class="mb-6 p-4 rounded-3xl border {{ $isCritical ? 'bg-red-50 border-red-200 text-red-800' : ($sRem < 40 ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-amber-50 border-amber-200 text-amber-800') }} flex items-start gap-3.5 shadow-sm">
                    <div class="w-10 h-10 rounded-2xl bg-white shadow-sm flex items-center justify-center shrink-0 mt-0.5 {{ $isCritical ? 'text-red-600' : ($sRem < 40 ? 'text-rose-600' : 'text-amber-600') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div class="text-xs">
                        <p class="font-black text-sm mb-0.5">
                            {{ $isCritical ? 'Peringatan Kritis: Batas Toleransi Poin Habis!' : ($sRem < 40 ? 'Perhatian Khusus: Tahap Pembinaan Kategori III' : 'Pemberitahuan Pembinaan BK: Poin Berkurang (Kategori II)') }}
                        </p>
                        <p class="font-medium leading-relaxed opacity-95">
                            {{ $isCritical ? 'Sisa poin kedisiplinan Anda telah mencapai ' . $sRem . ' Pts. Segera hubungi Guru BK dan Wali Kelas untuk penanganan sidang pleno tata tertib.' : 'Sisa poin kedisiplinan Anda tersisa ' . $sRem . ' Pts dari modal 100 Pts. Mohon patuhi tata tertib dan ikuti bimbingan konseling yang telah dijadwalkan.' }}
                        </p>
                    </div>
                </div>
            @endif

            <!-- Three-Column History: Absensi, Reward & Prestasi, Pelanggaran -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- 1. Riwayat Absensi Terakhir -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-4 bg-emerald-500 rounded-full"></div>
                                <h3 class="text-sm sm:text-base font-black text-gray-900 tracking-tight">Absensi Terakhir</h3>
                            </div>
                            <a href="{{ route('student.absensi') }}" class="text-xs font-black text-purple-600 hover:text-purple-700 transition-colors">Lihat &rarr;</a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                        <th class="py-2.5 px-2">TANGGAL</th>
                                        <th class="py-2.5 px-2">METODE</th>
                                        <th class="py-2.5 px-2 text-right">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($recentAttendances as $att)
                                        @php
                                            $stCls = match(strtolower($att->status ?? '')) {
                                                'hadir' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'terlambat' => 'bg-orange-50 text-orange-700 border-orange-200',
                                                'izin' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'sakit' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                default => 'bg-rose-50 text-rose-700 border-rose-200',
                                            };
                                        @endphp
                                        <tr class="hover:bg-gray-50/60 transition-colors">
                                            <td class="py-2.5 px-2">
                                                <span class="font-bold text-gray-900 block">{{ \Carbon\Carbon::parse($att->date)->format('d M') }}</span>
                                                <span class="text-[10px] text-gray-400">{{ $att->check_in_time?->format('H:i') ?? '-' }}</span>
                                            </td>
                                            <td class="py-2.5 px-2">
                                                <span class="inline-flex px-1.5 py-0.5 rounded text-[9px] font-bold bg-gray-100 text-gray-600 uppercase">
                                                    {{ $att->source ?? 'RFID' }}
                                                </span>
                                            </td>
                                            <td class="py-2.5 px-2 text-right">
                                                <span class="inline-block px-2 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $stCls }}">
                                                    {{ $att->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-xs text-gray-400 font-semibold">
                                                Belum ada catatan absensi.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 2. Apresiasi Reward Terakhir -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-4 bg-amber-500 rounded-full"></div>
                                <h3 class="text-sm sm:text-base font-black text-gray-900 tracking-tight">Reward & Prestasi Saya</h3>
                            </div>
                            <a href="{{ route('student.reward') }}" class="text-xs font-black text-amber-700 hover:text-amber-800 transition-colors">Lihat &rarr;</a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                        <th class="py-2.5 px-2">TANGGAL</th>
                                        <th class="py-2.5 px-2">APRESIASI</th>
                                        <th class="py-2.5 px-2 text-right">POIN</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($stats['recentRewards'] ?? [] as $rw)
                                        <tr class="hover:bg-amber-50/50 transition-colors">
                                            <td class="py-2.5 px-2 whitespace-nowrap">
                                                <span class="font-bold text-gray-900 block">{{ \Carbon\Carbon::parse($rw->date)->format('d M') }}</span>
                                                <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($rw->date)->format('Y') }}</span>
                                            </td>
                                            <td class="py-2.5 px-2 max-w-[140px]">
                                                <span class="font-bold text-gray-900 block truncate" title="{{ $rw->category->name ?? 'Reward' }}">
                                                    {{ $rw->category->name ?? 'Reward' }}
                                                </span>
                                                <span class="text-[10px] text-gray-400 block truncate">{{ $rw->notes ?? '-' }}</span>
                                            </td>
                                            <td class="py-2.5 px-2 text-right whitespace-nowrap">
                                                <span class="text-xs font-black text-amber-600 block">+{{ $rw->point_awarded ?? 0 }} pts</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-xs font-bold text-gray-400">
                                                <div class="flex flex-col items-center justify-center">
                                                    <svg class="w-6 h-6 text-amber-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                                    <span>Belum Ada Reward</span>
                                                    <p class="text-[10px] text-gray-400 font-medium mt-0.5">Tingkatkan prestasi & kebaikan!</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- 3. Riwayat Pelanggaran & Catatan Disiplin Terakhir -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-4 bg-rose-500 rounded-full"></div>
                                <h3 class="text-sm sm:text-base font-black text-gray-900 tracking-tight">Catatan Pelanggaran</h3>
                            </div>
                            <a href="{{ route('student.pelanggaran') }}" class="text-xs font-black text-purple-600 hover:text-purple-700 transition-colors">Lihat &rarr;</a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                        <th class="py-2.5 px-2">TANGGAL</th>
                                        <th class="py-2.5 px-2">KASUS</th>
                                        <th class="py-2.5 px-2 text-right">POIN</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($recentViolations as $v)
                                        <tr class="hover:bg-rose-50/50 transition-colors">
                                            <td class="py-2.5 px-2 whitespace-nowrap">
                                                <span class="font-bold text-gray-900 block">{{ \Carbon\Carbon::parse($v->date)->format('d M') }}</span>
                                                <span class="text-[10px] text-gray-400">{{ ucfirst($v->status ?? 'Tercatat') }}</span>
                                            </td>
                                            <td class="py-2.5 px-2 max-w-[140px]">
                                                <span class="font-bold text-gray-900 block truncate" title="{{ $v->category->name ?? '-' }}">{{ $v->category->name ?? '-' }}</span>
                                                <span class="text-[10px] text-gray-400 block truncate">{{ $v->description ?? 'Tidak ada catatan' }}</span>
                                            </td>
                                            <td class="py-2.5 px-2 text-right whitespace-nowrap">
                                                <span class="text-xs font-black text-rose-600 block">-{{ $v->point_deducted ?? 0 }} pts</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-xs font-bold text-emerald-600">
                                                <div class="flex flex-col items-center justify-center">
                                                    <svg class="w-6 h-6 text-emerald-500 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <span>Tertib &bull; 0 Pelanggaran</span>
                                                    <p class="text-[10px] text-gray-400 font-medium mt-0.5">Pertahankan disiplin positif Anda!</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leaderboard 10 Siswa Teratas (Prestasi & Teladan) di Paling Bawah Siswa View -->
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-100 shadow-sm mb-8 overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3 pb-3 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.5 4h9v5.5a4.5 4.5 0 11-9 0V4zM7.5 5H5a1 1 0 00-1 1v1.5a3.5 3.5 0 003.5 3.5M16.5 5H19a1 1 0 011 1v1.5a3.5 3.5 0 01-3.5 3.5M12 14v7M8 21h8"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base font-black text-gray-900 tracking-tight leading-snug">Leaderboard 10 Siswa Teratas</h2>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-amber-100 text-amber-800 border border-amber-200">
                                    Prestasi Sekolah
                                </span>
                            </div>
                            <p class="text-[11px] text-gray-500 font-semibold mt-0.5">Peringkat 10 siswa dengan akumulasi poin kedisiplinan dan apresiasi reward tertinggi</p>
                        </div>
                    </div>

                    <a href="{{ route('student-rewards.leaderboard') }}" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 rounded-xl text-xs font-black transition-all inline-flex items-center gap-1.5 self-start sm:self-auto">
                        <span>Buka Leaderboard Lengkap</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <!-- Table Leaderboard Top 10 (3 Kolom, Zebra Strip, Baris Rapat, Tanpa Icon Inisial) -->
                <div class="overflow-x-auto -mx-5 sm:-mx-6 px-5 sm:px-6">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50/80">
                            <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                <th class="py-2 px-3 w-16 text-center">PERINGKAT</th>
                                <th class="py-2 px-3">NAMA SISWA</th>
                                <th class="py-2 px-3 text-right w-36">TOTAL POIN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topStudentsLeaderboard as $index => $sp)
                                @php
                                    $rank = $index + 1;
                                    $rowStudent = $sp->student;
                                    $isMe = ($rowStudent?->id ?? null) && ($student?->id ?? null) && ($rowStudent->id === $student->id);
                                @endphp
                                <tr class="{{ $isMe ? 'bg-amber-50/90 font-bold' : ($loop->odd ? 'bg-slate-50/70' : 'bg-white') }} hover:bg-amber-50/60 transition-colors border-b border-gray-100/60">
                                    <td class="py-1.5 px-3 text-center">
                                        @if($rank === 1)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-amber-600 text-xs">
                                                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z"/></svg>
                                                <span>1</span>
                                            </span>
                                        @elseif($rank === 2)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-slate-500 text-xs">
                                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>2</span>
                                            </span>
                                        @elseif($rank === 3)
                                            <span class="inline-flex items-center justify-center gap-1 font-black text-amber-700 text-xs">
                                                <svg class="w-4 h-4 text-amber-700 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                                                <span>3</span>
                                            </span>
                                        @else
                                            <span class="font-bold text-gray-600 text-xs font-mono">#{{ $rank }}</span>
                                        @endif
                                    </td>
                                    <td class="py-1.5 px-3">
                                        <div class="flex items-center gap-2">
                                            <span class="font-extrabold text-gray-900 truncate {{ $isMe ? 'text-amber-900' : '' }}">{{ $rowStudent?->full_name ?? 'Siswa' }}</span>
                                            @if($isMe)
                                                <span class="px-1.5 py-0.5 bg-amber-200 text-amber-900 rounded text-[9px] font-black uppercase tracking-wider">Anda</span>
                                            @endif
                                            @if($rowStudent?->classRoom?->name)
                                                <span class="text-[10px] font-semibold text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded">
                                                    {{ $rowStudent->classRoom->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-1.5 px-3 text-right">
                                        <span class="font-mono font-black text-emerald-700 text-xs">{{ $sp->remaining_point ?? 100 }}</span>
                                        <span class="text-[10px] text-gray-400 font-medium">pts</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-6 text-gray-400 text-xs font-semibold">
                                        Belum ada data leaderboard siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- â•â•â•â•â•â•â• BK DASHBOARD â•â•â•â•â•â•â• --}}
        @if($roleName === 'bk')
            <!-- Status Poin Kedisiplinan Siswa (BK View) -->
            <div class="bg-gradient-to-r from-teal-900 to-slate-900 text-white rounded-3xl p-4 sm:p-5 mb-6 shadow-sm relative overflow-hidden">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-white/10 text-emerald-400 flex items-center justify-center font-black shrink-0 border border-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm sm:text-base font-black tracking-tight">Status Poin Disiplin & Pembinaan BK</h3>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">TA Aktif</span>
                            </div>
                            <p class="text-[11px] font-medium text-slate-300 mt-0.5">Pantau siswa berdasarkan sisa poin dari modal 100 poin dan penanganan SOP Pembinaan.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 shrink-0">
                        <a href="{{ route('students.index') }}" class="bg-white/10 hover:bg-white/15 transition-colors rounded-2xl px-3 py-2 border border-white/10 text-center block">
                            <span class="text-[9.5px] font-black uppercase text-emerald-300 block">Kategori I</span>
                            <span class="text-base sm:text-lg font-black font-mono text-white">{{ $stats['disciplinePoints']['safe'] ?? 0 }}</span>
                            <span class="text-[9px] font-bold text-slate-400 block">&ge; 70 Pts</span>
                        </a>
                        <a href="{{ route('students.index') }}" class="bg-white/10 hover:bg-white/15 transition-colors rounded-2xl px-3 py-2 border border-white/10 text-center block">
                            <span class="text-[9.5px] font-black uppercase text-amber-300 block">Kategori II (BK)</span>
                            <span class="text-base sm:text-lg font-black font-mono text-white">{{ $stats['disciplinePoints']['warning'] ?? 0 }}</span>
                            <span class="text-[9px] font-bold text-slate-400 block">40-69 Pts</span>
                        </a>
                        <a href="{{ route('students.index') }}" class="bg-white/10 hover:bg-white/15 transition-colors rounded-2xl px-3 py-2 border border-white/10 text-center block">
                            <span class="text-[9.5px] font-black uppercase text-rose-300 block">Kategori III</span>
                            <span class="text-base sm:text-lg font-black font-mono text-white">{{ $stats['disciplinePoints']['danger'] ?? 0 }}</span>
                            <span class="text-[9px] font-bold text-slate-400 block">1-39 Pts</span>
                        </a>
                        <a href="{{ route('students.index') }}" class="bg-white/10 hover:bg-white/15 transition-colors rounded-2xl px-3 py-2 border border-white/10 text-center block">
                            <span class="text-[9.5px] font-black uppercase text-red-400 block">Kritis / DO</span>
                            <span class="text-base sm:text-lg font-black font-mono text-white {{ ($stats['disciplinePoints']['critical'] ?? 0) > 0 ? 'text-red-400 animate-pulse' : '' }}">{{ $stats['disciplinePoints']['critical'] ?? 0 }}</span>
                            <span class="text-[9px] font-bold text-slate-400 block">&le; 0 Pts</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                <!-- Siswa Card -->
                <a href="{{ route('students.index') }}" class="bg-orange-50 p-4 rounded-2xl shadow-sm border border-orange-100 flex flex-col justify-between hover:shadow-md hover:border-orange-300 transition-all group">
                    <div class="w-10 h-10 bg-white rounded-[12px] flex items-center justify-center text-orange-600 shadow-sm shadow-orange-100 mb-3 shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-orange-950 tracking-tight leading-none mb-1">{{ $stats['students'] ?? 0 }}</p>
                        <p class="text-[9px] font-bold text-orange-700/70 uppercase tracking-wider leading-tight">Total Siswa</p>
                    </div>
                </a>
                
                <!-- Pelanggaran Card -->
                <div class="bg-rose-50 p-4 rounded-2xl shadow-sm border border-rose-100 flex flex-col justify-between">
                    <div class="w-10 h-10 bg-white rounded-[12px] flex items-center justify-center text-rose-600 shadow-sm shadow-rose-100 mb-3 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-rose-950 tracking-tight leading-none mb-1">{{ $stats['totalViolations'] ?? 0 }}</p>
                        <p class="text-[9px] font-bold text-rose-700/70 uppercase tracking-wider leading-tight">Total Pelanggaran</p>
                    </div>
                </div>
                
                <!-- Sanksi Card -->
                <a href="{{ route('sanctions.index') }}" class="bg-amber-50 p-4 rounded-2xl shadow-sm border border-amber-100 hover:shadow-md hover:border-amber-300 transition-all group flex flex-col justify-between">
                    <div class="w-10 h-10 bg-white rounded-[12px] flex items-center justify-center text-amber-600 shadow-sm shadow-amber-100 mb-3 shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-amber-950 tracking-tight leading-none mb-1">{{ $stats['pendingSanctions'] ?? 0 }}</p>
                        <p class="text-[9px] font-bold text-amber-700/70 uppercase tracking-wider leading-tight">Pembinaan Diproses</p>
                    </div>
                </a>
                
                <a href="{{ route('class-rooms.index') }}" class="bg-emerald-50 p-4 rounded-2xl shadow-sm border border-emerald-100 flex flex-col justify-between hover:shadow-md hover:border-emerald-300 transition-all group">
                    <div class="w-10 h-10 bg-white rounded-[12px] flex items-center justify-center text-emerald-600 shadow-sm shadow-emerald-100 mb-3 shrink-0 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-emerald-950 tracking-tight leading-none mb-1">{{ $stats['classes'] ?? 0 }}</p>
                        <p class="text-[9px] font-bold text-emerald-700/70 uppercase tracking-wider leading-tight">Total Rombel</p>
                    </div>
                </a>
            </div>

            <!-- Aksi Cepat BK -->
            <div class="flex justify-between items-end mb-3">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-teal-500 rounded-full"></div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Aksi Cepat</h3>
                </div>
            </div>
            <div class="grid grid-cols-1 mb-6">
                <a href="{{ route('home-visits.create') }}" class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-teal-200 transition-all group flex items-center gap-4">
                    <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center text-teal-600 border border-teal-100 group-hover:scale-105 transition-transform shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-black text-gray-900 leading-tight">Buat Rencana Kunjungan</p>
                        <p class="text-[10px] font-bold text-gray-500 mt-0.5">Jadwalkan kunjungan atau sesi konseling</p>
                    </div>
                </a>
            </div>
        @endif

        {{-- â•â•â•â•â•â•â• PARENT DASHBOARD â•â•â•â•â•â•â• --}}
        @if($roleName === 'parent')
            @if(isset($stats['children']) && $stats['children']->count())
                <div class="mb-6">
                    <h3 class="text-base font-black text-gray-900 tracking-tight mb-3">Anak Anda</h3>
                    <div class="space-y-3">
                        @foreach($stats['children'] as $child)
                            @php
                                $cPoint = $child->currentPoint;
                                $cRem = $cPoint?->remaining_point ?? 100;
                                $cStage = $cPoint?->stage;
                            @endphp
                            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center shrink-0 overflow-hidden ring-2 ring-blue-50">
                                        @if(!empty($child->photo_path))
                                            <img src="{{ asset('storage/' . $child->photo_path) }}" alt="{{ $child->full_name }}" class="w-full h-full object-cover rounded-full">
                                        @elseif($child->user?->avatar_url)
                                            <img src="{{ asset($child->user->avatar_url) }}" alt="Avatar" class="w-full h-full object-cover rounded-full">
                                        @else
                                            <span class="font-bold text-blue-700 text-sm">{{ strtoupper(substr($child->full_name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-black text-gray-900 truncate">{{ $child->full_name }}</p>
                                        <p class="text-[10px] font-bold text-gray-400">Kelas: {{ $child->classRoom->name ?? '-' }} &bull; NIS: {{ $child->nis ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-xs font-black border {{ $cRem >= 70 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($cRem >= 40 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-rose-50 text-rose-800 border-rose-200') }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $cRem >= 70 ? 'bg-emerald-500' : ($cRem >= 40 ? 'bg-amber-500' : 'bg-rose-500') }}"></span>
                                        <span>Sisa: {{ $cRem }} Pts</span>
                                    </span>
                                    <p class="text-[9px] font-bold text-gray-400 mt-0.5">{{ $cStage->name ?? ($cRem >= 70 ? 'Kategori I' : ($cRem >= 40 ? 'Kategori II' : 'Kategori III')) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-6">
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <p class="text-2xl font-black text-rose-600">{{ $stats['childrenViolations'] ?? 0 }}</p>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-1">Pelanggaran</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <p class="text-2xl font-black text-amber-600">{{ $stats['childrenSanctions'] ?? 0 }}</p>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-1">Pembinaan Aktif</p>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm mb-6">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400">Belum ada data anak yang terhubung.</p>
                </div>
            @endif
        @endif

        {{-- â•â•â•â•â•â•â• RECENT DATA (bk only; admin handled above) --}}
        @if($roleName === 'bk')

            <!-- Today's Attendance -->
            <div class="flex justify-between items-end mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-emerald-500 rounded-full"></div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Absensi Hari Ini</h3>
                </div>
                <a href="{{ route('attendances.index') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 transition-colors">Lihat Semua</a>
            </div>

            @if($recentAttendances->isEmpty())
                <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm mb-6">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400">Belum ada data absensi hari ini.</p>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Siswa</th>
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Kelas</th>
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($recentAttendances as $att)
                                <tr class="hover:bg-purple-50/30 transition-colors">
                                    <td class="py-3 px-5">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                                                <span class="text-blue-700 font-black text-[10px]">{{ strtoupper(substr($att->student->full_name ?? '?', 0, 1)) }}</span>
                                            </div>
                                            <span class="text-xs font-black text-gray-900">{{ $att->student->full_name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-[11px] font-bold text-gray-500">{{ $att->classRoom->name ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 px-5">
                                        @php
                                            $sc = match(strtolower($att->status)) {
                                                'hadir' => 'bg-emerald-100 text-emerald-700',
                                                'sakit' => 'bg-amber-100 text-amber-700',
                                                'izin' => 'bg-blue-100 text-blue-700',
                                                'alpa' => 'bg-red-100 text-red-700',
                                                'terlambat' => 'bg-orange-100 text-orange-700',
                                                default => 'bg-gray-100 text-gray-700'
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wide {{ $sc }}">{{ $att->status }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Recent Violations -->
            <div class="flex justify-between items-end mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-red-500 rounded-full"></div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Pelanggaran Terakhir</h3>
                </div>
                <a href="{{ route('violations.index') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 transition-colors">Lihat Semua</a>
            </div>

            @if($recentViolations->isEmpty())
                <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm mb-6">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400">Tidak ada pelanggaran tercatat.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-0 mb-6 border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
                    @foreach($recentViolations as $v)
                        <div class="p-3 {{ $loop->even ? 'bg-slate-50/70' : 'bg-white' }}">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="text-xs font-black text-gray-900 leading-tight line-clamp-1">{{ $v->student->full_name ?? '-' }}</h4>
                                    <p class="text-[10px] font-bold text-gray-500 mt-0.5">{{ optional($v->student->classRoom)->name ?? '-' }}</p>
                                </div>
                                <span class="px-2 py-1 bg-red-100 text-red-600 rounded-lg text-[10px] font-black shrink-0">-{{ $v->point_deducted ?? 0 }} pts</span>
                            </div>
                            <div class="pt-2 border-t {{ $loop->even ? 'border-gray-200' : 'border-gray-100' }} flex justify-between items-center">
                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[9px] font-black bg-purple-50 text-purple-700 border border-purple-100/50 uppercase tracking-widest line-clamp-1">
                                    {{ $v->category->name ?? '-' }}
                                </span>
                                <p class="text-[10px] font-bold text-gray-400 shrink-0">{{ $v->date->format('d M Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        {{-- â•â•â•â•â•â•â• KUNJUNGAN RUMAH (bk only; admin handled above) â•â•â•â•â•â•â• --}}
        @if($roleName === 'bk')
            <div x-data="{ tab: 'direncanakan' }" class="mb-6">
                <div class="flex justify-between items-end mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-4 bg-teal-500 rounded-full"></div>
                        <h3 class="text-base font-black text-gray-900 tracking-tight">Kunjungan Rumah</h3>
                    </div>
                    <a href="{{ route('home-visits.index') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 transition-colors">Lihat Semua</a>
                </div>
                
                <div class="flex gap-2 mb-3">
                    <button @click="tab = 'direncanakan'" :class="tab === 'direncanakan' ? 'bg-teal-500 text-white shadow-md shadow-teal-500/20' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'" class="px-4 py-2 rounded-full text-xs font-bold transition-all">Rencana</button>
                    <button @click="tab = 'dilaksanakan'" :class="tab === 'dilaksanakan' ? 'bg-teal-500 text-white shadow-md shadow-teal-500/20' : 'bg-gray-100 text-gray-500 hover:bg-gray-200'" class="px-4 py-2 rounded-full text-xs font-bold transition-all">Terlaksana</button>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="divide-y divide-gray-100">
                        @php
                            $rencana = $recentHomeVisits->where('status', 'direncanakan')->take(5);
                            $terlaksana = $recentHomeVisits->where('status', 'dilaksanakan')->take(5);
                        @endphp

                        <!-- Tab Rencana -->
                        <div x-show="tab === 'direncanakan'">
                            @if($rencana->isEmpty())
                                <div class="p-8 text-center">
                                    <p class="text-xs font-bold text-gray-400">Tidak ada rencana kunjungan.</p>
                                </div>
                            @else
                                @foreach($rencana as $hv)
                                    <a href="{{ route('home-visits.index') }}" class="px-4 py-3 flex items-center justify-between hover:bg-teal-50/30 transition-colors cursor-pointer block">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-black text-gray-900">{{ $hv->student->full_name ?? '-' }}</p>
                                                <p class="text-[10px] font-bold text-gray-500">{{ $hv->student->classRoom->name ?? '-' }} &bull; {{ \Carbon\Carbon::parse($hv->planned_date)->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-orange-100 text-orange-700">Rencana</span>
                                    </a>
                                @endforeach
                            @endif
                        </div>

                        <!-- Tab Terlaksana -->
                        <div x-show="tab === 'dilaksanakan'" style="display: none;">
                            @if($terlaksana->isEmpty())
                                <div class="p-8 text-center">
                                    <p class="text-xs font-bold text-gray-400">Belum ada kunjungan terlaksana.</p>
                                </div>
                            @else
                                @foreach($terlaksana as $hv)
                                    <a href="{{ route('home-visits.index') }}" class="px-4 py-3 flex items-center justify-between hover:bg-teal-50/30 transition-colors cursor-pointer block">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-black text-gray-900">{{ $hv->student->full_name ?? '-' }}</p>
                                                <p class="text-[10px] font-bold text-gray-500">{{ $hv->student->classRoom->name ?? '-' }} &bull; {{ \Carbon\Carbon::parse($hv->visit_date)->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-700">Selesai</span>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- â•â•â•â•â•â•â• PARENT recent data â•â•â•â•â•â•â• --}}
        @if($roleName === 'parent')
            @if($recentViolations->isNotEmpty())
                <div class="flex justify-between items-end mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-4 bg-red-500 rounded-full"></div>
                        <h3 class="text-base font-black text-gray-900 tracking-tight">Pelanggaran Anak</h3>
                    </div>
                    <a href="{{ route('violations.index') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 transition-colors">Lihat Semua</a>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Tanggal</th>
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Siswa</th>
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Kategori</th>
                                <th class="py-3 px-5 text-right text-[10px] font-black text-gray-500 uppercase tracking-widest">Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($recentViolations as $v)
                                <tr class="hover:bg-purple-50/30 transition-colors">
                                    <td class="py-3 px-5">
                                        <span class="text-[11px] font-black text-gray-900">{{ $v->date->format('d M') }}</span>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-xs font-black text-gray-900">{{ $v->student->full_name ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-[11px] font-bold text-gray-500">{{ $v->category->name ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 px-5 text-right">
                                        <span class="text-xs font-black text-red-600">-{{ $v->point_deducted ?? 0 }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif

        <!-- LOGOUT BOTTOM SHEET MODAL -->
        <div x-show="showLogoutModal" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center pointer-events-none">
            <!-- Overlay -->
            <div x-show="showLogoutModal" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                 @click="showLogoutModal = false" 
                 class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm pointer-events-auto"></div>
                 
            <!-- Modal Content -->
            <div x-show="showLogoutModal" 
                 x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:opacity-0" x-transition:enter-end="translate-y-0 sm:opacity-100" 
                 x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:opacity-0" 
                 class="relative w-full max-w-sm bg-white rounded-t-[2rem] sm:rounded-[2rem] p-6 pb-8 sm:pb-6 shadow-2xl pointer-events-auto">
                
                <!-- Pull indicator for mobile -->
                <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>
                
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-2">Keluar Aplikasi?</h3>
                    <p class="text-sm font-medium text-gray-500 mb-8">Anda harus login kembali untuk masuk ke sistem.</p>
                    
                    <div class="w-full flex gap-3">
                        <button type="button" @click="showLogoutModal = false" class="flex-1 py-3.5 px-4 rounded-xl bg-gray-100 text-gray-700 font-bold text-sm hover:bg-gray-200 transition-colors">Batal</button>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-red-500 text-white font-bold text-sm hover:bg-red-600 transition-colors shadow-lg shadow-red-500/30">Ya, Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- NOTIFICATION OFFCANVAS / BOTTOM SHEET -->
        <div x-show="showNotifPanel" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-stretch justify-end pointer-events-none">
            <!-- Overlay -->
            <div x-show="showNotifPanel" 
                 x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                 @click="showNotifPanel = false" 
                 class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm pointer-events-auto"></div>
                 
            <!-- Panel Content -->
            <div x-show="showNotifPanel" 
                 x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-0 sm:translate-x-full" x-transition:enter-end="translate-y-0 sm:translate-x-0" 
                 x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:translate-x-0" x-transition:leave-end="translate-y-full sm:translate-y-0 sm:translate-x-full" 
                 class="relative w-full sm:w-[400px] h-[85vh] sm:h-full bg-white sm:rounded-none rounded-t-[2rem] shadow-2xl pointer-events-auto flex flex-col">
                
                <!-- Header -->
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between shrink-0">
                    <div class="flex flex-col">
                        <div class="w-12 h-1.5 bg-gray-200 rounded-full mb-3 mx-auto sm:hidden"></div>
                        <h3 class="text-lg font-black text-gray-900 flex items-center gap-2">
                            Notifikasi
                            @if($unreadCount > 0)
                                <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $unreadCount }} Baru</span>
                            @endif
                        </h3>
                    </div>
                    <button type="button" @click="showNotifPanel = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 mt-2 sm:mt-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Body (List Notifikasi) -->
                <div class="flex-1 overflow-y-auto p-4 flex flex-col gap-3">
                    @forelse($latestNotifs as $notif)
                        <div class="p-4 rounded-2xl border {{ $notif->is_read ? 'bg-white border-gray-100' : 'bg-teal-50/50 border-teal-100' }} flex gap-4 transition-colors">
                            <div class="shrink-0 w-10 h-10 rounded-full flex items-center justify-center {{ $notif->type === 'sanksi' || $notif->type === 'sanksi_baru' ? 'bg-red-100 text-red-500' : 'bg-teal-100 text-teal-600' }}">
                                @if($notif->type === 'sanksi' || $notif->type === 'sanksi_baru')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-gray-900 mb-1 {{ !$notif->is_read ? 'text-teal-900' : '' }}">{{ $notif->title }}</h4>
                                <p class="text-xs font-medium text-gray-500 mb-2 leading-relaxed">{{ $notif->body }}</p>
                                <span class="text-[10px] font-bold text-gray-400">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-sm font-bold text-gray-500">Belum ada notifikasi.</p>
                        </div>
                    @endforelse
                </div>
                
                <!-- Footer -->
                @if($latestNotifs->count() > 0)
                <div class="p-4 border-t border-gray-100 shrink-0">
                    <button type="button" class="w-full py-3.5 bg-gray-900 text-white font-bold text-sm rounded-xl hover:bg-gray-800 transition-colors shadow-lg shadow-gray-900/20">
                        Tandai Semua Dibaca
                    </button>
                </div>
                @endif
            </div>
        </div>

    </div>

    @if(in_array($roleName, ['teacher', 'Wakasis', 'walikelas', 'Guru Piket']))
        @push('scripts')
        <script>
            (function () {
                const checkInTs = {{ $checkInTs ?? 'null' }};
                const checkOutTs = {{ $checkOutTs ?? 'null' }};
                const target = {{ $targetMinutes }};
                const jamDatang = document.getElementById('kinerja-jam-datang');
                const jamPulang = document.getElementById('kinerja-jam-pulang');
                const menitEl = document.getElementById('kinerja-menit');
                const pctEl = document.getElementById('kinerja-pct');

                const fmt = ts => ts
                    ? new Date(ts * 1000).toLocaleTimeString('id-ID', { hour12: false })
                    : '--:--:--';

                if (jamDatang) { jamDatang.textContent = fmt(checkInTs); }
                if (jamPulang) { jamPulang.textContent = fmt(checkOutTs); }

                function update() {
                    const worked = checkInTs
                        ? Math.min(target, Math.floor(((checkOutTs || Date.now() / 1000) - checkInTs) / 60))
                        : 0;
                    if (menitEl) { menitEl.textContent = worked; }
                    if (pctEl) { pctEl.textContent = Math.min(100, Math.round(worked / target * 100)); }
                }

                update();
                if (checkInTs && !checkOutTs) {
                    setInterval(update, 30000);
                }
            })();
        </script>
        @endpush
    @endif
</x-app-layout>

