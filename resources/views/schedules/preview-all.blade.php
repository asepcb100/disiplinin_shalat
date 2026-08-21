<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Semua Jadwal - {{ $activeYear->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .print-table { page-break-inside: auto; }
            .print-table tr { page-break-inside: avoid; page-break-after: auto; }
        }
        .schedule-grid th, .schedule-grid td { border: 1px solid #cbd5e1; text-align: center; vertical-align: middle; }
        .schedule-grid thead th { background: #f1f5f9; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .schedule-grid tbody td { font-size: 0.75rem; }
    </style>
</head>
<body class="bg-gray-100 p-8 min-h-screen text-gray-800">

    <div class="max-w-[1400px] mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
        <div class="flex justify-between items-start mb-8 border-b border-gray-200 pb-4">
            <div>
                <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Jadwal Pelajaran Keseluruhan</h1>
                <p class="text-gray-500 font-bold mt-1">Tahun Ajaran {{ $activeYear->year_label }} Semester {{ ucfirst($activeYear->semester) }}</p>
            </div>
            <button onclick="window.print()" class="no-print px-6 py-2.5 bg-slate-800 text-white rounded-lg font-bold hover:bg-slate-900 flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Jadwal
            </button>
        </div>

        @foreach($days as $dayKey => $dayLabel)
            <div class="mb-10 print-table">
                <h2 class="text-lg font-black text-slate-800 mb-3">{{ $dayLabel }}</h2>
                <div class="overflow-x-auto">
                    <table class="schedule-grid w-full border-collapse">
                        <thead>
                            <tr>
                                <th class="p-2 w-24">Waktu</th>
                                @foreach($schedules as $schedule)
                                    <th class="p-2 min-w-[120px]">{{ $schedule->classRoom->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($timeSlots as $slot)
                                <tr>
                                    <td class="p-2 font-bold whitespace-nowrap bg-slate-50">
                                        {{ $slot->start_time ? substr($slot->start_time, 0, 5) : '' }} - {{ $slot->end_time ? substr($slot->end_time, 0, 5) : '' }}
                                    </td>
                                    @if($slot->is_break)
                                        <td colspan="{{ count($schedules) }}" class="p-2 bg-orange-50 text-orange-600 font-black tracking-widest uppercase">ISTIRAHAT</td>
                                    @else
                                        @foreach($schedules as $schedule)
                                            @php
                                                $entry = $grid[$dayKey][$slot->id][$schedule->id] ?? null;
                                            @endphp
                                            <td class="p-2 h-16">
                                                @if($entry)
                                                    <div class="font-black text-slate-800 leading-tight mb-1">{{ $entry->subject->name ?? '' }}</div>
                                                    <div class="text-[10px] font-bold text-slate-500">{{ $entry->teacher->user->name ?? '' }}</div>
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
        @endforeach
    </div>

</body>
</html>
