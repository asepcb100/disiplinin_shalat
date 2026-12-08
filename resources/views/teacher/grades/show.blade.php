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
            padding: 0.75rem 0.85rem !important;
            vertical-align: middle;
            font-size: 12px !important;
        }
        table.dataTable tbody tr {
            transition: background-color 0.15s ease-in-out !important;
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
        #examStudentGradesTable tbody tr:hover td {
            background-color: #ecfdf5 !important;
        }
        table.dataTable tbody tr:hover,
        #examStudentGradesTable tbody tr:hover {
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

    <div class="p-5 pt-4" x-data="examGradeDetailPage()">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('teacher.grades.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-emerald-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-lg text-xs font-black bg-indigo-50 text-indigo-700 border border-indigo-100">
                            {{ $exam->examType?->code ?? 'UH' }}
                        </span>
                        <h2 class="text-xl font-black text-gray-900 tracking-tight leading-tight">
                            {{ $exam->title }}
                        </h2>
                    </div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        {{ $exam->subject?->name }} &bull; Kelas {{ $exam->classRoom?->name }} &bull; KKM: <span class="text-rose-600 font-black">{{ $exam->passing_grade }}</span>
                        @if($exam->exam_date)
                            &bull; {{ $exam->exam_date->format('d M Y') }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('teacher.grades.edit', $exam->id) }}" class="px-3.5 py-2.5 bg-white border border-gray-200 hover:border-emerald-300 text-gray-700 hover:text-emerald-700 hover:bg-emerald-50/50 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    <span>Edit Sesi</span>
                </a>
                @if($exam->status === 'draft')
                    <form action="{{ route('teacher.grades.publish', $exam->id) }}" method="POST">
                        @csrf
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mempublikasikan nilai ujian ini? Nilai akan dapat dilihat oleh siswa dan orang tua.')"
                            class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-emerald-600/25">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Terbitkan Nilai ke Siswa</span>
                        </button>
                    </form>
                @else
                    <span class="px-3.5 py-2 bg-emerald-50 text-emerald-800 rounded-2xl text-xs font-black border border-emerald-200 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Nilai Terpublikasi</span>
                    </span>
                @endif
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
            <!-- Card 1: Total Siswa Kelas -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Siswa Kelas</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalStudents) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Kelas {{ $exam->classRoom?->name }}</p>
                </div>
            </div>

            <!-- Card 2: Siswa Tuntas -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Tuntas (≥ KKM)</p>
                    <p class="text-xl font-black text-emerald-700 leading-tight tabular-nums">{{ number_format($passedCount) }}</p>
                    <p class="text-[10px] font-bold text-emerald-600 truncate mt-0.5">KKM: {{ $exam->passing_grade }} Pts</p>
                </div>
            </div>

            <!-- Card 3: Perlu Remedial -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-rose-700">Remedial (< KKM)</p>
                    <p class="text-xl font-black text-rose-700 leading-tight tabular-nums">{{ number_format($remedialCount) }}</p>
                    <p class="text-[10px] font-bold text-rose-600 truncate mt-0.5">Perlu Pembimbingan</p>
                </div>
            </div>

            <!-- Card 4: Rata-rata Nilai -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-purple-700">Rata-rata Nilai</p>
                    <p class="text-xl font-black text-purple-900 leading-tight tabular-nums">{{ $averageScore }}</p>
                    <p class="text-[10px] font-bold text-purple-600 truncate mt-0.5">Nilai Tertinggi: {{ $highestScore }}</p>
                </div>
            </div>
        </div>

        <!-- Banner Upload CSV / Download Template -->
        <div class="bg-gradient-to-r from-emerald-800 to-teal-900 rounded-3xl p-5 sm:p-6 text-white shadow-md mb-6">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-black tracking-tight flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/></svg>
                        <span>Upload Nilai via Berkas Spreadsheet / Excel (CSV)</span>
                    </h3>
                    <p class="text-xs text-emerald-100 mt-1 max-w-xl">
                        Unduh template yang sudah terisi otomatis nama dan NIS seluruh siswa kelas <strong>{{ $exam->classRoom?->name }}</strong>. Isi nilai secara offline, lalu unggah kembali.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
                    <!-- Download Template -->
                    <a href="{{ route('teacher.grades.template', $exam->id) }}" class="px-3.5 py-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-2xl text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh Template CSV</span>
                    </a>

                    <!-- Upload Form -->
                    <form action="{{ route('teacher.grades.upload', $exam->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                        @csrf
                        <input type="file" name="file" accept=".csv,.txt" required class="text-xs text-emerald-100 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-white file:text-emerald-900 hover:file:bg-emerald-50 cursor-pointer">
                        <button type="submit" class="px-3.5 py-2 bg-emerald-500 hover:bg-emerald-400 text-white font-bold text-xs rounded-2xl transition shadow-sm cursor-pointer">
                            Upload
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar -->
            <div class="p-4 bg-white flex flex-wrap items-center justify-between gap-3 border-b border-gray-100">
                <div class="flex flex-wrap items-center gap-2.5 flex-1">
                    <!-- Search Input -->
                    <div class="relative flex-1 min-w-[220px]">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" id="dt_search" placeholder="Cari nama siswa atau NIS..."
                            class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                    </div>

                    <!-- Filter Ketuntasan -->
                    <div class="w-full sm:w-auto">
                        <select id="dt_ketuntasan" @change="onFilterChange()"
                            class="w-full sm:w-44 py-2 px-3 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-600 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                            <option value="">Semua Ketuntasan</option>
                            <option value="tuntas">Tuntas (≥ {{ $exam->passing_grade }})</option>
                            <option value="remedial">Remedial (< {{ $exam->passing_grade }})</option>
                            <option value="belum">Belum Dinilai</option>
                        </select>
                    </div>

                    <!-- Reset Filter Button -->
                    <button type="button" @click="resetFilters()"
                        class="p-2 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-2xl transition-all shrink-0" title="Reset Filter">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                </div>

                <!-- Simpan Semua Perubahan Button -->
                <button type="button" onclick="saveAllGrades()"
                    class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-md shadow-emerald-600/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Semua Perubahan Nilai</span>
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto p-4 pt-0">
                <table id="examStudentGradesTable" class="w-full text-left" style="width:100%">
                    <thead>
                        <tr>
                            <th class="w-12 text-center">NO</th>
                            <th class="w-24 text-center">NIS</th>
                            <th style="min-width: 220px;">NAMA SISWA</th>
                            <th class="w-28 text-center">NILAI (0-100)</th>
                            <th class="w-28 text-center">KETUNTASAN</th>
                            <th class="w-16 text-center">PREDIKAT</th>
                            <th style="min-width: 240px;">CATATAN EVALUASI GURU</th>
                            <th class="w-20 text-center">AKSI</th>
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
        function examGradeDetailPage() {
            return {
                onFilterChange() {
                    if (window.examStudentGradesTable) {
                        window.examStudentGradesTable.ajax.reload();
                    }
                },
                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_ketuntasan').val('');
                    if (window.examStudentGradesTable) {
                        window.examStudentGradesTable.ajax.reload();
                    }
                }
            }
        }

        function saveSingleGrade(studentId) {
            const row = $(`input[data-student-id="${studentId}"].score-input`).closest('tr');
            const scoreVal = row.find('input.score-input').val();
            const notesVal = row.find('input.notes-input').val();
            const statusEl = $(`.save-status-${studentId}`);

            if (scoreVal === '' || isNaN(scoreVal)) {
                alert('Silakan masukkan angka nilai yang valid (0 - 100).');
                return;
            }

            statusEl.html('<svg class="animate-spin h-4 w-4 text-emerald-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>');

            $.ajax({
                url: "{{ route('teacher.grades.batch', $exam->id) }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                data: {
                    grades: [
                        {
                            student_id: studentId,
                            score: scoreVal,
                            notes: notesVal
                        }
                    ]
                },
                success: function(res) {
                    statusEl.html('<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>');
                    setTimeout(() => {
                        window.examStudentGradesTable.ajax.reload(null, false);
                    }, 400);
                },
                error: function(err) {
                    statusEl.html('<svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>');
                    alert('Gagal menyimpan nilai: ' + (err.responseJSON?.message || 'Terjadi kesalahan sistem.'));
                }
            });
        }

        function saveAllGrades() {
            const gradesPayload = [];
            $('#examStudentGradesTable tbody tr').each(function() {
                const scoreInput = $(this).find('input.score-input');
                const studentId = scoreInput.data('student-id');
                const scoreVal = scoreInput.val();
                const notesVal = $(this).find('input.notes-input').val();

                if (studentId && scoreVal !== '' && !isNaN(scoreVal)) {
                    gradesPayload.push({
                        student_id: studentId,
                        score: scoreVal,
                        notes: notesVal
                    });
                }
            });

            if (gradesPayload.length === 0) {
                alert('Tidak ada nilai yang diinputkan atau diubah.');
                return;
            }

            $.ajax({
                url: "{{ route('teacher.grades.batch', $exam->id) }}",
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                data: {
                    grades: gradesPayload
                },
                success: function(res) {
                    alert('Berhasil menyimpan ' + gradesPayload.length + ' nilai siswa!');
                    window.examStudentGradesTable.ajax.reload(null, false);
                },
                error: function(err) {
                    alert('Gagal menyimpan nilai: ' + (err.responseJSON?.message || 'Terjadi kesalahan sistem.'));
                }
            });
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

            if ($.fn.dataTable.isDataTable('#examStudentGradesTable')) {
                $('#examStudentGradesTable').DataTable().destroy();
            }

            window.examStudentGradesTable = $('#examStudentGradesTable').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                autoWidth: false,
                ajax: {
                    url: "{{ route('teacher.grades.detail.data', $exam->id) }}",
                    data: function(d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.ketuntasan = $('#dt_ketuntasan').val() || '';
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    processing: '<div class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-emerald-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memuat daftar nilai siswa..</span></div>'
                },
                dom: '<"flex flex-wrap items-center justify-between mb-3 text-xs"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4 text-xs"<"text-gray-500 font-bold"i><"mt-2 sm:mt-0"p>>',
                pageLength: 50,
                lengthMenu: [
                    [25, 50, 100],
                    ['25 baris', '50 baris', '100 baris']
                ],
                order: [[2, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [0, 3, 4, 5, 6, 7] },
                    { className: "text-center align-middle whitespace-nowrap", targets: [0, 1, 3, 4, 5, 7] },
                    { className: "align-middle", targets: '_all' }
                ]
            });

            $('#dt_search').on('input', debounce(function() {
                window.examStudentGradesTable.ajax.reload();
            }, 350));
        });
    </script>
    @endpush
</x-app-layout>
