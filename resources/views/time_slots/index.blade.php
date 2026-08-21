<x-app-layout>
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
        table.dataTable tbody td p,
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

    <div class="p-5 pt-4 relative">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('master') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-slate-600 hover:border-slate-300 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Sesi Waktu Pembelajaran</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Kelola jam pelajaran dan waktu istirahat</p>
            </div>
            <a href="{{ route('time-slots.create') }}" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center shadow-md shadow-slate-500/30 text-white hover:bg-slate-900 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-green-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        <!-- Floating Bulk Action Bar -->
        <div id="bulkActionBar" class="hidden fixed bottom-8 left-1/2 -translate-x-1/2 bg-slate-900 text-white px-6 py-4 rounded-3xl shadow-2xl flex items-center gap-4 z-50">
            <span class="text-sm font-bold"><span id="selectedCount">0</span> Item Terpilih</span>
            <div class="w-px h-5 bg-slate-700"></div>
            <button type="button" id="btnBulkDelete" class="text-red-400 hover:text-red-300 font-black text-sm transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                Hapus
            </button>
        </div>

        <!-- Desktop DataTable View -->
        <div class="hidden lg:block bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8 p-6">
            <table id="timeSlotsTable" class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th class="w-10 text-center">
                            <input type="checkbox" id="selectAllDesktop" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                        </th>
                        <th>Urutan</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Label & Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Populated via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Mobile List View -->
        <div class="lg:hidden bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            <!-- Mobile Select All -->
            @if($timeSlots->count() > 0)
            <div class="p-4 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
                <input type="checkbox" id="selectAllMobile" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                <label for="selectAllMobile" class="text-xs font-black text-gray-700 uppercase tracking-wider cursor-pointer">Pilih Semua</label>
            </div>
            @endif

            @forelse($timeSlots as $index => $slot)
                <div class="flex items-center justify-between p-4 {{ $index % 2 == 0 ? 'bg-white' : 'bg-slate-50' }} border-b border-gray-200 last:border-0 relative hover:bg-slate-100 transition-colors">
                    
                    <div class="flex items-center gap-3 z-10 mr-2">
                        <input type="checkbox" value="{{ $slot->id }}" class="slot-checkbox w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 cursor-pointer">
                    </div>

                    <!-- Info -->
                    <div class="flex items-center gap-4 flex-1 min-w-0 pr-4" onclick="document.querySelector('input[value={{ $slot->id }}]').click()">
                        <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0 font-black text-sm">
                            {{ $slot->sequence }}
                        </div>
                        <div class="w-16 h-12 rounded-xl {{ $slot->is_break ? 'bg-orange-100 text-orange-600' : 'bg-slate-200 text-slate-700' }} flex flex-col items-center justify-center shrink-0">
                            <span class="text-xs font-black">{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}</span>
                            <div class="w-6 border-t {{ $slot->is_break ? 'border-orange-300' : 'border-slate-400' }} my-0.5"></div>
                            <span class="text-[10px] font-bold">{{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-[13px] font-black text-gray-900 truncate">
                                {{ $slot->label ?? 'Sesi Pelajaran' }}
                            </h4>
                            @if($slot->is_break)
                                <span class="inline-block mt-1 px-2 py-0.5 bg-orange-100 text-orange-600 text-[9px] uppercase font-bold rounded-md">Waktu Istirahat</span>
                            @else
                                <span class="inline-block mt-1 px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] uppercase font-bold rounded-md">Jam Aktif KBM</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center gap-1 relative z-10">
                        <a href="{{ route('time-slots.edit', $slot) }}" class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:bg-slate-200 hover:text-slate-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-sm font-black text-gray-900 mb-1">Belum Ada Sesi Waktu</h3>
                    <p class="text-xs font-bold text-gray-500 mb-4">Mulai dengan menambahkan jam pertama masuk sekolah.</p>
                </div>
            @endforelse
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            let selectedIds = new Set();
            let table = null;

            // Remove old instance from DataTables cache ONLY if it's detached from DOM
            if ($.fn.dataTable && $.fn.dataTable.settings) {
                for (let i = $.fn.dataTable.settings.length - 1; i >= 0; i--) {
                    let s = $.fn.dataTable.settings[i];
                    if (s.nTable.id === 'timeSlotsTable' && !document.body.contains(s.nTable)) {
                        $.fn.dataTable.settings.splice(i, 1);
                    }
                }
            }

            // Initialize DataTable only on Desktop
            if (window.innerWidth >= 1024) {
                table = $('#timeSlotsTable').DataTable({
                    retrieve: true,
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('time-slots.data') }}",
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                    },
                    columnDefs: [
                        { orderable: false, targets: [0, 5] },
                        { className: "text-center", targets: [0, 1] }
                    ],
                    order: [[1, 'asc']], // Order by sequence default
                    drawCallback: function() {
                        // Restore checked state after page change
                        $('.slot-checkbox').each(function() {
                            if (selectedIds.has($(this).val())) {
                                $(this).prop('checked', true);
                            }
                        });
                        updateBulkActionVisibility();
                    }
                });
            }

            function updateBulkActionVisibility() {
                const count = selectedIds.size;
                $('#selectedCount').text(count);
                if (count > 0) {
                    $('#bulkActionBar').removeClass('hidden').addClass('animate__animated animate__fadeInUp');
                } else {
                    $('#bulkActionBar').addClass('hidden').removeClass('animate__fadeInUp');
                }
            }

            // Handle Checkbox Change (both mobile and desktop)
            $(document).on('change', '.slot-checkbox', function() {
                if(this.checked) {
                    selectedIds.add(this.value);
                } else {
                    selectedIds.delete(this.value);
                }
                updateBulkActionVisibility();
            });

            // Handle Desktop Select All
            $('#selectAllDesktop').on('change', function() {
                let isChecked = this.checked;
                $('.slot-checkbox').each(function() {
                    $(this).prop('checked', isChecked);
                    if(isChecked) {
                        selectedIds.add(this.value);
                    } else {
                        selectedIds.delete(this.value);
                    }
                });
                updateBulkActionVisibility();
            });

            // Handle Mobile Select All
            $('#selectAllMobile').on('change', function() {
                let isChecked = this.checked;
                $('.slot-checkbox').each(function() {
                    $(this).prop('checked', isChecked);
                    if(isChecked) {
                        selectedIds.add(this.value);
                    } else {
                        selectedIds.delete(this.value);
                    }
                });
                updateBulkActionVisibility();
            });

            // Handle Bulk Delete Submit
            $('#btnBulkDelete').on('click', function() {
                Swal.fire({
                    title: 'Hapus ' + selectedIds.size + ' Sesi?',
                    text: "Sesi yang dihapus tidak dapat dikembalikan.",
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
                        // AJAX Delete
                        $.ajax({
                            url: "{{ route('time-slots.bulk-delete') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                ids: Array.from(selectedIds)
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#9333ea',
                                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-black text-sm' }
                                }).then(() => {
                                    selectedIds.clear();
                                    updateBulkActionVisibility();
                                    if(table) {
                                        table.ajax.reload(null, false);
                                    } else {
                                        location.reload();
                                    }
                                });
                            },
                            error: function(xhr) {
                                Swal.fire('Error', 'Terjadi kesalahan saat menghapus data.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
