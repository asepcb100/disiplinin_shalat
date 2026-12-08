<x-app-layout>
    <x-slot name="title">Jurnal Mengajar</x-slot>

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

    <div class="p-5 pt-4" x-data="journalSearch()">
        <input type="hidden" id="dt_date_from" :value="dateFrom">
        <input type="hidden" id="dt_date_to" :value="dateTo">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Jurnal Mengajar</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Rekapitulasi KBM Harian &bull; {{ number_format($totalJournals) }} Jurnal Tercatat
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($isTeacher)
                <a href="{{ route('teaching-journals.create') }}" class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-purple-500/25" title="Isi Jurnal Baru">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Isi Jurnal Baru</span>
                </a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm animate__animated animate__fadeIn">
                <div class="w-7 h-7 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm animate__animated animate__fadeIn">
                <div class="w-7 h-7 bg-red-100 rounded-xl flex items-center justify-center shrink-0 text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar: Search & Date Filter -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari nama guru, mata pelajaran, materi..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                </div>

                <!-- Date Filter Button -->
                <button type="button" @click="showFilter = true"
                    class="px-3.5 py-2.5 bg-gray-50 hover:bg-purple-50 hover:text-purple-600 rounded-2xl text-xs font-bold text-gray-700 transition-all flex items-center gap-2 relative">
                    <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span x-text="(dateFrom || dateTo) ? 'Filter Aktif' : 'Filter Tanggal'"></span>
                    <div x-show="dateFrom !== '' || dateTo !== ''" style="display: none;" class="w-2 h-2 bg-purple-600 rounded-full"></div>
                </button>

                <!-- Export Period PDF Button -->
                <a :href="exportPeriodUrl()"
                    class="px-3.5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 border border-rose-100/60"
                    title="Export PDF Rekap Jurnal Sesuai Periode">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Export PDF Periode</span>
                </a>
            </div>

            <!-- Filter Modal -->
            <div x-show="showFilter" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0">
                <div x-show="showFilter" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/20 backdrop-blur-sm" @click="showFilter = false"></div>
                
                <div x-show="showFilter" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white rounded-3xl shadow-xl w-full max-w-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                        <h3 class="text-sm font-black text-gray-900">Filter Periode Jurnal</h3>
                        <button type="button" @click="showFilter = false" class="text-gray-400 hover:text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                            <input type="date" x-model="dateFrom" class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-900 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                            <input type="date" x-model="dateTo" class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-900 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                    </div>
                    
                    <div class="p-4 bg-gray-50 flex items-center gap-3">
                        <button type="button" @click="resetFilters()" class="flex-1 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-2xl font-black text-xs hover:bg-gray-100 transition-all">
                            Reset
                        </button>
                        <button type="button" @click="applyFilters()" class="flex-1 py-2.5 bg-purple-600 text-white rounded-2xl font-black text-xs hover:bg-purple-700 transition-all shadow-lg shadow-purple-500/25">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Card Container -->
            <div id="journal-mobile-container" class="lg:hidden p-4 space-y-3"></div>

            <!-- Table (Desktop) -->
            <div class="px-4 pb-4 overflow-x-auto hidden lg:block">
                <table id="teachingJournalsTable" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-12 text-center">#</th>
                            <th>Tanggal & Jam</th>
                            @if($isAdmin)
                                <th>Guru</th>
                            @endif
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Materi</th>
                            <th class="text-center">Tugas</th>
                            <th class="text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data loaded by DataTables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Hidden Form for Delete -->
    <form id="deleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function journalSearch() {
            return {
                dateFrom: '',
                dateTo: '',
                showFilter: false,
                
                applyFilters() {
                    this.showFilter = false;
                    $('#dt_date_from').val(this.dateFrom);
                    $('#dt_date_to').val(this.dateTo);
                    if (window.teachingJournalsTable) {
                        window.teachingJournalsTable.ajax.reload();
                    }
                },
                
                resetFilters() {
                    this.dateFrom = '';
                    this.dateTo = '';
                    this.applyFilters();
                },

                exportPeriodUrl() {
                    const params = new URLSearchParams();
                    if (this.dateFrom) params.set('date_from', this.dateFrom);
                    if (this.dateTo) params.set('date_to', this.dateTo);
                    const qs = params.toString();
                    return '{{ route("teaching-journals.export-period-pdf") }}' + (qs ? '?' + qs : '');
                }
            }
        }

        function confirmDeleteJournal(url) {
            Swal.fire({
                title: 'Hapus Jurnal Mengajar?',
                text: 'Jurnal yang dihapus tidak dapat dipulihkan kembali, termasuk catatan absensi dan tugas di dalamnya.',
                icon: 'warning',
                position: 'bottom',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus Jurnal',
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
                    const form = document.getElementById('deleteForm');
                    form.action = url;
                    form.submit();
                }
            });
        }

        $(document).ready(function() {
            if ($.fn.dataTable && $.fn.dataTable.settings) {
                for (let i = $.fn.dataTable.settings.length - 1; i >= 0; i--) {
                    let s = $.fn.dataTable.settings[i];
                    if (s.nTable.id === 'teachingJournalsTable' && !document.body.contains(s.nTable)) {
                        $.fn.dataTable.settings.splice(i, 1);
                    }
                }
            }

            window.teachingJournalsTable = $('#teachingJournalsTable').DataTable({
                retrieve: true,
                processing: true,
                serverSide: true,
                pageLength: 20,
                lengthMenu: [[10, 20, 50, 100], [10, 20, 50, 100]],
                dom: '<"top">rt<"bottom flex flex-col sm:flex-row justify-between items-center gap-4 pt-4"lip><"clear">',
                language: {
                    processing: '<div class="flex items-center gap-2"><div class="w-4 h-4 border-2 border-purple-600 border-t-transparent rounded-full animate-spin"></div><span>Memuat data...</span></div>',
                    emptyTable: '<div class="text-center py-12 text-gray-400"><svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg><p class="font-bold text-sm">Belum ada jurnal mengajar</p></div>',
                    zeroRecords: '<div class="text-center py-12 text-gray-400"><svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg><p class="font-bold text-sm">Tidak ada jurnal yang cocok dengan pencarian</p></div>',
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ jurnal",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 jurnal",
                    infoFiltered: "(disaring dari _MAX_ total jurnal)",
                    lengthMenu: "Tampilkan _MENU_ data",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    }
                },
                ajax: {
                    url: '{{ route("teaching-journals.data") }}',
                    data: function (d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.date_from = $('#dt_date_from').val();
                        d.date_to = $('#dt_date_to').val();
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
                    { data: 'tanggal', name: 'date' },
                    @if($isAdmin)
                    { data: 'guru', name: 'teacher.user.name', orderable: false },
                    @endif
                    { data: 'kelas', name: 'classRoom.name', orderable: false },
                    { data: 'mapel', name: 'subject.name', orderable: false },
                    { data: 'materi', name: 'materi', orderable: false },
                    { data: 'tugas', name: 'tugas', className: 'text-center', orderable: false },
                    { 
                        data: 'aksi', 
                        name: 'aksi', 
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [[1, 'desc']],
                drawCallback: function(settings) {
                    const data = settings.json ? settings.json.data : [];
                    const container = $('#journal-mobile-container');
                    container.empty();

                    if (data.length === 0) {
                        return;
                    }

                    let html = '<div class="space-y-3">';
                    data.forEach(function(row) {
                        const guruHtml = row.guru ? `<div class="mb-1 text-xs font-bold text-gray-700">${row.guru}</div>` : '';
                        
                        html += `
                        <div class="bg-gray-50/70 rounded-2xl p-4 flex flex-col gap-3">
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    ${row.mapel}
                                    <div class="mt-1">${row.tanggal}</div>
                                </div>
                                <div class="shrink-0 text-right">
                                    ${row.kelas}
                                </div>
                            </div>
                            <div class="flex-1">
                                ${guruHtml}
                                ${row.materi}
                            </div>
                            <div class="flex items-center justify-between pt-3 border-t border-gray-200/60 mt-1">
                                <div>${row.tugas}</div>
                                <div>${row.aksi}</div>
                            </div>
                        </div>`;
                    });
                    html += '</div>';
                    
                    container.html(html);
                }
            });

            $('#dt_search').on('keyup', function() {
                window.teachingJournalsTable.search(this.value).draw();
            });
        });
    </script>
    @endpush
</x-app-layout>