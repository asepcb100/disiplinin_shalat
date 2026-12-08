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
            padding: 0.75rem 0.85rem !important;
            vertical-align: middle;
        }
        table.dataTable tbody td {
            padding: 0.75rem 0.85rem !important;
            vertical-align: middle;
            font-size: 12px !important;
        }
        table.dataTable tbody tr:nth-child(odd) {
            background-color: #f8fafc !important;
        }
        table.dataTable tbody tr:nth-child(even) {
            background-color: #ffffff !important;
        }
        table.dataTable tbody tr:hover {
            background-color: #f0fdf4 !important;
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

    <div class="p-5 pt-4" x-data="examTypePage()">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('teacher.grades.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-emerald-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Master Jenis Ujian</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Kelola Kategori Ujian & Bobot Penilaian &bull; {{ number_format($totalTypes) }} Jenis Terdaftar
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('teacher.grades.index') }}" class="px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm border border-gray-100">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Penilaian Guru</span>
                </a>
                <button type="button" @click="$dispatch('open-modal', 'modal-create-exam-type')" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-emerald-600/25">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Jenis Ujian</span>
                </button>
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
            <!-- Card 1: Total Jenis Ujian -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">Total Jenis Ujian</p>
                    <p class="text-xl font-black text-gray-900 leading-tight tabular-nums">{{ number_format($totalTypes) }}</p>
                    <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Kategori Penilaian</p>
                </div>
            </div>

            <!-- Card 2: Aktif Digunakan -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-blue-700">Status Aktif</p>
                    <p class="text-xl font-black text-blue-900 leading-tight tabular-nums">{{ number_format($activeTypes) }}</p>
                    <p class="text-[10px] font-bold text-blue-600 truncate mt-0.5">Tersedia untuk Guru</p>
                </div>
            </div>

            <!-- Card 3: Nonaktif -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-slate-600">Nonaktif</p>
                    <p class="text-xl font-black text-slate-700 leading-tight tabular-nums">{{ number_format($inactiveTypes) }}</p>
                    <p class="text-[10px] font-bold text-slate-500 truncate mt-0.5">Diarsipkan / Ditutup</p>
                </div>
            </div>

            <!-- Card 4: Total Sesi Pelaksanaan -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-purple-700">Pelaksanaan Ujian</p>
                    <p class="text-xl font-black text-purple-900 leading-tight tabular-nums">{{ number_format($totalExams) }}</p>
                    <p class="text-[10px] font-bold text-purple-600 truncate mt-0.5">Sesi Dibuat Oleh Guru</p>
                </div>
            </div>
        </div>

        <!-- DataTable Container Card (Borderless) -->
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-8">
            <!-- Table Toolbar -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari nama jenis ujian, kode singkat, deskripsi..."
                        class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-700 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                </div>

                <!-- Status Filter -->
                <div class="w-full sm:w-auto">
                    <select id="dt_status" @change="onFilterChange()"
                        class="w-full sm:w-44 py-2 px-3 bg-gray-50 border-none rounded-2xl text-xs font-bold text-gray-600 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 transition-all">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <!-- Reset Filter Button -->
                <button type="button" @click="resetFilters()"
                    class="p-2 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-2xl transition-all" title="Reset Filter">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto p-4 pt-0">
                <table id="examTypesTable" class="w-full text-left" style="width:100%">
                    <thead>
                        <tr>
                            <th class="w-12 text-center">NO</th>
                            <th class="w-24 text-center">KODE</th>
                            <th>NAMA JENIS UJIAN</th>
                            <th class="w-28 text-center">BOBOT NILAI</th>
                            <th class="w-32 text-center">TOTAL UJIAN</th>
                            <th class="w-28 text-center">STATUS</th>
                            <th class="w-24 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <!-- Modal Create -->
        <x-modal name="modal-create-exam-type" focusable>
            <form method="POST" action="{{ route('exam-types.store') }}" class="p-6 space-y-4">
                @csrf
                <div class="flex items-center justify-between border-b pb-3">
                    <h3 class="text-base font-black text-gray-800">Tambah Jenis Ujian Baru</h3>
                    <button type="button" @click="$dispatch('close')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Kode Singkat (Contoh: UH, UTS, UAS, PRAKTIK)</label>
                    <input type="text" name="code" required class="w-full rounded-2xl border-gray-200 text-xs font-black uppercase focus:border-emerald-500 focus:ring-emerald-500" placeholder="UH">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Nama Jenis Ujian Lengkap</label>
                    <input type="text" name="name" required class="w-full rounded-2xl border-gray-200 text-xs font-bold focus:border-emerald-500 focus:ring-emerald-500" placeholder="Ulangan Harian (Formatif)">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Bobot Persentase (%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="weight_percentage" value="20" required class="w-full rounded-2xl border-gray-200 text-xs font-bold focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Deskripsi / Petunjuk Pelaksanaan</label>
                    <textarea name="description" rows="3" class="w-full rounded-2xl border-gray-200 text-xs font-medium focus:border-emerald-500 focus:ring-emerald-500" placeholder="Keterangan ujian atau instruksi guru..."></textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="create_is_active" value="1" checked class="rounded-lg border-gray-300 text-emerald-600 focus:ring-emerald-500">
                    <label for="create_is_active" class="text-xs font-bold text-gray-700">Status Aktif (Tersedia dipilih oleh Guru)</label>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" @click="$dispatch('close')" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm">Simpan</button>
                </div>
            </form>
        </x-modal>

        <!-- Modal Edit -->
        <x-modal name="modal-edit-exam-type" focusable>
            <form method="POST" :action="'/exam-types/' + (editingType ? editingType.id : '')" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between border-b pb-3">
                    <h3 class="text-base font-black text-gray-800">Edit Jenis Ujian</h3>
                    <button type="button" @click="$dispatch('close')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Kode Singkat</label>
                    <input type="text" name="code" :value="editingType ? editingType.code : ''" required class="w-full rounded-2xl border-gray-200 text-xs font-black uppercase focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Nama Jenis Ujian Lengkap</label>
                    <input type="text" name="name" :value="editingType ? editingType.name : ''" required class="w-full rounded-2xl border-gray-200 text-xs font-bold focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Bobot Persentase (%)</label>
                    <input type="number" step="0.1" min="0" max="100" name="weight_percentage" :value="editingType ? editingType.weight_percentage : 0" required class="w-full rounded-2xl border-gray-200 text-xs font-bold focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-600 uppercase mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" :value="editingType ? editingType.description : ''" class="w-full rounded-2xl border-gray-200 text-xs font-medium focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1" :checked="editingType && editingType.is_active" class="rounded-lg border-gray-300 text-emerald-600 focus:ring-emerald-500">
                    <label for="edit_is_active" class="text-xs font-bold text-gray-700">Status Aktif</label>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" @click="$dispatch('close')" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </x-modal>
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        function examTypePage() {
            return {
                editingType: null,
                onFilterChange() {
                    if (window.examTypesTable) {
                        window.examTypesTable.ajax.reload();
                    }
                },
                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_status').val('');
                    if (window.examTypesTable) {
                        window.examTypesTable.ajax.reload();
                    }
                }
            }
        }

        function openEditExamTypeModal(type) {
            const alpineData = Alpine.$data(document.querySelector('[x-data]'));
            if (alpineData) {
                alpineData.editingType = type;
            }
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'modal-edit-exam-type' }));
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

            if ($.fn.dataTable.isDataTable('#examTypesTable')) {
                $('#examTypesTable').DataTable().destroy();
            }

            window.examTypesTable = $('#examTypesTable').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                ajax: {
                    url: "{{ route('exam-types.data') }}",
                    data: function(d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.is_active = $('#dt_status').val();
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    processing: '<div class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-emerald-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memuat jenis ujian..</span></div>'
                },
                dom: '<"flex flex-wrap items-center justify-between mb-3 text-xs"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4 text-xs"<"text-gray-500 font-bold"i><"mt-2 sm:mt-0"p>>',
                pageLength: 20,
                lengthMenu: [
                    [10, 20, 50, 100],
                    ['10 baris', '20 baris', '50 baris', '100 baris']
                ],
                order: [[2, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [0, 6] },
                    { className: "text-center align-middle", targets: [0, 1, 3, 4, 5, 6] },
                    { className: "align-middle", targets: '_all' }
                ]
            });

            $('#dt_search').on('input', debounce(function() {
                window.examTypesTable.ajax.reload();
            }, 350));
        });
    </script>
    @endpush
</x-app-layout>
