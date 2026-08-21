<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('time-slots.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-slate-700 hover:border-slate-300 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Sesi Waktu</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Perbarui Data Sesi</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24 max-w-2xl">
            <div class="p-6">
                <form action="{{ route('time-slots.update', $timeSlot->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Urutan / Sequence -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Urutan Sesi <span class="text-red-500">*</span></label>
                            <input type="number" name="sequence" value="{{ old('sequence', $timeSlot->sequence) }}" required min="1" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-slate-500 focus:ring-2 focus:ring-slate-200 transition-all @error('sequence') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('sequence')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Label Sesi -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Label Sesi (Opsional)</label>
                            <input type="text" name="label" value="{{ old('label', $timeSlot->label) }}" placeholder="Contoh: Jam ke-1" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-slate-500 focus:ring-2 focus:ring-slate-200 transition-all @error('label') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('label')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Waktu Mulai -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                            <input type="time" name="start_time" value="{{ old('start_time', \Carbon\Carbon::parse($timeSlot->start_time)->format('H:i')) }}" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-slate-500 focus:ring-2 focus:ring-slate-200 transition-all @error('start_time') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('start_time')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Waktu Selesai -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Waktu Selesai <span class="text-red-500">*</span></label>
                            <input type="time" name="end_time" value="{{ old('end_time', \Carbon\Carbon::parse($timeSlot->end_time)->format('H:i')) }}" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-slate-500 focus:ring-2 focus:ring-slate-200 transition-all @error('end_time') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('end_time')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Status Istirahat -->
                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer p-4 border-2 border-gray-100 rounded-2xl hover:bg-gray-50 transition-colors">
                            <input type="checkbox" name="is_break" class="w-5 h-5 text-orange-500 border-gray-300 rounded focus:ring-orange-500" {{ old('is_break', $timeSlot->is_break) ? 'checked' : '' }}>
                            <div>
                                <span class="text-sm font-black text-gray-900 block">Sesi Istirahat</span>
                                <span class="text-xs font-bold text-gray-500">Tandai jika jam ini adalah waktu istirahat sekolah.</span>
                            </div>
                        </label>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="w-full sm:flex-1 bg-slate-800 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-slate-500/30 hover:bg-slate-900 transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
