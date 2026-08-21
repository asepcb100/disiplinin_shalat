<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('attendances.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Absensi</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Ubah Data Kehadiran Siswa</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('attendances.update', $attendance) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Student Info (read-only) -->
                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                                <span class="text-blue-700 font-black text-lg">{{ strtoupper(substr($attendance->student->full_name ?? '?', 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-900">{{ $attendance->student->full_name ?? '-' }}</p>
                                <p class="text-[11px] font-bold text-gray-500 mt-0.5">{{ $attendance->student->classRoom->name ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Date (read-only) -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal</label>
                        <input type="text" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-500 cursor-not-allowed" value="{{ $attendance->date->format('d M Y') }}" readonly>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Status Kehadiran <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-5 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="hadir" {{ old('status', $attendance->status) === 'hadir' ? 'checked' : '' }} class="peer hidden" required>
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-emerald-700">Hadir</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="sakit" {{ old('status', $attendance->status) === 'sakit' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-amber-500 peer-checked:bg-amber-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-amber-700">Sakit</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="izin" {{ old('status', $attendance->status) === 'izin' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-blue-700">Izin</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="alpa" {{ old('status', $attendance->status) === 'alpa' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-red-500 peer-checked:bg-red-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-red-700">Alpa</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="terlambat" {{ old('status', $attendance->status) === 'terlambat' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-2 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-orange-500 peer-checked:bg-orange-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-orange-700">Terlambat</span>
                                </div>
                            </label>
                        </div>
                        @error('status')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Catatan (Opsional)</label>
                        <textarea name="notes" rows="3" placeholder="Tambahkan catatan..." class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none @error('notes') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">{{ old('notes', $attendance->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-purple-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('attendances.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
