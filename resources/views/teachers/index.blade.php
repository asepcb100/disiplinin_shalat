<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        /* Custom Tailwind styles for DataTables */
        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.75rem;
            border-color: #e5e7eb;
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
            font-size: 0.875rem;
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 0.75rem;
            border-color: #e5e7eb;
            padding: 0.25rem 0.75rem;
            font-size: 0.875rem;
            margin-left: 0.5rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.75rem !important;
            margin: 0 0.25rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #f3f4f6 !important;
            border-color: #e5e7eb !important;
        }

        /* Table Styling - Compact, Borders, Zebra */
        /* Table Styling - Compact, Borders, Zebra, Font Size matching Sidebar (12px / text-xs) */
        table.dataTable {
            border-collapse: collapse !important;
            font-size: 12px !important;
        }
        table.dataTable thead th, 
        table.dataTable tbody td {
            padding: 0.6rem 0.75rem !important;
            border: 1px solid #e2e8f0 !important;
            vertical-align: middle;
            font-size: 12px !important;
        }
        table.dataTable tbody td div,
        table.dataTable tbody td h4,
        table.dataTable tbody td span {
            font-size: 12px !important;
        }
        table.dataTable thead th {
            background-color: #f8fafc !important;
            border-bottom-width: 2px !important;
            color: #475569 !important;
            font-size: 12px !important;
            font-weight: 700 !important;
        }
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            font-size: 12px !important;
        }
        table.dataTable.no-footer {
            border-bottom: 1px solid #e2e8f0 !important;
        }
        table.dataTable tbody tr:nth-child(odd) {
            background-color: #f1f5f9 !important;
        }
        table.dataTable tbody tr:nth-child(even) {
            background-color: #ffffff !important;
        }
        table.dataTable tbody tr:hover {
            background-color: #e2e8f0 !important;
        }
    </style>
    @endpush

    <div class="p-5 pt-4 relative" x-data="teacherSearch()">
        <input type="hidden" id="dt_search" :value="search">
        <input type="hidden" id="dt_specialization" :value="specialization">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Data Guru</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Kelola staf pengajar sekolah</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('teachers.upload') }}" class="w-10 h-10 bg-white border border-gray-100 rounded-full flex items-center justify-center shadow-sm text-purple-600 hover:bg-purple-50 hover:border-purple-200 transition-colors" title="Import Excel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                </a>
                <a href="{{ route('teachers.create') }}" class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center shadow-md shadow-purple-500/30 text-white hover:bg-purple-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        <!-- Search & Filter -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari guru..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
            </div>
            <button @click="showFilter = true" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <div x-show="specialization !== ''" style="display: none;" class="absolute 1 top-2 right-2.5 w-2 h-2 bg-purple-500 rounded-full"></div>
            </button>
        </div>

        <!-- List Header (Mobile Only) -->
        <div class="flex lg:hidden justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-3">
                <input type="checkbox" x-model="selectAll" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Guru</h3>
                </div>
            </div>

            <form id="bulk-delete-form" action="{{ route('teachers.bulk-delete') }}" method="POST" class="m-0" x-show="selectedIds.length > 0" style="display: none;">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="button" @click="confirmBulkDelete()" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-xl text-xs font-black transition-colors flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus Terpilih (<span x-text="selectedIds.length"></span>)
                </button>
            </form>
        </div>

        <!-- Desktop DataTable View -->
        <div class="hidden lg:block bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8 p-6">
            <table id="teachersTable" class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th class="w-10 text-center">
                            <input type="checkbox" id="selectAllDesktop" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                        </th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Email</th>
                        <th>Spesialisasi</th>
                        <th>Wali Kelas</th>
                        <th class="text-center">Beban Mengajar</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>

        <!-- Floating Bulk Action Bar (Desktop) -->
        <div id="bulkActionBar" class="hidden fixed bottom-8 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-6 py-4 rounded-3xl shadow-2xl flex items-center gap-4 z-50">
            <span class="text-sm font-bold"><span id="selectedCount">0</span> Item Terpilih</span>
            <div class="w-px h-5 bg-slate-700"></div>
            <button type="button" id="btnBulkDelete" class="text-red-400 hover:text-red-300 font-black text-sm transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                Hapus
            </button>
        </div>

        <!-- Zebra Striped List Container (Mobile) -->
        <div id="teacher-list-container" class="lg:hidden">
            @include('teachers.partials.list')
        </div>
        
        <!-- Filter Modal -->
        <div x-show="showFilter" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showFilter = false"></div>
            
            <!-- Modal Content -->
            <div class="relative bg-white w-full max-w-[400px] rounded-3xl shadow-2xl overflow-hidden flex flex-col" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-gray-900">Filter Pencarian</h3>
                        <button @click="showFilter = false" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Bidang Studi (Spesialisasi)</label>
                            <select x-model="specialization" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                <option value="">Semua Bidang</option>
                                @foreach($specializations as $spec)
                                    <option value="{{ $spec }}">{{ $spec }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button @click="specialization = ''; showFilter = false" class="flex-1 py-3.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors">
                            Reset
                        </button>
                        <button @click="showFilter = false" class="flex-1 py-3.5 bg-purple-600 text-white rounded-xl text-sm font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Alpine.js script -->
    <script>
        function teacherSearch() {
            return {
                search: '',
                specialization: '',
                showFilter: false,
                selectedIds: [],
                
                get selectAll() {
                    const checkboxes = document.querySelectorAll('#teacher-list-container input[type="checkbox"][x-model="selectedIds"]');
                    if(checkboxes.length === 0) return false;
                    return this.selectedIds.length === checkboxes.length;
                },
                set selectAll(value) {
                    const checkboxes = document.querySelectorAll('#teacher-list-container input[type="checkbox"][x-model="selectedIds"]');
                    if (value) {
                        this.selectedIds = Array.from(checkboxes).map(cb => cb.value);
                    } else {
                        this.selectedIds = [];
                    }
                },

                init() {
                    this.$watch('search', () => { this.fetchData(); this.selectedIds = []; });
                    this.$watch('specialization', () => { this.fetchData(); this.selectedIds = []; });
                },
                fetchData() {
                    let url = new URL('{{ route('teachers.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);
                    if (this.specialization) url.searchParams.append('specialization', this.specialization);

                    // Update mobile cards
                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('teacher-list-container').innerHTML = html;
                    });
                    
                    // Update desktop datatable
                    if (typeof window.teacherTable !== 'undefined' && window.teacherTable !== null) {
                        window.teacherTable.ajax.reload(null, false);
                    }
                },
                confirmBulkDelete() {
                    Swal.fire({
                        title: 'Hapus ' + this.selectedIds.length + ' Guru?',
                        text: "Data yang dihapus tidak dapat dikembalikan.",
                        icon: 'warning',
                        position: 'bottom',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#f3f4f6',
                        confirmButtonText: 'Ya, Hapus Semua',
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
                            document.getElementById('bulk-delete-form').submit();
                        }
                    });
                }
            }
        }
    </script>
    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            let selectedIds = new Set();
            
            if (window.innerWidth >= 1024) {
                // Remove old instance from DataTables cache ONLY if it's detached from DOM
                if ($.fn.dataTable && $.fn.dataTable.settings) {
                    for (let i = $.fn.dataTable.settings.length - 1; i >= 0; i--) {
                        let s = $.fn.dataTable.settings[i];
                        if (s.nTable.id === 'teachersTable' && !document.body.contains(s.nTable)) {
                            $.fn.dataTable.settings.splice(i, 1);
                        }
                    }
                }

                window.teacherTable = $('#teachersTable').DataTable({
                    retrieve: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('teachers.data') }}",
                        data: function(d) {
                            d.search.value = $('#dt_search').val() || '';
                            d.specialization = $('#dt_specialization').val() || '';
                        }
                    },
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    },
                    columnDefs: [
                        { orderable: false, targets: [0, 7] },
                        { className: "text-center", targets: [0] }
                    ],
                    order: [[1, 'asc']], // Order by Name default
                    dom: '<"flex flex-wrap items-center justify-between mb-4"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4"<"text-sm text-gray-500"i><"mt-2 md:mt-0"p>>',
                    drawCallback: function() {
                        $('.teacher-checkbox').each(function() {
                            if (selectedIds.has($(this).val())) {
                                $(this).prop('checked', true);
                            }
                        });
                        updateBulkActionVisibility();
                    }
                });

                // Hide default DataTable search to rely on Alpine's custom search input
                $('.dataTables_filter').hide();
            }

            function updateBulkActionVisibility() {
                const count = selectedIds.size;
                $('#selectedCount').text(count);
                if (count > 0) {
                    $('#bulkActionBar').removeClass('hidden').addClass('animate__animated animate__fadeInUp');
                } else {
                    $('#bulkActionBar').addClass('hidden').removeClass('animate__fadeInUp');
                }
            }

            $(document).on('change', '.teacher-checkbox', function() {
                if(this.checked) {
                    selectedIds.add(this.value);
                } else {
                    selectedIds.delete(this.value);
                }
                updateBulkActionVisibility();
            });

            $('#selectAllDesktop').on('change', function() {
                let isChecked = this.checked;
                $('.teacher-checkbox').each(function() {
                    $(this).prop('checked', isChecked);
                    if(isChecked) {
                        selectedIds.add(this.value);
                    } else {
                        selectedIds.delete(this.value);
                    }
                });
                updateBulkActionVisibility();
            });

            $('#btnBulkDelete').on('click', function() {
                Swal.fire({
                    title: 'Hapus ' + selectedIds.size + ' Guru?',
                    text: "Data yang dihapus tidak dapat dikembalikan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#f3f4f6',
                    confirmButtonText: 'Ya, Hapus Semua',
                    cancelButtonText: '<span class="text-gray-700">Batal</span>',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('teachers.bulk-delete') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                ids: Array.from(selectedIds)
                            },
                            success: function(response) {
                                Swal.fire('Berhasil!', 'Data guru berhasil dihapus.', 'success').then(() => {
                                    selectedIds.clear();
                                    updateBulkActionVisibility();
                                    if(window.teacherTable) {
                                        window.teacherTable.ajax.reload(null, false);
                                    } else {
                                        location.reload();
                                    }
                                });
                            },
                            error: function(xhr) {
                                Swal.fire('Error', 'Terjadi kesalahan saat menghapus data.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
