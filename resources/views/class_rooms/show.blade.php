<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('class-rooms.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Detail Kelas</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Manajemen Ruang Kelas</p>
            </div>
        </div>

        @if($classRoom)
            <!-- Matrix Summary Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 mb-5">
                <div class="flex justify-between items-center mb-3 border-b border-gray-100 pb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-black text-gray-500 uppercase tracking-wider">Ringkasan Kelas</span>
                        @php
                            $shiftVal = strtolower($classRoom->shift ?? 'full');
                            $shiftText = match($shiftVal) {
                                'pagi' => 'Absensi Pagi',
                                'sore' => 'Absensi Sore',
                                default => 'Absensi Full',
                            };
                            $shiftColor = match($shiftVal) {
                                'pagi' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'sore' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border {{ $shiftColor }}">
                            Jenis: {{ $shiftText }}
                        </span>
                    </div>
                    <span class="bg-indigo-100 text-indigo-700 rounded-md px-2.5 py-1 text-[9px] font-black uppercase tracking-wider">
                        {{ $classRoom->name }}
                    </span>
                </div>
                <div class="grid grid-cols-5 gap-2">
                    <div class="flex flex-col items-center justify-center bg-blue-50 rounded-lg py-2">
                        <span class="text-sm font-black text-blue-700">{{ $students->count() }}</span>
                        <span class="text-[9px] font-bold text-blue-600 mt-0.5 uppercase">Siswa</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-sky-50 rounded-lg py-2">
                        <span class="text-sm font-black text-sky-700">{{ $students->where('gender', 'male')->count() }}</span>
                        <span class="text-[9px] font-bold text-sky-600 mt-0.5 uppercase">L</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-pink-50 rounded-lg py-2">
                        <span class="text-sm font-black text-pink-700">{{ $students->where('gender', 'female')->count() }}</span>
                        <span class="text-[9px] font-bold text-pink-600 mt-0.5 uppercase">P</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-emerald-50 rounded-lg py-2">
                        <span class="text-sm font-black text-emerald-700">{{ collect($teachers)->count() }}</span>
                        <span class="text-[9px] font-bold text-emerald-600 mt-0.5 uppercase">Guru</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-amber-50 rounded-lg py-2">
                        @php
                            $totalMapel = $scheduleEntries->pluck('subject_id')->unique()->filter()->count();
                        @endphp
                        <span class="text-sm font-black text-amber-700">{{ $totalMapel }}</span>
                        <span class="text-[9px] font-bold text-amber-600 mt-0.5 uppercase">Mapel</span>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div x-data="{ 
                tab: 'siswa',
                searchQuery: '',
                genderFilter: 'all',
                isFilterModalOpen: false,
                students: {{ json_encode($students->map(function($s) {
                    return [
                        'id' => $s->id,
                        'full_name' => $s->full_name,
                        'nisn' => $s->nisn,
                        'nis' => $s->nis,
                        'gender' => $s->gender,
                    ];
                })) }},
                get filteredStudents() {
                    let result = this.students;
                    
                    if (this.genderFilter !== 'all') {
                        result = result.filter(s => s.gender === this.genderFilter);
                    }
                    
                    if (this.searchQuery !== '') {
                        const q = this.searchQuery.toLowerCase();
                        result = result.filter(s => 
                            (s.full_name && s.full_name.toLowerCase().includes(q)) || 
                            (s.nisn && s.nisn.includes(q)) || 
                            (s.nis && s.nis.includes(q))
                        );
                    }
                    
                    return result;
                }
            }" class="mb-8">
                <div class="flex bg-gray-100 rounded-xl p-1 mb-5">
                    <button @click="tab = 'siswa'" :class="tab === 'siswa' ? 'bg-white text-blue-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'" class="flex-1 py-2.5 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200">
                        Siswa
                    </button>
                    <button @click="tab = 'jadwal'" :class="tab === 'jadwal' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'" class="flex-1 py-2.5 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200">
                        Jadwal
                    </button>
                    <button @click="tab = 'guru'" :class="tab === 'guru' ? 'bg-white text-violet-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'" class="flex-1 py-2.5 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200">
                        Guru
                    </button>
                </div>

                {{-- ═══ TAB SISWA ═══ --}}
                <div x-show="tab === 'siswa'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                    @if($students->isEmpty())
                        <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <p class="text-xs font-bold text-gray-400">Belum ada siswa di kelas ini.</p>
                        </div>
                    @else
                        <!-- Search & Filter -->
                        <div class="mb-4 flex gap-2">
                            <!-- Search Input -->
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input type="text" x-model="searchQuery" placeholder="Cari nama, NISN, atau NIS..." class="w-full bg-white border border-gray-100 shadow-sm rounded-xl pl-10 pr-4 py-2.5 text-xs font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all outline-none">
                            </div>
                            
                            <!-- Filter Button -->
                            <button @click="isFilterModalOpen = true" class="bg-white border shadow-sm rounded-xl px-4 flex items-center justify-center transition-all shrink-0" :class="genderFilter !== 'all' ? 'border-purple-500 text-purple-600 bg-purple-50' : 'border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                <!-- Indicator dot if filter is active -->
                                <span x-show="genderFilter !== 'all'" class="absolute top-2 right-3 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                            </button>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="bg-gray-100 border-b border-gray-200">
                                        <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest w-8">#</th>
                                        <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest">Nama</th>
                                        <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest">NISN / NIS</th>
                                        <th class="py-2.5 px-3 text-[9px] font-black text-gray-500 uppercase tracking-widest">Jk</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(student, i) in filteredStudents" :key="student.id">
                                        <tr :class="i % 2 === 0 ? 'bg-white' : 'bg-gray-50/70'" class="hover:bg-blue-50/50 transition-colors">
                                            <td class="py-2 px-3">
                                                <span class="text-[10px] font-bold text-gray-400" x-text="i + 1"></span>
                                            </td>
                                            <td class="py-2 px-3">
                                                <span class="text-[11px] font-bold text-gray-900 leading-tight block" x-text="student.full_name"></span>
                                            </td>
                                            <td class="py-2 px-3">
                                                <p class="text-[10px] font-bold text-gray-600 font-mono leading-tight" x-text="student.nisn || '-'"></p>
                                                <p class="text-[9px] font-bold text-gray-400 font-mono leading-tight" x-text="student.nis || '-'"></p>
                                            </td>
                                            <td class="py-2 px-3">
                                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase" 
                                                      :class="student.gender === 'male' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700'" 
                                                      x-text="student.gender === 'male' ? 'L' : 'P'"></span>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="filteredStudents.length === 0" style="display: none;">
                                        <td colspan="4" class="py-8 text-center">
                                            <div class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-2 text-gray-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            </div>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tidak ada siswa yang cocok</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Filter Modal -->
                        <div x-show="isFilterModalOpen" class="fixed inset-0 z-[999] flex items-end justify-center sm:items-center p-4 sm:p-0" style="display: none;">
                            <div x-show="isFilterModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="isFilterModalOpen = false"></div>
                            
                            <div x-show="isFilterModalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95" class="relative bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden z-10">
                                <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
                                    <h3 class="text-sm font-black text-gray-900">Filter Jenis Kelamin</h3>
                                    <button @click="isFilterModalOpen = false" class="text-gray-400 hover:text-gray-600 bg-gray-50 hover:bg-gray-100 p-2 rounded-full transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                <div class="p-6 space-y-3">
                                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all" :class="genderFilter === 'all' ? 'border-purple-500 bg-purple-50' : 'border-gray-100 hover:bg-gray-50'">
                                        <input type="radio" x-model="genderFilter" value="all" class="text-purple-600 focus:ring-purple-500 w-4 h-4">
                                        <span class="text-sm font-bold" :class="genderFilter === 'all' ? 'text-purple-700' : 'text-gray-700'">Semua</span>
                                    </label>
                                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all" :class="genderFilter === 'male' ? 'border-blue-500 bg-blue-50' : 'border-gray-100 hover:bg-gray-50'">
                                        <input type="radio" x-model="genderFilter" value="male" class="text-blue-600 focus:ring-blue-500 w-4 h-4">
                                        <span class="text-sm font-bold" :class="genderFilter === 'male' ? 'text-blue-700' : 'text-gray-700'">Laki-laki</span>
                                    </label>
                                    <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all" :class="genderFilter === 'female' ? 'border-pink-500 bg-pink-50' : 'border-gray-100 hover:bg-gray-50'">
                                        <input type="radio" x-model="genderFilter" value="female" class="text-pink-600 focus:ring-pink-500 w-4 h-4">
                                        <span class="text-sm font-bold" :class="genderFilter === 'female' ? 'text-pink-700' : 'text-gray-700'">Perempuan</span>
                                    </label>
                                </div>
                                <div class="p-4 bg-gray-50 border-t border-gray-100">
                                    <button @click="isFilterModalOpen = false" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl transition-colors text-sm">
                                        Terapkan Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ═══ TAB JADWAL ═══ --}}
                <div x-show="tab === 'jadwal'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                    @php
                        $days = [1, 2, 3, 4, 5, 6];
                        $dayLabelShort = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab'];
                        $today = match(strtolower(now()->locale('id')->dayName)) {
                            'senin' => 1,
                            'selasa' => 2,
                            'rabu' => 3,
                            'kamis' => 4,
                            'jumat' => 5,
                            'sabtu' => 6,
                            default => 1,
                        };
                        $today = in_array($today, $days) ? $today : 1;
                        $grouped = $scheduleEntries->groupBy('day_of_week');
                    @endphp

                    <div x-data="{ activeDay: {{ $today }} }">
                        <!-- Day Tabs -->
                        <div class="flex gap-2 overflow-x-auto pb-3 mb-2 scrollbar-hide">
                            @foreach($days as $dayIdx)
                                <button @click="activeDay = {{ $dayIdx }}" 
                                    class="shrink-0 px-4 py-2 rounded-xl text-xs font-black transition-colors border"
                                    :class="activeDay === {{ $dayIdx }} ? 'bg-purple-600 text-white border-purple-600 shadow-md shadow-purple-500/30' : 'bg-white text-gray-400 border-gray-100 hover:bg-gray-50'">
                                    {{ $dayLabelShort[$dayIdx] }}
                                </button>
                            @endforeach
                        </div>
                        
                        <!-- Content per Day -->
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                            @foreach($days as $dayIdx)
                                <div x-show="activeDay === {{ $dayIdx }}" style="display: none;" x-cloak>
                                    @php
                                        $dayEntries = $grouped->get($dayIdx, collect());
                                    @endphp
                                    
                                    @if($dayEntries->isEmpty())
                                        <div class="py-8 text-center">
                                            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                            <p class="text-xs font-bold text-gray-400">Jadwal tidak tersedia</p>
                                        </div>
                                    @else
                                        <!-- Tracking UI -->
                                        <div class="relative border-l-2 border-purple-100 ml-3 py-2 space-y-6">
                                            @foreach($dayEntries as $entry)
                                                <div class="relative pl-6">
                                                    <!-- Node -->
                                                    <div class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-white border-[3px] border-purple-500 shadow-sm"></div>
                                                    
                                                    <!-- Content -->
                                                    <div class="w-full">
                                                        <div class="flex items-center justify-between mb-1">
                                                            <span class="text-[10px] font-black text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md">
                                                                {{ $entry->timeSlot?->start_time ? \Carbon\Carbon::parse($entry->timeSlot->start_time)->format('H:i') : '' }} - {{ $entry->timeSlot?->end_time ? \Carbon\Carbon::parse($entry->timeSlot->end_time)->format('H:i') : '' }}
                                                            </span>
                                                            <span class="text-[10px] font-bold text-gray-500 flex items-center gap-1.5 text-right">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                                {{ $entry->teacher?->name ?? '-' }}
                                                            </span>
                                                        </div>
                                                        <h4 class="text-sm font-bold text-gray-900 mb-1">{{ $entry->subject?->name ?? '-' }}</h4>
                                                        @if($entry->room?->name)
                                                        <p class="text-[10px] font-bold text-gray-500 flex items-center gap-1.5 mt-0.5">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                            Ruang {{ $entry->room->name }}
                                                        </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ═══ TAB GURU ═══ --}}
                <div x-show="tab === 'guru'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                    @if($teachers->isEmpty())
                        <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <p class="text-xs font-bold text-gray-400">Belum ada data guru pengampu.</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($teachers as $t)
                                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex justify-between items-center gap-4">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-black text-gray-900 truncate">{{ $t['teacher']->name ?? '-' }}</p>
                                        <div class="flex flex-wrap gap-1 mt-1.5">
                                            @foreach($t['subjects'] as $subject)
                                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-bold bg-gray-100 text-gray-500">{{ $subject }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="shrink-0 text-center border-l border-gray-100 pl-4">
                                        @php
                                            $jam = $scheduleEntries->where('teacher_id', $t['teacher']->id ?? 0)->count();
                                        @endphp
                                        <p class="text-lg font-black text-purple-700 leading-none mb-0.5">{{ $jam }}</p>
                                        <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest">Jam</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <p class="text-xs font-bold text-gray-400">Data kelas tidak ditemukan.</p>
            </div>
        @endif

        <div class="pb-20"></div>
    </div>
</x-app-layout>
