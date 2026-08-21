<x-app-layout>
    <div class="p-5 pt-4" x-data="parentSearch()">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('dashboard') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Data Orang Tua</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Referensi Orang Tua Siswa</p>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama orang tua, no wa, atau nama siswa..."
                    class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all">
            </div>
            <button @click="showFilter = true"
                class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-orange-50 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                    </path>
                </svg>
                <div x-show="class_id !== ''" style="display: none;"
                    class="absolute top-2 right-2.5 w-2 h-2 bg-orange-500 rounded-full"></div>
            </button>
        </div>

        <!-- List Header -->
        <div class="flex items-center gap-2 mb-3 px-1">
            <div class="w-1 h-4 bg-orange-500 rounded-full"></div>
            <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Orang Tua / Wali</h3>
        </div>

        <!-- List Container -->
        <div id="parent-list-container">
            @include('parents.partials.list')
        </div>

        <!-- Filter Modal -->
        <div x-show="showFilter" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showFilter = false"></div>

            <!-- Modal Content -->
            <div class="relative bg-white w-full max-w-[400px] rounded-3xl shadow-2xl overflow-hidden flex flex-col"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0"
                x-transition:enter-end="scale-100 opacity-100" x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-gray-900">Filter Pencarian</h3>
                        <button @click="showFilter = false"
                            class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label
                                class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Kelas</label>
                            <select x-model="class_id"
                                class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all">
                                <option value="">Semua Kelas</option>
                                @foreach ($classes as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button @click="class_id = ''; showFilter = false"
                            class="flex-1 py-3.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors">
                            Reset
                        </button>
                        <button @click="showFilter = false"
                            class="flex-1 py-3.5 bg-orange-600 text-white rounded-xl text-sm font-black hover:bg-orange-700 transition-colors shadow-lg shadow-orange-500/30">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function parentSearch() {
            return {
                search: '',
                class_id: '',
                showFilter: false,
                init() {
                    this.$watch('search', () => {
                        this.fetchData();
                    });
                    this.$watch('class_id', () => {
                        this.fetchData();
                    });
                },
                fetchData() {
                    let url = new URL('{{ route('parents.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);
                    if (this.class_id) url.searchParams.append('class_id', this.class_id);

                    fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.text())
                        .then(html => {
                            document.getElementById('parent-list-container').innerHTML = html;
                        });
                }
            }
        }
    </script>
</x-app-layout>
