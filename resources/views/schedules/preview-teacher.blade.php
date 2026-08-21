<x-app-layout :title="'Jadwal ' . $teacher->user->name">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Preview Jadwal Guru: {{ $teacher->user->name }}
        </h2>
    </x-slot>

    @push('styles')
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .print-table { page-break-inside: auto; border: none !important; box-shadow: none !important; padding: 0 !important; }
            /* hide layout elements */
            nav, aside, header { display: none !important; }
            main { padding: 0 !important; margin: 0 !important; }
            .schedule-grid { border: 2px solid #000 !important; }
            .schedule-grid th, .schedule-grid td { border: 1px solid #000 !important; }
        }
        .schedule-grid th, .schedule-grid td { border: 1px solid #e2e8f0; text-align: center; vertical-align: middle; }
        .schedule-grid thead th { background: #f8fafc; font-size: 0.75rem; font-weight: 900; text-transform: uppercase; padding: 0.5rem; color: #475569; }
        .schedule-grid tbody td { font-size: 0.75rem; padding: 0; }
        .entry-block { padding: 0.4rem; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 60px; }
    </style>
    @endpush

    <div class="p-4 md:p-6">
        <div class="max-w-[1200px] mx-auto bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 print-table">
            <div class="flex justify-between items-start mb-6 border-b border-gray-100 pb-4">
                <div>
                    <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Jadwal {{ $teacher->user->name }}</h1>
                    <p class="text-gray-500 font-bold mt-1 text-xs">Tahun Ajaran {{ $activeYear->year_label }} Semester {{ ucfirst($activeYear->semester) }}</p>
                </div>
                <a href="{{ route('schedules.preview.teacher.pdf', $teacher) }}" target="_blank" class="no-print px-4 py-2.5 bg-slate-800 text-white rounded-xl text-xs font-black shadow-md hover:bg-slate-900 flex items-center gap-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Lihat PDF
                </a>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="schedule-grid w-full border-collapse">
                    <thead>
                        <tr>
                            <th class="w-24 border-b-2 border-slate-200">Waktu</th>
                            @foreach($days as $dayLabel)
                                <th class="w-1/6 border-b-2 border-slate-200">{{ $dayLabel }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($timeSlots as $slot)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="font-bold whitespace-nowrap bg-slate-50 text-[10px] sm:text-xs">
                                    {{ $slot->start_time ? substr($slot->start_time, 0, 5) : '' }} - {{ $slot->end_time ? substr($slot->end_time, 0, 5) : '' }}
                                </td>
                                @if($slot->is_break)
                                    <td colspan="{{ count($days) }}" class="bg-orange-50/50 text-orange-600 font-black tracking-widest uppercase py-2 text-[10px]">☕ ISTIRAHAT</td>
                                @else
                                    @foreach($days as $dayKey => $dayLabel)
                                        @php
                                            $entries = $teacherGrid[$teacher->id][$dayKey][$slot->id] ?? [];
                                        @endphp
                                        <td class="h-16 relative">
                                            @if(count($entries) > 0)
                                                <div class="flex flex-col h-full">
                                                    @foreach($entries as $entry)
                                                        @php
                                                            $sched = $schedules->firstWhere('id', $entry->schedule_id);
                                                            $className = $sched ? $sched->classRoom->name : 'Unknown';
                                                            $colorHex = $entry->subject->color_hex ?? '#6366f1';
                                                        @endphp
                                                        <div class="flex-1 min-h-[60px] p-1 flex flex-col justify-center items-center relative" style="background-color: {{ $colorHex }}15; border-left: 4px solid {{ $colorHex }}; {{ !$loop->last ? 'border-bottom: 1px solid #e2e8f0;' : '' }}">
                                                            <div class="font-black text-slate-800 leading-tight mb-0.5 text-[10px] sm:text-xs uppercase px-1">{{ $entry->subject->name ?? '' }}</div>
                                                            <div class="text-[9px] font-bold text-slate-600 bg-white/60 px-1 rounded">{{ $className }}</div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                    @endforeach
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
