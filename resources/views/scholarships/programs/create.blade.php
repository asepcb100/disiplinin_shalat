<x-app-layout>
    <div class="p-5 pt-4 w-full">

        <!-- Header (Gaya Data Siswa) -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('scholarship-programs.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Tambah Program Beasiswa</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                    Registrasi Program & Sumber Dana Bantuan
                </p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold space-y-1 shadow-sm">
                <div class="font-black flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Terjadi kesalahan input data:</span>
                </div>
                <ul class="list-disc pl-5 font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
            <form method="POST" action="{{ route('scholarship-programs.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <!-- Nama Program -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Nama Program Beasiswa <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Program Indonesia Pintar (PIP), Beasiswa Sang Surya" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>

                    <!-- Kode Program -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Kode / Singkatan (Opsional)
                        </label>
                        <input type="text" name="code" value="{{ old('code') }}" placeholder="Contoh: PIP-2026, LZM-SURYA" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 font-mono uppercase focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Kategori -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Kategori Program <span class="text-rose-500">*</span>
                        </label>
                        <select name="category" required class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                            @foreach($categories as $key => $lbl)
                                <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sumber Dana / Lembaga -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Sumber Dana / Penyelenggara <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="source" value="{{ old('source') }}" required placeholder="Contoh: Kemendikbud, Lazismu Beji, Kas Sekolah, Alumni" class="w-full text-xs font-bold bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Default Nominal Bantuan -->
                    <div>
                        <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                            Default / Estimasi Nominal (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" step="0.01" min="0" name="default_amount" value="{{ old('default_amount', 0) }}" required placeholder="Contoh: 1000000" class="w-full text-xs font-black bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-gray-800 font-mono focus:bg-white focus:ring-1 focus:ring-orange-300">
                        <span class="text-[10px] text-gray-400 block mt-1">Bisa disesuaikan kembali per siswa saat pencatatan.</span>
                    </div>

                    <!-- Status Aktif -->
                    <div class="flex items-center pt-6">
                        <label class="relative flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-5 h-5 rounded-lg text-orange-500 focus:ring-orange-400 border-gray-300">
                            <div>
                                <span class="text-xs font-black text-gray-800 block">Status Program Aktif</span>
                                <span class="text-[10px] text-gray-400 block">Dapat dipilih dalam form pencatatan penerima beasiswa siswa.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Deskripsi Program -->
                <div>
                    <label class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-1.5">
                        Deskripsi / Kriteria Beasiswa (Opsional)
                    </label>
                    <textarea name="description" rows="3" placeholder="Penjelasan mengenai syarat, kriteria penerima, atau keterangan program beasiswa..." class="w-full text-xs font-medium bg-gray-50 border border-gray-200 rounded-2xl p-4 text-gray-800 focus:bg-white focus:ring-1 focus:ring-orange-300">{{ old('description') }}</textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('scholarship-programs.index') }}" class="px-5 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-2xl text-xs font-black transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black shadow-lg shadow-orange-500/25 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Simpan Program Beasiswa</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>

