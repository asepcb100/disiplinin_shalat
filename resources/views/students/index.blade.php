<x-app-layout>
    <div class="p-5 pt-4" x-data="studentSearch()">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ auth()->user()->getRoleModelAttribute()?->name === 'bk' ? route('dashboard') : route('master') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Data Siswa</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Manajemen Peserta Didik
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @if($isAdmin)
                <a href="{{ route('students.upload') }}"
                    class="w-10 h-10 bg-white border border-gray-100 rounded-full flex items-center justify-center shadow-sm text-orange-500 hover:bg-orange-50 hover:border-orange-200 transition-colors" title="Import Excel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                </a>
                <a href="{{ route('students.create') }}"
                    class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white shadow-lg shadow-orange-500/30 hover:bg-orange-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </a>
                @endif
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
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari NIS, nama..."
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

        <!-- Class Tabs -->
        <div class="relative mb-6">
            <!-- Left Scroll Button -->
            <button @click="$refs.classTabs.scrollBy({left: -200, behavior: 'smooth'})" class="absolute left-0 top-0 bottom-1 w-12 bg-gradient-to-r from-gray-50 via-gray-50 to-transparent flex items-center justify-start pl-1 text-gray-400 hover:text-orange-600 transition-colors z-10 hidden md:flex">
                <div class="w-6 h-6 bg-white rounded-full shadow border border-gray-100 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </div>
            </button>
            
            <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1 scrollbar-hide relative z-0" x-ref="classTabs">
                <button @click="class_id = ''"
                    :class="class_id === '' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-orange-200 hover:text-orange-600'"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0 flex items-center gap-1.5 md:ml-6">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Semua
                </button>
                @foreach($classes as $cr)
                    <button @click="class_id = '{{ $cr->id }}'"
                        :class="class_id === '{{ $cr->id }}' ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/30' : 'bg-white text-gray-600 border border-gray-100 hover:border-orange-200 hover:text-orange-600'"
                        class="px-4 py-2.5 rounded-2xl text-xs font-black whitespace-nowrap transition-all shrink-0 md:last:mr-6">
                        {{ $cr->name }}
                    </button>
                @endforeach
            </div>

            <!-- Right Scroll Button -->
            <button @click="$refs.classTabs.scrollBy({left: 200, behavior: 'smooth'})" class="absolute right-0 top-0 bottom-1 w-12 bg-gradient-to-l from-gray-50 via-gray-50 to-transparent flex items-center justify-end pr-1 text-gray-400 hover:text-orange-600 transition-colors z-10 hidden md:flex">
                <div class="w-6 h-6 bg-white rounded-full shadow border border-gray-100 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </button>
        </div>

        <!-- List Header -->
        <div class="flex justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-3">
                @if($isAdmin)
                <input type="checkbox" x-model="selectAll"
                    class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500 cursor-pointer">
                @endif
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-orange-500 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Siswa</h3>
                </div>
            </div>

            @if($isAdmin)
            <form id="bulk-delete-form" action="{{ route('students.bulk-delete') }}" method="POST" class="m-0"
                x-show="selectedIds.length > 0" style="display: none;">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="button" @click="confirmBulkDelete()"
                    class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-xl text-xs font-black transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                    Hapus Terpilih (<span x-text="selectedIds.length"></span>)
                </button>
            </form>
            @endif
        </div>

        <!-- List Container -->
        <div id="student-list-container">
            @include('students.partials.list')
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
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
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
                            class="flex-1 py-3.5 bg-orange-500 text-white rounded-xl text-sm font-black hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/30">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function studentSearch() {
            return {
                search: '',
                class_id: '',
                showFilter: false,
                selectedIds: [],
                get selectAll() {
                    const checkboxes = document.querySelectorAll(
                        '#student-list-container input[type="checkbox"][x-model="selectedIds"]');
                    if (checkboxes.length === 0) return false;
                    return this.selectedIds.length === checkboxes.length;
                },
                set selectAll(value) {
                    const checkboxes = document.querySelectorAll(
                        '#student-list-container input[type="checkbox"][x-model="selectedIds"]');
                    if (value) {
                        this.selectedIds = Array.from(checkboxes).map(cb => cb.value);
                    } else {
                        this.selectedIds = [];
                    }
                },
                init() {
                    this.$watch('search', () => {
                        this.fetchData();
                        this.selectedIds = [];
                    });
                    this.$watch('class_id', () => {
                        this.fetchData();
                        this.selectedIds = [];
                    });
                },
                fetchData() {
                    let url = new URL('{{ route('students.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);
                    if (this.class_id) url.searchParams.append('class_id', this.class_id);

                    fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.text())
                        .then(html => {
                            document.getElementById('student-list-container').innerHTML = html;
                        });
                },
                confirmBulkDelete() {
                    Swal.fire({
                        title: 'Hapus ' + this.selectedIds.length + ' Siswa?',
                        text: "Data yang dihapus tidak dapat dikembalikan.",
                        icon: 'warning',
                        position: 'bottom',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#f3f4f6',
                        confirmButtonText: 'Ya, Hapus Semua',
                        cancelButtonText: '<span class="text-gray-700">Batal</span>',
                        showClass: {
                            popup: 'animate__animated animate__slideInUp animate__faster'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__slideOutDown animate__faster'
                        },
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
                            document.getElementById('bulk-delete-form').submit();
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>
