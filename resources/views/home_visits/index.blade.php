<x-app-layout>
    <div class="p-5 pt-4" x-data="{ showDeleteModal: false, deleteUrl: '', showFilterModal: false }">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:bg-gray-50 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <h1 class="text-lg font-black text-gray-900">Kunjungan Rumah</h1>
            </div>
            
            <a href="{{ route('home-visits.create') }}" class="w-10 h-10 bg-teal-500 text-white rounded-full flex items-center justify-center shadow-lg shadow-teal-500/30 hover:bg-teal-600 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </a>
        </div>

        @if(session('success'))
            <div class="p-4 mb-6 bg-teal-50 text-teal-700 rounded-2xl border border-teal-100 font-bold flex items-center gap-3">
                <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 mb-6 bg-red-50 text-red-700 rounded-2xl border border-red-100 font-bold flex items-center gap-3">
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-6">
            <form action="{{ route('home-visits.index') }}" method="GET" x-ref="searchForm" class="relative">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if(request('start_date'))
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                @endif
                @if(request('end_date'))
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                @endif
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            @input.debounce.500ms="$refs.searchForm.submit()"
                            placeholder="Cari nama siswa..." 
                            class="w-full bg-white rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3.5 pl-12 pr-5">
                    </div>
                    <button type="button" @click="showFilterModal = true" class="px-4 py-3 bg-white rounded-2xl shadow-sm text-gray-500 hover:text-teal-600 focus:ring-2 focus:ring-teal-500 shrink-0 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        @if(request('status') || request('start_date') || request('end_date'))
                            <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                        @endif
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-[2rem] border border-gray-100 overflow-hidden shadow-sm mb-6">
            @forelse($homeVisits as $visit)
                <a href="{{ route('home-visits.show', $visit->id) }}" class="flex items-center gap-4 p-4 sm:p-5 {{ $loop->even ? 'bg-slate-50' : 'bg-white' }} transition-colors hover:bg-gray-50 group border-b border-gray-50 last:border-b-0">

                    
                    <!-- Content -->
                    <div class="flex-1 min-w-0 py-1">
                        <h3 class="text-[13px] font-black text-slate-800 truncate mb-0.5">{{ $visit->student->full_name }} • Kelas {{ $visit->student->classRoom->name ?? '?' }}</h3>
                        <p class="text-[11px] font-bold text-slate-500 mb-1">{{ \Carbon\Carbon::parse($visit->planned_date)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($visit->visit_date ?? $visit->planned_date)->translatedFormat('d M Y') }} ({{ ucfirst(str_replace('_', ' ', $visit->trigger_reason)) }})</p>
                        <p class="text-xs font-black {{ $visit->status === 'dilaksanakan' ? 'text-teal-600' : 'text-orange-500' }} uppercase">{{ $visit->status === 'dilaksanakan' ? 'TELAH DILAKSANAKAN' : 'DIRENCANAKAN' }}</p>
                    </div>

                    <!-- Right Arrow -->
                    <div class="w-8 h-8 rounded-full border-2 border-gray-100 flex items-center justify-center text-gray-300 flex-shrink-0 bg-white group-hover:border-teal-200 group-hover:text-teal-500 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </a>
            @empty
                <div class="p-10 text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <h3 class="text-base font-black text-gray-900 mb-1">Belum ada Kunjungan</h3>
                    <p class="text-xs font-medium text-gray-500">Tidak ada data yang ditemukan.</p>
                </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $homeVisits->links() }}
        </div>

    <!-- DELETE MODAL -->
    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center pointer-events-none">
        <!-- Overlay -->
        <div x-show="showDeleteModal" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showDeleteModal = false" 
             class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm pointer-events-auto"></div>
             
        <!-- Modal Content -->
        <div x-show="showDeleteModal" 
             x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:opacity-0" x-transition:enter-end="translate-y-0 sm:opacity-100" 
             x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:opacity-0" 
             class="relative w-full max-w-sm bg-white rounded-t-[2rem] sm:rounded-[2rem] p-6 pb-8 sm:pb-6 shadow-2xl pointer-events-auto">
            
            <!-- Pull indicator for mobile -->
            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>
            
            <div class="flex flex-col items-center text-center">
                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </div>
                <h3 class="text-xl font-black text-gray-900 mb-2">Hapus Kunjungan?</h3>
                <p class="text-sm font-medium text-gray-500 mb-8">Data kunjungan rumah ini akan dihapus permanen.</p>
                
                <div class="w-full flex gap-3">
                    <button type="button" @click="showDeleteModal = false" class="flex-1 py-3.5 px-4 rounded-xl bg-gray-100 text-gray-700 font-bold text-sm hover:bg-gray-200 transition-colors">Batal</button>
                    <form method="POST" :action="deleteUrl" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-red-500 text-white font-bold text-sm hover:bg-red-600 transition-colors shadow-lg shadow-red-500/30">Ya, Hapus!</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- FILTER MODAL -->
    <div x-show="showFilterModal" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center pointer-events-none">
        <!-- Overlay -->
        <div x-show="showFilterModal" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showFilterModal = false" 
             class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm pointer-events-auto"></div>
             
        <!-- Modal Content -->
        <div x-show="showFilterModal" 
             x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:opacity-0" x-transition:enter-end="translate-y-0 sm:opacity-100" 
             x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:opacity-0" 
             class="relative w-full max-w-sm bg-white rounded-t-[2rem] sm:rounded-[2rem] p-6 pb-8 sm:pb-6 shadow-2xl pointer-events-auto">
            
            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>
            
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-black text-gray-900">Filter Data</h3>
                <button type="button" @click="showFilterModal = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form action="{{ route('home-visits.index') }}" method="GET">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                
                <div class="space-y-4 mb-8">
                    <div>
                        <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Status Kunjungan</label>
                        <select name="status" class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 text-sm font-bold text-gray-700 py-3.5 px-4">
                            <option value="">Semua Status</option>
                            <option value="direncanakan" {{ request('status') === 'direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                            <option value="dilaksanakan" {{ request('status') === 'dilaksanakan' ? 'selected' : '' }}>Dilaksanakan</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Dari Tanggal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 text-sm font-bold text-gray-700 py-3.5 px-3">
                        </div>
                        <div>
                            <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 text-sm font-bold text-gray-700 py-3.5 px-3">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('home-visits.index') }}" class="flex-1 py-3.5 px-4 rounded-xl bg-gray-100 text-gray-700 font-bold text-sm text-center hover:bg-gray-200 transition-colors">Reset</a>
                    <button type="submit" class="flex-1 py-3.5 px-4 rounded-xl bg-teal-500 text-white font-bold text-sm hover:bg-teal-600 transition-colors shadow-lg shadow-teal-500/30">Terapkan</button>
                </div>
            </form>
        </div>
    </div>
    </div>
</x-app-layout>
