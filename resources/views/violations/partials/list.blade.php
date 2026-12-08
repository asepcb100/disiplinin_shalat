@if(isset($selectedCategory))
    <div class="mb-6">
        <div class="bg-teal-500 p-4 rounded-3xl border border-teal-600 shadow-sm text-white shadow-lg shadow-teal-500/20 flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 text-white rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            </div>
            <div class="min-w-0">
                <h4 class="text-[10px] font-black text-teal-100 uppercase tracking-wider mb-0.5 truncate">Filter Kategori Terpilih</h4>
                <div class="flex items-baseline gap-1">
                    <p class="text-lg font-black text-white leading-none">{{ number_format($selectedCategory->violations_count) }}</p>
                    <span class="text-[10px] font-bold text-teal-100 uppercase">Kasus</span>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
    @forelse($violations as $index => $violation)
        <div class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-50' }} border-b border-slate-100 last:border-b-0 relative hover:bg-purple-50/60 transition-colors">

            <!-- Checkbox -->
            <div class="pr-3 flex items-center relative z-10">
                <input type="checkbox" value="{{ $violation->id }}" x-model="selectedIds" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
            </div>

            <!-- Info -->
            <div class="flex-1 min-w-0 pr-4">
                <h4 class="text-[13px] font-black text-gray-900 truncate">{{ $violation->student->full_name ?? '-' }}</h4>
                <p class="text-[11px] font-bold text-gray-400 mt-1">{{ $violation->date->format('d M Y') }} &bull; {{ $violation->category->name ?? '-' }}</p>
            </div>

            <!-- Points Badge -->
            <div class="flex items-center gap-2 shrink-0">
                <div class="flex items-center gap-1 bg-red-50 px-2.5 py-1 rounded-xl">
                    <span class="text-[13px] font-black text-red-600">-{{ $violation->point_deducted ?? 0 }}</span>
                    <span class="text-[10px] font-bold text-red-400 uppercase tracking-wider">pts</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-1.5 shrink-0 ml-2 relative z-10">
                <a href="{{ route('violations.show', $violation) }}" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-colors" title="Lihat Detail">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </a>

                <a href="{{ route('violations.edit', $violation) }}" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors" title="Edit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </a>

                <form action="{{ route('violations.destroy', $violation->id) }}" method="POST" class="inline" id="delete-form-violation-{{ $violation->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDeleteViolation('delete-form-violation-{{ $violation->id }}', '{{ addslashes($violation->student->full_name ?? 'Siswa') }}')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>

        </div>
    @empty
        <div class="p-8 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-sm font-black text-gray-900 mb-1">Tidak Ada Data</h3>
            <p class="text-xs font-bold text-gray-500 mb-4">Tidak ditemukan data pelanggaran yang sesuai.</p>
        </div>
    @endforelse
</div>

@if(method_exists($violations, 'hasPages') && $violations->hasPages())
    <div class="px-1">
        {{ $violations->links() }}
    </div>
@endif
