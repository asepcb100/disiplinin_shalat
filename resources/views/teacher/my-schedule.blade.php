<x-app-layout :title="'Jadwal Saya'">
    <div class="p-5 pt-4">
        <div class="flex items-center justify-between mb-6">
            <!-- Back Button & Title -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-9 h-9 flex items-center justify-center bg-gray-50 hover:bg-gray-100 text-gray-500 rounded-full transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight leading-none">Jadwal Saya</h2>
                    <p class="text-[10px] font-bold text-gray-500 mt-1 uppercase tracking-wider">{{ $teacher->name }}</p>
                </div>
            </div>
            
            <!-- Tahun Ajaran Badge -->
            <div class="flex flex-col items-end">
                <span class="text-[11px] font-black text-gray-900">TA {{ $activeYear->year_label }}</span>
                <span class="text-[9px] font-bold text-gray-500 uppercase tracking-wider">Semester {{ $activeYear->semester }}</span>
            </div>
        </div>

        @if($grid)
            @php
                $today = match(strtolower(now()->locale('id')->dayName)) {
                    'senin' => 1, 'selasa' => 2, 'rabu' => 3, 'kamis' => 4, 'jumat' => 5, 'sabtu' => 6, default => 1,
                };
                $daysArray = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab'];
            @endphp

            <div x-data="{ activeDay: {{ $today }} }">
                <!-- Tabs Hari Tanpa Gap -->
                <div class="flex bg-gray-100 rounded-xl p-1 mb-5">
                    @foreach($daysArray as $dayIdx => $dayLabel)
                        <button @click="activeDay = {{ $dayIdx }}" 
                            class="flex-1 py-2.5 rounded-lg text-[11px] font-black uppercase tracking-wider transition-all duration-200"
                            :class="activeDay === {{ $dayIdx }} ? 'bg-white text-purple-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'">
                            {{ $dayLabel }}
                        </button>
                    @endforeach
                </div>

                <!-- Konten Per Hari -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    @foreach($daysArray as $dayIdx => $dayLabel)
                        <div x-show="activeDay === {{ $dayIdx }}" style="display: none;" x-cloak>
                            @php
                                $dayEntries = $grid[$dayIdx] ?? [];
                            @endphp
                            
                            @if(empty($dayEntries))
                                <div class="py-8 text-center">
                                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <p class="text-[11px] font-bold text-gray-400">Jadwal tidak tersedia</p>
                                </div>
                            @else
                                <!-- Tracking UI -->
                                <div class="relative border-l-2 border-purple-100 ml-3 py-2 space-y-6">
                                    @foreach($dayEntries as $slotId => $slotEntries)
                                        @php $slot = $timeSlots->firstWhere('id', $slotId); @endphp
                                        @foreach($slotEntries as $entry)
                                            <a href="{{ route('teaching-journals.create', ['schedule_id' => $entry->id]) }}" class="relative pl-6 block group">
                                                <!-- Node -->
                                                <div class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-white border-[3px] border-purple-500 shadow-sm group-hover:scale-110 transition-transform"></div>
                                                
                                                <!-- Content -->
                                                <div class="w-full -mt-2.5 -ml-2 p-2.5 rounded-xl border border-transparent group-hover:bg-purple-50 group-hover:border-purple-100 transition-all cursor-pointer">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-[10px] font-black text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md group-hover:bg-purple-100 transition-colors">
                                                            {{ $slot?->start_time ? substr($slot->start_time, 0, 5) : '' }} - {{ $slot?->end_time ? substr($slot->end_time, 0, 5) : '' }}
                                                        </span>
                                                        <span class="text-[10px] font-bold text-gray-500 flex items-center gap-1.5 text-right">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2-2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                                            {{ $entry->schedule->classRoom?->name ?? '-' }}
                                                        </span>
                                                    </div>
                                                    <h4 class="text-sm font-bold text-gray-900 mb-1 group-hover:text-purple-700 transition-colors">{{ $entry->subject?->name ?? '-' }}</h4>
                                                    @if($entry->room?->name)
                                                    <p class="text-[10px] font-bold text-gray-500 flex items-center gap-1.5 mt-0.5">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                        Ruang {{ $entry->room->name }}
                                                    </p>
                                                    @endif
                                                </div>
                                            </a>
                                        @endforeach
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <p class="text-[11px] font-bold text-gray-400">Belum ada jadwal mengajar.</p>
            </div>
        @endif

        <div class="pb-20"></div>
    </div>
</x-app-layout>
