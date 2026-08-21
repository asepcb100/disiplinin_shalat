<x-app-layout>
    @php
        $unreadCount = auth()->user()->notifications()->where('is_read', false)->count();
        $latestNotifs = auth()->user()->notifications()->latest()->take(5)->get();
    @endphp
    <div class="p-5 pt-4" x-data="{ showLogoutModal: false, showNotifPanel: false }">

        <!-- Header Navbar (KosKu Style) -->
        <div class="flex items-center justify-between mb-6">
<!-- Logo -->
            <div class="text-2xl font-black tracking-tighter">
                <span class="text-orange-500">Disiplin</span><span class="text-teal-500">.in</span>
            </div>
            
            <div class="flex items-center gap-2">
                <!-- Academic Year Label -->
                @if(isset($stats['activeAcademic']) && $stats['activeAcademic'])
                <div class="flex items-center gap-1.5 px-3 py-1.5 bg-teal-50 rounded-full text-[10px] font-bold text-teal-700 border border-teal-100/60">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    TA {{ $stats['activeAcademic']->year_label }} &bull; Sem {{ $stats['activeAcademic']->semester }}
                </div>
                @endif
                
                <!-- Logout Trigger Button -->
                <button type="button" @click="showLogoutModal = true" class="w-8 h-8 rounded-[10px] border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </div>
        </div>

        @if(!in_array($roleName, ['teacher', 'Wakasis', 'walikelas', 'Guru Piket', 'student']))
        <!-- Profile & Actions -->
        <div class="flex items-center justify-between mb-8">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full border-[1.5px] border-gray-800 flex items-center justify-center bg-white shrink-0">
                    <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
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

        {{-- ═══════ ADMIN DASHBOARD ═══════ --}}
        @if($roleName === 'admin')
            <div class="flex items-center justify-between mb-4 mt-2">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Ringkasan Data</h3>
                <a href="{{ route('master') }}" class="text-xs font-bold text-orange-500 hover:text-orange-600">Lihat Semua</a>
            </div>

            <!-- Stats Grid Container -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                
                <!-- Guru Card -->
                <a href="{{ route('teachers.index') }}" class="bg-[#f0fdf4] border border-[#bbf7d0] rounded-2xl p-4 flex flex-col justify-between hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs font-semibold text-[#064e3b]">Total Guru</span>
                        <div class="w-7 h-7 rounded-full bg-[#10b981] flex items-center justify-center text-white shrink-0 group-hover:scale-105 transition-transform shadow-sm shadow-[#10b981]/40">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-3xl font-black text-[#064e3b] mb-4 mt-1 leading-none">{{ $stats['teachers'] ?? 0 }}</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-[#047857]">Aktif</span>
                        <svg class="w-12 h-3 text-[#10b981]" viewBox="0 0 40 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="0,10 10,6 20,8 30,2 40,0" /></svg>
                    </div>
                </a>

                <!-- Siswa Card -->
                <a href="{{ route('students.index') }}" class="bg-[#fffbeb] border border-[#fde68a] rounded-2xl p-4 flex flex-col justify-between hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs font-semibold text-[#78350f]">Total Siswa</span>
                        <div class="w-7 h-7 rounded-full bg-[#f59e0b] flex items-center justify-center text-white shrink-0 group-hover:scale-105 transition-transform shadow-sm shadow-[#f59e0b]/40">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-3xl font-black text-[#78350f] mb-4 mt-1 leading-none">{{ $stats['students'] ?? 0 }}</h3>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold text-[#b45309]">Aktif</span>
                        <div class="h-1 flex-1 rounded-full bg-[#fde68a] overflow-hidden"><div class="h-full bg-[#f59e0b] w-full"></div></div>
                    </div>
                </a>

                <!-- Kelas Card -->
                <a href="{{ route('class-rooms.index') }}" class="bg-[#eff6ff] border border-[#bfdbfe] rounded-2xl p-4 flex flex-col justify-between hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs font-semibold text-[#1e3a8a]">Total Kelas</span>
                        <div class="w-7 h-7 rounded-full bg-[#3b82f6] flex items-center justify-center text-white shrink-0 group-hover:scale-105 transition-transform shadow-sm shadow-[#3b82f6]/40">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-3xl font-black text-[#1e3a8a] mb-4 mt-1 leading-none">{{ $stats['classes'] ?? 0 }}</h3>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold text-[#1d4ed8]">Aktif</span>
                        <div class="h-1 flex-1 rounded-full bg-[#bfdbfe] overflow-hidden"><div class="h-full bg-[#3b82f6] w-full"></div></div>
                    </div>
                </a>

                <!-- Sanksi Card -->
                <a href="{{ route('sanctions.index') }}" class="bg-[#fff1f2] border border-[#fecdd3] rounded-2xl p-4 flex flex-col justify-between hover:shadow-md transition-shadow group">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs font-semibold text-[#881337]">Pembinaan</span>
                        <div class="w-7 h-7 rounded-full bg-[#f43f5e] flex items-center justify-center text-white shrink-0 group-hover:scale-105 transition-transform shadow-sm shadow-[#f43f5e]/40">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-3xl font-black text-[#881337] mb-4 mt-1 leading-none">{{ $stats['sanctions'] ?? 0 }}</h3>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold text-[#be123c]">Total</span>
                        <div class="h-1 flex-1 rounded-full bg-[#fecdd3] overflow-hidden"><div class="h-full bg-[#f43f5e] w-full"></div></div>
                    </div>
                </a>
            </div>

            <div class="flex justify-between items-end mb-4 mt-6">
                <h3 class="text-base font-black text-gray-900 tracking-tight">Fitur pilihan kamu</h3>
                <a href="{{ route('master') }}" class="text-[11px] font-bold text-orange-500 hover:text-orange-600 transition-colors">Fitur Lainnya</a>
            </div>
            <div class="grid grid-cols-4 gap-2 mb-8">
                <a href="{{ route('schedules.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-teal-100 rounded-[1rem] flex items-center justify-center text-teal-600 shadow-sm group-hover:scale-105 transition-transform border border-teal-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Jadwal</span>
                </a>
                <a href="{{ route('attendances.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-emerald-100 rounded-[1rem] flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-105 transition-transform border border-emerald-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Absensi</span>
                </a>
                <a href="{{ route('violations.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-rose-100 rounded-[1rem] flex items-center justify-center text-rose-500 shadow-sm group-hover:scale-105 transition-transform border border-rose-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Pelanggaran</span>
                </a>
                <a href="{{ route('sanctions.index') }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                    <div class="w-14 h-14 bg-amber-100 rounded-[1rem] flex items-center justify-center text-amber-600 shadow-sm group-hover:scale-105 transition-transform border border-amber-200/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-gray-600">Pembinaan</span>
                </a>
            </div>
        @endif

        {{-- ═══════ TEACHER DASHBOARD (SIKEPO STYLE) ═══════ --}}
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
                <div class="mb-4">
                    <h1 class="text-[28px] font-black text-slate-800 leading-tight uppercase max-w-[70%] break-words">{{ $user->name }}</h1>
                    <p class="text-sm font-semibold text-slate-500 mt-1">
                        {!! !empty($userRoles) ? implode(' &bull; ', $userRoles) : 'Guru' !!}
                    </p>
                    <div class="inline-flex items-center gap-2 mt-3 bg-white/40 px-3 py-1.5 rounded-full border border-white/60 shadow-sm backdrop-blur-sm">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="text-xs font-bold text-slate-700">{{ $user->teacher?->employee_number ?? 'NIP Belum Diatur' }}</span>
                    </div>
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
                <div class="grid grid-cols-4 gap-y-6 gap-x-2">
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
        @endif

        {{-- ═══════ STUDENT DASHBOARD ═══════ --}}
        @if($roleName === 'student')
            @php
                $summary = $stats['attendanceSummary'] ?? [];
                $sTodaySchedule = $stats['todaySchedule'] ?? collect();
            @endphp

            @php
                $todayRule = $stats['todayRule'] ?? null;
                $todayAtt = $stats['todayAttendance'] ?? null;

                $targetMinutes = 420; // Default 7 jam
                $checkInTs = $todayAtt?->check_in_time?->timestamp;
                $checkOutTs = $todayAtt?->check_out_time?->timestamp;
                $workedMinutes = $checkInTs ? min($targetMinutes, max(0, (int) floor((($checkOutTs ?? time()) - $checkInTs) / 60))) : 0;
                $kinerjaPct = min(100, (int) round($workedMinutes / $targetMinutes * 100));
            @endphp

            <!-- SIKEPO Style Header for Student -->
            <div class="mb-6 -mt-2">
                <div class="mb-4">
                    <h1 class="text-[28px] font-black text-slate-800 leading-tight uppercase max-w-[70%] break-words">{{ $user->name }}</h1>
                    <p class="text-sm font-semibold text-slate-500 mt-1">
                        {{ $user->student?->classRoom?->name ?? 'Siswa' }}
                    </p>
                    <div class="inline-flex items-center gap-2 mt-3 bg-white/40 px-3 py-1.5 rounded-full border border-white/60 shadow-sm backdrop-blur-sm">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="text-xs font-bold text-slate-700">NIS: {{ $user->student?->nis ?? '-' }} | NISN: {{ $user->student?->nisn ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Presensi & Kedisiplinan Card -->
            <div class="bg-white rounded-3xl p-5 mb-6 shadow-sm border border-slate-100">
                <div class="flex justify-between items-start mb-4 border-b border-slate-50 pb-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }} &bull; <span x-data="{ time: new Date().toLocaleTimeString() }" x-init="setInterval(() => time = new Date().toLocaleTimeString(), 1000)" x-text="time"></span></p>
                        <h2 class="text-lg font-black text-slate-800 tracking-tight">Presensi & Kedisiplinan</h2>
                    </div>
                    <div class="bg-blue-50 px-2 py-1 rounded-md border border-blue-100">
                        <span class="text-[10px] font-black text-blue-600 tracking-wider">{{ $todayAtt?->status ? ucfirst($todayAtt->status) : 'Belum Absen' }}</span>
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
            </div>

            <!-- Layanan Lainnya -->
            <div class="flex justify-between items-end mb-4 px-1">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Layanan Lainnya</h3>
            </div>

            <div class="bg-white rounded-3xl p-5 mb-10 shadow-sm border border-slate-100">
                <div class="grid grid-cols-4 gap-y-6 gap-x-2">
                    <a href="{{ route('student.jadwal') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center text-teal-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Jadwal</span>
                    </a>
                    
                    <a href="{{ route('student.absensi') }}" class="flex flex-col items-center gap-2 group">
                        <div class="w-14 h-14 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Absensi</span>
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
                        <span class="text-[10px] font-extrabold text-slate-600 text-center leading-tight">Kartu<br>Digital</span>
                    </a>
                </div>
            </div>

            <!-- Jadwal Hari Ini -->
            <div class="flex justify-between items-end mb-3">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-indigo-500 rounded-full"></div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight">Jadwal Hari Ini</h3>
                </div>
                <a href="{{ route('student.jadwal') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 transition-colors">Lihat Semua</a>
            </div>

            @if($sTodaySchedule->isEmpty())
                <div class="bg-white rounded-2xl p-6 text-center border border-gray-100 shadow-sm mb-6">
                    <div class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400">Tidak ada jadwal hari ini.</p>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                    <div class="divide-y divide-gray-100">
                        @foreach($sTodaySchedule as $entry)
                            @php
                                $slot = $entry->timeSlot;
                                $start = $slot?->start_time ? substr($slot->start_time, 0, 5) : '';
                                $end = $slot?->end_time ? substr($slot->end_time, 0, 5) : '';
                                $isBreak = $slot?->is_break ?? false;
                            @endphp
                            <div class="px-4 py-3 flex items-center gap-3 {{ $isBreak ? 'bg-gray-50' : '' }}">
                                <div class="w-14 text-center shrink-0">
                                    <p class="text-[10px] font-bold text-gray-400 leading-tight">{{ $start }}</p>
                                    <div class="w-px h-2.5 bg-gray-200 mx-auto my-0.5"></div>
                                    <p class="text-[10px] font-bold text-gray-400 leading-tight">{{ $end }}</p>
                                </div>
                                <div class="w-1 h-10 {{ $isBreak ? 'bg-gray-300' : 'bg-indigo-400' }} rounded-full shrink-0"></div>
                                <div class="flex-1 min-w-0">
                                    @if($isBreak)
                                        <p class="text-sm font-bold text-gray-400 italic">{{ $slot->label ?? 'Istirahat' }}</p>
                                    @else
                                        <p class="text-sm font-bold text-gray-900 truncate">{{ $entry->subject?->name ?? '-' }}</p>
                                        <p class="text-[10px] font-bold text-gray-400 truncate">{{ $entry->teacher?->user?->name ?? '-' }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Matrix Absensi -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 mb-4">
                <div class="flex justify-between items-center mb-3 border-b border-gray-100 pb-2">
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-wider">Ringkasan Absensi</span>
                    <span class="bg-gray-100 text-gray-500 rounded-md px-2.5 py-1 text-[9px] font-black uppercase tracking-wider">
                        Semester Ini
                    </span>
                </div>
                <div class="grid grid-cols-4 gap-2">
                    <div class="flex flex-col items-center justify-center bg-teal-50 rounded-lg py-2">
                        <span class="text-sm font-black text-teal-700">{{ $summary['hadir'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-teal-600 mt-0.5">Hadir</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-yellow-50 rounded-lg py-2">
                        <span class="text-sm font-black text-yellow-700">{{ $summary['sakit'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-yellow-600 mt-0.5">Sakit</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-blue-50 rounded-lg py-2">
                        <span class="text-sm font-black text-blue-700">{{ $summary['izin'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-blue-600 mt-0.5">Izin</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-red-50 rounded-lg py-2">
                        <span class="text-sm font-black text-red-700">{{ $summary['alpa'] ?? 0 }}</span>
                        <span class="text-[9px] font-bold text-red-600 mt-0.5">Alpa</span>
                    </div>
                </div>
            </div>

            <!-- Matrix Pelanggaran -->
            <div class="grid grid-cols-3 gap-3 mb-6">
                <!-- Card Pelanggaran -->
                <a href="{{ route('student.pelanggaran') }}" class="bg-rose-50 p-3.5 sm:p-4 rounded-2xl shadow-sm border border-rose-100 flex flex-col justify-between hover:shadow-md hover:border-rose-300 transition-all group">
                    <div class="w-9 h-9 bg-white rounded-xl flex items-center justify-center text-rose-600 shadow-sm shadow-rose-100 mb-3 shrink-0 group-hover:scale-105 transition-transform mx-auto sm:mx-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-2xl font-black text-rose-950 tracking-tight leading-none mb-1">{{ $stats['myViolations'] ?? 0 }}</p>
                        <p class="text-[9px] font-bold text-rose-700/70 uppercase tracking-wider leading-tight">Pelanggaran</p>
                    </div>
                </a>
                
                <!-- Card Total Poin -->
                <div class="bg-red-50 p-3.5 sm:p-4 rounded-2xl shadow-sm border border-red-100 flex flex-col justify-between">
                    <div class="w-9 h-9 bg-white rounded-xl flex items-center justify-center text-red-600 shadow-sm shadow-red-100 mb-3 shrink-0 mx-auto sm:mx-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-2xl font-black text-red-600 tracking-tight leading-none mb-1">-{{ $stats['myTotalPoints'] ?? 0 }}</p>
                        <p class="text-[9px] font-bold text-red-700/70 uppercase tracking-wider leading-tight">Total Poin</p>
                    </div>
                </div>
                
                <!-- Card Sanksi -->
                <div class="bg-amber-50 p-3.5 sm:p-4 rounded-2xl shadow-sm border border-amber-100 flex flex-col justify-between">
                    <div class="w-9 h-9 bg-white rounded-xl flex items-center justify-center text-amber-600 shadow-sm shadow-amber-100 mb-3 shrink-0 mx-auto sm:mx-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-2xl font-black text-amber-950 tracking-tight leading-none mb-1">{{ $stats['mySanctions'] ?? 0 }}</p>
                        <p class="text-[9px] font-bold text-amber-700/70 uppercase tracking-wider leading-tight">Pembinaan</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- ═══════ BK DASHBOARD ═══════ --}}
        @if($roleName === 'bk')
            <div class="grid grid-cols-2 gap-3 mb-6">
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

        {{-- ═══════ PARENT DASHBOARD ═══════ --}}
        @if($roleName === 'parent')
            @if(isset($stats['children']) && $stats['children']->count())
                <div class="mb-6">
                    <h3 class="text-base font-black text-gray-900 tracking-tight mb-3">Anak Anda</h3>
                    <div class="space-y-3">
                        @foreach($stats['children'] as $child)
                            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                                        <span class="font-bold text-blue-700 text-sm">{{ strtoupper(substr($child->full_name, 0, 1)) }}</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-black text-gray-900 truncate">{{ $child->full_name }}</p>
                                        <p class="text-[10px] font-bold text-gray-400">{{ $child->classRoom->name ?? '-' }}</p>
                                    </div>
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

        {{-- ═══════ RECENT DATA (shared for admin, bk) --}}
        @if(in_array($roleName, ['admin', 'bk']))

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

        {{-- ═══════ KUNJUNGAN RUMAH (admin & bk) ═══════ --}}
        @if(in_array($roleName, ['admin', 'bk']))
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

        {{-- ═══════ STUDENT / PARENT recent data ═══════ --}}
        @if(in_array($roleName, ['student', 'parent']))

            @if($roleName === 'student' && $recentAttendances->isNotEmpty())
                <div class="flex justify-between items-end mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-4 bg-emerald-500 rounded-full"></div>
                        <h3 class="text-base font-black text-gray-900 tracking-tight">Riwayat Absensi</h3>
                    </div>
                    <a href="{{ route('student.absensi') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 transition-colors">Lihat Semua</a>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Tanggal</th>
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Kelas</th>
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($recentAttendances as $att)
                                <tr class="hover:bg-purple-50/30 transition-colors">
                                    <td class="py-3 px-5">
                                        <span class="text-[11px] font-black text-gray-900">{{ $att->date->format('d M Y') }}</span>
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

            @if($recentViolations->isNotEmpty())
                <div class="flex justify-between items-end mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-4 bg-red-500 rounded-full"></div>
                        <h3 class="text-base font-black text-gray-900 tracking-tight">{{ $roleName === 'student' ? 'Pelanggaran Saya' : 'Pelanggaran Anak' }}</h3>
                    </div>
                    <a href="{{ $roleName === 'student' ? route('student.pelanggaran') : route('violations.index') }}" class="text-[11px] font-bold text-purple-600 hover:text-purple-700 transition-colors">Lihat Semua</a>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Tanggal</th>
                                @if($roleName === 'parent')
                                    <th class="py-3 px-5 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Siswa</th>
                                @endif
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
                                    @if($roleName === 'parent')
                                        <td class="py-3 px-5">
                                            <span class="text-xs font-black text-gray-900">{{ $v->student->full_name ?? '-' }}</span>
                                        </td>
                                    @endif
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
