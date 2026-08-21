<div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
    @forelse($classRooms as $index => $class)
        <div
            class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-blue-50 transition-colors">

            <div class="pr-3 flex items-center relative z-10">
                @if(auth()->user()->getRoleModelAttribute()?->name === 'admin')
                <input type="checkbox" value="{{ $class->id }}" x-model="selectedIds"
                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                @endif
            </div>

            <div class="flex items-center gap-4 flex-1 min-w-0 pr-4">
                <div
                    class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 shrink-0 border border-blue-200 transition-all duration-300">
                    <span class="font-black text-sm">{{ $class->grade }}</span>
                </div>

                <div class="flex-1 min-w-0">
                    <h4 class="text-[13px] font-black text-gray-900 truncate flex items-center gap-2">
                        {{ $class->name }}
                        @if(($class->shift ?? 'full') === 'pagi')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9.5px] font-black bg-amber-100 text-amber-800 border border-amber-200">Absensi Pagi</span>
                        @elseif(($class->shift ?? 'full') === 'sore')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9.5px] font-black bg-indigo-100 text-indigo-800 border border-indigo-200">Absensi Sore</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9.5px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">Absensi Full</span>
                        @endif
                    </h4>
                    <p class="text-[11px] font-bold text-gray-400 mt-1 truncate">
                        Wali: {{ $class->homeroomTeacher ? $class->homeroomTeacher->name : 'Tidak ada' }}
                        @if ($class->major)
                            &bull; {{ $class->major }}
                        @endif
                    </p>
                </div>
            </div>

            @if(auth()->user()->getRoleModelAttribute()?->name === 'admin')
            <!-- Actions -->
            <div class="flex items-center gap-1 relative z-10">
                <a href="{{ route('class-rooms.edit', $class->id) }}"
                    class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                        </path>
                    </svg>
                </a>

                <form action="{{ route('class-rooms.destroy', $class->id) }}" method="POST" class="inline"
                    id="delete-form-class-{{ $class->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete('delete-form-class-{{ $class->id }}')"
                        class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                    </button>
                </form>
            </div>
            @else
            <div class="flex items-center gap-1 relative z-10 pr-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </div>
            @endif

            <!-- Absolute Link to Show -->
            <a href="{{ route('class-rooms.show', $class->id) }}" class="absolute inset-0 z-0"></a>
        </div>
    @empty
        <div class="p-8 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                </svg>
            </div>
            <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Data Kelas</h3>
            <p class="text-xs font-bold text-gray-500 mb-4">Silakan tambahkan data kelas baru.</p>
        </div>
    @endforelse
</div>
