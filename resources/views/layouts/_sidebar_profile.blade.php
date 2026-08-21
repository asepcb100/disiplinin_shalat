<!-- User Profile & Actions -->
<div class="bg-gradient-to-br from-emerald-500 to-teal-600 shadow-md shadow-emerald-500/20 rounded-2xl p-2.5 flex items-center justify-between"
    :class="sidebarOpen ? '' : 'flex-col gap-3'">

    <!-- Avatar & User Info -->
    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 w-full group transition-all rounded-xl p-1 hover:bg-white/10" :class="sidebarOpen ? '' : 'justify-center'" title="Edit Profil">
        <div class="relative shrink-0">
            <div
                class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center overflow-hidden border border-white/30 group-hover:border-white transition-colors">
                <span
                    class="font-black text-white text-sm">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
            </div>
            <div
                class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-400 border-2 border-emerald-600 rounded-full">
            </div>
        </div>

        <div x-show="sidebarOpen" class="flex-1 overflow-hidden">
            <h4 class="text-white text-[11px] font-black truncate leading-tight group-hover:text-emerald-100 transition-colors">
                {{ strtoupper(Auth::user()->name ?? 'ADMINISTRATOR') }}</h4>
            <p class="text-emerald-100 text-[9px] font-bold truncate">
                {{ strtoupper(optional(optional(Auth::user())->roleModel)->display_name ?? (optional(optional(Auth::user())->roleModel)->name ?? 'ADMINISTRATOR')) }}
            </p>
        </div>
    </a>

    <!-- Actions -->
    <div class="flex items-center shrink-0" :class="sidebarOpen ? 'gap-0.5' : 'flex-col gap-2'">
        <button x-show="sidebarOpen"
            class="w-7 h-7 rounded-xl flex items-center justify-center text-emerald-100 hover:text-white hover:bg-white/10 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </button>
        <form method="POST" action="{{ route('logout') }}" class="m-0"
            @submit.prevent="
                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin keluar dari sistem?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#d1d5db',
                    confirmButtonText: 'Ya, Logout!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-3xl',
                        confirmButton: 'rounded-xl px-6 py-2.5 font-black text-sm',
                        cancelButton: 'rounded-xl px-6 py-2.5 font-black text-sm text-gray-700'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $el.submit();
                    }
                })
            ">
            @csrf
            <button type="submit"
                class="w-7 h-7 rounded-xl flex items-center justify-center text-emerald-100 hover:text-white hover:bg-red-500/50 transition-colors"
                title="Logout">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </form>
    </div>
</div>
