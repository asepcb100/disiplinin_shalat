<x-app-layout>
    <div class="p-5 pt-4">
        @php
            // Tahun pelajaran Indonesia dimulai pada Juli, jadi angka pertama
            // pada label memakai tahun Juli yang sedang berjalan.
            $startYear = now()->month >= 7 ? now()->year : now()->year - 1;
            $defaultYearLabel = $startYear . '/' . ($startYear + 1);
            $defaultGanjilStart = $startYear . '-07-01';
            $defaultGanjilEnd = $startYear . '-12-31';
            $defaultGenapStart = ($startYear + 1) . '-01-01';
            $defaultGenapEnd = ($startYear + 1) . '-06-30';
        @endphp
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('academic-years.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Tambah Tahun Pelajaran</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Buat periode akademik baru</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-5">
                <form action="{{ route('academic-years.store') }}" method="POST">
                    @csrf
                    
                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Informasi Periode
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tahun Pelajaran <span class="text-red-500">*</span></label>
                            <input type="text" name="year_label" value="{{ old('year_label', $defaultYearLabel) }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all placeholder-gray-400" placeholder="Contoh: {{ $defaultYearLabel }}">
                            @error('year_label') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Semester Ganjil -->
                        <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <p class="flex items-center gap-2 text-[10px] font-black text-gray-700 uppercase tracking-wider mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                Semester Ganjil
                            </p>
                            <div class="flex gap-3">
                                <div class="flex-1">
                                    <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Mulai <span class="text-red-500">*</span></label>
                                    <input type="date" name="ganjil_start" value="{{ old('ganjil_start', $defaultGanjilStart) }}" class="w-full bg-white border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                    @error('ganjil_start') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>
                                <div class="flex-1">
                                    <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Selesai <span class="text-red-500">*</span></label>
                                    <input type="date" name="ganjil_end" value="{{ old('ganjil_end', $defaultGanjilEnd) }}" class="w-full bg-white border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                    @error('ganjil_end') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Semester Genap -->
                        <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <p class="flex items-center gap-2 text-[10px] font-black text-gray-700 uppercase tracking-wider mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-pink-500"></span>
                                Semester Genap
                            </p>
                            <div class="flex gap-3">
                                <div class="flex-1">
                                    <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Mulai <span class="text-red-500">*</span></label>
                                    <input type="date" name="genap_start" value="{{ old('genap_start', $defaultGenapStart) }}" class="w-full bg-white border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                    @error('genap_start') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>
                                <div class="flex-1">
                                    <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Selesai <span class="text-red-500">*</span></label>
                                    <input type="date" name="genap_end" value="{{ old('genap_end', $defaultGenapEnd) }}" class="w-full bg-white border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                    @error('genap_end') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="h-px bg-gray-100 -mx-5 mb-6"></div>

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Status
                    </h3>

                    <div class="space-y-3 mb-8">
                        <label class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl cursor-pointer hover:bg-purple-50 border border-transparent transition-colors">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }} class="w-5 h-5 text-purple-600 bg-white border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                            <div>
                                <span class="block text-sm font-black text-gray-900">Jadikan Tahun Pelajaran Aktif</span>
                                <span class="block text-[11px] font-bold text-gray-500 mt-0.5 leading-relaxed">Semester Ganjil tahun ini akan menjadi periode berjalan, dan tahun pelajaran lain otomatis dinonaktifkan.</span>
                            </div>
                        </label>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-blue-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-colors">
                            Simpan Data
                        </button>
                        <a href="{{ route('academic-years.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
