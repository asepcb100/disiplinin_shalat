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

    <div class="p-5 pt-4" x-data="userPage()">
        <input type="hidden" id="dt_search" :value="search">
        <input type="hidden" id="dt_role" :value="roleFilter">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Pengguna</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Kelola akun pengguna sistem</p>
            </div>
            <a href="{{ route('users.create') }}"
                class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center shadow-md shadow-purple-500/30 text-white hover:bg-purple-700 transition-colors shrink-0">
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

        <!-- Search & Filter -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model.debounce.400ms="search" @input="fetchUsers()"
                    placeholder="Cari nama atau email..."
                    class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
            </div>
            <button @click="showFilter = true" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <div x-show="roleFilter !== ''" style="display: none;" class="absolute top-2 right-2.5 w-2 h-2 bg-purple-500 rounded-full"></div>
            </button>
        </div>

        <!-- List Header (Mobile Only) -->
        <div class="flex lg:hidden justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-3">
                <input type="checkbox" x-model="selectAll" @change="toggleAll"
                    class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Pengguna</h3>
                </div>
            </div>

            <form id="bulk-delete-form" action="{{ route('users.bulk-delete') }}" method="POST" class="m-0"
                x-show="selectedIds.length > 0" style="display: none;">
                @csrf
                @method('DELETE')
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="ids[]" :value="id">
                </template>
                <button type="button" onclick="confirmDelete('bulk-delete-form')"
                    class="flex items-center gap-2 text-xs font-black text-red-600 bg-red-50 px-4 py-2 rounded-xl hover:bg-red-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                    Hapus (<span x-text="selectedIds.length"></span>)
                </button>
            </form>
        </div>

        <!-- Desktop DataTable View -->
        <div class="hidden lg:block bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8 p-6">
            <table id="usersTable" class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th class="w-10 text-center">
                            <input type="checkbox" id="selectAllDesktop" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                        </th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Jabatan (Role)</th>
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
            <form id="bulk-delete-form-desktop" action="{{ route('users.bulk-delete') }}" method="POST" class="m-0">
                @csrf
                @method('DELETE')
                <button type="button" id="btnBulkDeleteDesktop" class="text-red-400 hover:text-red-300 font-black text-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus Terpilih
                </button>
            </form>
        </div>

        <!-- Users List (AJAX powered) Mobile -->
        <div id="users-list-container" class="lg:hidden">
            @include('users.partials.list')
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
                            <label class="block text-xs font-bold text-gray-700 mb-2">Role/Jabatan</label>
                            <select x-model="roleFilter" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500 transition-all">
                                <option value="">Semua Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->display_name ?? ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="p-6 bg-gray-50 border-t border-gray-100 flex gap-3">
                    <button @click="roleFilter = ''; showFilter = false; filterByRole('')" class="flex-1 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-bold hover:bg-gray-50 transition-colors">
                        Reset
                    </button>
                    <button @click="showFilter = false; filterByRole(roleFilter)" class="flex-1 px-4 py-2.5 bg-purple-600 text-white rounded-xl text-sm font-bold hover:bg-purple-700 shadow-md shadow-purple-500/30 transition-all">
                        Terapkan
                    </button>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
            function userPage() {
                return {
                    search: '{{ request('search') }}',
                    roleFilter: '{{ request('role_id') }}',
                    showFilter: false,
                    selectedIds: [],
                    selectAll: false,
                    loading: false,
                    toggleAll() {
                        const checkboxes = document.querySelectorAll('#users-list-container input[type=checkbox]');
                        this.selectedIds = this.selectAll ? Array.from(checkboxes).map(c => c.value) : [];
                    },
                    filterByRole(roleId) {
                        this.roleFilter = roleId;
                        this.selectedIds = [];
                        this.selectAll = false;
                        this.fetchUsers();
                    },
                    buildUrl(page) {
                        const params = new URLSearchParams();
                        if (this.search) params.set('search', this.search);
                        if (this.roleFilter) params.set('role_id', this.roleFilter);
                        if (page) params.set('page', page);
                        return '{{ route("users.index") }}?' + params.toString();
                    },
                    async fetchUsers(page) {
                        this.loading = true;
                        try {
                            const url = page || this.buildUrl();
                            const res = await fetch(url, {
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            const data = await res.json();
                            document.getElementById('users-list-container').innerHTML = data.html;
                            this.selectedIds = [];
                            this.selectAll = false;
                            this.bindPagination();
                            
                            // Update desktop datatable if initialized
                            if (typeof window.userTable !== 'undefined' && window.userTable !== null) {
                                window.userTable.ajax.reload(null, false);
                            }
                        } catch (e) {
                            console.error(e);
                        }
                        this.loading = false;
                    },
                    bindPagination() {
                        document.querySelectorAll('#users-list-container .pagination a').forEach(link => {
                            link.addEventListener('click', (e) => {
                                e.preventDefault();
                                const url = new URL(link.href);
                                const page = url.searchParams.get('page');
                                this.fetchUsers(this.buildUrl(page));
                            });
                        });
                    },
                    init() {
                        this.bindPagination();
                    }
                }
            }
        </script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script>
            $(document).ready(function() {
                let selectedIdsDesktop = new Set();
                
                if (window.innerWidth >= 1024) {
                    // Remove old instance from DataTables cache ONLY if it's detached from DOM
                    if ($.fn.dataTable && $.fn.dataTable.settings) {
                        for (let i = $.fn.dataTable.settings.length - 1; i >= 0; i--) {
                            let s = $.fn.dataTable.settings[i];
                            if (s.nTable.id === 'usersTable' && !document.body.contains(s.nTable)) {
                                $.fn.dataTable.settings.splice(i, 1);
                            }
                        }
                    }

                    window.userTable = $('#usersTable').DataTable({
                        retrieve: true,
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: "{{ route('users.data') }}",
                            data: function(d) {
                                d.search.value = $('#dt_search').val() || '';
                                d.role_id = $('#dt_role').val() || '';
                            }
                        },
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                        },
                        columnDefs: [
                            { orderable: false, targets: [0, 4] },
                            { className: "text-center", targets: [0] }
                        ],
                        order: [[1, 'asc']], // Order by Name default
                        dom: '<"flex flex-wrap items-center justify-between mb-4"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4"<"text-sm text-gray-500"i><"mt-2 md:mt-0"p>>',
                        drawCallback: function() {
                            $('.user-checkbox').each(function() {
                                if (selectedIdsDesktop.has($(this).val())) {
                                    $(this).prop('checked', true);
                                }
                            });
                            updateBulkActionVisibility();
                        }
                    });
                }

                function updateBulkActionVisibility() {
                    const count = selectedIdsDesktop.size;
                    $('#selectedCount').text(count);
                    if (count > 0) {
                        $('#bulkActionBar').removeClass('hidden').addClass('animate__animated animate__fadeInUp');
                    } else {
                        $('#bulkActionBar').addClass('hidden').removeClass('animate__fadeInUp');
                    }
                }

                $(document).on('change', '.user-checkbox', function() {
                    if(this.checked) {
                        selectedIdsDesktop.add(this.value);
                    } else {
                        selectedIdsDesktop.delete(this.value);
                    }
                    updateBulkActionVisibility();
                });

                $('#selectAllDesktop').on('change', function() {
                    let isChecked = this.checked;
                    $('.user-checkbox').each(function() {
                        $(this).prop('checked', isChecked);
                        if(isChecked) {
                            selectedIdsDesktop.add(this.value);
                        } else {
                            selectedIdsDesktop.delete(this.value);
                        }
                    });
                    updateBulkActionVisibility();
                });

                $('#btnBulkDeleteDesktop').on('click', function() {
                    Swal.fire({
                        title: 'Hapus ' + selectedIdsDesktop.size + ' Pengguna?',
                        text: "Data yang dihapus tidak dapat dikembalikan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#f3f4f6',
                        confirmButtonText: 'Ya, Hapus Semua',
                        cancelButtonText: '<span class="text-gray-700">Batal</span>',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let form = document.getElementById('bulk-delete-form-desktop');
                            // Remove old hidden inputs
                            form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
                            // Add new hidden inputs
                            selectedIdsDesktop.forEach(id => {
                                let input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'ids[]';
                                input.value = id;
                                form.appendChild(input);
                            });
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
