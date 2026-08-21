<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('users.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Edit Pengguna</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">{{ $user->name }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 space-y-5">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama
                        Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-3.5 bg-gray-50 rounded-2xl border-none text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-600">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <label
                        class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-3.5 bg-gray-50 rounded-2xl border-none text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-600">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <label
                        class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Role</label>
                    <select name="roles[]" required multiple
                        class="select2-enable w-full px-4 py-3.5 bg-gray-50 rounded-2xl border-none text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-600"
                        data-placeholder="Pilih Role">
                    @php
                        $selectedRoles = old('roles', $selectedRoleIds ?? $user->getAllRoleIds());
                    @endphp
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                {{ in_array($role->id, $selectedRoles, true) ? 'selected' : '' }}>
                                {{ $role->display_name ?? $role->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('roles')" class="mt-2" />
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Password
                        Baru <span class="text-gray-300 normal-case font-bold">(Kosongkan jika tidak ingin
                            diubah)</span></label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full px-4 py-3.5 bg-gray-50 rounded-2xl border-none text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-600 placeholder-gray-300">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Konfirmasi
                        Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••"
                        class="w-full px-4 py-3.5 bg-gray-50 rounded-2xl border-none text-sm font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-600 placeholder-gray-300">
                </div>

                <div class="flex items-center gap-3 pt-1">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                        {{ $user->is_active ? 'checked' : '' }}
                        class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                    <label for="is_active" class="text-sm font-bold text-gray-600 cursor-pointer">Akun Aktif</label>
                </div>
            </div>

            <button type="submit"
                class="w-full flex items-center justify-center gap-2 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-extrabold uppercase tracking-[0.15em] text-xs rounded-2xl shadow-lg shadow-purple-600/30 transition-all">
                Simpan Perubahan
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3">
                    </path>
                </svg>
            </button>
        </form>
    </div>
</x-app-layout>
