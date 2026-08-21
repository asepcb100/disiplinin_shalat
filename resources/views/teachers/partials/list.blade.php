        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            @forelse($teachers as $index => $teacher)
                <div class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-100' }} border-b border-gray-200 last:border-0 relative hover:bg-purple-50 transition-colors">
                    
                    <!-- Checkbox -->
                    <div class="pr-3 flex items-center relative z-10">
                        <input type="checkbox" value="{{ $teacher->id }}" x-model="selectedIds" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                    </div>
                    
                    <!-- Info -->
                    <div class="flex-1 min-w-0 pr-4">
                        <h4 class="text-[13px] font-black text-gray-900 truncate">{{ $teacher->user->name }}</h4>
                        <p class="text-[11px] font-bold text-gray-400 mt-1">NIP {{ $teacher->employee_number ?? '-' }} &bull; {{ $teacher->user->email ?? '-' }}</p>
                        <p class="text-[11px] font-bold text-gray-400 mt-0.5">{{ $teacher->specialization ?? 'Umum' }} &bull; Wali Kelas: {{ $teacher->homeroomClass->name ?? '-' }}</p>
                    </div>
                    
                    <!-- Actions (Edit & Delete) -->
                    <div class="flex items-center gap-1 relative z-10">
                        <a href="{{ route('teachers.edit', $teacher) }}" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-purple-100 hover:text-purple-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        
                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="inline" id="delete-form-teacher-{{ $teacher->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete('delete-form-teacher-{{ $teacher->id }}')" class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>

                    <!-- Absolute Link to Show -->
                    <a href="{{ route('teachers.show', $teacher->id) }}" class="absolute inset-0 z-0"></a>
                </div>
            @empty
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Data Guru</h3>
                    <p class="text-xs font-bold text-gray-500 mb-4">Silakan tambahkan data staf pengajar Anda.</p>
                </div>
            @endforelse
        </div>
