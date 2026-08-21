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
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Detail Role</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Informasi lengkap role sistem.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-4">
            <div>
                <h3 class="text-sm font-black text-gray-900">Nama Role</h3>
                <p class="text-sm text-gray-600">{{ $role->name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-black text-gray-900">Label Tampilan</h3>
                <p class="text-sm text-gray-600">{{ $role->display_name ?? '-' }}</p>
            </div>
            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <a href="{{ route('roles.edit', $role) }}"
                    class="px-5 py-3 bg-purple-600 hover:bg-purple-700 text-white text-sm font-black rounded-xl shadow-md shadow-purple-500/30 transition-all">
                    Edit Role
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
