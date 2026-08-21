<x-app-layout>
    <div class="p-5 pt-4" x-data="{ search: '' }">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-emerald-600 hover:border-emerald-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Data Ekskul Saya</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">{{ $activeAcademic?->year_label ?? 'Ekstrakurikuler yang Anda bina' }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl p-4 flex items-center gap-3 mb-6 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="text-xs md:text-sm font-bold">{{ session('success') }}</p>
            </div>
        @endif

        @if($extracurriculars->isNotEmpty())
            <!-- Summary Card -->
            @php
                $totalStudents = $ekskulData->sum('totalStudents');
                $totalSessions = $ekskulData->sum('totalSessions');
                $todaySessions = $ekskulData->sum('todaySessions');
            @endphp
            <div class="bg-emerald-600 rounded-[2rem] border border-emerald-500 overflow-hidden shadow-sm mb-6 text-white shadow-lg shadow-emerald-500/30">
                <div class="grid grid-cols-3 divide-x divide-emerald-500">
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[10px] font-bold text-emerald-200 uppercase tracking-wider mb-0.5 truncate">Total Ekskul</h4>
                            <p class="text-lg font-black text-white leading-none">{{ $extracurriculars->count() }}</p>
                        </div>
                    </div>
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[10px] font-bold text-emerald-200 uppercase tracking-wider mb-0.5 truncate">Total Peserta</h4>
                            <p class="text-lg font-black text-white leading-none">{{ $totalStudents }}</p>
                        </div>
                    </div>
                    <div class="p-4 flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[10px] font-bold text-emerald-200 uppercase tracking-wider mb-0.5 truncate">Sesi Hari Ini</h4>
                            <p class="text-lg font-black text-white leading-none">{{ $todaySessions }}</p>
                        </div>
                    </div>
                </div>
                @if($totalSessions > 0)
                <div class="p-4 flex items-center gap-3 border-t border-emerald-500">
                    <div class="w-10 h-10 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-[10px] font-bold text-emerald-200 uppercase tracking-wider mb-0.5 truncate">Total Sesi</h4>
                        <p class="text-sm font-black text-white leading-none">{{ $totalSessions }} sesi tercatat</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Search -->
            <div class="flex gap-3 mb-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" x-model.debounce.300ms="search" placeholder="Cari nama ekskul..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all shadow-sm">
                </div>
            </div>

            <!-- Ekskul List -->
            <div class="flex items-center gap-2 mb-3 px-1">
                <div class="w-1 h-4 bg-emerald-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Ekskul</h3>
            </div>

            <div class="space-y-3 mb-8">
                @foreach($ekskulData as $data)
                    <div x-show="search === '' || '{{ Str::lower($data['ekskul']->name) }}'.includes(search.toLowerCase())"
                        class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-emerald-200 transition-all">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('pembina.ekskul.show', $data['ekskul']->id) }}" class="flex items-center gap-3 flex-1 min-w-0 text-left">
                                <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-black shrink-0">
                                    {{ strtoupper(substr($data['ekskul']->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-black text-gray-900 leading-tight truncate">{{ $data['ekskul']->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 mt-0.5 truncate">
                                        {{ $data['ekskul']->code }} &bull; {{ $data['totalStudents'] }} siswa &bull; {{ ucfirst($data['ekskul']->schedule_day ?: '-') }}, {{ $data['ekskul']->schedule_time ? substr($data['ekskul']->schedule_time, 0, 5) : '-' }}
                                    </p>
                                </div>
                            </a>
                            <div class="flex flex-col items-end gap-1.5 shrink-0">
                                @if($data['todaySessions'] > 0)
                                    <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wider bg-amber-100 text-amber-700">Hari Ini</span>
                                @endif
                                <a href="{{ route('pembina.ekskul.presensi', $data['ekskul']->id) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 text-white text-[10px] font-black uppercase tracking-wider hover:bg-emerald-700 transition-colors shadow-sm shadow-emerald-500/30">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Presensi
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Anda belum ditugaskan sebagai pembina ekskul.</p>
            </div>
        @endif

        <div class="pb-20"></div>
    </div>
</x-app-layout>
