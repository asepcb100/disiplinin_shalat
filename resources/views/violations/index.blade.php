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

    <div class="p-5 pt-4">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <a href="{{ auth()->user()->hasRole('teacher') ? route('dashboard') : route('master') }}"
                    class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-500 hover:text-purple-600 transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Pelanggaran Siswa</h2>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">
                        Manajemen Catatan Pelanggaran &bull; {{ number_format($totalViolations) }} Catatan
                    </p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('violations.create') }}"
                    class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-2xl text-xs font-black transition-all flex items-center gap-1.5 shadow-lg shadow-purple-500/25"
                    title="Tambah Catatan Pelanggaran">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Catatan</span>
                </a>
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
                    <input type="text" id="dt_search" placeholder="Cari nama siswa, NIS, atau kategori pelanggaran..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-0 rounded-2xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                </div>

                <!-- Dropdown Kategori -->
                <div class="w-full sm:w-auto min-w-[180px]">
                    <select id="dt_category"
                        class="w-full bg-gray-50 border-0 rounded-2xl px-3.5 py-2.5 text-xs font-bold text-gray-700 focus:bg-white focus:ring-2 focus:ring-purple-200 transition-all">
                        <option value="">Semua Kategori ({{ $categories->count() }})</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Reset Button -->
                <button type="button" id="btnReset"
                    class="px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-2xl text-xs font-black transition-colors shrink-0 flex items-center gap-1.5"
                    title="Reset Filter">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Reset</span>
                </button>
            </div>

            <!-- Table Responsive Wrapper (Borderless) -->
            <div class="overflow-x-auto p-4 pt-0">
                <table id="violationsTable" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="w-10 text-center !p-2" data-orderable="false">
                                <input type="checkbox" id="selectAllDesktop" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                            </th>
                            <th class="w-12 text-center" data-orderable="false">No</th>
                            <th>Siswa</th>
                            <th>Kategori Pelanggaran</th>
                            <th>Tanggal</th>
                            <th class="text-center">Poin</th>
                            <th class="text-right" data-orderable="false">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($violations as $index => $v)
                            <tr>
                                <td class="text-center !p-2">
                                    <input type="checkbox" name="selected_ids[]" value="{{ $v->id }}" class="row-checkbox w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                                </td>
                                <td class="text-center font-bold text-gray-400 text-xs">{{ $index + 1 }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 font-black text-xs">
                                            {{ strtoupper(substr($v->student->full_name ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('violations.show', $v) }}" class="font-extrabold text-gray-900 hover:text-purple-600 transition-colors block text-xs">
                                                {{ $v->student->full_name ?? '-' }}
                                            </a>
                                            <span class="text-[10px] text-gray-400 font-semibold">
                                                Kelas {{ $v->student->classRoom->name ?? '?' }} &bull; NIS: {{ $v->student->nis ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-gray-800 text-xs">{{ $v->category->name ?? '-' }}</span>
                                        @if(isset($v->category->code))
                                            <span class="px-2 py-0.5 rounded-lg bg-gray-100 text-gray-600 text-[10px] font-mono font-bold">{{ $v->category->code }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="text-xs font-bold text-gray-700">
                                        {{ \Carbon\Carbon::parse($v->date)->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-2.5 py-1 rounded-xl text-xs font-black">
                                        -{{ $v->point_deducted ?? 0 }} pts
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('violations.show', $v) }}" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-colors" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                        <a href="{{ route('violations.edit', $v) }}" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-purple-50 hover:text-purple-600 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <button type="button" onclick="confirmDeleteViolation('{{ route('violations.destroy', $v->id) }}', '{{ addslashes($v->student->full_name ?? 'Siswa') }}')" class="w-8 h-8 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Floating Bulk Action Bar -->
        <div id="bulkActionBar" class="hidden fixed bottom-8 left-1/2 -translate-x-1/2 bg-slate-900/95 backdrop-blur-md text-white px-6 py-4 rounded-3xl shadow-2xl flex items-center gap-4 z-50 animate__animated">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></span>
                <span class="text-xs font-bold text-gray-200">
                    <span id="selectedCount" class="font-black text-purple-400 text-sm">0</span> Pelanggaran Terpilih
                </span>
            </div>
            <div class="w-px h-5 bg-slate-700"></div>
            <form id="bulk-delete-form-desktop" action="{{ route('violations.bulk-delete') }}" method="POST" class="m-0">
                @csrf
                <button type="button" id="btnBulkDeleteDesktop" class="text-red-400 hover:text-red-300 font-black text-xs transition-colors flex items-center gap-1.5 bg-red-500/10 hover:bg-red-500/20 px-3.5 py-1.5 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Hapus Terpilih
                </button>
            </form>
        </div>

        <!-- Single Delete Form -->
        <form id="single-delete-form" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>

    </div>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        let table;

        $(document).ready(function () {
            table = $('#violationsTable').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [[4, 'desc']], // Sort by Tanggal default
                language: {
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ pelanggaran",
                    infoEmpty: "Menampilkan 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    lengthMenu: "Tampilkan _MENU_",
                    zeroRecords: "Tidak ada pelanggaran yang sesuai",
                    paginate: {
                        previous: "&lsaquo;",
                        next: "&rsaquo;"
                    }
                },
                dom: '<"top">rt<"p-4 bg-white flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-100"<"flex items-center gap-4"li>p><"clear">'
            });

            // Live Search
            $('#dt_search').on('keyup input', function () {
                table.search(this.value).draw();
            });

            // Category Filter (Column 3)
            $('#dt_category').on('change', function () {
                table.column(3).search(this.value).draw();
            });

            // Reset Filter
            $('#btnReset').on('click', function () {
                $('#dt_search').val('');
                $('#dt_category').val('');
                table.search('').columns().search('').draw();
            });

            // Checkbox Bulk Actions
            $('#selectAllDesktop').on('change', function () {
                $('.row-checkbox').prop('checked', this.checked);
                updateBulkBar();
            });

            $(document).on('change', '.row-checkbox', function () {
                updateBulkBar();
            });

            function updateBulkBar() {
                const checkedCount = $('.row-checkbox:checked').length;
                $('#selectedCount').text(checkedCount);
                if (checkedCount > 0) {
                    $('#bulkActionBar').removeClass('hidden');
                } else {
                    $('#bulkActionBar').addClass('hidden');
                    $('#selectAllDesktop').prop('checked', false);
                }
            }

            // Bulk Delete Action
            $('#btnBulkDeleteDesktop').on('click', function () {
                const ids = $('.row-checkbox:checked').map(function () {
                    return this.value;
                }).get();

                Swal.fire({
                    title: 'Hapus ' + ids.length + ' Pelanggaran?',
                    html: `Apakah Anda yakin ingin menghapus <b>${ids.length}</b> data pelanggaran terpilih?<br><span class="text-xs text-red-500 font-bold mt-1 block">Tindakan ini tidak dapat dibatalkan.</span>`,
                    icon: 'warning',
                    position: 'bottom',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#f3f4f6',
                    confirmButtonText: 'Ya, Hapus Semua',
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
                        const form = document.getElementById('bulk-delete-form-desktop');
                        // Clear previous hidden inputs
                        $(form).find('input[name="ids[]"]').remove();
                        ids.forEach(id => {
                            $(form).append(`<input type="hidden" name="ids[]" value="${id}">`);
                        });
                        form.submit();
                    }
                });
            });
        });

        function confirmDeleteViolation(url, studentName) {
            Swal.fire({
                title: 'Hapus Catatan Pelanggaran?',
                html: `Apakah Anda yakin ingin menghapus catatan pelanggaran siswa <b>${studentName}</b>?<br><span class="text-xs text-red-500 font-bold mt-1 block">Data yang dihapus tidak dapat dikembalikan.</span>`,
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
    </script>
    @endpush
</x-app-layout>
