<div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
    @forelse($sanctions as $index => $sanction)
        <div class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-50' }} border-b border-slate-100 last:border-b-0 relative hover:bg-purple-50/60 transition-colors">

            <!-- Checkbox -->
            <div class="pr-3 flex items-center relative z-10">
                <input type="checkbox" value="{{ $sanction->id }}" x-model="selectedIds" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
            </div>

            <!-- Info -->
            <div class="flex-1 min-w-0 pr-4">
                <h4 class="text-[13px] font-black text-gray-900 truncate">{{ $sanction->student->full_name ?? '-' }}</h4>
                <p class="text-[11px] font-bold text-gray-400 mt-1">{{ \Carbon\Carbon::parse($sanction->sanction_date)->format('d M Y') }} &bull; {{ Str::limit($sanction->violation->description ?? ($sanction->notes ?? '-'), 40) }}</p>
            </div>

            <!-- Status Badge -->
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wide bg-purple-50 text-purple-700">
                    {{ str_replace('_', ' ', ucfirst($sanction->sanction_type)) }}
                </span>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-1.5 shrink-0 ml-2 relative z-10">
                <a href="{{ route('sanctions.edit', $sanction) }}" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors" title="Edit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </a>

                <form action="{{ route('sanctions.destroy', $sanction->id) }}" method="POST" class="inline" id="delete-form-sanction-{{ $sanction->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDeleteSanction('delete-form-sanction-{{ $sanction->id }}', '{{ addslashes($sanction->student->full_name ?? 'Siswa') }}')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>

        </div>
    @empty
        <div class="p-8 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h3 class="text-sm font-black text-gray-900 mb-1">Tidak Ada Data</h3>
            <p class="text-xs font-bold text-gray-500 mb-4">Tidak ditemukan data pembinaan yang sesuai.</p>
        </div>
    @endforelse
</div>

@if(method_exists($sanctions, 'hasPages') && $sanctions->hasPages())
    <div class="px-1">
        {{ $sanctions->links() }}
    </div>
@endif
