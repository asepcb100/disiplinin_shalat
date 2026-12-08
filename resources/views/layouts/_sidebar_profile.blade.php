<!-- User Profile & Actions -->
<div class="transition-all border border-emerald-200/50 bg-gradient-to-r from-emerald-100 via-green-100 to-emerald-50 shadow-sm"
    :class="sidebarOpen ? 'p-1.5 flex items-center justify-between gap-1.5 rounded-2xl' : 'px-1 py-1.5 flex flex-col items-center gap-1 rounded-xl'">

    <!-- Avatar & User Info -->
    <a href="{{ route('profile.edit') }}" 
       class="flex items-center group transition-all rounded-lg hover:bg-emerald-50/60" 
       :class="sidebarOpen ? 'gap-3 flex-1 min-w-0 p-1' : 'justify-center p-1'" 
       @mouseenter="!sidebarOpen && showFloating('Profil: {{ addslashes(Auth::user()->name ?? 'User') }}', [], $event.currentTarget)"
       @mouseleave="hideFloating()"
       title="Edit Profil">
        <div class="relative shrink-0">
            <div
                class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center overflow-hidden border border-emerald-200/60 group-hover:border-emerald-300/80 transition-colors">
                @if (Auth::user()?->avatar_url)
                    <img src="{{ asset(Auth::user()->avatar_url) }}" alt="Avatar" class="w-full h-full object-cover">
                @else
                    <span class="font-black text-emerald-700 text-sm">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
                @endif
            </div>
            <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-400 border-2 border-white rounded-full"></div>
        </div>

        <div x-show="sidebarOpen" class="flex-1 min-w-0">
            <h4 class="text-emerald-950 text-[11px] font-black truncate leading-tight group-hover:text-emerald-800 transition-colors">
                {{ strtoupper(Auth::user()->name ?? 'ADMINISTRATOR') }}</h4>
            <p class="text-emerald-700/80 text-[9px] font-semibold truncate tracking-wide">
                {{ strtoupper(optional(optional(Auth::user())->roleModel)->display_name ?? (optional(optional(Auth::user())->roleModel)->name ?? 'ADMINISTRATOR')) }}
            </p>
        </div>
    </a>

    <!-- Actions -->
    <div class="flex items-center shrink-0" :class="sidebarOpen ? 'gap-1' : 'flex-col gap-1 w-full pt-2 border-t border-emerald-200/50'">
        <button x-show="sidebarOpen"
            class="w-7 h-7 rounded-lg flex items-center justify-center text-blue-100/85 hover:text-white hover:bg-emerald-50/60 transition-colors"
            title="Tema">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </button>
        <button type="button"
            @click="window.dispatchEvent(new CustomEvent('confirm-logout'))"
            class="rounded-lg flex items-center justify-center text-emerald-700/80 hover:text-red-600 hover:bg-red-50 transition-colors m-0"
            :class="sidebarOpen ? 'w-7 h-7' : 'w-8 h-8'"
            @mouseenter="!sidebarOpen && showFloating('Keluar (Logout)', [], $event.currentTarget)"
            @mouseleave="hideFloating()"
            title="Logout">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </button>
    </div>
</div>



