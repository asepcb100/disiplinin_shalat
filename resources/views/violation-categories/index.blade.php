<x-app-layout>
    <div class="p-5 pt-4" x-data="categorySearch()">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Kategori Pelanggaran</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Kelola Kategori Pelanggaran Siswa</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('violation-categories.create') }}" class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center shadow-md shadow-purple-500/30 text-white hover:bg-purple-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        <!-- Search & Filter -->
        <div class="flex gap-2 mb-4">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama kategori..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all outline-none">
            </div>
            <button @click="showFilter = true" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                <div x-show="severity !== ''" style="display: none;" class="absolute top-2 right-2.5 w-2 h-2 bg-purple-500 rounded-full"></div>
            </button>
        </div>

        <!-- Severity Tabs -->
        <div class="relative mb-6">
            <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1 scrollbar-hide">
                <button @click="severity = ''"
                    :class="severity === '' ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-purple-200 hover:text-purple-600'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0 flex items-center gap-1.5 ml-1">
                    Semua
                </button>
                <button @click="severity = 'ringan'"
                    :class="severity === 'ringan' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-emerald-200 hover:text-emerald-600'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full" :class="severity === 'ringan' ? 'bg-white' : 'bg-emerald-500'"></span>
                    Ringan
                </button>
                <button @click="severity = 'sedang'"
                    :class="severity === 'sedang' ? 'bg-amber-500 text-white shadow-lg shadow-amber-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-amber-200 hover:text-amber-600'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full" :class="severity === 'sedang' ? 'bg-white' : 'bg-amber-500'"></span>
                    Sedang
                </button>
                <button @click="severity = 'berat'"
                    :class="severity === 'berat' ? 'bg-red-500 text-white shadow-lg shadow-red-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-red-200 hover:text-red-600'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full" :class="severity === 'berat' ? 'bg-white' : 'bg-red-500'"></span>
                    Berat
                </button>
            </div>
        </div>

        <!-- List Header -->
        <div class="flex justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-2">
                <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Kategori</h3>
            </div>
            <span class="text-[10px] font-black text-purple-600 bg-purple-100 px-2.5 py-1 rounded-full" x-text="count + ' kategori'"></span>
        </div>

        <!-- List Container -->
        <div id="category-list-container" class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            @include('violation-categories.partials.list')
        </div>

        <!-- Delete form -->
        <form id="delete-category-form" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>

    <script>
        function confirmDeleteCategory(id) {
            Swal.fire({
                title: 'Hapus Kategori?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                position: 'bottom',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: '<span class="text-gray-700">Batal</span>',
                showClass: { popup: 'animate__animated animate__slideInUp animate__faster' },
                hideClass: { popup: 'animate__animated animate__slideOutDown animate__faster' },
                customClass: {
                    popup: 'rounded-t-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                    title: 'text-xl font-black text-gray-900',
                    htmlContainer: 'text-sm font-bold text-gray-500',
                    actions: 'w-full flex-col gap-2 mt-6 px-4',
                    confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-red-500/30 m-0',
                    cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('delete-category-form');
                    form.action = '/violation-categories/' + id;
                    form.submit();
                }
            });
        }

        function categorySearch() {
            return {
                search: '',
                severity: '',
                showFilter: false,
                count: {{ $categories->count() }},
                init() {
                    this.$watch('search', () => this.fetchData());
                    this.$watch('severity', () => this.fetchData());
                },
                fetchData() {
                    let url = new URL('{{ route('violation-categories.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);
                    if (this.severity) url.searchParams.append('severity', this.severity);

                    fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                        .then(response => {
                            this.count = parseInt(response.headers.get('X-Count') || '0');
                            return response.text();
                        })
                        .then(html => {
                            document.getElementById('category-list-container').innerHTML = html;
                        });
                }
            };
        }
    </script>
</x-app-layout>
