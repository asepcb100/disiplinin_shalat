<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-5">
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Laporan Absensi</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">{{ $activeYear?->year_label ?? 'Tidak ada tahun aktif' }} &middot; Semester {{ $activeYear?->semester }}</p>
            </div>
        </div>

        @include('reports._attendance_tabs')

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('reports.attendance') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5">
            <input type="hidden" name="tab" value="gps">
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Kelas</label>
                    <select name="class_id" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                        <option value="">Semua Kelas</option>
                        @foreach($classRooms as $cr)
                            <option value="{{ $cr->id }}" {{ $classId == $cr->id ? 'selected' : '' }}>{{ $cr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-1.5">Status</label>
                    <select name="status" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-700 focus:border-purple-500 focus:ring-1 focus:ring-purple-200">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ $status == 'hadir' ? 'selected' : '' }}>Hadir Tepat Waktu</option>
                        <option value="terlambat" {{ $status == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white rounded-xl px-4 py-2 text-xs font-black shadow-md shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </form>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Total Presensi GPS</p>
                <p class="text-xl font-black text-gray-900 mt-1">{{ number_format($stats['total']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Hadir Tepat Waktu</p>
                <p class="text-xl font-black text-emerald-600 mt-1">{{ number_format($stats['hadir']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Terlambat</p>
                <p class="text-xl font-black text-orange-500 mt-1">{{ number_format($stats['terlambat']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Sudah Pulang (Check Out)</p>
                <p class="text-xl font-black text-blue-600 mt-1">{{ number_format($stats['sudah_pulang']) }}</p>
            </div>
        </div>

        <!-- Export -->
        <div class="flex justify-between items-center mb-3">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Data Rekap Presensi GPS</h3>
            </div>
            <a href="{{ route('reports.export.gps', ['start_date' => $startDate, 'end_date' => $endDate, 'class_id' => $classId, 'status' => $status]) }}" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 rounded-xl text-xs font-black transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Excel
            </a>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Tanggal</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Siswa</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Kelas</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Waktu Masuk</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Waktu Pulang</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Lokasi</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($attendances as $att)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="px-4 py-3 text-xs font-bold text-gray-600 whitespace-nowrap">{{ $att->date?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        @if($att->student?->photo_path)
                                            <img src="{{ asset('storage/' . $att->student->photo_path) }}" class="w-7 h-7 rounded-full object-cover">
                                        @else
                                            <div class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center text-[10px] font-black text-emerald-600">
                                                {{ substr($att->student?->full_name ?? 'S', 0, 2) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="text-xs font-black text-gray-900">{{ $att->student?->full_name ?? '-' }}</p>
                                            <p class="text-[10px] font-bold text-gray-400">{{ $att->student?->nisn ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-gray-600 whitespace-nowrap">{{ $att->student?->classRoom?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-xs font-bold text-emerald-600 whitespace-nowrap">
                                    {{ $att->check_in_time ? \Carbon\Carbon::parse($att->check_in_time)->format('H:i:s') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-blue-600 whitespace-nowrap">
                                    {{ $att->check_out_time ? \Carbon\Carbon::parse($att->check_out_time)->format('H:i:s') : 'Belum Pulang' }}
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-xs font-bold text-gray-900 whitespace-nowrap">{{ $att->location?->name ?? 'Lokasi Tanpa Nama' }}</p>
                                    @if($att->check_in_latitude && $att->check_in_longitude)
                                        <p class="text-[10px] font-bold text-gray-400">{{ number_format((float) $att->check_in_latitude, 6, '.') }}, {{ number_format((float) $att->check_in_longitude, 6, '.') }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @php
                                        $isLate = in_array($att->status, ['terlambat', 'late']);
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black border uppercase {{ $isLate ? 'bg-orange-50 text-orange-600 border-orange-200' : 'bg-emerald-50 text-emerald-600 border-emerald-200' }}">
                                        {{ $isLate ? 'Terlambat' : 'Hadir Tepat Waktu' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-gray-400">{{ $att->notes ?? 'Presensi GPS' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-xs font-bold text-gray-400">
                                    Tidak ada data presensi GPS yang ditemukan untuk filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($attendances->hasPages())
            <div class="mt-4">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</x-app-layout>