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
            background: #dbeafe !important;
            color: #2563eb !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25) !important;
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
            background-color: #eff6ff !important;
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
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.15) !important;
            color: #2563eb !important;
            font-weight: 800 !important;
            font-size: 13px !important;
            padding: 12px 24px !important;
            z-index: 50 !important;
        }
    </style>
    @endpush

    <div class="p-5 pt-4" x-data="classRoomPage()">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ auth()->user()->getRoleModelAttribute()?->name === 'bk' ? route('dashboard') : route('master') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-blue-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Data Kelas</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Manajemen Ruang Kelas &bull; {{ number_format($totalClasses) }} Kelas ({{ number_format($totalStudents) }} Siswa)
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($isAdmin)
                <a href="{{ route('class-rooms.create') }}"
                    class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-blue-500/25" title="Tambah Kelas Baru">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Kelas</span>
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
            <!-- Table Toolbar: Search & Select Filter -->
            <div class="p-4 bg-white flex flex-wrap items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 min-w-[220px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" id="dt_search" placeholder="Cari nama kelas, jurusan, wali kelas..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-blue-200 transition-all">
                </div>

                <!-- Dropdown Tingkat / Grade -->
                <div class="w-full sm:w-auto min-w-[140px]">
                    <select id="dt_grade" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-200 transition-all">
                        <option value="">Semua Tingkat</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade }}">Kelas {{ $grade }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropdown Shift -->
                <div class="w-full sm:w-auto min-w-[140px]">
                    <select id="dt_shift" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-200 transition-all">
                        <option value="">Semua Shift</option>
                        <option value="full">Absensi Full</option>
                        <option value="pagi">Absensi Pagi</option>
                        <option value="sore">Absensi Sore</option>
                    </select>
                </div>

                <!-- Dropdown Periode Akademik -->
                <div class="w-full sm:w-auto min-w-[160px]">
                    <select id="dt_academic_period" @change="onFilterChange()"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-blue-200 transition-all">
                        <option value="">Semua Semester</option>
                        @foreach($academicPeriods as $period)
                            <option value="{{ $period->id }}">{{ $period->name }}</option>
                        @endforeach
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
                <table id="classesTable" class="w-full text-left">
                    <thead>
                        <tr>
                            @if($isAdmin)
                            <th class="w-10 text-center !p-2" data-orderable="false">
                                <input type="checkbox" id="selectAllDesktop" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                            </th>
                            @endif
                            <th class="w-12 text-center" data-orderable="false">No</th>
                            <th>Nama Kelas</th>
                            <th>Tingkat</th>
                            <th>Shift</th>
                            <th>Wali Kelas</th>
                            <th>Jumlah Siswa</th>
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
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                <span class="text-xs font-bold text-gray-200">
                    <span id="selectedCount" class="font-black text-blue-400 text-sm">0</span> Kelas Terpilih
                </span>
            </div>
            <div class="w-px h-5 bg-slate-700"></div>
            <form id="bulk-delete-form-desktop" action="{{ route('class-rooms.bulk-delete') }}" method="POST" class="m-0">
                @csrf
                <button type="button" id="btnBulkDeleteDesktop" class="text-red-400 hover:text-red-300 font-black text-xs transition-colors flex items-center gap-1.5 bg-red-500/10 hover:bg-red-500/20 px-3.5 py-1.5 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Hapus Terpilih
                </button>
            </form>
        </div>
        @endif

    </div>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        function classRoomPage() {
            return {
                onFilterChange() {
                    if (window.classTable) {
                        window.classTable.ajax.reload();
                    }
                },
                resetFilters() {
                    $('#dt_search').val('');
                    $('#dt_grade').val('');
                    $('#dt_shift').val('');
                    $('#dt_academic_period').val('');
                    if (window.classTable) {
                        window.classTable.ajax.reload();
                    }
                }
            }
        }

        let selectedIdsDesktop = new Set();

        function confirmDeleteClass(formId, className) {
            Swal.fire({
                title: 'Hapus Kelas ' + (className || '') + '?',
                text: "Data kelas yang dihapus tidak dapat dikembalikan.",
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

            if ($.fn.dataTable.isDataTable('#classesTable')) {
                $('#classesTable').DataTable().destroy();
            }

            window.classTable = $('#classesTable').DataTable({
                processing: true,
                serverSide: true,
                retrieve: true,
                ajax: {
                    url: "{{ route('class-rooms.data') }}",
                    data: function(d) {
                        d.search.value = $('#dt_search').val() || '';
                        d.grade = $('#dt_grade').val() || '';
                        d.shift = $('#dt_shift').val() || '';
                        d.academic_period_id = $('#dt_academic_period').val() || '';
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    processing: '<div class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-blue-600" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memuat data kelas...</span></div>'
                },
                dom: '<"flex flex-wrap items-center justify-between mb-3 text-xs"<"flex items-center gap-2"l>>rt<"flex flex-wrap items-center justify-between mt-4 text-xs"<"text-gray-500 font-bold"i><"mt-2 sm:mt-0"p>>',
                pageLength: 20,
                lengthMenu: [
                    [10, 20, 50, 100],
                    ['10 baris', '20 baris', '50 baris', '100 baris']
                ],
                order: [isAdmin ? [2, 'asc'] : [1, 'asc']],
                columnDefs: [
                    { orderable: false, targets: isAdmin ? [0, 1, 7] : [0, 6] },
                    { className: "text-center align-middle", targets: isAdmin ? [0, 1] : [0] },
                    { className: "align-middle", targets: '_all' }
                ],
                drawCallback: function() {
                    if (isAdmin) {
                        $('.class-checkbox').each(function() {
                            if (selectedIdsDesktop.has($(this).val())) {
                                $(this).prop('checked', true);
                            }
                        });
                        updateBulkActionVisibility();
                    }
                }
            });

            $('#dt_search').on('input', debounce(function() {
                window.classTable.ajax.reload();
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

                $(document).on('change', '.class-checkbox', function() {
                    if (this.checked) {
                        selectedIdsDesktop.add(this.value);
                    } else {
                        selectedIdsDesktop.delete(this.value);
                    }
                    updateBulkActionVisibility();
                });

                $('#selectAllDesktop').on('change', function() {
                    let isChecked = this.checked;
                    $('.class-checkbox').each(function() {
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
                        title: 'Hapus ' + selectedIdsDesktop.size + ' Kelas?',
                        text: "Data kelas terpilih akan dihapus.",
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
