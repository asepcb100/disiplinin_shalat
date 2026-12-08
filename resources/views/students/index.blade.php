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
            background: #ffedd5 !important;
            color: #ea580c !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #f97316 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(249, 115, 22, 0.25) !important;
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
            padding: 0.7rem 0.85rem !important;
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
            background-color: #fff7ed !important;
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
            box-shadow: 0 10px 25px -5px rgba(249, 115, 22, 0.15) !important;
            color: #ea580c !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            padding: 12px 24px !important;
            z-index: 50 !important;
        }
    </style>
    @endpush

    <div class="p-5 pt-4" x-data="studentPage()">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ auth()->user()->getRoleModelAttribute()?->name === 'bk' ? route('dashboard') : route('master') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-orange-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Data Siswa</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Manajemen Peserta Didik &bull; {{ number_format($totalStudents) }} Siswa
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($isAdmin)
                <button type="button" @click="confirmDeleteAll()"
                    class="px-3.5 py-2.5 bg-red-50 hover:bg-red-500 text-red-600 hover:text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm" title="Hapus Semua Data Siswa">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span>Hapus Semua</span>
                </button>
                <a href="{{ route('students.upload') }}"
                    class="px-3.5 py-2.5 bg-white hover:bg-orange-50 text-orange-600 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm" title="Import Siswa (Excel)">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                    <span>Import Excel</span>
                </a>
                <a href="{{ route('students.photos.upload') }}"
                    class="px-3.5 py-2.5 bg-white hover:bg-sky-50 text-sky-600 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm" title="Upload Foto Bulk (.ZIP)">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm10.5 8.5a4.5 4.5 0 10-9 0 4.5 4.5 0 009 0z"></path></svg>
                    <span>Upload Foto</span>
                </a>
                <a href="{{ route('students.create') }}"
                    class="px-4 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-orange-500/25" title="Tambah Siswa Baru">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Siswa</span>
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

        {{-- Overview Cards (Statistik Siswa & Poin Kedisiplinan) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
            {{-- Card 1: Total Siswa --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Siswa Aktif</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalStudents) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">{{ $classes->count() }} Kelas Terdaftar</p>
                </div>
            </div>

            {{-- Card 2: Modal Poin Tahunan --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-blue-700">Modal Poin Tahunan</p>
                    <p class="text-xl font-black text-blue-900 leading-tight tabular-nums">100 <span class="text-xs font-bold text-blue-600">Pts</span></p>
                    <p class="text-[10px] font-bold text-blue-600 truncate mt-0.5">TP {{ $activeYear->year_label ?? 'Aktif' }}</p>
                </div>
            </div>

            {{-- Card 3: Poin Aman Kategori 1 --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Kategori I (Aman)</p>
                    <p class="text-xl font-black text-emerald-700 leading-tight tabular-nums">{{ number_format($pointStats['aman'] ?? 0) }}</p>
                    <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">Pelanggaran 0 - 30 Pts</p>
                </div>
            </div>

            {{-- Card 4: Perlu Pembinaan BK --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-amber-700">Perlu Pembinaan BK</p>
                    <p class="text-xl font-black text-amber-700 leading-tight tabular-nums">{{ number_format(($pointStats['sedang'] ?? 0) + ($pointStats['berat'] ?? 0)) }}</p>
                    <p class="text-[10px] font-bold text-amber-600 truncate mt-0.5">Kategori II & III / Kritis</p>
                </div>
            </div>
        </div>

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar: Search & Select Filter -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari nama siswa, NIS, NISN, orang tua..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-orange-200 transition-all">
                </div>

                <!-- Dropdown Kelas -->
                <div class="w-full sm:w-auto min-w-[170px]">
                    <select id="dt_class" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-orange-200 transition-all">
                        <option value="">Semua Kelas ({{ $totalStudents }})</option>
                        @foreach($classes as $cr)
                            <option value="{{ $cr->id }}">{{ $cr->name }} ({{ $cr->students_count }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Gender -->
                <div class="w-full sm:w-auto min-w-[140px]">
                    <select id="dt_gender" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-orange-200 transition-all">
                        <option value="">Semua Gender</option>
                        <option value="male">Laki-laki</option>
                        <option value="female">Perempuan</option>
                    </select>
                </div>

                <!-- Reset Button -->
                <button type="button" @click="resetFilters()"
                    class="px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-2xl text-xs font-black transition-colors shrink-0 flex items-center gap-1.5"
                    title="Reset Filter">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Reset</span>
                </button>

                @if($isAdmin)
                <!-- Delete All Button -->
                <button type="button" @click="confirmDeleteAll()"
                    class="px-3.5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-2xl text-xs font-black transition-colors shrink-0 flex items-center gap-1.5 sm:ml-auto"
                    title="Hapus Semua Data Siswa">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    <span>Hapus Semua Siswa</span>
                </button>
                @endif
            </div>

            <!-- Table Responsive Wrapper (Borderless) -->
            <div class="flex items-center justify-end gap-1.5 px-4 pb-2 text-[10px] font-bold text-gray-400">
                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                </svg>
                <span>Geser tabel ke kiri/kanan</span>
            </div>
            <div id="studentsTableWrap" class="overflow-x-auto p-4 pt-0 cursor-grab active:cursor-grabbing select-none" style="scroll-behavior:smooth;">
                <table id="studentsTable" class="w-full text-left">
                    <thead>
                        <tr>
                            @if($isAdmin)
                            <th class="w-10 text-center !p-2" data-orderable="false">
                                <input type="checkbox" id="selectAllDesktop" class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500 cursor-pointer">
                            </th>
                            @endif
                            <th class="w-12 text-center" data-orderable="false">No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>L/P</th>
                            <th data-orderable="false">Poin Disiplin</th>
                            <th>Orang Tua / Kontak</th>
                            <th class="text-right" data-orderable="false">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Floating Bulk Action Bar (Admin Only) -->
        @if($isAdmin)
        <div id="bulkActionBar" class="hidden fixed bottom-8 left-1/2 -translate-x-1/2 bg-slate-900/95 backdrop-blur-md text-white px-6 py-4 rounded-3xl shadow-2xl flex items-center gap-4 z-50 animate__animated">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                <span class="text-xs font-bold text-gray-200">
                    <span id="selectedCount" class="font-black text-orange-400 text-sm">0</span> Siswa Terpilih
                </span>
            </div>
            <div class="w-px h-5 bg-slate-700"></div>
            <form id="bulk-delete-form-desktop" action="{{ route('students.bulk-delete') }}" method="POST" class="m-0">
                @csrf
                <button type="button" id="btnBulkDeleteDesktop" class="text-red-400 hover:text-red-300 font-black text-xs transition-colors flex items-center gap-1.5 bg-red-500/10 hover:bg-red-500/20 px-3.5 py-1.5 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Hapus Terpilih
                </button>
            </form>
        </div>

        <form id="delete-all-form" action="{{ route('students.delete-all') }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
        @endif

    </div>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        function studentPage() {
            return {
                onFilterChange() {
                    if (window.studentTable) {
                        window.studentTable.ajax.reload();
                    }
                },
                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_class').val('');
                    $('#dt_gender').val('');
                    if (window.studentTable) {
                        window.studentTable.ajax.reload();
                    }
                },
                confirmDeleteAll() {
                    confirmDeleteAllStudents();
                }
            }
        }

        let selectedIdsDesktop = new Set();

        function confirmDeleteAllStudents() {
            Swal.fire({
                title: 'Hapus SEMUA Data Siswa?',
                html: '<div class="text-left bg-red-50 p-4 rounded-2xl border border-red-200 mb-4">' +
                      '<p class="text-xs text-red-700 font-black mb-1.5 flex items-center gap-1.5">' +
                      '<svg class="w-4 h-4 shrink-0 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>' +
                      'PERINGATAN SANGAT PENTING!' +
                      '</p>' +
                      '<p class="text-[11px] text-red-600 leading-relaxed font-bold">' +
                      'Tindakan ini akan <strong>menghapus seluruh data siswa</strong> beserta <strong>seluruh akun pengguna siswa</strong> dan riwayat data lainnya secara permanen!' +
                      '</p>' +
                      '</div>' +
                      '<p class="text-xs text-gray-600 font-bold mb-2">Ketik <span class="text-red-600 font-black tracking-widest">HAPUS</span> di bawah ini untuk konfirmasi:</p>',
                input: 'text',
                inputPlaceholder: 'Ketik HAPUS',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus Semua Siswa',
                cancelButtonText: '<span class="text-gray-700 font-bold">Batal</span>',
                customClass: {
                    popup: 'rounded-3xl p-6',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-bold',
                    cancelButton: 'rounded-xl px-5 py-2.5 font-bold',
                    input: 'rounded-xl text-center font-black tracking-widest text-sm uppercase'
                },
                preConfirm: (inputValue) => {
                    if (inputValue !== 'HAPUS') {
                        Swal.showValidationMessage('Ketik HAPUS dengan huruf kapital untuk melanjutkan.');
                        return false;
                    }
                    return true;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus Semua Data...',
                        text: 'Mohon tunggu, proses penghapusan sedang berlangsung...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    document.getElementById('delete-all-form').submit();
                }
            });
        }

        function confirmDeleteStudent(formId, studentName) {
            Swal.fire({
                title: 'Hapus ' + (studentName || 'Siswa') + '?',
                text: "Data siswa dan akun pengguna terkait akan dihapus secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: '<span class="text-gray-700 font-bold">Batal</span>',
                customClass: {
                    popup: 'rounded-3xl p-6',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-bold',
                    cancelButton: 'rounded-xl px-5 py-2.5 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        $(document).ready(function() {
            const isAdmin = {{ $isAdmin ? 'true' : 'false' }};

            // Drag-to-scroll (geser dengan tangan/mouse) untuk tabel
            (function initDragScroll() {
                const el = document.getElementById('studentsTableWrap');
                if (!el) return;
                let isDown = false, startX = 0, scrollLeft = 0;
                el.addEventListener('mousedown', (e) => {
                    if (e.target.closest('a,button,input,select,label,.dataTables_paginate')) return;
                    isDown = true;
                    startX = e.pageX - el.offsetLeft;
                    scrollLeft = el.scrollLeft;
                });
                window.addEventListener('mouseup', () => { isDown = false; });
                el.addEventListener('mouseleave', () => { isDown = false; });
                el.addEventListener('mousemove', (e) => {
                    if (!isDown) return;
                    e.preventDefault();
                    const x = e.pageX - el.offsetLeft;
                    el.scrollLeft = scrollLeft - (x - startX) * 1.2;
                });
            })();

            function debounce(func, wait) {
                let timeout;
                return function() {
                    const context = this, args = arguments;
                    clearTimeout(timeout);
                    timeout = setTimeout(function() {
                        func.apply(context, args);
                    }, wait);
                };
            }

            if ($.fn.dataTable.isDataTable('#studentsTable')) {
                $('#studentsTable').DataTable().destroy();
            }

            window.studentTable = $('#studentsTable').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                ajax: {
                    url: "{{ route('students.data') }}",
                    data: function(d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.class_id = $('#dt_class').val() || '';
                        d.gender = $('#dt_gender').val() || '';
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    processing: '<div class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-orange-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memuat data siswa...</span></div>'
                },
                dom: '<"flex flex-wrap items-center justify-between mb-3 text-xs"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4 text-xs"<"text-gray-500 font-bold"i><"mt-2 sm:mt-0"p>>',
                pageLength: 20,
                lengthMenu: [
                    [10, 20, 50, 100],
                    ['10 baris', '20 baris', '50 baris', '100 baris']
                ],
                order: [isAdmin ? [2, 'asc'] : [1, 'asc']],
                columnDefs: [
                    { orderable: false, targets: isAdmin ? [0, 1, 5, 7] : [0, 4, 6] },
                    { className: "text-center align-middle", targets: isAdmin ? [0, 1] : [0] },
                    { className: "align-middle", targets: '_all' }
                ],
                drawCallback: function() {
                    if (isAdmin) {
                        $('.student-checkbox').each(function() {
                            if (selectedIdsDesktop.has($(this).val())) {
                                $(this).prop('checked', true);
                            }
                        });
                        updateBulkActionVisibility();
                    }
                }
            });

            $('#dt_search').on('input', debounce(function() {
                window.studentTable.ajax.reload();
            }, 350));

            if (isAdmin) {
                function updateBulkActionVisibility() {
                    const count = selectedIdsDesktop.size;
                    $('#selectedCount').text(count);
                    if (count > 0) {
                        $('#bulkActionBar').removeClass('hidden').addClass('animate__fadeInUp');
                    } else {
                        $('#bulkActionBar').addClass('hidden').removeClass('animate__fadeInUp');
                    }
                }

                $(document).on('change', '.student-checkbox', function() {
                    if (this.checked) {
                        selectedIdsDesktop.add(this.value);
                    } else {
                        selectedIdsDesktop.delete(this.value);
                    }
                    updateBulkActionVisibility();
                });

                $('#selectAllDesktop').on('change', function() {
                    let isChecked = this.checked;
                    $('.student-checkbox').each(function() {
                        $(this).prop('checked', isChecked);
                        if (isChecked) {
                            selectedIdsDesktop.add(this.value);
                        } else {
                            selectedIdsDesktop.delete(this.value);
                        }
                    });
                    updateBulkActionVisibility();
                });

                $('#btnBulkDeleteDesktop').on('click', function() {
                    if (selectedIdsDesktop.size === 0) return;

                    Swal.fire({
                        title: 'Hapus ' + selectedIdsDesktop.size + ' Siswa?',
                        text: "Seluruh data siswa terpilih beserta akun pengguna terkait akan dihapus secara permanen.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#f3f4f6',
                        confirmButtonText: 'Ya, Hapus Semua',
                        cancelButtonText: '<span class="text-gray-700 font-bold">Batal</span>',
                        customClass: {
                            popup: 'rounded-3xl p-6',
                            confirmButton: 'rounded-xl px-5 py-2.5 font-bold',
                            cancelButton: 'rounded-xl px-5 py-2.5 font-bold'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let form = document.getElementById('bulk-delete-form-desktop');
                            form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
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
            }
        });
    </script>
    @endpush
</x-app-layout>
