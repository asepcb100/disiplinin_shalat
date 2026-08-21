<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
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

    <div class="p-5 pt-4" x-data="activityLogSearch()">
        <input type="hidden" id="dt_search" :value="search">
        <input type="hidden" id="dt_action" :value="action">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Riwayat Aktivitas</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Log login, logout, dan aktivitas pengguna</p>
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
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama pengguna..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
            </div>
            <button @click="showFilter = true" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <div x-show="action !== ''" style="display: none;" class="absolute top-2 right-2.5 w-2 h-2 bg-purple-500 rounded-full"></div>
            </button>
        </div>

        <!-- Desktop DataTable View -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8 p-6">
            <table id="activityLogsTable" class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Browser / OS</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>

        <!-- Filter Modal -->
        <div x-show="showFilter" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showFilter = false"></div>
            <div class="relative bg-white w-full max-w-[400px] rounded-3xl shadow-2xl overflow-hidden flex flex-col" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-gray-900">Filter Aktivitas</h3>
                        <button @click="showFilter = false" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Jenis Aktivitas</label>
                            <select x-model="action" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                <option value="">Semua Aktivitas</option>
                                <option value="login">Login</option>
                                <option value="logout">Logout</option>
                                <option value="failed_login">Login Gagal</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 flex gap-3">
                        <button @click="action = ''; showFilter = false" class="flex-1 py-3.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors">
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

    <script>
        function activityLogSearch() {
            return {
                search: '',
                action: '',
                showFilter: false,
                init() {
                    this.$watch('search', () => this.reloadTable());
                    this.$watch('action', () => this.reloadTable());
                },
                reloadTable() {
                    if (typeof window.activityLogTable !== 'undefined' && window.activityLogTable !== null) {
                        window.activityLogTable.ajax.reload(null, false);
                    }
                }
            }
        }
    </script>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            if (window.innerWidth >= 1024) {
                if ($.fn.dataTable && $.fn.dataTable.settings) {
                    for (let i = $.fn.dataTable.settings.length - 1; i >= 0; i--) {
                        let s = $.fn.dataTable.settings[i];
                        if (s.nTable.id === 'activityLogsTable' && !document.body.contains(s.nTable)) {
                            $.fn.dataTable.settings.splice(i, 1);
                        }
                    }
                }

                window.activityLogTable = $('#activityLogsTable').DataTable({
                    retrieve: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('activity-logs.data') }}",
                        data: function(d) {
                            d.search.value = $('#dt_search').val() || '';
                            d.action = $('#dt_action').val() || '';
                        }
                    },
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    },
                    columnDefs: [
                        { orderable: false, targets: [2, 3, 4] }
                    ],
                    order: [[0, 'desc']],
                    dom: '<"flex flex-wrap items-center justify-between mb-4"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4"<"text-sm text-gray-500"i><"mt-2 md:mt-0"p>>',
                });

                $('.dataTables_filter').hide();
            }
        });
    </script>
    @endpush
</x-app-layout>
