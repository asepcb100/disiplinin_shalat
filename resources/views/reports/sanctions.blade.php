<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-5">
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Laporan Kedisiplinan</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">{{ $activeYear?->year_label ?? 'Tidak ada tahun aktif' }} &middot; Semester {{ $activeYear?->semester }}</p>
            </div>
        </div>

        @include('reports._discipline_tabs')

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('reports.discipline') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-5">
            <input type="hidden" name="tab" value="sanksi">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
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
                <button type="submit" class="w-full bg-purple-600 text-white rounded-xl px-4 py-2 text-xs font-black shadow-md shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </form>

        <!-- Stats -->
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3 mb-5">
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Total</p>
                <p class="text-xl font-black text-gray-900 mt-1">{{ number_format($sanctionStats['total']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Teg. Lisan</p>
                <p class="text-xl font-black text-blue-600 mt-1">{{ number_format($sanctionStats['teguran_lisan']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Teg. Tertulis</p>
                <p class="text-xl font-black text-indigo-600 mt-1">{{ number_format($sanctionStats['teguran_tertulis']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Panggilan Ortu</p>
                <p class="text-xl font-black text-amber-600 mt-1">{{ number_format($sanctionStats['panggilan_ortu']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Skorsing</p>
                <p class="text-xl font-black text-orange-600 mt-1">{{ number_format($sanctionStats['skorsing']) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-3.5 border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Dikeluarkan</p>
                <p class="text-xl font-black text-red-600 mt-1">{{ number_format($sanctionStats['dikeluarkan']) }}</p>
            </div>
        </div>

        <!-- Export -->
        <div class="flex justify-between items-center mb-3">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Data Pembinaan</h3>
            </div>
            <a href="{{ route('reports.export.sanctions', ['start_date' => $startDate, 'end_date' => $endDate, 'class_id' => $classId]) }}" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 rounded-xl text-xs font-black transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Excel
            </a>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Tanggal</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Nama Siswa</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Kelas</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Tipe Pembinaan</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Pelanggaran</th>
                            <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sanctions as $s)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                                <td class="px-4 py-3 text-xs font-bold text-gray-700">{{ $s->sanction_date?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-xs font-bold text-gray-900">{{ $s->student->full_name ?? '-' }}</td>
                                <td class="px-4 py-3 text-xs font-bold text-gray-600">{{ $s->student->classRoom->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $stClass = match($s->sanction_type) {
                                            'teguran_lisan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'teguran_tertulis' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'panggilan_ortu' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'skorsing' => 'bg-orange-50 text-orange-700 border-orange-200',
                                            'dikeluarkan' => 'bg-red-50 text-red-700 border-red-200',
                                            default => 'bg-gray-50 text-gray-700 border-gray-200',
                                        };
                                        $stLabel = match($s->sanction_type) {
                                            'teguran_lisan' => 'Teguran Lisan',
                                            'teguran_tertulis' => 'Teguran Tertulis',
                                            'panggilan_ortu' => 'Panggilan Ortu',
                                            'skorsing' => 'Skorsing',
                                            'dikeluarkan' => 'Dikeluarkan',
                                            default => $s->sanction_type,
                                        };
                                    @endphp
                                    <span class="inline-block px-2 py-0.5 rounded-lg text-[10px] font-black border {{ $stClass }}">{{ $stLabel }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-gray-700">{{ $s->violation?->category->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if($s->status === 'selesai')
                                        <span class="inline-block px-2 py-0.5 rounded-lg text-[10px] font-black border bg-emerald-50 text-emerald-700 border-emerald-200">Selesai</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded-lg text-[10px] font-black border bg-amber-50 text-amber-700 border-amber-200">Diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-xs font-bold text-gray-400">Tidak ada data pembinaan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mb-6">{{ $sanctions->appends(request()->query())->links() }}</div>
    </div>
</x-app-layout>
