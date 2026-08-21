<div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
    @forelse($subjects as $index => $subject)
        <div
            class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-emerald-50 transition-colors">

            <!-- Checkbox -->
            <div class="pr-3 flex items-center relative z-10">
                <input type="checkbox" value="{{ $subject->id }}" x-model="selectedIds"
                    class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500 cursor-pointer">
            </div>

            <!-- Info -->
            <div class="flex items-center gap-3 flex-1 min-w-0 pr-4">
                <div class="w-4 h-4 rounded-full border border-gray-200 shadow-sm shrink-0"
                    style="background-color: {{ $subject->color_hex ?? '#10B981' }};"></div>
                <div class="flex-1 min-w-0">
                    <h4 class="text-[13px] font-black text-gray-900 truncate">
                        {{ $subject->name }}
                        @if (!$subject->is_active)
                            <span
                                class="ml-2 px-2 py-0.5 bg-red-100 text-red-600 text-[9px] uppercase font-bold rounded-md">Nonaktif</span>
                        @endif
                    </h4>
                    <p class="text-[11px] font-bold text-gray-400 mt-1">Kode: {{ $subject->code }} &bull;
                        {{ $subject->hours_per_week }} Jam/Minggu</p>
                </div>
            </div>

            <!-- Actions (Edit & Delete) -->
            <div class="flex items-center gap-1 relative z-10">
                <a href="{{ route('subjects.edit', $subject) }}"
                    class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-emerald-100 hover:text-emerald-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                        </path>
                    </svg>
                </a>

                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="inline"
                    id="delete-form-subject-{{ $subject->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete('delete-form-subject-{{ $subject->id }}')"
                        class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Absolute Link to Show -->
            <a href="{{ route('subjects.show', $subject->id) }}" class="absolute inset-0 z-0"></a>
        </div>
    @empty
        <div class="p-8 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477-4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                </svg>
            </div>
            <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Data Mata Pelajaran</h3>
            <p class="text-xs font-bold text-gray-500 mb-4">Silakan tambahkan data mata pelajaran sekolah.</p>
        </div>
    @endforelse
</div>
