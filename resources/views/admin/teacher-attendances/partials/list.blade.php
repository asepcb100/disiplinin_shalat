@if($records->count() > 0)
    <div class="space-y-3">
        @foreach($records as $record)
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm hover:border-purple-200 hover:shadow-md transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center shrink-0 border border-purple-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <div>
                                <h4 class="text-sm font-black text-gray-900 truncate">{{ $record->user->name ?? '-' }}</h4>
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                                    NIP: {{ $record->user->teacher->employee_number ?? '-' }}
                                </p>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider 
                                {{ $record->check_in_time && $record->check_out_time ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $record->check_in_time && $record->check_out_time ? 'Selesai' : 'Hadir' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-3">
                            <div class="bg-gray-50 rounded-xl p-2.5 border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                    Absen Masuk
                                </p>
                                <p class="text-sm font-black text-gray-900">
                                    {{ $record->check_in_time ? \Carbon\Carbon::parse($record->check_in_time)->format('H:i') : '-' }}
                                </p>
                                @if($record->location)
                                <p class="text-[9px] font-bold text-gray-400 truncate mt-0.5" title="{{ $record->location->name }}">
                                    📍 {{ $record->location->name }}
                                </p>
                                @endif
                            </div>
                            
                            <div class="bg-gray-50 rounded-xl p-2.5 border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Absen Pulang
                                </p>
                                <p class="text-sm font-black text-gray-900">
                                    {{ $record->check_out_time ? \Carbon\Carbon::parse($record->check_out_time)->format('H:i') : '-' }}
                                </p>
                                @if($record->location)
                                <p class="text-[9px] font-bold text-gray-400 truncate mt-0.5" title="{{ $record->location->name }}">
                                    📍 {{ $record->location->name }}
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6 border-t border-gray-100 pt-6" id="pagination-links">
        {{ $records->links() }}
    </div>
@else
    <div class="bg-white rounded-3xl border border-gray-100 border-dashed p-12 text-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"></path>
            </svg>
        </div>
        <h3 class="text-lg font-black text-gray-900 mb-1">Belum Ada Data</h3>
        <p class="text-sm font-bold text-gray-500">Tidak ada presensi guru yang tercatat untuk filter ini.</p>
    </div>
@endif
