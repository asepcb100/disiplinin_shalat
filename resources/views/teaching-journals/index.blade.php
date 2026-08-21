<x-app-layout>
    <x-slot name="title">Jurnal Mengajar</x-slot>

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

    <div class="p-5 pt-4 relative" x-data="journalSearch()">
        <input type="hidden" id="dt_search" :value="search">
        <input type="hidden" id="dt_date_from" :value="dateFrom">
        <input type="hidden" id="dt_date_to" :value="dateTo">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Jurnal Mengajar</h2>
                    <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Rekapitulasi KBM Harian</p>
                </div>
            </div>
            
            {{-- @if($isTeacher)
            <a href="{{ route('teaching-journals.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-purple-600 text-white rounded-2xl text-sm font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Isi Jurnal Baru
            </a>
            @endif --}}
        </div>

        {{-- @if(session('success'))
            <div class="mb-6 bg-green-50 text-green-600 p-4 rounded-2xl text-sm font-bold border border-green-100 flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif --}}

        @if(session('error'))
            <div class="mb-6 bg-red-50 text-red-600 p-4 rounded-2xl text-sm font-bold border border-red-100 flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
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
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama guru atau mata pelajaran..." class="w-full pl-10 pr-4 py-3 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
            </div>
            <button @click="showFilter = true" class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center text-gray-500 shadow-sm hover:bg-purple-50 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0 relative">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <div x-show="dateFrom !== '' || dateTo !== ''" style="display: none;" class="absolute top-2 right-2.5 w-2 h-2 bg-purple-500 rounded-full"></div>
            </button>
        </div>

        <!-- Filter Modal -->
        <div x-show="showFilter" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0">
            <div x-show="showFilter" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/20 backdrop-blur-sm" @click="showFilter = false"></div>
            
            <div x-show="showFilter" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white rounded-3xl shadow-xl w-full max-w-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <h3 class="text-sm font-black text-gray-900">Filter Jurnal</h3>
                    <button @click="showFilter = false" class="text-gray-400 hover:text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                        <input type="date" x-model="dateFrom" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                    </div>
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                        <input type="date" x-model="dateTo" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                    </div>
                </div>
                
                <div class="p-4 bg-gray-50 flex items-center gap-3">
                    <button @click="resetFilters()" class="flex-1 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl font-black text-xs hover:bg-gray-100 transition-colors">
                        Reset
                    </button>
                    <button @click="applyFilters()" class="flex-1 py-2.5 bg-purple-600 text-white rounded-xl font-black text-xs hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30">
                        Terapkan
                    </button>
                </div>
            </div>
        </div>

        <!-- List Header (Mobile Only) -->
        <div class="flex lg:hidden justify-between items-end mb-3 px-1">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Daftar Jurnal</h3>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 mb-8 p-4 sm:p-6">
            <!-- Mobile Container -->
            <div id="journal-mobile-container" class="lg:hidden mb-4"></div>

            <table id="teachingJournalsTable" class="w-full text-sm text-left hidden lg:table">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center w-10">No</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Tanggal & Jam</th>
                        @if($isAdmin)
                            <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Guru</th>
                        @endif
                        <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Materi</th>
                        <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Tugas</th>
                        <th class="px-6 py-4 text-center text-[11px] font-black text-gray-500 uppercase tracking-wider w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <!-- Data loaded by DataTables -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-[100] flex items-center justify-center hidden">
        <div class="fixed inset-0 bg-gray-900/20 backdrop-blur-sm transition-opacity opacity-0" id="deleteModalBackdrop"></div>
        
        <div class="bg-white rounded-3xl p-6 w-full max-w-sm shadow-xl transform scale-95 opacity-0 transition-all relative z-10 mx-4" id="deleteModalContent">
            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            
            <h3 class="text-lg font-black text-gray-900 text-center mb-2">Hapus Jurnal?</h3>
            <p class="text-sm font-medium text-gray-500 text-center mb-6">Jurnal yang dihapus tidak dapat dikembalikan, termasuk lampiran tugas dan catatan absensi siswa di dalamnya.</p>
            
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 py-3 bg-gray-50 text-gray-600 rounded-xl text-sm font-black hover:bg-gray-100 transition-colors">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="flex-1 m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-3 bg-red-500 text-white rounded-xl text-sm font-black hover:bg-red-600 transition-colors shadow-lg shadow-red-500/30">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine.js script -->
    <script>
        function journalSearch() {
            return {
                search: '',
                dateFrom: '',
                dateTo: '',
                showFilter: false,
                
                init() {
                    this.$watch('search', (val) => {
                        if (window.teachingJournalsTable) {
                            window.teachingJournalsTable.search(val).draw();
                        }
                    });
                },
                
                applyFilters() {
                    this.showFilter = false;
                    if (window.teachingJournalsTable) {
                        window.teachingJournalsTable.ajax.reload();
                    }
                },
                
                resetFilters() {
                    this.dateFrom = '';
                    this.dateTo = '';
                    this.applyFilters();
                }
            }
        }

        // Delete Modal Functions
        function confirmDelete(url) {
            document.getElementById('deleteForm').action = url;
            
            const modal = document.getElementById('deleteModal');
            const backdrop = document.getElementById('deleteModalBackdrop');
            const content = document.getElementById('deleteModalContent');
            
            modal.classList.remove('hidden');
            
            setTimeout(() => {
                backdrop.classList.remove('opacity-0');
                content.classList.remove('scale-95', 'opacity-0');
            }, 10);
        }

        function closeDeleteModal() {
            const backdrop = document.getElementById('deleteModalBackdrop');
            const content = document.getElementById('deleteModalContent');
            
            backdrop.classList.add('opacity-0');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                document.getElementById('deleteModal').classList.add('hidden');
            }, 300);
        }
    </script>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            // Remove old instance from DataTables cache ONLY if it's detached from DOM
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
                dom: '<"top">rt<"bottom flex flex-col sm:flex-row justify-between items-center gap-4 pt-4"ip><"clear">',
                language: {
                    processing: '<div class="flex justify-center p-4"><div class="w-8 h-8 border-4 border-purple-500 border-t-transparent rounded-full animate-spin"></div></div>',
                    emptyTable: '<div class="text-center p-8"><div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4"><svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg></div><p class="text-gray-500 font-bold">Belum ada jurnal mengajar</p></div>',
                    zeroRecords: '<div class="text-center p-8"><div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4"><svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></div><p class="text-gray-500 font-bold">Tidak ditemukan jurnal yang sesuai pencarian</p></div>',
                    info: '<span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Menampilkan _START_ sampai _END_ dari _TOTAL_ entri</span>',
                    infoEmpty: '<span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Menampilkan 0 entri</span>',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Selanjutnya',
                        previous: 'Sebelumnya'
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
                        className: 'text-center text-xs font-bold text-gray-500',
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
                order: [[1, 'desc']], // Sort by date originally
                drawCallback: function(settings) {
                    const data = settings.json ? settings.json.data : [];
                    const container = $('#journal-mobile-container');
                    container.empty();

                    if (data.length === 0) {
                        return;
                    }

                    let html = '<div class="space-y-4">';
                    data.forEach(function(row) {
                        // row.guru will be undefined for non-admins, unless passed by controller.
                        const guruHtml = row.guru ? `<div class="mb-2">${row.guru}</div>` : '';
                        
                        html += `
                        <div class="bg-gray-50/50 rounded-2xl border border-gray-100 p-4 relative overflow-hidden flex flex-col gap-3">
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    ${row.mapel}
                                    <div class="mt-1">${row.tanggal}</div>
                                </div>
                                <div class="shrink-0 text-right">
                                    ${row.kelas}
                                </div>
                            </div>
                            <div class="flex-1 mt-1">
                                ${guruHtml}
                                ${row.materi}
                            </div>
                            <div class="flex items-center justify-between pt-3 border-t border-gray-200 border-dashed mt-1">
                                <div>${row.tugas}</div>
                                <div class="scale-90 origin-right">${row.aksi}</div>
                            </div>
                        </div>`;
                    });
                    html += '</div>';
                    
                    container.html(html);
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
