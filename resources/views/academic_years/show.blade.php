<x-app-layout>
    <div class="p-5 pt-4">
        @php
            // Satu query untuk dua semester beserta jumlah kelasnya.
            $periods = $academicYear->periods()->withCount('classRooms')->get();
        @endphp

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('academic-years.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-black text-gray-900 tracking-tight truncate">{{ $academicYear->year_label }}</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Detail Tahun Pelajaran</p>
            </div>
            <a href="{{ route('academic-years.edit', $academicYear) }}" title="Edit tahun pelajaran" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                </svg>
            </a>
        </div>

        <!-- Ringkasan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-4">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-1 h-4 bg-purple-600 rounded-full shrink-0"></div>
                    <h3 class="text-[13px] font-black text-gray-900">Ringkasan</h3>
                </div>
                @if($academicYear->is_active)
                    <span class="px-2 py-0.5 rounded-md bg-green-100 text-green-700 text-[9px] font-black uppercase tracking-wider shrink-0">Aktif</span>
                @endif
            </div>

            <div class="p-5 grid grid-cols-2 gap-3">
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="block text-[9px] font-black text-gray-500 uppercase tracking-wider">Ganjil Mulai</span>
                    <span class="block text-sm font-black text-gray-900 mt-0.5">{{ $academicYear->ganjil_start?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="block text-[9px] font-black text-gray-500 uppercase tracking-wider">Ganjil Selesai</span>
                    <span class="block text-sm font-black text-gray-900 mt-0.5">{{ $academicYear->ganjil_end?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="block text-[9px] font-black text-gray-500 uppercase tracking-wider">Genap Mulai</span>
                    <span class="block text-sm font-black text-gray-900 mt-0.5">{{ $academicYear->genap_start?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-xl">
                    <span class="block text-[9px] font-black text-gray-500 uppercase tracking-wider">Genap Selesai</span>
                    <span class="block text-sm font-black text-gray-900 mt-0.5">{{ $academicYear->genap_end?->format('d M Y') ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Semester -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                <h3 class="text-[13px] font-black text-gray-900">Semester ({{ $periods->count() }})</h3>
            </div>

            @forelse($periods as $period)
                <div class="p-4 border-b border-gray-100 last:border-0 flex items-start justify-between gap-3 hover:bg-purple-50 transition-colors">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <span class="text-[13px] font-black text-gray-900">{{ $period->name }}</span>
                            @if($period->is_current)
                                <span class="px-2 py-0.5 rounded-md bg-purple-100 text-purple-700 text-[9px] font-black uppercase tracking-wider">Sedang Berjalan</span>
                            @endif
                            @if($period->startsNewSchoolYear())
                                <span class="px-2 py-0.5 rounded-md bg-blue-100 text-blue-700 text-[9px] font-black uppercase tracking-wider">Buka Tahun Baru</span>
                            @endif
                        </div>
                        <p class="text-[11px] font-bold text-gray-400">{{ $period->start_date?->format('d M Y') }} - {{ $period->end_date?->format('d M Y') }} &bull; {{ $period->class_rooms_count }} kelas</p>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        @if($period->is_current)
                            <a href="{{ route('academic-years.promotion.index', $period) }}" title="Promosi {{ $period->name }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-purple-600 text-white text-[10px] font-black uppercase tracking-wider shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                                Promosi
                            </a>
                        @endif
                        <a href="{{ route('academic-years.clone', $period) }}" title="Salin struktur ke {{ $period->name }}" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2h-2m-6 0h12m0 0l-3-3m3 3l-3 3"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Data Semester</h3>
                    <p class="text-xs font-bold text-gray-500">Simpan ulang tahun pelajaran ini untuk membuat periode Ganjil dan Genap.</p>
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>
