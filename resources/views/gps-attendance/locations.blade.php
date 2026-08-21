<x-app-layout>
    <div class="p-5 pt-4" x-data="{ search: '' }">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-blue-600 hover:border-blue-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Lokasi GPS Presensi</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Manajemen Titik Koordinat & Geofence</p>
            </div>
            <a href="{{ route('gps-attendance.locations.create') }}"
                class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </a>
        </div>

        <!-- Search & Filter -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model="search" placeholder="Cari nama lokasi, alamat..."
                    class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
            </div>
        </div>

        <!-- List Header -->
        <div class="flex justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-blue-600 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Titik GPS</h3>
                </div>
            </div>
        </div>

        <!-- List Container -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            @forelse($locations as $index => $loc)
                <div x-show="search === '' || '{{ strtolower($loc->name) }}'.includes(search.toLowerCase()) || '{{ strtolower($loc->address) }}'.includes(search.toLowerCase())"
                    class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-blue-50 transition-colors">
                    
                    <div class="flex items-center gap-4 flex-1 min-w-0 pr-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 shrink-0 border border-blue-200">
                            <!-- Map Pin Icon -->
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <h4 class="text-[13px] font-black text-gray-900 truncate flex items-center gap-2">
                                {{ $loc->name }}
                                @if($loc->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9.5px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9.5px] font-black bg-gray-100 text-gray-800 border border-gray-200">Nonaktif</span>
                                @endif
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9.5px] font-black bg-teal-100 text-teal-800 border border-teal-200">{{ $loc->radius_meters }} meter</span>
                            </h4>
                            <p class="text-[11px] font-bold text-gray-400 mt-1 truncate">
                                {{ $loc->address }} &bull; <span class="font-mono text-gray-500">{{ $loc->latitude }}, {{ $loc->longitude }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-1 relative z-10">
                        <a href="{{ route('gps-attendance.locations.edit', $loc->id) }}"
                            class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                </path>
                            </svg>
                        </a>

                        <form action="{{ route('gps-attendance.locations.destroy', $loc->id) }}" method="POST" class="inline"
                            id="delete-form-location-{{ $loc->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete('delete-form-location-{{ $loc->id }}')"
                                class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Titik Lokasi GPS</h3>
                    <p class="text-xs font-bold text-gray-500 mb-4">Silakan tambahkan titik lokasi presensi GPS baru.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
