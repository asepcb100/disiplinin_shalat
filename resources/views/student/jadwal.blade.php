<x-app-layout>
    @php
        $days = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        $grouped = $entries->groupBy('day_of_week');
        $activeTab = $todayDayNum > 0 && $todayDayNum <= 6 ? $todayDayNum : 1;
    @endphp

    <div class="p-5 pt-4 pb-20" x-data="{ activeTab: {{ $activeTab }} }">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-indigo-500 rounded-full"></div>
                <h3 class="text-base font-black text-gray-900 tracking-tight">Jadwal Pelajaran</h3>
            </div>
        </div>

        @if($student)
            <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 mb-6 flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-indigo-600 shadow-sm shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-indigo-400 uppercase tracking-wider mb-0.5">Kelas Saat Ini</p>
                    <p class="text-sm font-black text-indigo-900">{{ $student->classRoom?->name ?? '-' }}</p>
                </div>
            </div>
        @endif

        <!-- TABS -->
        <div class="flex overflow-x-auto gap-2 mb-6 pb-2 hide-scrollbar snap-x">
            @foreach($days as $num => $dayName)
                <button @click="activeTab = {{ $num }}" 
                        :class="activeTab === {{ $num }} ? 'bg-indigo-500 text-white shadow-md shadow-indigo-500/30 border-transparent' : 'bg-white text-gray-500 border border-gray-100 hover:bg-gray-50'"
                        class="px-4 py-2.5 rounded-full text-xs font-black shrink-0 transition-all flex items-center snap-center">
                    {{ $dayName }}
                    @if($todayDayNum === $num)
                        <span :class="activeTab === {{ $num }} ? 'bg-white/20 text-white' : 'bg-indigo-50 text-indigo-500'" class="ml-1.5 px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider">HARI INI</span>
                    @endif
                </button>
            @endforeach
        </div>

        <!-- TAB CONTENTS -->
        <div>
            @foreach($days as $num => $dayName)
                <div x-show="activeTab === {{ $num }}" style="display: none;"
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-2" 
                     x-transition:enter-end="opacity-100 translate-y-0">
                    
                    @if($grouped->has($num) && $grouped[$num]->count() > 0)
                        <div class="relative pl-[60px] pb-4">
                            <!-- Vertical Line -->
                            <div class="absolute border-l-[2px] border-dashed border-gray-200 left-[51px] top-[24px] bottom-[24px]"></div>
                            
                            @foreach($grouped[$num]->sortBy('timeSlot.sequence') as $entry)
                                @php
                                    $slot = $entry->timeSlot;
                                    $start = $slot?->start_time ? substr($slot->start_time, 0, 5) : '';
                                    $end = $slot?->end_time ? substr($slot->end_time, 0, 5) : '';
                                    $isBreak = $slot?->is_break ?? false;
                                @endphp
                                <div class="relative mb-5 last:mb-0">
                                    <!-- Time -->
                                    <div class="absolute left-[-60px] w-[44px] text-right top-[6px]">
                                        <p class="text-[11px] font-black text-gray-900">{{ $start }}</p>
                                        <p class="text-[9px] font-bold text-gray-400 mt-0.5">{{ $end }}</p>
                                    </div>
                                    
                                    <!-- Dot -->
                                    <div class="absolute left-[-15px] top-[9px] w-[14px] h-[14px] rounded-full border-[3px] bg-white z-10 {{ $isBreak ? 'border-gray-300' : 'border-indigo-500 shadow-sm shadow-indigo-500/30' }}"></div>
                                    
                                    <!-- Content -->
                                    <div class="bg-white rounded-2xl border {{ $isBreak ? 'border-dashed border-gray-200 bg-gray-50/50 shadow-none' : 'border-gray-100 shadow-sm' }} p-3 sm:p-4 hover:border-indigo-200 transition-colors">
                                        @if($isBreak)
                                            <div class="flex items-center gap-2 text-gray-500">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                <p class="text-[11px] font-bold italic">{{ $slot->label ?? 'Istirahat' }}</p>
                                            </div>
                                        @else
                                            <p class="text-xs sm:text-sm font-black text-gray-900 leading-tight mb-2">{{ $entry->subject?->name ?? '-' }}</p>
                                            <div class="flex items-center gap-2">
                                                <div class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                </div>
                                                <p class="text-[10px] sm:text-[11px] font-bold text-gray-600 truncate">{{ $entry->teacher?->user?->name ?? '-' }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm mt-2">
                            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <p class="text-xs font-bold text-gray-400">Tidak ada jadwal pelajaran di hari {{ $dayName }}.</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
