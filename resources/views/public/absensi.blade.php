<x-layouts.landing>
    <div class="relative w-full min-h-[100vh] bg-white flex flex-col overflow-x-hidden">

        {{-- ===== TOP BAR ===== --}}
        <div class="bg-[#136F7A] text-white px-5 pt-4 pb-4 flex items-center justify-between shadow-lg sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <div class="text-[10px] font-bold opacity-60 uppercase tracking-wider">Informasi Publik</div>
                    <div class="text-base font-black leading-tight">Absensi Siswa</div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-bold opacity-60">{{ now()->locale('id')->translatedFormat('l') }}</div>
                <div class="text-sm font-mono font-black clock-top">00:00</div>
            </div>
        </div>

        <div class="relative z-10 flex flex-col flex-1 py-6 px-5">


            <form action="{{ route('public.absensi') }}" method="GET" class="mb-5 space-y-3">
                <div class="flex gap-2">
                    <select name="class_id" class="w-full bg-white/80 backdrop-blur-sm border border-gray-100 text-sm font-bold text-gray-700 rounded-xl px-4 py-3 focus:ring-teal-500 focus:border-teal-500" onchange="this.form.submit()">
                        <option value="">Pilih Kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass?->id == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <input type="date" name="date" value="{{ $selectedDate }}" class="w-full bg-white/80 backdrop-blur-sm border border-gray-100 text-sm font-bold text-gray-700 rounded-xl px-4 py-3 focus:ring-teal-500 focus:border-teal-500" onchange="this.form.submit()">
                </div>
            </form>

            @if($selectedClass)
                <!-- Summary Card -->
                <div class="grid grid-cols-2 gap-3 mb-6">
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Hadir</p>
                        <p class="text-2xl font-black text-teal-600">{{ $summary['hadir'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Sakit/Izin</p>
                        <p class="text-2xl font-black text-orange-500">{{ $summary['sakit'] + $summary['izin'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Alpa</p>
                        <p class="text-2xl font-black text-red-500">{{ $summary['alpa'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Terlambat</p>
                        <p class="text-2xl font-black text-amber-500">{{ $summary['terlambat'] }}</p>
                    </div>
                </div>

                @if($attendances->isEmpty())
                    <div class="text-center py-12 text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        <p class="text-sm font-bold">Belum ada data absensi</p>
                    </div>
                @else
                    <div x-data="{ search: '' }" class="mb-8">
                        <!-- Search Input -->
                        <div class="relative mb-4">
                            <input type="text" x-model="search" placeholder="Cari nama siswa..." class="w-full bg-white/80 backdrop-blur-sm border border-gray-100 rounded-xl pl-10 pr-4 py-3 text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-50 overflow-hidden">
                            <div class="divide-y divide-gray-50">
                            @foreach($attendances as $attendance)
                                <div class="p-4 flex items-center justify-between"
                                     x-show="search === '' || '{{ strtolower(addslashes($attendance->student->full_name)) }}'.includes(search.toLowerCase())"
                                     style="display: flex;">
                                    <div>
                                        <p class="text-sm font-black text-gray-800">{{ $attendance->student->full_name }}</p>
                                        <p class="text-[11px] font-bold text-gray-500 mt-0.5">NISN: {{ $attendance->student->nisn }}</p>
                                    </div>
                                    <div>
                                        @if($attendance->status === 'hadir')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700">
                                                Hadir
                                            </span>
                                        @elseif(in_array($attendance->status, ['sakit', 'izin']))
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-orange-50 text-orange-700">
                                                {{ ucfirst($attendance->status) }}
                                            </span>
                                        @elseif($attendance->status === 'alpa')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-700">
                                                Alpa
                                            </span>
                                        @elseif($attendance->status === 'terlambat')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700">
                                                Terlambat
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Empty State for Search -->
                    <div x-show="search !== '' && !Array.from($el.previousElementSibling.querySelectorAll('.p-4')).some(el => el.style.display !== 'none')" style="display: none;" class="text-center py-8 text-gray-400 bg-white/50 backdrop-blur-sm rounded-2xl mt-4 border border-gray-100">
                        <p class="text-sm font-bold">Siswa tidak ditemukan</p>
                    </div>
                </div>
                @endif
            @else
                <div class="text-center py-16 text-gray-400">
                    <p class="text-sm font-bold">Pilih kelas untuk melihat absensi</p>
                </div>
            @endif

        </div>
    </div>
</x-layouts.landing>
