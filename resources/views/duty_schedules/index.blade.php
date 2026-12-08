<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <!-- Back & Title -->
            <div class="flex items-center gap-3">
                <a href="{{ $isAdmin ? route('master') : route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Piket Guru</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Jadwal Piket Guru Mingguan &bull; {{ $schedules->flatten()->count() }} Guru Terjadwal
                    </p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($activeAcademic)
                    <!-- Tahun Ajaran Badge -->
                    <div class="bg-purple-50 text-purple-700 px-3 py-1.5 rounded-2xl flex items-center gap-2 text-xs font-black">
                        <span>TA {{ $activeAcademic->year_label }}</span>
                        <span class="text-purple-300">&bull;</span>
                        <span class="text-[10px] uppercase">Smstr {{ $activeAcademic->semester }}</span>
                    </div>
                @endif
                
                @if($isAdmin)
                <a href="{{ route('duty-schedules.create') }}" class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-purple-500/25">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    <span>Atur Jadwal Piket</span>
                </a>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm">
                <div class="w-7 h-7 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @php
            $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
            $dayLabels = [
                'senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu',
                'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu',
            ];
            $today = strtolower(now()->locale('id')->dayName);

            $dayColors = [
                'senin'  => ['bg' => 'bg-rose-50',     'badge' => 'bg-rose-100 text-rose-600',    'avatar' => 'bg-rose-100 text-rose-600',    'avatarToday' => 'bg-rose-500 text-white', 'border' => 'border-rose-200', 'headerToday' => 'bg-rose-50/60',  'dotToday' => 'bg-rose-500',  'listAvatar' => 'bg-rose-100 text-rose-600'],
                'selasa' => ['bg' => 'bg-amber-50',    'badge' => 'bg-amber-100 text-amber-600',   'avatar' => 'bg-amber-100 text-amber-600',  'avatarToday' => 'bg-amber-500 text-white','border' => 'border-amber-200','headerToday' => 'bg-amber-50/60', 'dotToday' => 'bg-amber-500', 'listAvatar' => 'bg-amber-100 text-amber-600'],
                'rabu'   => ['bg' => 'bg-emerald-50',  'badge' => 'bg-emerald-100 text-emerald-600','avatar' => 'bg-emerald-100 text-emerald-600','avatarToday' => 'bg-emerald-500 text-white','border' => 'border-emerald-200','headerToday' => 'bg-emerald-50/60','dotToday' => 'bg-emerald-500','listAvatar' => 'bg-emerald-100 text-emerald-600'],
                'kamis'  => ['bg' => 'bg-sky-50',       'badge' => 'bg-sky-100 text-sky-600',      'avatar' => 'bg-sky-100 text-sky-600',     'avatarToday' => 'bg-sky-500 text-white',   'border' => 'border-sky-200',   'headerToday' => 'bg-sky-50/60',   'dotToday' => 'bg-sky-500',   'listAvatar' => 'bg-sky-100 text-sky-600'],
                'jumat'  => ['bg' => 'bg-violet-50',   'badge' => 'bg-violet-100 text-violet-600', 'avatar' => 'bg-violet-100 text-violet-600','avatarToday' => 'bg-violet-500 text-white','border' => 'border-violet-200','headerToday' => 'bg-violet-50/60','dotToday' => 'bg-violet-500','listAvatar' => 'bg-violet-100 text-violet-600'],
                'sabtu'  => ['bg' => 'bg-pink-50',      'badge' => 'bg-pink-100 text-pink-600',     'avatar' => 'bg-pink-100 text-pink-600',    'avatarToday' => 'bg-pink-500 text-white',   'border' => 'border-pink-200',  'headerToday' => 'bg-pink-50/60',  'dotToday' => 'bg-pink-500',  'listAvatar' => 'bg-pink-100 text-pink-600'],
            ];
        @endphp

        <!-- Tabs Pagi / Sore -->
        <div x-data="{ tab: 'pagi' }" class="mb-8">
            <div class="flex bg-white rounded-2xl p-1 mb-6 shadow-sm border border-slate-100 max-w-sm">
                <button @click="tab = 'pagi'" :class="tab === 'pagi' ? 'bg-purple-600 text-white shadow-md shadow-purple-500/20' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 rounded-xl text-xs font-black transition-all duration-200">
                    Shift Pagi
                </button>
                <button @click="tab = 'sore'" :class="tab === 'sore' ? 'bg-purple-600 text-white shadow-md shadow-purple-500/20' : 'text-gray-500 hover:text-gray-800'" class="flex-1 py-2.5 rounded-xl text-xs font-black transition-all duration-200">
                    Shift Siang / Sore
                </button>
            </div>

            {{-- ═══ PAGI TAB ═══ --}}
            <div x-show="tab === 'pagi'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="relative space-y-6">
                    <!-- Vertical line -->
                    <div class="absolute top-6 bottom-4 left-[15px] w-0.5 bg-gray-200 rounded-full z-0"></div>

                    @foreach($days as $day)
                        @php
                            $daySchedules = $schedules->get($day, collect())->where('shift', 'pagi');
                            $isToday = $day === $today;
                            $c = $dayColors[$day];
                        @endphp
                        <div class="relative pl-12">
                            <!-- Timeline Dot -->
                            <div class="absolute left-0 top-1.5 w-8 h-8 rounded-full flex items-center justify-center {{ $isToday ? $c['avatarToday'] . ' shadow-md ring-4 ring-slate-50' : $c['avatar'] . ' ring-4 ring-slate-50' }} z-10">
                                <span class="text-[10px] font-black">{{ substr($dayLabels[$day], 0, 3) }}</span>
                            </div>

                            <!-- Card -->
                            <div class="{{ $c['bg'] }} rounded-3xl border {{ $isToday ? $c['border'] . ' shadow-md ring-2 ring-purple-400/30' : 'border-white/60 shadow-sm' }} overflow-hidden transition-all">
                                <div class="px-4 py-2.5 flex items-center justify-between {{ $isToday ? $c['headerToday'] : '' }}">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-black text-gray-900">{{ $dayLabels[$day] }}</p>
                                        @if($isToday)
                                            <span class="inline-block text-[9px] font-black {{ $c['badge'] }} px-2 py-0.5 rounded-lg">HARI INI</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] font-bold text-gray-400">{{ $daySchedules->count() }} guru</span>
                                </div>
                                
                                @if($daySchedules->isNotEmpty())
                                    <div class="border-t {{ $c['border'] }}/40 divide-y {{ $c['border'] }}/30 bg-white/40">
                                        @foreach($daySchedules as $schedule)
                                            <div class="px-4 py-2.5 flex items-center gap-3 group">
                                                <div class="w-8 h-8 rounded-full {{ $c['listAvatar'] }} flex items-center justify-center shrink-0">
                                                    <span class="font-black text-[10px]">{{ strtoupper(substr($schedule->teacher->name ?? '?', 0, 1)) }}</span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs font-bold text-gray-900 truncate">{{ $schedule->teacher->name ?? '-' }}</p>
                                                    @if($schedule->post)
                                                        <p class="text-[9px] font-bold text-gray-500/70 truncate">{{ $schedule->post }}</p>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    @if($isAdmin)
                                                    <a href="{{ route('duty-schedules.edit', $schedule) }}" class="w-8 h-8 rounded-xl bg-white/70 flex items-center justify-center text-gray-400 hover:text-purple-600 hover:bg-white shadow-xs transition-colors" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                    </a>
                                                    @endif
                                                    @if($isToday)
                                                        <a href="{{ route('duty-schedules.absen', $schedule) }}" class="w-8 h-8 rounded-xl bg-white/70 flex items-center justify-center text-gray-400 hover:text-emerald-600 hover:bg-white shadow-xs transition-colors" title="Absen">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="border-t {{ $c['border'] }}/40 px-4 py-3 text-center bg-white/20">
                                        <p class="text-[10px] font-bold text-gray-400/60">Belum ada jadwal</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ═══ SORE TAB ═══ --}}
            <div x-show="tab === 'sore'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                <div class="relative space-y-6">
                    <!-- Vertical line -->
                    <div class="absolute top-6 bottom-4 left-[15px] w-0.5 bg-gray-200 rounded-full z-0"></div>

                    @foreach($days as $day)
                        @php
                            $daySchedules = $schedules->get($day, collect())->where('shift', 'siang');
                            $isToday = $day === $today;
                            $c = $dayColors[$day];
                        @endphp
                        <div class="relative pl-12">
                            <!-- Timeline Dot -->
                            <div class="absolute left-0 top-1.5 w-8 h-8 rounded-full flex items-center justify-center {{ $isToday ? $c['avatarToday'] . ' shadow-md ring-4 ring-slate-50' : $c['avatar'] . ' ring-4 ring-slate-50' }} z-10">
                                <span class="text-[10px] font-black">{{ substr($dayLabels[$day], 0, 3) }}</span>
                            </div>

                            <!-- Card -->
                            <div class="{{ $c['bg'] }} rounded-3xl border {{ $isToday ? $c['border'] . ' shadow-md ring-2 ring-purple-400/30' : 'border-white/60 shadow-sm' }} overflow-hidden transition-all">
                                <div class="px-4 py-2.5 flex items-center justify-between {{ $isToday ? $c['headerToday'] : '' }}">
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm font-black text-gray-900">{{ $dayLabels[$day] }}</p>
                                        @if($isToday)
                                            <span class="inline-block text-[9px] font-black {{ $c['badge'] }} px-2 py-0.5 rounded-lg">HARI INI</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] font-bold text-gray-400">{{ $daySchedules->count() }} guru</span>
                                </div>
                                
                                @if($daySchedules->isNotEmpty())
                                    <div class="border-t {{ $c['border'] }}/40 divide-y {{ $c['border'] }}/30 bg-white/40">
                                        @foreach($daySchedules as $schedule)
                                            <div class="px-4 py-2.5 flex items-center gap-3 group">
                                                <div class="w-8 h-8 rounded-full {{ $c['listAvatar'] }} flex items-center justify-center shrink-0">
                                                    <span class="font-black text-[10px]">{{ strtoupper(substr($schedule->teacher->name ?? '?', 0, 1)) }}</span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs font-bold text-gray-900 truncate">{{ $schedule->teacher->name ?? '-' }}</p>
                                                    @if($schedule->post)
                                                        <p class="text-[9px] font-bold text-gray-500/70 truncate">{{ $schedule->post }}</p>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    @if($isAdmin)
                                                    <a href="{{ route('duty-schedules.edit', $schedule) }}" class="w-8 h-8 rounded-xl bg-white/70 flex items-center justify-center text-gray-400 hover:text-purple-600 hover:bg-white shadow-xs transition-colors" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                    </a>
                                                    @endif
                                                    @if($isToday)
                                                        <a href="{{ route('duty-schedules.absen', $schedule) }}" class="w-8 h-8 rounded-xl bg-white/70 flex items-center justify-center text-gray-400 hover:text-emerald-600 hover:bg-white shadow-xs transition-colors" title="Absen">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="border-t {{ $c['border'] }}/40 px-4 py-3 text-center bg-white/20">
                                        <p class="text-[10px] font-bold text-gray-400/60">Belum ada jadwal</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Spacer for mobile scrolling (bottom nav & install button) -->
        <div class="h-24 md:h-0"></div>
    </div>
</x-app-layout>
