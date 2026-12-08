<x-app-layout>
    <div class="p-5 pt-4" x-data="holidaySearch()">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Hari Libur</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Manajemen Hari Libur Nasional</p>
            </div>
            <a href="{{ route('holidays.create') }}" class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </a>
        </div>

        <!-- Search -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama/tanggal libur..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
            </div>
        </div>

        <!-- List Header -->
        <div class="flex justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Hari Libur</h3>
                <span class="text-[10px] font-black text-gray-400 bg-gray-100 rounded-full px-2 py-0.5">{{ $holidays->count() }}</span>
            </div>
        </div>

        <!-- List Container -->
        <div id="holiday-list-container">
            @include('holidays.partials.list')
        </div>

    </div>

    <script>
        function holidaySearch() {
            return {
                search: '',
                init() {
                    this.$watch('search', () => this.fetchData());
                },
                fetchData() {
                    let url = new URL('{{ route('holidays.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);

                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('holiday-list-container').innerHTML = html;
                    });
                }
            }
        }
    </script>
</x-app-layout>