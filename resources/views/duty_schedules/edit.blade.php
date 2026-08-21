<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('duty-schedules.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Jadwal Piket</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Ubah Data Jadwal Piket</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('duty-schedules.update', $dutySchedule) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Guru <span class="text-red-500">*</span></label>
                        <select name="teacher_id" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('teacher_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                            <option value="">Pilih Guru</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $dutySchedule->teacher_id) == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Hari <span class="text-red-500">*</span></label>
                            <select name="day_of_week" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('day_of_week') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                                <option value="">Pilih Hari</option>
                                @foreach(\App\Models\DutySchedule::DAYS as $value => $label)
                                    <option value="{{ $value }}" {{ old('day_of_week', $dutySchedule->day_of_week) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('day_of_week')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Shift <span class="text-red-500">*</span></label>
                            <select name="shift" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('shift') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                                <option value="pagi" {{ old('shift', $dutySchedule->shift) === 'pagi' ? 'selected' : '' }}>Pagi</option>
                                <option value="siang" {{ old('shift', $dutySchedule->shift) === 'siang' ? 'selected' : '' }}>Siang</option>
                            </select>
                            @error('shift')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Pos (Opsional)</label>
                        <input type="text" name="post" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('post') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" value="{{ old('post', $dutySchedule->post) }}">
                        @error('post')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-purple-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('duty-schedules.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100">
                    <form action="{{ route('duty-schedules.destroy', $dutySchedule) }}" method="POST" onsubmit="return confirm('Hapus jadwal piket ini secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full flex items-center justify-center gap-2 text-red-500 bg-red-50 hover:bg-red-100 rounded-2xl py-4 text-sm font-black transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus Jadwal Piket
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
