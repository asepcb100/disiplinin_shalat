<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        /* Custom Tailwind styles for DataTables */
        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.75rem;
            border: none;
            padding-top: 0.4rem;
            padding-bottom: 0.4rem;
            padding-left: 0.75rem;
            padding-right: 2rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #475569;
            background-color: #f1f5f9;
        }
        .dataTables_wrapper .dataTables_filter {
            display: none;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 0.75rem !important;
            margin: 0 0.15rem;
            padding: 0.35rem 0.75rem !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            border: none !important;
            background: #f8fafc !important;
            color: #475569 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f3e8ff !important;
            color: #7e22ce !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #9333ea !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(147, 51, 234, 0.25) !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.4;
            background: transparent !important;
            color: #94a3b8 !important;
        }

        /* Borderless Clean Table Styling */
        table.dataTable,
        table.dataTable thead,
        table.dataTable tbody,
        table.dataTable thead th,
        table.dataTable tbody td {
            border: none !important;
            border-bottom: none !important;
            border-top: none !important;
            border-left: none !important;
            border-right: none !important;
        }
        table.dataTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            font-size: 12px !important;
            width: 100% !important;
        }
        table.dataTable thead th {
            background-color: #f8fafc !important;
            color: #64748b !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            padding: 0.75rem 0.85rem !important;
            vertical-align: middle;
        }
        table.dataTable thead th:first-child {
            border-top-left-radius: 1rem;
            border-bottom-left-radius: 1rem;
        }
        table.dataTable thead th:last-child {
            border-top-right-radius: 1rem;
            border-bottom-right-radius: 1rem;
        }
        table.dataTable tbody td {
            padding: 0.75rem 0.85rem !important;
            vertical-align: middle;
            font-size: 12px !important;
        }
        table.dataTable.no-footer {
            border-bottom: none !important;
        }
        table.dataTable tbody tr:nth-child(odd) {
            background-color: #f8fafc !important;
        }
        table.dataTable tbody tr:nth-child(even) {
            background-color: #ffffff !important;
        }
        table.dataTable tbody tr:hover {
            background-color: #faf5ff !important;
        }
        table.dataTable tbody tr td:first-child {
            border-top-left-radius: 0.75rem;
            border-bottom-left-radius: 0.75rem;
        }
        table.dataTable tbody tr td:last-child {
            border-top-right-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
        }
        .dataTables_wrapper .dataTables_info {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #64748b !important;
            padding-top: 0.5rem !important;
        }
        .dataTables_wrapper .dataTables_length {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #64748b !important;
        }
        .dataTables_processing {
            background: rgba(255, 255, 255, 0.95) !important;
            border: none !important;
            border-radius: 1rem !important;
            box-shadow: 0 10px 25px -5px rgba(147, 51, 234, 0.15) !important;
            color: #9333ea !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            padding: 12px 24px !important;
            z-index: 50 !important;
        }
    </style>
    @endpush

    <div class="p-5 pt-4" x-data="teacherAttendanceSearch()">
        <input type="hidden" id="dt_search" :value="search">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Rekap Presensi Guru</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Rekapitulasi Kehadiran GPS Guru &bull; {{ number_format($monthCount) }} Presensi Bulan Ini ({{ number_format($todayCount) }} Hari Ini)
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('gps-attendance.locations.index') }}"
                    class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-purple-500/25"
                    title="Kelola Titik Lokasi Presensi GPS">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Lokasi GPS</span>
                </a>
            </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-3xl p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-xl font-black text-gray-900 leading-none">{{ number_format($todayCount) }}</h4>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-1">Hadir Hari Ini</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-xl font-black text-gray-900 leading-none">{{ number_format($notCheckedOut) }}</h4>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-1">Belum Pulang</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h4 class="text-xl font-black text-gray-900 leading-none">{{ number_format($monthCount) }}</h4>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-1">Bulan Ini</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-5 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-xl font-black text-gray-900 leading-none">{{ number_format($activeTeachers) }}</h4>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-1">Guru Aktif</p>
                </div>
            </div>
        </div>

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar: Search & Select Filter -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" x-model.debounce.400ms="search" placeholder="Cari nama guru, NIP, email..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-auto min-w-[160px]">
                    <select id="filter-status" onchange="applyFilters()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        <option value="">Semua Status</option>
                        <option value="selesai">Selesai (Sudah Pulang)</option>
                        <option value="belum_pulang">Belum Pulang</option>
                    </select>
                </div>

                <!-- Date Filter Button -->
                <button type="button" onclick="document.getElementById('filterModal').classList.remove('hidden')"
                    class="px-3.5 py-2.5 bg-gray-50 hover:bg-purple-50 hover:text-purple-600 rounded-2xl text-xs font-bold text-gray-700 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span>Filter Tanggal</span>
                </button>
            </div>

            <!-- Table (Desktop) -->
            <div class="px-4 pb-4 overflow-x-auto hidden lg:block">
                <table id="teacherAttendanceTable" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-12 text-center">#</th>
                            <th>Guru & NIP</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Waktu Masuk</th>
                            <th class="text-center">Waktu Pulang</th>
                            <th>Lokasi Presensi</th>
                            <th class="text-center">Radius GPS</th>
                            <th class="text-center">Status</th>
                            @if(auth()->user()->role === 'admin')
                            <th class="text-center w-20">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated by DataTables -->
                    </tbody>
                </table>
            </div>

            <!-- Mobile View List -->
            <div id="teacher-attendance-mobile-container" class="lg:hidden p-4 space-y-3">
                @forelse($records as $rec)
                    <div class="bg-gray-50/70 rounded-2xl p-4 flex flex-col gap-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <h4 class="text-xs font-black text-gray-900">{{ $rec->user->name ?? '-' }}</h4>
                                <p class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $rec->user->teacher->employee_number ?? '-' }}</p>
                            </div>
                            <div class="shrink-0">
                                @php
                                    $classes = $rec->attendanceStatusClasses();
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase {{ $classes['background'] }} {{ $classes['text'] }}">
                                    {{ $rec->attendanceStatusLabel() }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-[11px] font-bold text-gray-600 pt-2 border-t border-gray-200/60">
                            <div>
                                <span class="text-gray-400">Tgl:</span> {{ $rec->date ? $rec->date->translatedFormat('d M Y') : '-' }}
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-emerald-600">{{ $rec->check_in_time ? $rec->check_in_time->format('H:i') : '-' }}</span>
                                <span class="text-gray-300">&bull;</span>
                                <span class="text-amber-600">{{ $rec->check_out_time ? $rec->check_out_time->format('H:i') : '-' }}</span>
                            </div>
                        </div>

                        <div class="text-[10px] text-gray-400 font-semibold truncate">
                            Lokasi: {{ $rec->location->name ?? '-' }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400">
                        <p class="text-xs font-bold">Belum ada data presensi guru.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Filter Modal -->
        <div id="filterModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" onclick="document.getElementById('filterModal').classList.add('hidden')"></div>
            
            <div class="relative bg-white w-full max-w-[400px] rounded-3xl shadow-2xl overflow-hidden flex flex-col">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-base font-black text-gray-900">Filter Tanggal Presensi</h3>
                        <button type="button" onclick="document.getElementById('filterModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                            <input type="date" id="filter-date-from" value="{{ date('Y-m-d') }}"
                                class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-900 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                            <input type="date" id="filter-date-to" value="{{ date('Y-m-d') }}"
                                class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-900 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="resetFilters()" class="flex-1 py-3 bg-gray-100 text-gray-700 rounded-2xl text-xs font-black hover:bg-gray-200 transition-colors">
                            Reset
                        </button>
                        <button type="button" onclick="applyFilters()" class="flex-1 py-3 bg-purple-600 text-white rounded-2xl text-xs font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/25">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        $(document).ready(function() {
            if (window.innerWidth >= 1024) {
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
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                    dom: '<"top">rt<"bottom flex flex-col sm:flex-row justify-between items-center gap-4 pt-4"lip><"clear">',
                    language: {
                        processing: '<div class="flex items-center gap-2"><div class="w-4 h-4 border-2 border-purple-600 border-t-transparent rounded-full animate-spin"></div><span>Memuat data...</span></div>',
                        emptyTable: '<div class="text-center py-12 text-gray-400"><svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><p class="font-bold text-sm">Belum ada data presensi guru</p></div>',
                        zeroRecords: '<div class="text-center py-12 text-gray-400"><svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg><p class="font-bold text-sm">Tidak ada presensi yang cocok dengan pencarian</p></div>',
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ presensi",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 presensi",
                        infoFiltered: "(disaring dari _MAX_ total presensi)",
                        lengthMenu: "Tampilkan _MENU_ data",
                        paginate: {
                            first: "Awal",
                            last: "Akhir",
                            next: "›",
                            previous: "‹"
                        }
                    },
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
                            className: 'text-center font-bold text-gray-400 text-xs',
                            render: function (data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        { 
                            data: 'name', 
                            name: 'user.name', 
                            render: function(data, type, row) {
                                return `<div class="font-extrabold text-xs text-gray-900">${data}</div>
                                        <div class="text-[10px] font-bold text-gray-400 mt-0.5">NIP: ${row.nip || '-'}</div>`;
                            }
                        },
                        { data: 'date', name: 'date', className: 'text-center font-bold text-xs text-gray-700' },
                        { data: 'check_in', name: 'check_in', className: 'text-center font-bold text-xs text-emerald-600' },
                        { data: 'check_out', name: 'check_out', className: 'text-center font-bold text-xs text-amber-600' },
                        { data: 'location', name: 'location', className: 'text-xs font-bold text-gray-700' },
                        { data: 'radius', name: 'radius', className: 'text-center text-xs' },
                        { data: 'status', name: 'status', className: 'text-center' },
                        @if(auth()->user()->role === 'admin')
                        { 
                            data: 'id', 
                            name: 'id', 
                            className: 'text-center',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return `<div class="flex items-center justify-center">
                                    <button type="button" onclick="confirmDelete('${data}')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus Presensi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>`;
                            }
                        }
                        @endif
                    ],
                    order: [[2, 'desc']]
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
                text: "Data presensi guru ini akan dihapus secara permanen.",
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