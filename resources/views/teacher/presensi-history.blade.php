<x-app-layout :title="'Riwayat Presensi'">
    <div class="p-5 pt-4 pb-24">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('dashboard') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-colors shadow-sm shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight leading-tight">Riwayat Presensi</h2>
                <p class="text-[11px] font-bold text-gray-400 mt-0.5">Jadwal kehadiran Anda</p>
            </div>
            <a href="{{ route('teacher.presensi-gps') }}" class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 hover:bg-emerald-100 transition-colors shrink-0" title="Presensi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-3 gap-3 mb-6">
            @php
                $hours = intdiv($totalMinutes, 60);
                $mins = $totalMinutes % 60;
                $durText = $hours > 0 ? "{$hours}j {$mins}m" : "{$mins}m";
            @endphp
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                <p class="text-2xl font-black text-slate-800 leading-none">{{ $recordCount }}</p>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-2">Total Hari</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                <p class="text-2xl font-black text-teal-600 leading-none">{{ $monthCount }}</p>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-2">Bulan Ini</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                <p class="text-xl font-black text-orange-500 leading-none whitespace-nowrap">{{ $durText }}</p>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-2">Menit Kerja</p>
            </div>
        </div>

        @if($attendances->isEmpty())
            <div class="bg-white rounded-3xl p-8 text-center border border-gray-100 shadow-sm">
                <div class="w-14 h-14 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-sm font-black text-gray-900 mb-1">Belum ada riwayat presensi</p>
                <p class="text-xs font-bold text-gray-400 mb-4">Mulai absen hari ini agar kehadiran tercatat.</p>
                <a href="{{ route('teacher.presensi-gps') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-500 text-white text-xs font-black shadow-lg shadow-emerald-500/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Presensi Sekarang
                </a>
            </div>
        @else
            @php
                $lastMonthKey = null;
            @endphp
            <div class="space-y-3">
                @foreach($attendances as $att)
                    @php
                        $dateLabel = \Carbon\Carbon::parse($att->date)->locale('id')->isoFormat('dddd, D MMMM YYYY');
                        $monthKey = \Carbon\Carbon::parse($att->date)->locale('id')->isoFormat('MMMM YYYY');
                        $checkIn = $att->check_in_time ? \Carbon\Carbon::parse($att->check_in_time)->format('H:i') : null;
                        $checkOut = $att->check_out_time ? \Carbon\Carbon::parse($att->check_out_time)->format('H:i') : null;
                        $durMinutes = ($att->check_in_time && $att->check_out_time)
                            ? abs((int) \Carbon\Carbon::parse($att->check_out_time)->diffInMinutes(\Carbon\Carbon::parse($att->check_in_time)))
                            : null;
                        $durText = $durMinutes !== null
                            ? (($h = intdiv($durMinutes, 60)) > 0 ? "{$h}j " . ($durMinutes % 60) . "m" : ($durMinutes % 60) . "m")
                            : '—';
                        $statusClass = match(strtolower($att->status ?? 'hadir')) {
                            'terlambat' => 'bg-orange-100 text-orange-700',
                            'tidak_hadir' => 'bg-red-100 text-red-700',
                            'izin' => 'bg-blue-100 text-blue-700',
                            'sakit' => 'bg-amber-100 text-amber-700',
                            default => 'bg-emerald-100 text-emerald-700',
                        };
                        $statusLabel = match(strtolower($att->status ?? 'hadir')) {
                            'terlambat' => 'Terlambat',
                            'tidak_hadir' => 'Tidak Hadir',
                            'izin' => 'Izin',
                            'sakit' => 'Sakit',
                            default => 'Hadir',
                        };
                    @endphp

                    @if($monthKey !== $lastMonthKey)
                        @php $lastMonthKey = $monthKey; @endphp
                        <div class="flex items-center gap-2 pt-1">
                            <div class="w-1 h-4 bg-teal-500 rounded-full"></div>
                            <h3 class="text-xs font-black text-gray-700 uppercase tracking-wider">{{ $monthKey }}</h3>
                        </div>
                    @endif

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-xs font-black text-gray-900">{{ $dateLabel }}</p>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wide {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
                                    <svg class="w-[18px] h-[18px] text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-black text-slate-800 leading-none">{{ $checkIn ?? '—' }}</p>
                                    <p class="text-[9px] font-semibold text-slate-400 mt-1">Masuk</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center shrink-0">
                                    <svg class="w-[18px] h-[18px] text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-black text-slate-800 leading-none">{{ $checkOut ?? '—' }}</p>
                                    <p class="text-[9px] font-semibold text-slate-400 mt-1">Pulang</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-50">
                            <div class="flex items-center gap-2 min-w-0">
                                @if($att->location)
                                    <svg class="w-3.5 h-3.5 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="text-[10px] font-bold text-gray-400 truncate">{{ $att->location->name }}</span>
                                @else
                                    <svg class="w-3.5 h-3.5 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">{{ $att->source ?? 'manual' }}</span>
                                @endif
                            </div>
                            <span class="text-[10px] font-black text-orange-500 whitespace-nowrap">{{ $durText }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center mt-6">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
