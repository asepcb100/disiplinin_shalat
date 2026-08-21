<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('subjects.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-emerald-600 hover:border-emerald-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Mata Pelajaran</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Perbarui Data Tersimpan</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('subjects.update', $subject->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Kode Mapel -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Kode Mata Pelajaran <span class="text-red-500">*</span></label>
                            <input type="text" name="code" value="{{ old('code', $subject->code) }}" required placeholder="Contoh: MAT, IND, dll" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all @error('code') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('code')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Mapel -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $subject->name) }}" required placeholder="Contoh: Matematika Dasar" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all @error('name') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('name')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Jam Per Minggu -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Jam Per Minggu <span class="text-red-500">*</span></label>
                            <input type="number" name="hours_per_week" value="{{ old('hours_per_week', $subject->hours_per_week) }}" required min="1" max="40" placeholder="2" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all @error('hours_per_week') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('hours_per_week')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Warna Tema -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Warna Tema (Opsional)</label>
                            <div class="flex items-center gap-3">
                                <input type="color" name="color_hex" value="{{ old('color_hex', $subject->color_hex ?? '#10B981') }}" class="w-12 h-12 rounded-xl cursor-pointer border-0 bg-transparent p-0">
                                <span class="text-xs font-bold text-gray-500">Pilih warna untuk membedakan jadwal mata pelajaran.</span>
                            </div>
                            @error('color_hex')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Status Aktif -->
                    <div class="pt-2">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500" {{ old('is_active', $subject->is_active) ? 'checked' : '' }}>
                            <span class="text-sm font-bold text-gray-900">Mata Pelajaran Aktif</span>
                        </label>
                        <p class="text-xs font-medium text-gray-500 mt-1 ml-8">Jika dimatikan, mapel ini tidak akan muncul saat penyusunan jadwal pelajaran baru.</p>
                    </div>

                    <div class="pt-6 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-emerald-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-emerald-500/30 hover:bg-emerald-700 transition-colors">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('subjects.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
