<x-app-layout>
    <div class="p-5 pt-4" x-data="subjectSearch()">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-emerald-600 hover:border-emerald-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Data Mata Pelajaran</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Kelola kurikulum dan mata pelajaran</p>
            </div>
            <a href="{{ route('subjects.create') }}"
                class="w-10 h-10 bg-emerald-600 rounded-full flex items-center justify-center shadow-md shadow-emerald-500/30 text-white hover:bg-emerald-700 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </a>
        </div>

        @if (session('success'))
            <div
                class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        <!-- Search -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model.debounce.500ms="search"
                    placeholder="Cari nama atau kode mata pelajaran..."
                    class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all">
            </div>
        </div>

        <!-- List Header -->
        <div class="flex justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-3">
                <input type="checkbox" x-model="selectAll"
                    class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500 cursor-pointer">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-emerald-600 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Mata Pelajaran</h3>
                </div>
            </div>

            <form id="bulk-delete-form" action="{{ route('subjects.bulk-delete') }}" method="POST" class="m-0"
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
        </div>

        <!-- Zebra Striped List Container -->
        <div id="subject-list-container">
            @include('subjects.partials.list')
        </div>

    </div>

    <!-- Alpine.js script -->
    <script>
        function subjectSearch() {
            return {
                search: '',
                selectedIds: [],
                get selectAll() {
                    const checkboxes = document.querySelectorAll(
                        '#subject-list-container input[type="checkbox"][x-model="selectedIds"]');
                    if (checkboxes.length === 0) return false;
                    return this.selectedIds.length === checkboxes.length;
                },
                set selectAll(value) {
                    const checkboxes = document.querySelectorAll(
                        '#subject-list-container input[type="checkbox"][x-model="selectedIds"]');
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
                },
                fetchData() {
                    let url = new URL('{{ route('subjects.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);

                    fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.text())
                        .then(html => {
                            document.getElementById('subject-list-container').innerHTML = html;
                        });
                },
                confirmBulkDelete() {
                    Swal.fire({
                        title: 'Hapus ' + this.selectedIds.length + ' Mata Pelajaran?',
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
