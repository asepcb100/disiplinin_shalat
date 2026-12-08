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
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Detail Role</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Informasi lengkap peran pengguna</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
                <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-gray-900">{{ $role->display_name ?? ucfirst($role->name) }}</h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-mono font-bold bg-slate-100 text-slate-700 mt-1">
                        {{ $role->name }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50 rounded-2xl">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Kode Sistem</p>
                    <p class="text-xs font-mono font-bold text-gray-800 mt-1">{{ $role->name }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-2xl">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Label Tampilan</p>
                    <p class="text-xs font-bold text-gray-800 mt-1">{{ $role->display_name ?? '-' }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-2xl">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Jumlah Pengguna</p>
                    <p class="text-xs font-bold text-purple-700 mt-1">{{ number_format($role->users()->count()) }} Pengguna</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-2xl">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Status</p>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-emerald-50 text-emerald-700 rounded-lg text-[10px] font-black border border-emerald-100 uppercase tracking-wide mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Aktif
                    </span>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('roles.index') }}"
                    class="px-5 py-2.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black transition-all">
                    Kembali
                </a>
                <a href="{{ route('roles.edit', $role) }}"
                    class="px-6 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-black rounded-2xl shadow-lg shadow-purple-500/25 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>Edit Role</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>