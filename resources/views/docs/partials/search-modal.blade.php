<div x-show="searchOpen" style="display: none;" 
     class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true"
     @keydown.escape.window="searchOpen = false">
    
    <!-- Backdrop -->
    <div x-show="searchOpen"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="searchOpen = false"
         class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"></div>

    <!-- Modal Container -->
    <div class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 md:p-20">
        <div x-show="searchOpen"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             @click.outside="searchOpen = false"
             x-data="{
                 query: '',
                 items: @js($searchIndex ?? []),
                 get filteredItems() {
                     if (this.query.trim() === '') return this.items;
                     const q = this.query.toLowerCase();
                     return this.items.filter(item => 
                         item.title.toLowerCase().includes(q) || 
                         item.summary.toLowerCase().includes(q) || 
                         (item.keywords && item.keywords.toLowerCase().includes(q))
                     );
                 }
             }"
             class="mx-auto max-w-xl transform divide-y divide-gray-100 overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-black/5 transition-all">
            
            <!-- Input Bar -->
            <div class="relative flex items-center bg-gray-50/50">
                <svg class="pointer-events-none absolute left-4 w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input x-model="query" 
                       x-init="$watch('searchOpen', value => { if (value) setTimeout(() => $el.focus(), 50) })"
                       type="text" 
                       placeholder="Cari dokumentasi..." 
                       class="h-14 w-full border-0 bg-transparent pl-12 pr-12 text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:ring-0 focus:outline-none">
                <button @click="query = ''" x-show="query.length > 0" class="absolute right-4 text-gray-300 hover:text-gray-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Search Results -->
            <div class="max-h-96 overflow-y-auto p-4 space-y-2">
                
                <!-- If default / empty query -->
                <div x-show="query.trim() === ''" class="py-6 text-center">
                    <div class="w-10 h-10 mx-auto rounded-xl bg-teal-50 text-teal-500 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-600">Pencarian Dokumentasi</p>
                    <p class="text-[11px] font-medium text-gray-400 mt-1">Ketik kata kunci untuk mencari seluruh modul.</p>
                </div>

                <!-- If filtered results found -->
                <template x-for="item in filteredItems" :key="item.slug">
                    <a :href="item.url" 
                       class="group flex items-start gap-3 p-3 rounded-xl hover:bg-teal-50/60 transition-all border border-transparent hover:border-teal-200/50 block">
                        <div class="w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-teal-500 text-gray-400 group-hover:text-white flex items-center justify-center shrink-0 transition-colors mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-gray-800 group-hover:text-[#136F7A] transition-colors truncate" x-text="item.title"></span>
                                <span class="bg-gray-100 group-hover:bg-teal-100 text-gray-500 group-hover:text-teal-700 text-[9px] font-bold px-1.5 py-0.5 rounded uppercase shrink-0">Panduan</span>
                            </div>
                            <p class="text-[11px] font-medium text-gray-400 group-hover:text-gray-500 line-clamp-1 mt-0.5" x-text="item.summary"></p>
                        </div>
                        <div class="self-center text-gray-300 group-hover:text-teal-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                </template>

                <!-- If no results -->
                <div x-show="query.trim() !== '' && filteredItems.length === 0" class="py-8 text-center">
                    <div class="w-10 h-10 mx-auto rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-700">Tidak ada hasil ditemukan</p>
                    <p class="text-[11px] font-medium text-gray-400 mt-1">Tidak ada panduan untuk <span class="font-bold text-gray-500" x-text="`'${query}'`"></span></p>
                </div>

            </div>

            <!-- Modal Footer / Shortcuts -->
            <div class="bg-gray-50/80 px-4 py-2.5 flex items-center justify-between text-[10px] font-bold text-gray-400">
                <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1"><kbd class="bg-white border border-gray-200 rounded px-1.5 py-0.5 text-gray-500 shadow-xs">Enter</kbd> buka</span>
                    <span class="flex items-center gap-1"><kbd class="bg-white border border-gray-200 rounded px-1.5 py-0.5 text-gray-500 shadow-xs">Esc</kbd> tutup</span>
                </div>
                <span class="text-gray-300">Disiplin.in Docs</span>
            </div>
        </div>
    </div>
</div>
