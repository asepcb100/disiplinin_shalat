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

        /* Table Styling */
        table.dataTable {
            border-collapse: collapse !important;
            font-size: 12px !important;
            width: 100% !important;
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

    <div class="p-5 pt-4 relative" x-data="teacherAttendanceSearch()">
        <input type="hidden" id="dt_search" :value="search">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Rekap Presensi Guru</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Daftar Kehadiran GPS</p>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="flex gap-2 mb-6">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama atau NIP guru..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
            </div>
            <button onclick="document.getElementById('filterModal').classList.remove('hidden')" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 transition-colors relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
            </button>
        </div>

        <!-- Desktop DataTable View -->
        <div class="hidden lg:block bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8 p-6">
            <table id="teacherAttendanceTable" class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th class="w-10 text-center">No.</th>
                        <th class="text-left">Guru & NIP</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Waktu Masuk</th>
                        <th class="text-center">Waktu Pulang</th>
                        <th class="text-left">Lokasi Absen</th>
                        <th class="text-center">Radius</th>
                        <th class="text-center">Status</th>
                        @if(auth()->user()->role === 'admin')
                        <th class="text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    <!-- Populated by DataTables -->
                </tbody>
            </table>
        </div>

        <!-- Mobile Fallback -->
        <div class="lg:hidden">
            <div class="bg-white rounded-3xl border border-gray-100 border-dashed p-12 text-center mb-6">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-lg font-black text-gray-900 mb-1">Gunakan Desktop</h3>
                <p class="text-sm font-bold text-gray-500">Tabel rekapitulasi presensi tersedia dalam tampilan desktop untuk detail yang lebih baik.</p>
            </div>
        </div>

        <!-- Filter Modal -->
        <div id="filterModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" onclick="document.getElementById('filterModal').classList.add('hidden')"></div>
            
            <div class="relative bg-white w-full max-w-[400px] rounded-3xl shadow-2xl overflow-hidden flex flex-col">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-black text-gray-900">Filter Pencarian</h3>
                        <button onclick="document.getElementById('filterModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Status Presensi</label>
                            <select id="filter-status" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                <option value="">Semua Status</option>
                                <option value="selesai">Selesai (Sudah Pulang)</option>
                                <option value="belum_pulang">Belum Pulang</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                            <input type="date" id="filter-date-from" value="{{ date('Y-m-d') }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                            <input type="date" id="filter-date-to" value="{{ date('Y-m-d') }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                    </div>
                </div>
                
                <div class="p-6 bg-gray-50 flex items-center gap-3">
                    <button onclick="resetFilters()" class="flex-1 py-3 bg-white border border-gray-200 text-gray-600 rounded-xl font-black text-sm hover:bg-gray-100 transition-colors">
                        Reset
                    </button>
                    <button onclick="applyFilters()" class="flex-1 py-3 bg-purple-600 text-white rounded-xl font-black text-sm hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30">
                        Terapkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js script -->
    <script>
        function teacherAttendanceSearch() {
            return {
                search: '',
                init() {
                    this.$watch('search', (val) => {
                        if (window.teacherAttendanceTable) {
                            window.teacherAttendanceTable.search(val).draw();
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
            if (window.innerWidth >= 1024) {
                // Remove old instance from DataTables cache ONLY if it's detached from DOM
                if ($.fn.dataTable && $.fn.dataTable.settings) {
                    for (let i = $.fn.dataTable.settings.length - 1; i >= 0; i--) {
                        let s = $.fn.dataTable.settings[i];
                        if (s.nTable.id === 'teacherAttendanceTable' && !document.body.contains(s.nTable)) {
                            $.fn.dataTable.settings.splice(i, 1);
                        }
                    }
                }

                window.teacherAttendanceTable = $('#teacherAttendanceTable').DataTable({
                    retrieve: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route("admin.teacher-attendances.data") }}',
                        data: function (d) {
                            d.search.value = $('#dt_search').val() || '';
                            d.status = $('#filter-status').val();
                            d.date_from = $('#filter-date-from').val();
                            d.date_to = $('#filter-date-to').val();
                        }
                    },
                    columns: [
                        {
                            data: null,
                            searchable: false,
                            orderable: false,
                            className: 'text-center text-xs font-bold text-gray-500',
                            render: function (data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        { data: 'name', name: 'user.name', render: function(data, type, row) {
                            return `<div class="font-bold text-xs text-gray-900">${data}</div>
                                    <div class="text-[10px] font-bold text-gray-500">${row.nip || '-'}</div>`;
                        }},
                        { data: 'date', name: 'date', className: 'text-center' },
                        { data: 'check_in', name: 'check_in', className: 'text-center' },
                        { data: 'check_out', name: 'check_out', className: 'text-center' },
                        { data: 'location', name: 'location' },
                        { data: 'radius', name: 'radius', className: 'text-center' },
                        { data: 'status', name: 'status', className: 'text-center' },
                        @if(auth()->user()->role === 'admin')
                        { 
                            data: 'id', 
                            name: 'id', 
                            className: 'text-right',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return `<div class="flex items-center justify-end">
                                    <button type="button" onclick="confirmDelete('${data}')" class="w-8 h-8 rounded-full bg-transparent flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>`;
                            }
                        }
                        @endif
                    ],
                    order: [[2, 'desc']], // default order by date
                    dom: '<"flex flex-wrap items-center justify-between mb-4"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4"<"text-sm text-gray-500"i><"mt-2 md:mt-0"p>>',
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                        search: "Cari:"
                    },
                    drawCallback: function() {
                        $('.dataTables_filter').hide();
                    }
                });
            }
        });

        function applyFilters() {
            document.getElementById('filterModal').classList.add('hidden');
            if(window.teacherAttendanceTable) window.teacherAttendanceTable.draw();
        }

        function resetFilters() {
            $('#filter-status').val('');
            $('#filter-date-from').val('{{ date("Y-m-d") }}');
            $('#filter-date-to').val('{{ date("Y-m-d") }}');
            applyFilters();
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Data Presensi?',
                text: "Data presensi ini akan dihapus permanen.",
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
                    $.ajax({
                        url: `/rekap-presensi-guru/${id}`,
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                window.teacherAttendanceTable.ajax.reload(null, false);
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Terjadi kesalahan saat menghapus data.'
                            });
                        }
                    });
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
