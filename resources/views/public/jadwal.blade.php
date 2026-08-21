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
                    <div class="text-base font-black leading-tight">Jadwal Pelajaran</div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-bold opacity-60">{{ now()->locale('id')->translatedFormat('l') }}</div>
                <div class="text-sm font-mono font-black clock-top">00:00</div>
            </div>
        </div>

        <div class="relative z-10 flex flex-col flex-1 py-6 px-5">

            <!-- Class Selection Modal -->
            <div x-data="{ modalOpen: false }">
                <button @click="modalOpen = true" class="w-full mb-5 bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-700 flex justify-between items-center shadow-sm hover:border-teal-200 transition-colors">
                    <span>{{ $selectedClass ? 'Kelas: ' . $selectedClass->name : 'Pilih Kelas' }}</span>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <!-- Modal Backdrop -->
                <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm" @click="modalOpen = false" x-cloak></div>

                <!-- Modal Content -->
                <div x-show="modalOpen" x-transition.scale.origin.bottom class="fixed inset-x-0 bottom-0 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 z-50 bg-white rounded-t-3xl sm:rounded-3xl shadow-xl w-full sm:max-w-md max-h-[80vh] flex flex-col" x-cloak>
                    <!-- Handle for mobile -->
                    <div class="sm:hidden w-12 h-1.5 bg-gray-200 rounded-full mx-auto mt-3 mb-1"></div>
                    
                    <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-black text-gray-800 text-lg">Pilih Kelas</h3>
                        <button @click="modalOpen = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-50 text-gray-500 hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    
                    <div class="p-5 overflow-y-auto">
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($classes as $class)
                                <a href="{{ route('public.jadwal', ['class_id' => $class->id]) }}"
                                   class="px-4 py-3 rounded-xl text-center text-sm font-bold transition-colors {{ $selectedClass?->id === $class->id ? 'bg-teal-50 text-teal-600 border-2 border-teal-500' : 'bg-gray-50 text-gray-600 hover:bg-gray-100 border-2 border-transparent' }}">
                                    {{ $class->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            @if($selectedClass)


                <!-- Day Tabs (Segmented Control) -->
                <div x-data="{ activeTab: {{ $todayDayNum >= 1 && $todayDayNum <= 6 ? $todayDayNum : 1 }} }">
                    <div class="flex mb-6 bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                        @foreach($days as $num => $name)
                            <button @click="activeTab = {{ $num }}"
                                :class="activeTab === {{ $num }} ? 'bg-orange-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'"
                                class="flex-1 px-1 sm:px-2 py-2.5 text-[10px] sm:text-xs font-black whitespace-nowrap transition-colors border-r border-gray-200 last:border-0 relative">
                                {{ $name }}
                                @if($num === $todayDayNum)
                                    <span class="absolute top-1 right-1 w-1.5 h-1.5 bg-current opacity-50 rounded-full inline-block"></span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    @foreach($days as $num => $name)
                        <div x-show="activeTab === {{ $num }}" style="{{ $num !== ($todayDayNum >= 1 && $todayDayNum <= 6 ? $todayDayNum : 1) ? 'display:none;' : '' }}">
                            @php $dayEntries = $entries->get($num, collect())->sortBy('timeSlot.sequence'); @endphp
                            @if($dayEntries->isEmpty())
                                <div class="text-center py-12 text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <p class="text-sm font-bold">Tidak ada jadwal</p>
                                </div>
                            @else
                                <!-- Timeline -->
                                <div class="relative pl-16">
                                    <div class="absolute left-10 top-0 bottom-0 w-0.5 bg-gray-100"></div>
                                    <div class="space-y-3">
                                        @foreach($dayEntries as $entry)
                                            <div class="relative">
                                                <!-- Time -->
                                                <div class="absolute -left-16 top-3 text-right">
                                                    <p class="text-[10px] font-black text-gray-500">{{ optional($entry->timeSlot)->start_time ? \Carbon\Carbon::parse($entry->timeSlot->start_time)->format('H:i') : '-' }}</p>
                                                    <p class="text-[9px] text-gray-400">{{ optional($entry->timeSlot)->end_time ? \Carbon\Carbon::parse($entry->timeSlot->end_time)->format('H:i') : '' }}</p>
                                                </div>
                                                <!-- Node -->
                                                <div class="absolute -left-[18px] top-3.5 w-3 h-3 rounded-full bg-teal-400 border-2 border-white shadow-sm"></div>
                                                <!-- Card -->
                                                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50">
                                                    <p class="text-sm font-black text-gray-800">{{ $entry->subject?->name ?? 'Istirahat' }}</p>
                                                    <p class="text-[11px] font-bold text-gray-500 mt-0.5">{{ $entry->teacher?->name ?? '-' }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 text-gray-400">
                    <p class="text-sm font-bold">Pilih kelas untuk melihat jadwal</p>
                </div>
            @endif

        </div>
    </div>
</x-layouts.landing>
