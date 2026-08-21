<div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
    @forelse($students as $index => $student)
        <div
            class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-orange-50 transition-colors">

            @if($isAdmin)
            <div class="pr-3 flex items-center relative z-10">
                <input type="checkbox" value="{{ $student->id }}" x-model="selectedIds"
                    class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500 cursor-pointer">
            </div>
            @endif

            <div class="flex items-center flex-1 min-w-0 pr-4">
                <div class="flex-1 min-w-0">
                    <h4 class="text-[13px] font-black text-gray-900 truncate">{{ $student->full_name }}</h4>
                    <p class="text-[11px] font-bold text-gray-400 mt-1 truncate">
                        NIS {{ $student->nis }} &bull;  NISN {{ $student->nisn }} 
                      
                    </p>
                    <p class="text-[11px] font-bold text-gray-400 mt-1 truncate">
                          {{ $student->classRoom ? $student->classRoom->name : 'Belum Ada Kelas' }}
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-1 relative z-10">
                @if($isAdmin)
                <a href="{{ route('students.edit', $student->id) }}"
                    class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-orange-100 hover:text-orange-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                        </path>
                    </svg>
                </a>

                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline"
                    id="delete-form-student-{{ $student->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete('delete-form-student-{{ $student->id }}')"
                        class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                    </button>
                </form>
                @endif
            </div>

            <!-- Absolute Link to Show -->
            <a href="{{ route('students.show', $student->id) }}" class="absolute inset-0 z-0"></a>
        </div>
    @empty
        <div class="p-8 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Data Siswa</h3>
            <p class="text-xs font-bold text-gray-500 mb-4">Silakan tambahkan data siswa baru.</p>
        </div>
    @endforelse
</div>
