<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($extracurriculars as $ekskul)
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition-shadow relative group">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center font-black text-lg border border-orange-100 shrink-0">
                {{ substr($ekskul->name, 0, 1) }}
            </div>
            
            <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('extracurriculars.show', $ekskul->id) }}"
                    class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:text-purple-500 hover:bg-purple-50 transition-colors" title="Detail & Peserta">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                </a>
                <button @click="openEditModal({{ json_encode($ekskul) }})"
                    class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:text-orange-500 hover:bg-orange-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </button>
                <button @click="deleteExtracurricular('{{ $ekskul->id }}')"
                    class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:text-red-500 hover:bg-red-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        </div>
        
        <div>
            <h3 class="text-base font-black text-gray-900 leading-tight mb-1">{{ $ekskul->name }}</h3>
            <div class="flex items-center gap-2 mb-3">
                <span class="px-2 py-0.5 bg-gray-100 text-gray-600 rounded-lg text-[10px] font-black uppercase tracking-wider">{{ $ekskul->code }}</span>
                @if($ekskul->is_active)
                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-lg text-[10px] font-black uppercase tracking-wider">Aktif</span>
                @else
                    <span class="px-2 py-0.5 bg-red-50 text-red-600 border border-red-200 rounded-lg text-[10px] font-black uppercase tracking-wider">Nonaktif</span>
                @endif
            </div>
            
            <div class="space-y-1.5 mb-4">
                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="truncate">{{ $ekskul->coach->user->name ?? 'Belum ada pembina' }}</span>
                </div>
                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="truncate">{{ ucfirst($ekskul->schedule_day ?: '-') }}, {{ $ekskul->schedule_time ? substr($ekskul->schedule_time, 0, 5) : '-' }}</span>
                </div>
                <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="truncate">{{ $ekskul->location ?: '-' }}</span>
                </div>
            </div>
            
            <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Peserta</span>
                <div class="flex items-center gap-1.5">
                    <span class="text-sm font-black text-gray-900">{{ $ekskul->students_count }}</span>
                    @if($ekskul->quota)
                        <span class="text-[10px] font-bold text-gray-400">/ {{ $ekskul->quota }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full py-12 flex flex-col items-center justify-center bg-white rounded-3xl border border-gray-100 border-dashed">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        </div>
        <p class="text-sm font-bold text-gray-500">Tidak ada data ekstrakurikuler.</p>
    </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $extracurriculars->links() }}
</div>
