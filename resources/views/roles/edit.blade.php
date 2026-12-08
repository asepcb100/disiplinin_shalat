<x-app-layout>
    <div class="p-5 pt-4 max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('roles.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Role</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Perbarui nama dan label peran pengguna</p>
            </div>
        </div>

        <form action="{{ route('roles.update', $role) }}" method="POST"
            class="bg-white rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-2">
                    Kode Sistem Role <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}" required
                        class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all"
                        placeholder="contoh: staff_tu, bendahara, pembina">
                </div>
                <p class="text-[11px] text-gray-400 font-bold mt-1.5">Gunakan huruf kecil tanpa spasi.</p>
                @error('name')
                    <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="display_name" class="block text-xs font-black text-gray-700 uppercase tracking-wider mb-2">
                    Label Tampilan Role
                </label>
                <div class="relative">
                    <input type="text" id="display_name" name="display_name"
                        value="{{ old('display_name', $role->display_name) }}"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-3 text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all"
                        placeholder="contoh: Staff Tata Usaha, Bendahara Sekolah">
                </div>
                <p class="text-[11px] text-gray-400 font-bold mt-1.5">Nama peran yang akan ditampilkan di antarmuka sistem.</p>
                @error('display_name')
                    <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('roles.index') }}"
                    class="px-5 py-2.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-black rounded-2xl shadow-lg shadow-purple-500/25 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>