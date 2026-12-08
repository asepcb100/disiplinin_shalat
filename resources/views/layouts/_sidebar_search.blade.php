<!-- Realtime Sidebar Search Box -->
<div :class="sidebarOpen ? 'px-1' : 'flex justify-center'">
    <div class="relative flex items-center w-full" x-show="sidebarOpen" x-transition>
        <svg class="w-3.5 h-3.5 absolute left-3 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input x-ref="searchInput" type="text" x-model="searchMenu" 
               @keydown.window.prevent.ctrl.k="$refs.searchInput.focus(); sidebarOpen = true"
               @keydown.window.prevent.cmd.k="$refs.searchInput.focus(); sidebarOpen = true"
               placeholder="Cari menu (Ctrl+K)..." 
               class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-9 pr-7 py-2 text-xs font-bold text-gray-800 placeholder-gray-400 focus:outline-none focus:border-blue-300 focus:ring-1 focus:ring-blue-200 focus:bg-white transition-all shadow-sm">
        <button x-show="searchMenu.length > 0" @click="searchMenu = ''" type="button" class="absolute right-2.5 text-gray-400 hover:text-white transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <!-- Search Icon for Collapsed Sidebar -->
    <button x-show="!sidebarOpen" @click="sidebarOpen = true; $nextTick(() => $refs.searchInput.focus())" 
            class="w-10 h-10 flex items-center justify-center text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-2xl transition-all mx-auto shrink-0"
            @mouseenter="!sidebarOpen && showFloating('Cari Menu (Ctrl+K)', [], $event.currentTarget)"
            @mouseleave="hideFloating()">
        <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
    </button>
</div>

<!-- Realtime Search Results Area -->
<div x-show="searchMenu.trim() !== ''" x-cloak class="space-y-1.5 pt-1 px-1">
    <div class="px-2 pb-1 text-[10px] font-black text-gray-400 uppercase tracking-wider flex items-center justify-between" x-show="sidebarOpen">
        <span>Hasil Pencarian:</span>
        <span x-text="allMenus.filter(m => m.label.toLowerCase().includes(searchMenu.toLowerCase()) || m.category.toLowerCase().includes(searchMenu.toLowerCase())).length + ' menu'"></span>
    </div>
    
    <template x-for="menu in allMenus.filter(m => m.label.toLowerCase().includes(searchMenu.toLowerCase()) || m.category.toLowerCase().includes(searchMenu.toLowerCase()))" :key="menu.route">
        <a :href="menu.route" 
           :class="sidebarOpen ? 'px-2.5 py-2.5 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
           @mouseenter="!sidebarOpen && showFloating(menu.label, [], $event.currentTarget)"
           @mouseleave="hideFloating()"
           class="flex items-center rounded-2xl bg-gray-50 hover:bg-blue-50 text-gray-700 transition-all group border border-gray-200 shadow-sm">
            <div class="flex items-center gap-2.5 overflow-hidden" :class="sidebarOpen ? '' : 'justify-center'">
                <div class="w-6 h-6 rounded-xl bg-blue-100 group-hover:bg-blue-200 flex items-center justify-center text-blue-600 shrink-0 transition-colors">
                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="menu.icon"></path></svg>
                </div>
                <div class="overflow-hidden" x-show="sidebarOpen">
                    <div class="text-xs font-bold text-gray-800 truncate transition-colors" x-text="menu.label"></div>
                    <div class="text-[9px] font-medium text-gray-400 uppercase tracking-wider" x-text="menu.category"></div>
                </div>
            </div>
            <svg x-show="sidebarOpen" class="w-3.5 h-3.5 text-gray-400 group-hover:text-blue-600 shrink-0 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </template>

    <div x-show="sidebarOpen && allMenus.filter(m => m.label.toLowerCase().includes(searchMenu.toLowerCase()) || m.category.toLowerCase().includes(searchMenu.toLowerCase())).length === 0" class="p-4 rounded-2xl bg-gray-50 text-center border border-gray-200 my-2 shadow-sm">
        <svg class="w-8 h-8 text-gray-300 mx-auto mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <div class="text-xs font-bold text-gray-600">Menu tidak ditemukan</div>
    </div>
</div>



