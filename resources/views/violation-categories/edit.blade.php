<x-app-layout>
    <div class="p-5 pt-4">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('violation-categories.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Kategori</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Ubah Data Kategori Pelanggaran</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('violation-categories.update', $violationCategory) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-xs font-black text-gray-400 uppercase tracking-wider">Kode:</span>
                        <span class="bg-gray-100 text-gray-600 rounded-lg px-2.5 py-1 text-xs font-black">{{ $violationCategory->code }}</span>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Poin <span class="text-red-500">*</span></label>
                        <input type="number" name="point_value" min="1" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('point_value') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" value="{{ old('point_value', $violationCategory->point_value) }}" required>
                        @error('point_value')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Pelanggaran <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('name') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" value="{{ old('name', $violationCategory->name) }}" required>
                        @error('name')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tingkat Keparahan <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="severity" value="ringan" {{ old('severity', $violationCategory->severity) === 'ringan' ? 'checked' : '' }} class="peer hidden" required>
                                <div class="text-center px-3 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-emerald-700">Ringan</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="severity" value="sedang" {{ old('severity', $violationCategory->severity) === 'sedang' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-3 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-amber-500 peer-checked:bg-amber-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-amber-700">Sedang</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="severity" value="berat" {{ old('severity', $violationCategory->severity) === 'berat' ? 'checked' : '' }} class="peer hidden">
                                <div class="text-center px-3 py-3 rounded-xl border-2 border-gray-100 peer-checked:border-red-500 peer-checked:bg-red-50 transition-all hover:border-gray-200">
                                    <span class="text-[11px] font-black text-gray-700 peer-checked:text-red-700">Berat</span>
                                </div>
                            </label>
                        </div>
                        @error('severity')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between bg-purple-50 rounded-xl px-4 py-3 border border-purple-100">
                        <div>
                            <span class="text-sm font-bold text-gray-800">Kategori Keterlambatan</span>
                            <p class="text-[11px] text-gray-500 font-medium mt-0.5">Aktifkan jika kategori ini untuk pelanggaran otomatis saat siswa terlambat</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                            <input type="checkbox" name="is_late" value="1" class="sr-only peer" {{ old('is_late', $violationCategory->is_late) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                        </label>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-purple-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('violation-categories.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
