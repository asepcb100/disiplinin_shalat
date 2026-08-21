<div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
    @forelse($attendances as $index => $attendance)
        <div class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-purple-50 transition-colors">

            <!-- Checkbox -->
            <div class="pr-3 flex items-center relative z-10">
                <input type="checkbox" value="{{ $attendance->id }}" x-model="selectedIds" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
            </div>

            <!-- Info -->
            <div class="flex-1 min-w-0 pr-4">
                <h4 class="text-[13px] font-black text-gray-900 truncate">{{ $attendance->student->full_name ?? '-' }}</h4>
                <p class="text-[11px] font-bold text-gray-400 mt-1">{{ $attendance->date->format('d M Y') }} &bull; {{ $attendance->classRoom->name ?? '-' }}</p>
            </div>

            <!-- Status Badge -->
            <div class="flex items-center gap-2 shrink-0">
                @php
                    $statusClass = match(strtolower($attendance->status)) {
                        'hadir' => 'bg-emerald-100 text-emerald-700',
                        'sakit' => 'bg-amber-100 text-amber-700',
                        'izin' => 'bg-blue-100 text-blue-700',
                        'alpa' => 'bg-red-100 text-red-700',
                        default => 'bg-gray-100 text-gray-700'
                    };
                @endphp
                <span class="px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wide {{ $statusClass }}">
                    {{ ucfirst($attendance->status) }}
                </span>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-1 shrink-0 ml-2 relative z-10">
                <a href="{{ route('attendances.edit', $attendance) }}" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-purple-100 hover:text-purple-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </a>

                <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" class="inline" id="delete-form-attendance-{{ $attendance->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete('delete-form-attendance-{{ $attendance->id }}')" class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>

        </div>
    @empty
        <div class="p-8 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <h3 class="text-sm font-black text-gray-900 mb-1">Tidak Ada Data</h3>
            <p class="text-xs font-bold text-gray-500 mb-4">Tidak ditemukan data absensi yang sesuai.</p>
        </div>
    @endforelse
</div>

@if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
    <div class="px-1">
        {{ $attendances->links() }}
    </div>
@endif
