<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('roles.index') }}"
                class="w-10 h-10 bg-white border border-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-50 hover:text-purple-600 transition-colors shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Edit Role</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Perbarui nama dan label peran pengguna.</p>
            </div>
        </div>

        <form action="{{ route('roles.update', $role) }}" method="POST"
            class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-black text-gray-700 uppercase tracking-wide mb-2">Nama
                    Role</label>
                <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}" required
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-700 focus:bg-white focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all"
                    placeholder="admin">
                @error('name')
                    <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="display_name"
                    class="block text-xs font-black text-gray-700 uppercase tracking-wide mb-2">Label Tampilan</label>
                <input type="text" id="display_name" name="display_name"
                    value="{{ old('display_name', $role->display_name) }}"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-700 focus:bg-white focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all"
                    placeholder="Administrator">
                @error('display_name')
                    <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit"
                    class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white text-sm font-black rounded-xl shadow-md shadow-purple-500/30 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
