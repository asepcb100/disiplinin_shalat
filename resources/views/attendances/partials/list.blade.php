<div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
    @forelse($attendances as $index => $attendance)
        <div class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-50/70' }} hover:bg-purple-50/60 transition-colors">

            <!-- Checkbox -->
            <div class="pr-3 flex items-center relative z-10">
                <input type="checkbox" value="{{ $attendance->id }}" x-model="selectedIds" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
            </div>

            <!-- Avatar & Info Siswa -->
            <div class="flex items-center gap-3 flex-1 min-w-0 pr-4">
                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 font-black text-xs">
                    {{ strtoupper(substr($attendance->student->full_name ?? 'S', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h4 class="text-xs font-black text-gray-900 truncate">{{ $attendance->student->full_name ?? '-' }}</h4>
                    <p class="text-[10px] font-bold text-gray-400 mt-0.5 truncate">
                        {{ $attendance->date ? $attendance->date->translatedFormat('d M Y') : '-' }} &bull; {{ $attendance->classRoom->name ?? '-' }}
                        @if($attendance->student && $attendance->student->nis)
                            &bull; NIS: {{ $attendance->student->nis }}
                        @endif
                    </p>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="flex items-center gap-2 shrink-0">
                @php
                    $statusConfig = match(strtolower($attendance->status)) {
                        'hadir' => ['bg' => 'bg-emerald-50 text-emerald-700 border-emerald-100', 'dot' => 'bg-emerald-500'],
                        'sakit' => ['bg' => 'bg-amber-50 text-amber-700 border-amber-100', 'dot' => 'bg-amber-500'],
                        'izin' => ['bg' => 'bg-blue-50 text-blue-700 border-blue-100', 'dot' => 'bg-blue-500'],
                        'alpa' => ['bg' => 'bg-rose-50 text-rose-700 border-rose-100', 'dot' => 'bg-rose-500'],
                        default => ['bg' => 'bg-gray-50 text-gray-700 border-gray-100', 'dot' => 'bg-gray-400']
                    };
                @endphp
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $statusConfig['bg'] }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $statusConfig['dot'] }}"></span>
                    {{ ucfirst($attendance->status) }}
                </span>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-1 shrink-0 ml-3 relative z-10">
                <a href="{{ route('attendances.edit', $attendance) }}"
                    class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors"
                    title="Edit Kehadiran">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </a>

                <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" class="inline m-0" id="delete-form-attendance-{{ $attendance->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                        onclick="confirmDeleteAttendance('delete-form-attendance-{{ $attendance->id }}', '{{ addslashes($attendance->student->full_name ?? 'Siswa') }}')"
                        class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors"
                        title="Hapus Kehadiran">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>

        </div>
    @empty
        <div class="p-12 flex flex-col items-center justify-center text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-sm font-black text-gray-900 mb-1">Tidak Ada Data</h3>
            <p class="text-xs font-bold text-gray-400">Tidak ditemukan data absensi yang sesuai kriteria.</p>
        </div>
    @endforelse
</div>

@if(method_exists($attendances, 'hasPages') && $attendances->hasPages())
    <div class="px-1 mb-8">
        {{ $attendances->links() }}
    </div>
@endif