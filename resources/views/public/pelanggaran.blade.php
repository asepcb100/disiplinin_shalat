<x-layouts.landing>
    <div class="relative w-full min-h-[100vh] bg-white flex flex-col overflow-x-hidden">

        {{-- ===== TOP BAR ===== --}}
        <div class="bg-[#136F7A] text-white px-5 pt-4 pb-4 flex items-center justify-between shadow-lg sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <div class="text-[10px] font-bold opacity-60 uppercase tracking-wider">Informasi Publik</div>
                    <div class="text-base font-black leading-tight">Daftar Pelanggaran</div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-bold opacity-60">{{ now()->locale('id')->translatedFormat('l') }}</div>
                <div class="text-sm font-mono font-black clock-top">00:00</div>
            </div>
        </div>

        <div class="relative z-10 flex flex-col flex-1 py-6 px-5">

            <div x-data="{
                search: '{{ request('search') }}',
                categories: {{ json_encode(request('categories', [])) }},
                filterOpen: false,
                loading: false,
                debounce: null,
                fetchResults(url = null) {
                    clearTimeout(this.debounce);
                    this.loading = true;
                    
                    let targetUrl = url;
                    if (!targetUrl) {
                        const params = new URLSearchParams();
                        if (this.search) params.append('search', this.search);
                        this.categories.forEach(c => params.append('categories[]', c));
                        targetUrl = `{{ route('public.pelanggaran') }}?${params.toString()}`;
                    }
                    
                    this.debounce = setTimeout(() => {
                        fetch(targetUrl)
                            .then(res => res.text())
                            .then(html => {
                                const doc = new DOMParser().parseFromString(html, 'text/html');
                                document.getElementById('metrics-container').innerHTML = doc.getElementById('metrics-container').innerHTML;
                                document.getElementById('list-container').innerHTML = doc.getElementById('list-container').innerHTML;
                                this.loading = false;
                                
                                if (!url) {
                                    // Update URL without reloading if it's a search/filter
                                    window.history.pushState({}, '', targetUrl);
                                }
                            });
                    }, url ? 0 : 400);
                }
            }">
            
                <!-- Summary Card -->
                <div id="metrics-container">
                    <div class="grid grid-cols-3 gap-2 sm:gap-3 mb-6">
                        <div class="bg-white rounded-2xl p-3 sm:p-4 shadow-sm border border-gray-50 flex flex-col justify-between">
                            <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-wider">Bulan Ini</p>
                            <p class="text-lg sm:text-2xl font-black text-orange-500 mt-1">{{ $totalThisMonth }}</p>
                        </div>
                        <div class="bg-white rounded-2xl p-3 sm:p-4 shadow-sm border border-gray-50 flex flex-col justify-between">
                            <p class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Kasus</p>
                            <p class="text-lg sm:text-2xl font-black text-teal-600 mt-1">{{ $totalViolations }}</p>
                        </div>
                        <div class="bg-white rounded-2xl p-3 sm:p-4 shadow-sm border border-red-50 flex flex-col justify-between">
                            <p class="text-[9px] sm:text-[10px] font-bold text-red-400 uppercase tracking-wider">Total Poin</p>
                            <p class="text-lg sm:text-2xl font-black text-red-600 mt-1">{{ $totalPoints ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <!-- Search Input & Filter Button -->
                <div class="mb-5 flex gap-2 relative">
                    <div class="relative flex-1">
                        <input type="text" x-model="search" @input="fetchResults()" placeholder="Cari nama siswa..." class="w-full bg-white/80 backdrop-blur-sm border border-gray-100 rounded-xl pl-10 pr-4 py-3 text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500 shadow-sm transition-colors">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <svg x-show="loading" x-cloak class="animate-spin w-5 h-5 text-teal-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>
                    </div>
                    
                    <button @click="filterOpen = true" class="w-12 h-12 shrink-0 bg-white/80 backdrop-blur-sm border border-gray-100 rounded-xl flex items-center justify-center text-gray-500 shadow-sm hover:border-teal-200 transition-colors relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        <template x-if="categories.length > 0">
                            <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-orange-500 border-2 border-white rounded-full"></span>
                        </template>
                    </button>
                </div>

                <!-- Filter Modal -->
                <div x-show="filterOpen" x-cloak>
                    <!-- Backdrop -->
                    <div x-show="filterOpen" x-transition.opacity class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm" @click="filterOpen = false"></div>
                    
                    <!-- Content -->
                    <div x-show="filterOpen" x-transition.scale.origin.bottom class="fixed inset-x-0 bottom-0 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 z-50 bg-white rounded-t-3xl sm:rounded-3xl shadow-xl w-full sm:max-w-md max-h-[80vh] flex flex-col">
                        <div class="sm:hidden w-12 h-1.5 bg-gray-200 rounded-full mx-auto mt-3 mb-1"></div>
                        <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-black text-gray-800 text-lg">Filter Pelanggaran</h3>
                            <button @click="filterOpen = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-50 text-gray-500 hover:bg-gray-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        
                        <div class="p-5 overflow-y-auto space-y-3">
                            @foreach($categories as $category)
                                <label class="flex items-center gap-3 p-3 border border-gray-100 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors"
                                       :class="categories.includes('{{ $category->id }}') ? 'bg-teal-50 border-teal-200' : ''">
                                    <input type="checkbox" value="{{ $category->id }}" x-model="categories" @change="fetchResults()" class="w-5 h-5 text-teal-600 rounded border-gray-300 focus:ring-teal-500">
                                    <span class="text-sm font-bold text-gray-700">{{ $category->name }}</span>
                                </label>
                            @endforeach
                            
                            @if($categories->isEmpty())
                                <p class="text-sm text-gray-500 text-center py-4">Belum ada kategori pelanggaran.</p>
                            @endif
                        </div>
                        
                        <div class="p-5 border-t border-gray-100 bg-gray-50 rounded-b-3xl">
                            <button @click="categories = []; fetchResults(); filterOpen = false" class="w-full py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- List & Pagination -->
                <div id="list-container" :class="{ 'opacity-50 pointer-events-none': loading }" class="transition-opacity duration-200"
                    @click="let a = $event.target.closest('a'); if(a && a.href && a.href.includes('?')) { $event.preventDefault(); fetchResults(a.href); window.history.pushState({}, '', a.href); window.scrollTo({top: 0, behavior: 'smooth'}); }">
                    
                    @if($violations->isEmpty())
                        <div class="text-center py-12 text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="text-sm font-bold">Belum ada data pelanggaran</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($violations as $violation)
                                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-50 flex flex-col gap-3">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="text-sm font-black text-gray-800">{{ $violation->student->full_name }}</p>
                                            <p class="text-[11px] font-bold text-gray-500">{{ $violation->student->classRoom?->name }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-[10px] font-bold text-gray-400">{{ $violation->date->format('d M Y') }}</p>
                                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded text-[10px] font-bold bg-orange-50 text-orange-700">
                                                -{{ $violation->point_deducted }} Poin
                                            </span>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                        <p class="text-xs font-bold text-gray-700">{{ $violation->category?->name ?? 'Lainnya' }}</p>
                                        @if($violation->description)
                                            <p class="text-[11px] text-gray-500 mt-1">{{ $violation->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-6">
                            {{ $violations->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-layouts.landing>
