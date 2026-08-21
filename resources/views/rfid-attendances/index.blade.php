<x-app-layout>
<div class="px-4 md:px-6 py-5 flex flex-col gap-5">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h1 class="text-xl font-black text-gray-800 tracking-tight">Rekap Kehadiran</h1>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Data kehadiran siswa berdasarkan tap kartu di gerbang sekolah.</p>
        </div>
        <a href="{{ route('gate-scan.index') }}"
            class="inline-flex items-center gap-2 bg-[#136F7A] hover:bg-teal-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>
            </svg>
            Buka Terminal Scan
        </a>
    </div>

    @include('attendances._tabs')
    
    {{-- ===== JADWAL AKTIF HARI INI ===== --}}
    @if(isset($rules) && $rules->isNotEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach($rules as $rule)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-[#136F7A] animate-pulse"></div>
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Shift {{ ucfirst($rule->shift) }}</span>
                </div>
            </div>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-400">Masuk</span>
                    <span class="font-black text-[#0F4C5C]">{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-400">Pulang</span>
                    <span class="font-black text-[#0F4C5C]">{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- STATS --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <div class="text-2xl font-black text-gray-800">{{ $stats['total'] }}</div>
            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Total Scan</div>
        </div>
        <div class="bg-emerald-50 rounded-2xl border border-emerald-100 shadow-sm p-4">
            <div class="text-2xl font-black text-emerald-700">{{ $stats['hadir'] }}</div>
            <div class="text-xs font-bold text-emerald-500 uppercase tracking-wider mt-1">Tepat Waktu</div>
        </div>
        <div class="bg-orange-50 rounded-2xl border border-orange-100 shadow-sm p-4">
            <div class="text-2xl font-black text-orange-700">{{ $stats['terlambat'] }}</div>
            <div class="text-xs font-bold text-orange-500 uppercase tracking-wider mt-1">Terlambat</div>
        </div>
        <div class="bg-blue-50 rounded-2xl border border-blue-100 shadow-sm p-4">
            <div class="text-2xl font-black text-blue-700">{{ $stats['sudah_pulang'] }}</div>
            <div class="text-xs font-bold text-blue-500 uppercase tracking-wider mt-1">Sudah Pulang</div>
        </div>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('rfid-attendances.index') }}"
        class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <div class="flex flex-wrap gap-3 items-end">
            <div class="flex flex-col gap-1 min-w-[130px]">
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="text-sm rounded-xl border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 py-2 px-3">
            </div>
            <div class="flex flex-col gap-1 min-w-[130px]">
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="text-sm rounded-xl border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 py-2 px-3">
            </div>
            <div class="flex flex-col gap-1 min-w-[140px]">
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Kelas</label>
                <select name="class_id"
                    class="text-sm rounded-xl border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 py-2 px-3">
                    <option value="">Semua Kelas</option>
                    @foreach($classRooms as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1 min-w-[130px]">
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Status</label>
                <select name="status"
                    class="text-sm rounded-xl border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 py-2 px-3">
                    <option value="">Semua Status</option>
                    <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Hadir</option>
                    <option value="late" {{ request('status') === 'late' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div class="flex flex-col gap-1 flex-1 min-w-[150px]">
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Cari Siswa</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama siswa..."
                    class="text-sm rounded-xl border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 py-2 px-3">
            </div>
            <button type="submit"
                class="bg-[#136F7A] hover:bg-teal-800 text-white font-bold text-sm px-5 py-2 rounded-xl transition-all">
                Filter
            </button>
            <a href="{{ route('rfid-attendances.index') }}"
                class="text-sm font-bold text-gray-400 hover:text-gray-600 py-2 px-3 rounded-xl hover:bg-gray-50 transition-all">
                Reset
            </a>
        </div>
    </form>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($attendances->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/60">
                        <th class="text-left px-5 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Siswa</th>
                        <th class="text-left px-4 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Kelas</th>
                        <th class="text-center px-4 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tanggal</th>
                        <th class="text-center px-4 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Jam Masuk</th>
                        <th class="text-center px-4 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Jam Pulang</th>
                        <th class="text-center px-4 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($attendances as $attendance)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-sm shrink-0
                                    {{ in_array($attendance->status, ['hadir', 'present']) ? 'bg-emerald-50 text-emerald-600' : (in_array($attendance->status, ['terlambat', 'late']) ? 'bg-orange-50 text-orange-600' : 'bg-gray-100 text-gray-500') }}">
                                    {{ mb_substr($attendance->student->full_name ?? '?', 0, 1) }}
                                </div>
                                <span class="font-bold text-gray-800">{{ $attendance->student->full_name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-500 font-medium">{{ $attendance->classRoom->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-center text-gray-600 font-mono text-xs">
                            {{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-center font-mono font-bold text-gray-700">
                            {{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-center font-mono font-bold">
                            @if($attendance->check_out_time)
                                <span class="text-blue-600">{{ \Carbon\Carbon::parse($attendance->check_out_time)->format('H:i') }}</span>
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if(in_array($attendance->status, ['hadir', 'present']))
                                <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full">Hadir</span>
                            @elseif(in_array($attendance->status, ['terlambat', 'late']))
                                <span class="bg-orange-50 text-orange-700 text-xs font-bold px-3 py-1 rounded-full">Terlambat</span>
                            @else
                                <span class="bg-gray-100 text-gray-500 text-xs font-bold px-3 py-1 rounded-full">{{ ucfirst($attendance->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-gray-50">
            {{ $attendances->links() }}
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-16 text-gray-300">
            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>
            </svg>
            <p class="font-bold text-sm text-gray-400">Belum ada data absensi RFID</p>
            <p class="text-xs text-gray-300 mt-1">Coba ubah filter atau mulai scan kartu di terminal gerbang.</p>
        </div>
        @endif
    </div>

</div>
</x-app-layout>
