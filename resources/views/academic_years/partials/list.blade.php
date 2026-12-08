        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            @forelse($academicYears as $index => $year)
                <div class="flex items-start justify-between gap-3 p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-purple-50 transition-colors">
                    
                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <a href="{{ route('academic-years.show', $year) }}" class="text-[13px] font-black text-gray-900 hover:text-purple-600 transition-colors truncate">{{ $year->year_label }}</a>
                            @if($year->is_active)
                                <span class="px-2 py-0.5 rounded-md bg-green-100 text-green-700 text-[9px] font-black uppercase tracking-wider">Aktif</span>
                            @endif
                            @if($year->periods->count() < 2)
                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-700 text-[9px] font-black uppercase tracking-wider">Semester Kurang</span>
                            @endif
                        </div>
                        <p class="text-[11px] font-bold text-gray-400">{{ $year->start_date?->format('M Y') }} - {{ $year->end_date?->format('M Y') }} &bull; {{ $year->periods->count() }} semester</p>

                        <!-- Semester badges -->
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            @foreach($year->periods as $period)
                                <div class="flex items-center gap-1">
                                    @if($period->is_current)
                                        <a href="{{ route('academic-years.promotion.index', $period) }}" title="Promosi {{ $period->name }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-purple-50 border border-purple-200 ring-1 ring-purple-100 text-purple-700 text-[10px] font-black uppercase tracking-wider hover:bg-purple-100 hover:ring-purple-300 transition-all">
                                            {{ $period->semester }}
                                            <span class="font-bold normal-case tracking-normal text-purple-500">{{ $period->start_date?->format('M Y') }} - {{ $period->end_date?->format('M Y') }}</span>
                                            <span class="px-1.5 py-0.5 rounded-md bg-purple-600 text-white text-[8px] font-black tracking-wider">Aktif</span>
                                        </a>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-gray-50 border border-gray-200 text-gray-600 text-[10px] font-black uppercase tracking-wider">
                                            {{ $period->semester }}
                                            <span class="font-bold normal-case tracking-normal text-gray-400">{{ $period->start_date?->format('M Y') }} - {{ $period->end_date?->format('M Y') }}</span>
                                        </span>
                                    @endif

                                    <a href="{{ route('academic-years.clone', $period) }}" title="Salin struktur ke {{ $period->name }}" class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-400 hover:bg-blue-100 hover:text-blue-600 transition-colors shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2h-2m-6 0h12m0 0l-3-3m3 3l-3 3"></path></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Actions (Edit & Delete) -->
                    <div class="flex items-center gap-1 shrink-0">
                        <a href="{{ route('academic-years.edit', $year) }}" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-purple-100 hover:text-purple-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        
                        <form action="{{ route('academic-years.destroy', $year->id) }}" method="POST" class="inline" id="delete-form-year-{{ $year->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete('delete-form-year-{{ $year->id }}')" class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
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
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Data Tahun Pelajaran</h3>
                    <p class="text-xs font-bold text-gray-500 mb-4">Silakan tambahkan tahun pelajaran baru.</p>
                </div>
            @endforelse
        </div>
