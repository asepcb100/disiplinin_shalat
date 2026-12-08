<x-app-layout>
    <div class="p-5 pt-4">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('election-periods.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-violet-600 hover:border-violet-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Tambah Periode Pemilihan</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Buat event pemilihan OSIS baru</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-5">
                <form action="{{ route('election-periods.store') }}" method="POST">
                    @csrf

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Informasi Pemilihan
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Judul <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all placeholder-gray-400" placeholder="Contoh: Pemilihan Ketua & Wakil Ketua OSIS">
                            @error('title') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tahun Ajaran</label>
                            <select name="academic_year_id" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                                <option value="">Pilih Tahun Ajaran</option>
                                @foreach ($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                        {{ $year->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Deskripsi</label>
                            <textarea name="description" rows="3" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all placeholder-gray-400 resize-none" placeholder="Keterangan singkat pemilihan...">{{ old('description') }}</textarea>
                            @error('description') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Mulai <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="start_datetime" value="{{ old('start_datetime') }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                                @error('start_datetime') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div class="flex-1">
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Selesai <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="end_datetime" value="{{ old('end_datetime') }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                                @error('end_datetime') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Status</label>
                            <select name="status" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                                <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                                <option value="ongoing" {{ old('status') == 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                                <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="h-px bg-gray-100 -mx-5 mb-6"></div>

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Status Aktif
                    </h3>

                    <div class="space-y-3 mb-8">
                        <label class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl cursor-pointer hover:bg-violet-50 border border-transparent transition-colors">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }} class="w-5 h-5 text-violet-600 bg-white border-gray-300 rounded focus:ring-violet-500 focus:ring-2">
                            <div>
                                <span class="block text-sm font-black text-gray-900">Jadikan Periode Aktif</span>
                                <span class="block text-[11px] font-bold text-gray-500 mt-0.5">Hanya satu periode yang boleh aktif pada satu waktu. Periode aktif menjadi target voting.</span>
                            </div>
                        </label>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-violet-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-violet-500/30 hover:bg-violet-700 transition-colors">
                            Simpan Data
                        </button>
                        <a href="{{ route('election-periods.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
