<x-app-layout>
    <div class="p-5 pt-4">
        <div class="flex items-center gap-4 mb-6">
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Kelola Role</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Kelola peran pengguna sistem</p>
            </div>
            <a href="{{ route('roles.create') }}"
                class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center shadow-md shadow-purple-500/30 text-white hover:bg-purple-700 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </a>
        </div>

        @if (session('success'))
            <div
                class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center gap-2 mb-3 px-1">
            <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
            <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Role</h3>
        </div>

        <div class="space-y-3">
            @forelse($roles as $role)
                <div
                    class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md hover:border-purple-100 transition-all">
                    <div
                        class="w-11 h-11 rounded-2xl bg-purple-50 flex items-center justify-center shrink-0 text-purple-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-black text-gray-900 truncate">
                            {{ $role->display_name ?? ucfirst($role->name) }}</h4>
                        <p class="text-[11px] font-bold text-gray-400 truncate">{{ $role->name }}</p>
                    </div>

                    <div class="shrink-0">
                        <span
                            class="px-2 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase rounded-lg border border-emerald-100">Active</span>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        <a href="{{ route('roles.edit', $role) }}"
                            class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </a>
                        <form id="delete-role-{{ $role->id }}" action="{{ route('roles.destroy', $role) }}"
                            method="POST" class="m-0">
                            @csrf @method('DELETE')
                            <button type="button" onclick="confirmDelete('delete-role-{{ $role->id }}')"
                                class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    <p class="font-bold text-sm">Belum ada role</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
