<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('schedules.show', $schedule->id) }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-teal-600 hover:border-teal-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Edit Jadwal: {{ $schedule->classRoom->name }}</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Tahun Ajaran {{ $schedule->academicYear->year_label }} (Semester {{ $schedule->academicYear->semester }})</p>
            </div>
        </div>

        <form action="{{ route('schedules.update', $schedule->id) }}" method="POST" id="schedule-form">
            @csrf
            @method('PUT')
            
            @if($timeSlots->isEmpty())
                <div class="p-8 flex flex-col items-center justify-center text-center bg-white rounded-3xl shadow-sm border border-gray-200 mb-24">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Sesi Waktu</h3>
                    <p class="text-xs font-bold text-gray-500 mb-4">Tambahkan sesi waktu terlebih dahulu agar jadwal bisa disusun.</p>
                </div>
            @else
                <!-- Timetable Accordion Grouped by Day -->
                <div x-data="{ activeDay: 'Monday' }" class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-24">
                    @php $dayIndex = 0; @endphp
                    @foreach($days as $dayKey => $dayName)
                        <div class="border-b border-gray-200 last:border-0 {{ $dayIndex % 2 == 0 ? 'bg-white' : 'bg-slate-50/50' }}">
                            
                            <!-- Accordion Header: Hari -->
                            <button type="button" @click="activeDay = activeDay === '{{ $dayKey }}' ? null : '{{ $dayKey }}'" class="w-full flex items-center justify-between p-4 sm:px-6 hover:bg-teal-50/50 transition-colors text-left group">
                                <div class="flex items-center gap-3">
                                    <div>
                                        <h3 class="text-base font-black text-gray-900 tracking-tight uppercase">{{ $dayName }}</h3>
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm text-gray-400 border border-gray-100 group-hover:scale-110 transition-all">
                                    <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': activeDay === '{{ $dayKey }}' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </button>
                            
                            <!-- Accordion Body: Form Pengisian Per Sesi -->
                            <div x-show="activeDay === '{{ $dayKey }}'" x-transition>
                                <div class="p-4 sm:px-6 py-6 bg-white border-t border-gray-100 shadow-inner">
                                    <div class="flex flex-col gap-4">
                                        @foreach($timeSlots as $slot)
                                            @php
                                                $key = $dayKey . '_' . $slot->id;
                                                $entry = $entries->get($key);
                                            @endphp
                                            
                                            <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl border {{ $slot->is_break ? 'border-orange-100 bg-orange-50/30' : 'border-gray-200 bg-gray-50/30' }} transition-colors">
                                                
                                                <!-- Waktu Sesi -->
                                                <div class="w-full sm:w-32 shrink-0 flex flex-row sm:flex-col items-center sm:items-start justify-between sm:justify-center sm:border-r {{ $slot->is_break ? 'border-orange-200' : 'border-gray-200' }} sm:pr-4 border-b sm:border-b-0 pb-3 sm:pb-0 mb-2 sm:mb-0">
                                                    <div class="flex flex-row sm:flex-col items-center sm:items-start gap-2 sm:gap-0">
                                                        <span class="text-[11px] font-black {{ $slot->is_break ? 'text-orange-600' : 'text-gray-900' }}">{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}</span>
                                                        <span class="text-[9px] font-bold text-gray-400 hidden sm:inline-block">s/d</span>
                                                        <span class="text-[9px] font-bold text-gray-400 sm:hidden">-</span>
                                                        <span class="text-[11px] font-black {{ $slot->is_break ? 'text-orange-600' : 'text-gray-900' }}">{{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</span>
                                                    </div>
                                                    <span class="text-[10px] font-bold {{ $slot->is_break ? 'text-orange-500' : 'text-gray-500' }} uppercase tracking-wider">{{ $slot->label ?? 'Sesi' }}</span>
                                                </div>
                                                
                                                <!-- Form Input -->
                                                <div class="flex-1 w-full">
                                                    @if($slot->is_break)
                                                        <div class="flex items-center gap-2 py-2">
                                                            <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center text-orange-500">
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            </div>
                                                            <span class="text-xs font-black text-orange-600 uppercase tracking-wider">Waktu Istirahat (Tidak bisa diisi jadwal)</span>
                                                        </div>
                                                    @else
                                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                            <!-- Subject Selection -->
                                                            <div>
                                                                <select name="entries[{{ $key }}][subject_id]" class="w-full bg-white border-gray-200 rounded-xl px-3 py-2.5 text-xs font-bold text-gray-700 focus:border-teal-500 focus:ring-1 focus:ring-teal-200 transition-all shadow-sm">
                                                                    <option value="">- Pilih Mapel -</option>
                                                                    @foreach($subjects as $subject)
                                                                        <option value="{{ $subject->id }}" {{ ($entry && $entry->subject_id == $subject->id) ? 'selected' : '' }}>
                                                                            {{ $subject->code }} - {{ Str::limit($subject->name, 20) }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            
                                                            <!-- Teacher Selection -->
                                                            <div>
                                                                <select name="entries[{{ $key }}][teacher_id]" class="w-full bg-white border-gray-200 rounded-xl px-3 py-2.5 text-xs font-bold text-gray-700 focus:border-teal-500 focus:ring-1 focus:ring-teal-200 transition-all shadow-sm">
                                                                    <option value="">- Pilih Guru Pengajar -</option>
                                                                    @foreach($teachers as $teacher)
                                                                        <option value="{{ $teacher->id }}" {{ ($entry && $entry->teacher_id == $teacher->id) ? 'selected' : '' }}>
                                                                            {{ Str::limit($teacher->user->name, 20) }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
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
            @endif

            <!-- Action Bar Fixed at Bottom -->
            <div class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-md border-t border-gray-200 p-4 z-50 flex items-center justify-end gap-3 sm:pl-64">
                <a href="{{ route('schedules.show', $schedule->id) }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors shadow-sm">Batal</a>
                <button type="submit" name="publish" value="0" class="px-6 py-3 bg-orange-100 text-orange-600 rounded-xl text-sm font-black hover:bg-orange-200 transition-colors shadow-sm">Simpan Draf</button>
                <button type="submit" name="publish" value="1" class="px-6 py-3 bg-teal-600 text-white rounded-xl text-sm font-black shadow-lg shadow-teal-500/30 hover:bg-teal-700 transition-colors">Simpan & Publikasikan</button>
            </div>
        </form>
    </div>
</x-app-layout>
