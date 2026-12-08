<x-app-layout>
    <div class="p-5 pt-4">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('holidays.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Hari Libur</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Ubah informasi hari libur</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-5">
                <form action="{{ route('holidays.update', $holiday) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Informasi Libur
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Hari Libur <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $holiday->name) }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all placeholder-gray-400" placeholder="Contoh: Libur karena Isro Mi'raj Nabi Muhammad SAW">
                            @error('name') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Libur <span class="text-red-500">*</span></label>
                                <input type="date" name="date" value="{{ old('date', $holiday->date ? $holiday->date->format('Y-m-d') : '') }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                @error('date') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                            <div class="flex-1">
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Selesai <span class="text-[9px] font-bold text-gray-400 uppercase">(opsional)</span></label>
                                <input type="date" name="end_date" value="{{ old('end_date', $holiday->end_date ? $holiday->end_date->format('Y-m-d') : '') }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                <p class="text-[10px] font-bold text-gray-400 mt-1">Isi jika libur lebih dari satu hari.</p>
                                @error('end_date') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Keterangan <span class="text-[9px] font-bold text-gray-400 uppercase">(opsional)</span></label>
                            <textarea name="description" rows="3" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all placeholder-gray-400" placeholder="Contoh: Peringatan hari besar nasional">{{ old('description', $holiday->description) }}</textarea>
                            @error('description') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-blue-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-colors">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('holidays.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>