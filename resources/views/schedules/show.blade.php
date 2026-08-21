<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('schedules.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-teal-600 hover:border-teal-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Jadwal: {{ $schedule->classRoom->name }}</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Tahun Ajaran {{ $schedule->academicYear->year_label }} (Semester {{ $schedule->academicYear->semester }})</p>
            </div>
            
            <a href="{{ route('schedules.edit', $schedule->id) }}" class="px-5 py-2.5 bg-teal-600 text-white text-sm font-black rounded-xl shadow-md shadow-teal-500/30 hover:bg-teal-700 transition-colors shrink-0">
                Edit Jadwal
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        @if($timeSlots->isEmpty())
            <div class="p-8 flex flex-col items-center justify-center text-center bg-white rounded-3xl shadow-sm border border-gray-200">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Sesi Waktu</h3>
                <p class="text-xs font-bold text-gray-500 mb-4">Tambahkan sesi waktu terlebih dahulu agar jadwal bisa disusun.</p>
                <a href="{{ route('time-slots.index') }}" class="px-5 py-2.5 bg-slate-800 text-white text-sm font-black rounded-xl hover:bg-slate-900 transition-colors shadow-sm">
                    Kelola Sesi Waktu
                </a>
            </div>
        @else
            <!-- Timetable Accordion Grouped by Day -->
            <div x-data="{ activeDay: 'Monday' }" class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-12">
                @php $dayIndex = 0; @endphp
                @foreach($days as $dayKey => $dayName)
                    <div class="border-b border-gray-200 last:border-0 {{ $dayIndex % 2 == 0 ? 'bg-white' : 'bg-slate-50/50' }}">
                        
                        <!-- Accordion Header: Hari -->
                        <button @click="activeDay = activeDay === '{{ $dayKey }}' ? null : '{{ $dayKey }}'" class="w-full flex items-center justify-between p-4 sm:px-6 hover:bg-teal-50/50 transition-colors text-left group">
                            <div class="flex items-center gap-3">
                                <div>
                                    <h3 class="text-base font-black text-gray-900 tracking-tight uppercase">{{ $dayName }}</h3>
                                </div>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm text-gray-400 border border-gray-100 group-hover:scale-110 transition-all">
                                <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': activeDay === '{{ $dayKey }}' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </button>
                        
                        <!-- Accordion Body: Jam Pelajaran -->
                        <div x-show="activeDay === '{{ $dayKey }}'" x-transition>
                            <div class="p-4 sm:px-6 py-6 bg-white border-t border-gray-100 shadow-inner">
                                <div class="flex flex-col gap-3">
                                    @foreach($timeSlots as $slot)
                                        @php
                                            $entry = $timetable[$dayKey][$slot->id] ?? null;
                                        @endphp
                                        
                                        <div class="flex items-stretch gap-4 p-3 rounded-2xl border {{ $slot->is_break ? 'border-orange-100 bg-orange-50/30' : 'border-gray-100 bg-gray-50/30' }} transition-colors hover:border-teal-100">
                                            
                                            <!-- Waktu Sesi -->
                                            <div class="w-24 shrink-0 flex flex-col items-center justify-center border-r {{ $slot->is_break ? 'border-orange-200' : 'border-gray-200' }} pr-4">
                                                <span class="text-[11px] font-black {{ $slot->is_break ? 'text-orange-600' : 'text-gray-700' }}">{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}</span>
                                                <span class="text-[9px] font-bold text-gray-400">s/d</span>
                                                <span class="text-[11px] font-black {{ $slot->is_break ? 'text-orange-600' : 'text-gray-700' }}">{{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</span>
                                            </div>
                                            
                                            <!-- Detail Mapel -->
                                            <div class="flex-1 flex flex-col justify-center py-1">
                                                @if($slot->is_break)
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center text-orange-500">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </div>
                                                        <h4 class="text-xs font-black text-orange-600 uppercase tracking-wider">{{ $slot->label ?? 'Istirahat' }}</h4>
                                                    </div>
                                                @else
                                                    @if($entry && $entry->subject)
                                                        <div class="flex justify-between items-start">
                                                            <div>
                                                                <div class="flex items-center gap-2 mb-1">
                                                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $entry->subject->color_hex ?? '#10B981' }};"></span>
                                                                    <span class="text-[10px] font-black uppercase tracking-wider" style="color: {{ $entry->subject->color_hex ?? '#10B981' }}">{{ $entry->subject->code }}</span>
                                                                </div>
                                                                <h4 class="text-sm font-bold text-gray-900 leading-tight mb-1">{{ $entry->subject->name }}</h4>
                                                                
                                                                @if($entry->teacher)
                                                                    <p class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                                                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                                        {{ $entry->teacher->user->name }}
                                                                    </p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="flex items-center gap-2 h-full">
                                                            <div class="w-1.5 h-1.5 bg-gray-300 rounded-full"></div>
                                                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kosong</span>
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                        
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @php $dayIndex++; @endphp
                @endforeach
            </div>

            <!-- Action Bar Fixed at Bottom for Mobile access to Edit -->
            <div class="fixed bottom-[80px] md:bottom-0 left-0 right-0 bg-white/80 backdrop-blur-md border-t border-gray-200 p-4 z-40 flex items-center justify-end sm:pl-64 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                <a href="{{ route('schedules.edit', $schedule->id) }}" class="w-full sm:w-auto px-6 py-3 bg-teal-600 text-white rounded-xl text-sm font-black shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    Mulai Isi / Edit Jadwal
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
