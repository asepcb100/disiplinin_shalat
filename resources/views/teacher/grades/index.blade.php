<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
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
            background: #dcfce7 !important;
            color: #15803d !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #10b981 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25) !important;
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
            padding: 0.85rem 0.85rem !important;
            vertical-align: middle;
            white-space: nowrap !important;
        }
        table.dataTable tbody td {
            padding: 0.85rem 0.85rem !important;
            vertical-align: middle;
            font-size: 12px !important;
        }
        table.dataTable tbody tr {
            transition: background-color 0.15s ease-in-out !important;
            cursor: pointer;
        }
        table.dataTable tbody tr:nth-child(odd) td {
            background-color: #f8fafc;
            transition: background-color 0.15s ease-in-out;
        }
        table.dataTable tbody tr:nth-child(even) td {
            background-color: #ffffff;
            transition: background-color 0.15s ease-in-out;
        }
        table.dataTable tbody tr:hover td,
        table.dataTable tbody tr:hover > td,
        table.dataTable tbody tr:hover > .sorting_1,
        table.dataTable.display tbody tr:hover td,
        table.dataTable.stripe tbody tr:hover td,
        #teacherGradesTable tbody tr:hover td {
            background-color: #ecfdf5 !important;
        }
        table.dataTable tbody tr:hover,
        #teacherGradesTable tbody tr:hover {
            background-color: #ecfdf5 !important;
        }
        table.dataTable tbody tr td:first-child {
            border-top-left-radius: 0.75rem;
            border-bottom-left-radius: 0.75rem;
        }
        table.dataTable tbody tr td:last-child {
            border-top-right-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length {
            font-size: 12px !important;
            font-weight: 700 !important;
            color: #64748b !important;
        }
        .dataTables_processing {
            background: rgba(255, 255, 255, 0.95) !important;
            border: none !important;
            border-radius: 1rem !important;
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.15) !important;
            color: #059669 !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            padding: 12px 24px !important;
            z-index: 50 !important;
        }
    </style>
    @endpush

    <div class="p-5 pt-4" x-data="teacherGradesPage()">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-emerald-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Penilaian & Upload Nilai Ujian</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Kelola Nilai Ujian & Penilaian Siswa &bull; {{ number_format($totalExams) }} Sesi Terdaftar
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-50 text-emerald-700 rounded-2xl text-xs font-black border border-emerald-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>TP: {{ $activePeriod?->academicYear?->year_label ?? '2026/2027' }} ({{ $activePeriod?->name ?? 'Ganjil' }})</span>
                </span>
                @if($isAdminUser)
                <a href="{{ route('exam-types.index') }}" class="px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Master Jenis Ujian</span>
                </a>
                @endif
                <a href="{{ route('teacher.grades.create') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-emerald-600/25">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Buat Sesi Ujian Baru</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm">
                <div class="w-7 h-7 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 text-rose-800 p-4 rounded-2xl mb-6 text-xs font-bold flex items-center gap-3 shadow-sm">
                <div class="w-7 h-7 bg-rose-100 rounded-xl flex items-center justify-center shrink-0 text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Overview Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
            <!-- Card 1: Total Sesi Ujian -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Sesi Ujian</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalExams) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Penilaian Guru</p>
                </div>
            </div>

            <!-- Card 2: Ujian Terbit -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-blue-700">Ujian Terbit</p>
                    <p class="text-xl font-black text-blue-900 leading-tight tabular-nums">{{ number_format($publishedExams) }}</p>
                    <p class="text-[10px] font-bold text-blue-600 truncate mt-0.5">Nilai Terpublikasi</p>
                </div>
            </div>

            <!-- Card 3: Draf / Belum Terbit -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-amber-700">Draf Ujian</p>
                    <p class="text-xl font-black text-amber-700 leading-tight tabular-nums">{{ number_format($draftExams) }}</p>
                    <p class="text-[10px] font-bold text-amber-600 truncate mt-0.5">Belum Dipublikasikan</p>
                </div>
            </div>

            <!-- Card 4: Total Siswa Dinilai -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-purple-700">Siswa Dinilai</p>
                    <p class="text-xl font-black text-purple-900 leading-tight tabular-nums">{{ number_format($totalGradedStudents) }}</p>
                    <p class="text-[10px] font-bold text-purple-600 truncate mt-0.5">Total Rekap Nilai Siswa</p>
                </div>
            </div>
        </div>

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-2.5">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[240px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari judul ujian, mata pelajaran, kelas, guru..."
                        class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                </div>

                <!-- Filter Kelas -->
                <div class="w-full sm:w-auto">
                    <select id="dt_class" @change="onFilterChange()"
                        class="w-full sm:w-36 py-2 px-3 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-600 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Mapel -->
                <div class="w-full sm:w-auto">
                    <select id="dt_subject" @change="onFilterChange()"
                        class="w-full sm:w-40 py-2 px-3 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-600 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                        <option value="">Semua Mapel</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Jenis Ujian -->
                <div class="w-full sm:w-auto">
                    <select id="dt_exam_type" @change="onFilterChange()"
                        class="w-full sm:w-36 py-2 px-3 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-600 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                        <option value="">Semua Jenis</option>
                        @foreach($examTypes as $et)
                            <option value="{{ $et->id }}">{{ $et->code }} - {{ $et->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status -->
                <div class="w-full sm:w-auto">
                    <select id="dt_status" @change="onFilterChange()"
                        class="w-full sm:w-32 py-2 px-3 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-600 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                        <option value="">Semua Status</option>
                        <option value="published">Terbit</option>
                        <option value="draft">Draf</option>
                    </select>
                </div>

                <!-- Reset Filter Button -->
                <button type="button" @click="resetFilters()"
                    class="p-2 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-2xl transition-all shrink-0" title="Reset Filter">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto p-4 pt-0">
                <table id="teacherGradesTable" class="w-full text-left" style="width:100%">
                    <thead>
                        <tr>
                            <th class="w-12 text-center">NO</th>
                            <th style="min-width: 280px;">JENIS & JUDUL UJIAN</th>
                            <th>MATA PELAJARAN</th>
                            <th class="w-20 text-center">KELAS</th>
                            <th>GURU PENGAMPU</th>
                            <th class="w-16 text-center">KKM</th>
                            <th class="w-28 text-center">SISWA DINILAI</th>
                            <th class="w-24 text-center">STATUS</th>
                            <th class="w-24 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        function teacherGradesPage() {
            return {
                onFilterChange() {
                    if (window.teacherGradesTable) {
                        window.teacherGradesTable.ajax.reload();
                    }
                },
                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_class').val('');
                    $('#dt_subject').val('');
                    $('#dt_exam_type').val('');
                    $('#dt_status').val('');
                    if (window.teacherGradesTable) {
                        window.teacherGradesTable.ajax.reload();
                    }
                }
            }
        }

        $(document).ready(function() {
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

            if ($.fn.dataTable.isDataTable('#teacherGradesTable')) {
                $('#teacherGradesTable').DataTable().destroy();
            }

            window.teacherGradesTable = $('#teacherGradesTable').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                autoWidth: false,
                ajax: {
                    url: "{{ route('teacher.grades.data') }}",
                    data: function(d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.class_id = $('#dt_class').val() || '';
                        d.subject_id = $('#dt_subject').val() || '';
                        d.exam_type_id = $('#dt_exam_type').val() || '';
                        d.status = $('#dt_status').val() || '';
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    processing: '<div class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-emerald-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memuat data ujian & nilai..</span></div>'
                },
                dom: '<"flex flex-wrap items-center justify-between mb-3 text-xs"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4 text-xs"<"text-gray-500 font-bold"i><"mt-2 sm:mt-0"p>>',
                pageLength: 20,
                lengthMenu: [
                    [10, 20, 50, 100],
                    ['10 baris', '20 baris', '50 baris', '100 baris']
                ],
                order: [[1, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [0, 8] },
                    { width: '280px', targets: 1 },
                    { className: "text-center align-middle whitespace-nowrap", targets: [0, 3, 5, 6, 7] },
                    { className: "align-middle whitespace-nowrap", targets: [2, 4] },
                    { className: "text-right align-middle whitespace-nowrap", targets: [8] },
                    { className: "align-middle", targets: '_all' }
                ]
            });

            $('#dt_search').on('input', debounce(function() {
                window.teacherGradesTable.ajax.reload();
            }, 350));

            $('#teacherGradesTable tbody').on('click', 'tr', function(e) {
                if ($(e.target).closest('a, button, select, input').length) {
                    return;
                }
                const link = $(this).find('a').attr('href');
                if (link) {
                    window.location.href = link;
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
