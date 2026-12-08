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

    <div class="p-5 pt-4" x-data="attendancePage()">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Absensi Siswa</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Daftar Kehadiran Harian Siswa &bull; {{ number_format($totalAttendances ?? $attendances->total()) }} Kehadiran Tercatat
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('attendances.create') }}"
                    class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-purple-500/25"
                    title="Rekap Kehadiran Baru">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Rekap Kehadiran</span>
                </a>
            </div>
        </div>

        @include('attendances._tabs')

        @if (session('success'))
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm animate__animated animate__fadeIn">
                <div class="w-7 h-7 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 text-red-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm animate__animated animate__fadeIn">
                <div class="w-7 h-7 bg-red-100 rounded-xl flex items-center justify-center shrink-0 text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(isset($unrecordedClasses) && $unrecordedClasses->count() > 0)
            <!-- Unrecorded Classes Metric Card -->
            <div class="mb-6 cursor-pointer transform transition-transform hover:scale-[1.005]" @click="showUnrecordedModal = true">
                <div class="bg-gradient-to-r from-red-500 to-rose-500 rounded-3xl p-5 shadow-lg shadow-red-500/20 text-white flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black">{{ $unrecordedClasses->count() }} Kelas Belum Direkap Hari Ini</h3>
                            <p class="text-[11px] font-bold text-white/80 uppercase tracking-wider mt-0.5">Klik untuk melihat daftar kelas dan langsung mulai rekap kehadiran</p>
                        </div>
                    </div>
                    <div>
                        <svg class="w-5 h-5 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Sheet Modal for Unrecorded Classes -->
            <div x-show="showUnrecordedModal" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center p-0 sm:p-4" x-cloak>
                <div x-show="showUnrecordedModal" 
                     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                     class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showUnrecordedModal = false"></div>
                     
                <div x-show="showUnrecordedModal" 
                     x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:opacity-0" x-transition:enter-end="translate-y-0 sm:opacity-100" 
                     x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:opacity-0" 
                     class="relative w-full max-w-lg bg-white rounded-t-[2.5rem] sm:rounded-3xl p-6 pb-8 sm:pb-6 shadow-2xl pointer-events-auto flex flex-col max-h-[80vh]">
                    
                    <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden shrink-0"></div>
                    
                    <div class="flex items-center justify-between mb-4 shrink-0">
                        <div>
                            <h3 class="text-lg font-black text-gray-900">Kelas Belum Direkap</h3>
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">{{ date('d M Y') }}</p>
                        </div>
                        <button type="button" @click="showUnrecordedModal = false" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    
                    <div class="overflow-y-auto hide-scrollbar flex-1 -mx-2 px-2 pb-4 space-y-2">
                        @foreach($unrecordedClasses as $class)
                            <a href="{{ route('attendances.create', ['class_id' => $class->id]) }}" class="flex items-center justify-between bg-white border border-gray-100 rounded-2xl p-4 hover:border-red-200 hover:bg-red-50/50 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-red-100 text-red-600 rounded-xl flex items-center justify-center font-black text-xs shrink-0">
                                        {{ $class->grade }}
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-black text-gray-900 group-hover:text-red-700">{{ $class->name }}</h4>
                                        <p class="text-[10px] font-bold text-gray-400">{{ $class->students_count }} Siswa</p>
                                    </div>
                                </div>
                                <div class="text-red-500 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    
                    <div class="mt-4 shrink-0">
                        <a href="{{ route('attendances.create') }}" class="flex w-full py-3.5 items-center justify-center bg-purple-600 text-white rounded-2xl font-black text-xs hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/25">
                            Mulai Rekap Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar: Search & Select Filter -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[200px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari nama siswa, NIS..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                </div>

                <!-- Dropdown Kelas -->
                <div class="w-full sm:w-auto min-w-[150px]">
                    <select id="dt_class" onchange="applyFilters()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        <option value="">Semua Kelas</option>
                        @foreach($classRooms as $cr)
                            <option value="{{ $cr->id }}">{{ $cr->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Status -->
                <div class="w-full sm:w-auto min-w-[140px]">
                    <select id="dt_status" onchange="applyFilters()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        <option value="">Semua Status</option>
                        <option value="hadir">Hadir</option>
                        <option value="sakit">Sakit</option>
                        <option value="izin">Izin</option>
                        <option value="alpa">Alpa</option>
                    </select>
                </div>

                <!-- Date Filter Button -->
                <button type="button" @click="showFilter = true"
                    class="px-3.5 py-2.5 bg-gray-50 hover:bg-purple-50 hover:text-purple-600 rounded-2xl text-xs font-bold text-gray-700 transition-all flex items-center gap-2 relative">
                    <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span x-text="hasActiveFilter ? 'Filter Tanggal (Aktif)' : 'Filter Tanggal'"></span>
                    <div x-show="hasActiveFilter" style="display: none;" class="w-2 h-2 bg-purple-600 rounded-full"></div>
                </button>

                <!-- Bulk Delete Button (Hidden by default) -->
                <button type="button" id="btn-bulk-delete" onclick="confirmBulkDelete()" style="display: none;"
                    class="px-3.5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 border border-red-100/60">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span>Hapus (<span id="bulk-selected-count">0</span>)</span>
                </button>
            </div>

            <!-- Table -->
            <div class="px-4 pb-4 overflow-x-auto">
                <table id="attendancesTable" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-8 text-center">
                                <input type="checkbox" id="check-all-attendances" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                            </th>
                            <th class="w-10 text-center">#</th>
                            <th>Nama Siswa & NIS</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Status Kehadiran</th>
                            <th>Dicatat Oleh</th>
                            <th class="text-center w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loaded via DataTables Server-side -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Filter Date Modal -->
        <div x-show="showFilter" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showFilter = false"></div>
            
            <div class="relative bg-white w-full max-w-[400px] rounded-3xl shadow-2xl overflow-hidden flex flex-col" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-base font-black text-gray-900">Filter Rentang Tanggal</h3>
                        <button type="button" @click="showFilter = false" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                            <input type="date" id="filter-date-from" x-model="dateFrom" class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-900 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                            <input type="date" id="filter-date-to" x-model="dateTo" class="w-full bg-gray-50 border-0 rounded-2xl px-4 py-2.5 text-xs font-bold text-gray-900 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button type="button" @click="resetDateFilter()" class="flex-1 py-3 bg-gray-100 text-gray-700 rounded-2xl text-xs font-black hover:bg-gray-200 transition-colors">
                            Reset
                        </button>
                        <button type="button" @click="applyDateFilter()" class="flex-1 py-3 bg-purple-600 text-white rounded-2xl text-xs font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/25">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Hidden Bulk Delete Form -->
    <form id="bulk-delete-form" action="{{ route('attendances.bulk-delete') }}" method="POST" class="hidden">
        @csrf
        <div id="bulk-delete-inputs"></div>
    </form>

    <!-- Hidden Single Delete Form -->
    <form id="single-delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function attendancePage() {
            return {
                dateFrom: '',
                dateTo: '',
                showFilter: false,
                showUnrecordedModal: false,

                get hasActiveFilter() {
                    return this.dateFrom !== '' || this.dateTo !== '';
                },

                resetDateFilter() {
                    this.dateFrom = '';
                    this.dateTo = '';
                    this.showFilter = false;
                    applyFilters();
                },

                applyDateFilter() {
                    this.showFilter = false;
                    applyFilters();
                }
            };
        }

        let selectedAttendanceIds = new Set();

        function applyFilters() {
            selectedAttendanceIds.clear();
            updateBulkDeleteButton();
            $('#check-all-attendances').prop('checked', false);
            if (window.attendancesTable) {
                window.attendancesTable.ajax.reload();
            }
        }

        function updateBulkDeleteButton() {
            const count = selectedAttendanceIds.size;
            $('#bulk-selected-count').text(count);
            if (count > 0) {
                $('#btn-bulk-delete').show();
            } else {
                $('#btn-bulk-delete').hide();
            }
        }

        function confirmDeleteAttendance(url, studentName) {
            Swal.fire({
                title: `Hapus Absensi ${studentName}?`,
                text: 'Data absensi siswa yang dihapus tidak dapat dipulihkan kembali.',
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
                    const form = document.getElementById('single-delete-form');
                    form.action = url;
                    form.submit();
                }
            });
        }

        function confirmBulkDelete() {
            if (selectedAttendanceIds.size === 0) return;

            Swal.fire({
                title: 'Hapus ' + selectedAttendanceIds.size + ' Data Absensi Terpilih?',
                text: 'Seluruh data absensi terpilih akan dihapus permanen.',
                icon: 'warning',
                position: 'bottom',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus Terpilih',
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
                    const inputsContainer = document.getElementById('bulk-delete-inputs');
                    inputsContainer.innerHTML = '';
                    selectedAttendanceIds.forEach(id => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = id;
                        inputsContainer.appendChild(input);
                    });
                    document.getElementById('bulk-delete-form').submit();
                }
            });
        }

        $(document).ready(function() {
            if ($.fn.dataTable && $.fn.dataTable.settings) {
                for (let i = $.fn.dataTable.settings.length - 1; i >= 0; i--) {
                    let s = $.fn.dataTable.settings[i];
                    if (s.nTable.id === 'attendancesTable' && !document.body.contains(s.nTable)) {
                        $.fn.dataTable.settings.splice(i, 1);
                    }
                }
            }

            window.attendancesTable = $('#attendancesTable').DataTable({
                retrieve: true,
                processing: true,
                serverSide: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                dom: '<"top">rt<"bottom flex flex-col sm:flex-row justify-between items-center gap-4 pt-4"lip><"clear">',
                language: {
                    processing: '<div class="flex items-center gap-2"><div class="w-4 h-4 border-2 border-purple-600 border-t-transparent rounded-full animate-spin"></div><span>Memuat data absensi...</span></div>',
                    emptyTable: '<div class="text-center py-12 text-gray-400"><svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg><p class="font-bold text-sm">Belum ada data absensi</p></div>',
                    zeroRecords: '<div class="text-center py-12 text-gray-400"><svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg><p class="font-bold text-sm">Tidak ada absensi yang cocok dengan pencarian</p></div>',
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ absensi",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 absensi",
                    infoFiltered: "(disaring dari _MAX_ total absensi)",
                    lengthMenu: "Tampilkan _MENU_ data",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    }
                },
                ajax: {
                    url: '{{ route("attendances.data") }}',
                    data: function (d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.class_id = $('#dt_class').val();
                        d.status = $('#dt_status').val();
                        d.date_from = $('#filter-date-from').val();
                        d.date_to = $('#filter-date-to').val();
                    }
                },
                columns: [
                    { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false, className: 'text-center' },
                    {
                        data: null,
                        searchable: false,
                        orderable: false,
                        className: 'text-center font-bold text-gray-400 text-xs',
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'student', name: 'student.full_name' },
                    { data: 'class', name: 'classRoom.name' },
                    { data: 'date', name: 'date', className: 'text-center' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'recorder', name: 'recorder.name' },
                    { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[4, 'desc']],
                drawCallback: function() {
                    // Sync checkboxes with selectedAttendanceIds
                    $('.attendance-select-row').each(function() {
                        const val = $(this).val();
                        $(this).prop('checked', selectedAttendanceIds.has(val));
                    });
                    updateBulkDeleteButton();
                }
            });

            // Handle Search
            $('#dt_search').on('keyup', function() {
                window.attendancesTable.search(this.value).draw();
            });

            // Handle Check All
            $('#check-all-attendances').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('.attendance-select-row').each(function() {
                    const val = $(this).val();
                    $(this).prop('checked', isChecked);
                    if (isChecked) {
                        selectedAttendanceIds.add(val);
                    } else {
                        selectedAttendanceIds.delete(val);
                    }
                });
                updateBulkDeleteButton();
            });

            // Handle Row Checkbox
            $(document).on('change', '.attendance-select-row', function() {
                const val = $(this).val();
                if ($(this).is(':checked')) {
                    selectedAttendanceIds.add(val);
                } else {
                    selectedAttendanceIds.delete(val);
                    $('#check-all-attendances').prop('checked', false);
                }
                updateBulkDeleteButton();
            });
        });
    </script>
    @endpush
</x-app-layout>