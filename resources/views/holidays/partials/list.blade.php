<div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            @forelse($holidays as $index => $holiday)
                <div class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-purple-50 transition-colors">

                    <!-- Info -->
                    <div class="flex-1 min-w-0 pr-4">
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="text-[13px] font-black text-gray-900 truncate">{{ $holiday->name }}</h4>
                            @if($holiday->end_date)
                                <span class="px-2 py-0.5 rounded-md bg-purple-100 text-purple-700 text-[9px] font-black uppercase tracking-wider shrink-0">Rentang</span>
                            @endif
                        </div>
                        <p class="text-[11px] font-bold text-gray-400">{{ $holiday->date->format('d M Y') }}@if($holiday->end_date) &bull; s.d {{ $holiday->end_date->format('d M Y') }}@endif</p>
                        @if($holiday->description)
                            <p class="text-[10px] font-bold text-gray-500 mt-0.5 truncate">{{ $holiday->description }}</p>
                        @endif
                    </div>

                    <!-- Actions (Edit & Delete) -->
                    <div class="flex items-center gap-1">
                        <a href="{{ route('holidays.edit', $holiday) }}" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-purple-100 hover:text-purple-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>

                        <form action="{{ route('holidays.destroy', $holiday->id) }}" method="POST" class="inline" id="delete-form-holiday-{{ $holiday->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete('delete-form-holiday-{{ $holiday->id }}')" class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Data Hari Libur</h3>
                    <p class="text-xs font-bold text-gray-500 mb-4">Silakan tambahkan hari libur baru.</p>
                </div>
            @endforelse
        </div>