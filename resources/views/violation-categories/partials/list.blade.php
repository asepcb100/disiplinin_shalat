@forelse($categories as $cat)
    <div class="flex items-center justify-between p-4 border-b border-slate-100 last:border-b-0 hover:bg-purple-50/60 transition-colors {{ $loop->even ? 'bg-slate-50' : 'bg-white' }}">
        <div class="flex-1 min-w-0 pr-4">
            <h4 class="text-[13px] font-black text-gray-900 truncate">{{ $cat->name }}</h4>
            <p class="text-[11px] font-bold text-gray-400 mt-1">
                <span class="px-2 py-0.5 rounded-lg bg-gray-100 text-gray-700 font-mono">{{ $cat->code }}</span>
                &bull; <span>{{ $cat->point_value }} pts</span>
                @if(($cat->violations_count ?? 0) > 0)
                    <span class="text-purple-600 font-black"> &bull; {{ $cat->violations_count }} pelanggaran</span>
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wide
                {{ $cat->severity === 'ringan' ? 'bg-emerald-100 text-emerald-700' : ($cat->severity === 'sedang' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                {{ $cat->severity }}
            </span>
            @if($cat->is_late)
                <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wide bg-blue-100 text-blue-700">Terlambat</span>
            @endif
        </div>
        <div class="flex items-center gap-1.5 shrink-0 ml-2">
            <a href="{{ route('violation-categories.edit', $cat->id) }}" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors" title="Edit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            </a>
            <button type="button" onclick="confirmDeleteCategory('{{ $cat->id }}', '{{ addslashes($cat->name) }}')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        </div>
    </div>
@empty
    <div class="p-8 flex flex-col items-center justify-center text-center">
        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 class="text-sm font-black text-gray-900 mb-1">Tidak Ditemukan</h3>
        <p class="text-xs font-bold text-gray-500">Tidak ada kategori yang cocok dengan pencarian.</p>
    </div>
@endforelse
