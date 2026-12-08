<x-app-layout>
    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        /* Custom Tailwind styles for DataTables matching students/index */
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

    <div class="p-5 pt-4" x-data="extracurricularPage()">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('master') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Data Ekstrakurikuler</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Manajemen Program Ekstrakurikuler &bull; {{ number_format($totalExtracurriculars) }} Program Aktif
                    </p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('extracurricular-attendances.index') }}"
                    class="px-3.5 py-2.5 bg-white hover:bg-purple-50 text-purple-600 rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-sm"
                    title="Rekap Absensi Ekstrakurikuler">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Rekap Absensi</span>
                </a>
                <button type="button" @click="openCreateModal()"
                    class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-purple-500/25"
                    title="Tambah Ekstrakurikuler">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Ekstrakurikuler</span>
                </button>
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
            <!-- Table Toolbar: Search & Select Filter -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari nama ekstrakurikuler, kode, atau pembina..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                </div>

                <!-- Dropdown Hari -->
                <div class="w-full sm:w-auto min-w-[150px]">
                    <select id="dt_day" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        <option value="">Semua Hari</option>
                        <option value="senin">Senin</option>
                        <option value="selasa">Selasa</option>
                        <option value="rabu">Rabu</option>
                        <option value="kamis">Kamis</option>
                        <option value="jumat">Jumat</option>
                        <option value="sabtu">Sabtu</option>
                        <option value="minggu">Minggu</option>
                    </select>
                </div>

                <!-- Dropdown Status -->
                <div class="w-full sm:w-auto min-w-[140px]">
                    <select id="dt_status" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <!-- Reset Button -->
                <button type="button" @click="resetFilters()"
                    class="px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-2xl text-xs font-black transition-colors shrink-0 flex items-center gap-1.5"
                    title="Reset Filter">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Reset</span>
                </button>
            </div>

            <!-- Table Responsive Wrapper (Borderless) -->
            <div class="overflow-x-auto p-4 pt-0">
                <table id="ekskulTable" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-12 text-center" data-orderable="false">No</th>
                            <th>Ekstrakurikuler</th>
                            <th>Pembina</th>
                            <th>Jadwal & Lokasi</th>
                            <th class="text-center">Peserta</th>
                            <th>Status</th>
                            <th class="text-right" data-orderable="false">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4"
            x-transition.opacity>
            <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" @click="closeModal()"></div>

            <div class="relative bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden flex flex-col"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0"
                x-transition:enter-end="scale-100 opacity-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <h3 class="text-base font-black text-gray-900" x-text="isEdit ? 'Edit Ekstrakurikuler' : 'Tambah Ekstrakurikuler'"></h3>
                    <button @click="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:bg-gray-200 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="isEdit ? '{{ url('extracurriculars') }}/' + editId : '{{ route('extracurriculars.store') }}'" method="POST">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Kode <span class="text-red-500">*</span></label>
                            <input type="text" name="code" x-model="formData.code" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500 placeholder-gray-400" placeholder="EKS-001">
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Nama Ekstrakurikuler <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="formData.name" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500 placeholder-gray-400" placeholder="Pramuka">
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Pembina</label>
                            <select name="coach_teacher_id" x-model="formData.coach_teacher_id" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500 appearance-none">
                                <option value="">-- Pilih Pembina --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Hari</label>
                                <select name="schedule_day" x-model="formData.schedule_day" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500 appearance-none">
                                    <option value="">-- Pilih Hari --</option>
                                    <option value="senin">Senin</option>
                                    <option value="selasa">Selasa</option>
                                    <option value="rabu">Rabu</option>
                                    <option value="kamis">Kamis</option>
                                    <option value="jumat">Jumat</option>
                                    <option value="sabtu">Sabtu</option>
                                    <option value="minggu">Minggu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Waktu (Jam)</label>
                                <input type="time" name="schedule_time" x-model="formData.schedule_time" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Lokasi</label>
                                <input type="text" name="location" x-model="formData.location" placeholder="Lapangan Basket" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Kuota (Siswa)</label>
                                <input type="number" name="quota" x-model="formData.quota" placeholder="30" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-purple-200 focus:border-purple-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Status</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" x-bind:checked="formData.is_active == 1 || formData.is_active === true">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                <span class="ml-3 text-sm font-bold text-gray-700" x-text="(formData.is_active == 1 || formData.is_active === true) ? 'Aktif' : 'Nonaktif'"></span>
                            </label>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                        <button type="button" @click="closeModal()" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-2xl transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-2xl shadow-lg shadow-purple-500/25 transition-colors">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Delete Form (Hidden) -->
    <form id="delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        let table;

        document.addEventListener('alpine:init', () => {
            Alpine.data('extracurricularPage', () => ({
                showModal: false,
                isEdit: false,
                editId: null,
                formData: {
                    code: '',
                    name: '',
                    coach_teacher_id: '',
                    schedule_day: '',
                    schedule_time: '',
                    location: '',
                    quota: '',
                    is_active: 1
                },

                init() {
                    table = $('#ekskulTable').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '{{ route('extracurriculars.index') }}',
                            data: function(d) {
                                d.day = $('#dt_day').val();
                                d.status = $('#dt_status').val();
                            }
                        },
                        columns: [
                            { 
                                data: null,
                                searchable: false,
                                orderable: false,
                                className: 'text-center font-bold text-gray-400 text-xs w-12',
                                render: function (data, type, row, meta) {
                                    return meta.row + meta.settings._iDisplayStart + 1;
                                }
                            },
                            { 
                                data: 'name',
                                render: function(data, type, row) {
                                    let initial = data ? data.charAt(0).toUpperCase() : '?';
                                    let code = row.code ? `<span class="px-2 py-0.5 rounded-lg bg-gray-100 text-gray-600 text-[10px] font-mono font-bold">${row.code}</span>` : '';
                                    return `
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 font-black text-xs flex items-center justify-center shrink-0">
                                                ${initial}
                                            </div>
                                            <div>
                                                <a href="{{ url('extracurriculars') }}/${row.id}" class="font-extrabold text-gray-900 hover:text-purple-600 transition-colors block text-xs">
                                                    ${data}
                                                </a>
                                                <div class="mt-0.5 flex items-center gap-1.5">${code}</div>
                                            </div>
                                        </div>
                                    `;
                                }
                            },
                            { 
                                data: 'coach', 
                                render: function(data) {
                                    let coachName = data && data.user ? data.user.name : '-';
                                    return `<span class="font-bold text-gray-700 text-xs">${coachName}</span>`;
                                }
                            },
                            {
                                data: 'schedule_day',
                                render: function(data, type, row) {
                                    let day = data ? `<span class="capitalize font-bold text-gray-800">${data}</span>` : '-';
                                    let time = row.schedule_time ? `<span class="text-gray-400 font-semibold text-[11px]"> &bull; ${row.schedule_time.substring(0, 5)}</span>` : '';
                                    let loc = row.location ? `<div class="text-[10px] text-gray-400 font-semibold mt-0.5">${row.location}</div>` : '';
                                    return `<div><div class="text-xs">${day}${time}</div>${loc}</div>`;
                                }
                            },
                            { 
                                data: 'students_count',
                                searchable: false,
                                className: 'text-center',
                                render: function(data) {
                                    return `
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black bg-purple-50 text-purple-700">
                                            ${data || 0} Siswa
                                        </span>
                                    `;
                                }
                            },
                            { 
                                data: 'is_active',
                                render: function(data) {
                                    if(data) {
                                        return `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-100 uppercase tracking-wide"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif</span>`;
                                    }
                                    return `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black bg-red-50 text-red-700 border border-red-100 uppercase tracking-wide"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Nonaktif</span>`;
                                }
                            },
                            {
                                data: 'id',
                                orderable: false,
                                className: 'text-right',
                                render: function(data, type, row) {
                                    let showUrl = `{{ url('extracurriculars') }}/${data}`;
                                    let rowData = JSON.stringify(row).replace(/'/g, "&apos;").replace(/"/g, '&quot;');
                                    return `
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="${showUrl}" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <button type="button" @click='openEditModal(${rowData})' class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:text-purple-600 hover:bg-purple-50 transition-colors" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            <button type="button" onclick="confirmDelete('${data}', '${row.name}')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    `;
                                }
                            }
                        ],
                        language: {
                            info: "Menampilkan _START_ - _END_ dari _TOTAL_ ekstrakurikuler",
                            infoEmpty: "Menampilkan 0 data",
                            infoFiltered: "(disaring dari _MAX_ total data)",
                            lengthMenu: "Tampilkan _MENU_",
                            zeroRecords: "Tidak ada ekstrakurikuler yang sesuai",
                            paginate: {
                                previous: "&lsaquo;",
                                next: "&rsaquo;"
                            }
                        },
                        dom: '<"top">rt<"p-4 bg-white flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-100"<"flex items-center gap-4"li>p><"clear">'
                    });

                    // Search input live trigger
                    let searchTimeout;
                    $('#dt_search').on('keyup input', function () {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(function () {
                            table.search($('#dt_search').val()).draw();
                        }, 400);
                    });
                },

                onFilterChange() {
                    table.draw();
                },

                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_day').val('');
                    $('#dt_status').val('');
                    table.search('').draw();
                },

                openCreateModal() {
                    this.isEdit = false;
                    this.editId = null;
                    this.formData = {
                        code: '',
                        name: '',
                        coach_teacher_id: '',
                        schedule_day: '',
                        schedule_time: '',
                        location: '',
                        quota: '',
                        is_active: 1
                    };
                    this.showModal = true;
                },

                openEditModal(data) {
                    this.isEdit = true;
                    this.editId = data.id;
                    this.formData = {
                        code: data.code,
                        name: data.name,
                        coach_teacher_id: data.coach_teacher_id || '',
                        schedule_day: data.schedule_day || '',
                        schedule_time: data.schedule_time ? data.schedule_time.substring(0, 5) : '',
                        location: data.location || '',
                        quota: data.quota || '',
                        is_active: data.is_active
                    };
                    this.showModal = true;
                },

                closeModal() {
                    this.showModal = false;
                }
            }));
        });

        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Ekstrakurikuler?',
                html: `Apakah Anda yakin ingin menghapus <b>${name}</b>?<br><span class="text-xs text-red-500 font-bold mt-1 block">Data yang dihapus tidak dapat dikembalikan.</span>`,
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
                    let form = document.getElementById('delete-form');
                    form.action = `{{ url('extracurriculars') }}/${id}`;
                    form.submit();
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
