<x-app-layout>
    @if(isset($previewRows))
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
                font-weight: 700 !important;
                font-size: 11px !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: #f5f3ff !important;
                border-color: #ddd6fe !important;
                color: #7c3aed !important;
            }

            /* Table Styling - Compact, Borders, Zebra matching Laporan */
            table.dataTable {
                border-collapse: collapse !important;
                font-size: 12px !important;
                width: 100% !important;
            }
            table.dataTable thead th, 
            table.dataTable tbody td {
                padding: 0.65rem 0.75rem !important;
                border: 1px solid #f1f5f9 !important;
                vertical-align: middle;
                font-size: 12px !important;
            }
            table.dataTable thead th {
                background-color: #f8fafc !important;
                border-bottom: 2px solid #e2e8f0 !important;
                color: #475569 !important;
                font-size: 11px !important;
                font-weight: 800 !important;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                font-size: 12px !important;
                font-weight: 600 !important;
                color: #64748b !important;
            }
            table.dataTable.no-footer {
                border-bottom: 1px solid #e2e8f0 !important;
            }
            table.dataTable tbody tr {
                transition: background-color 0.15s ease;
            }
            table.dataTable tbody tr:nth-child(odd) {
                background-color: #ffffff !important;
            }
            table.dataTable tbody tr:nth-child(even) {
                background-color: #f8fafc !important;
            }
            table.dataTable tbody tr:hover {
                background-color: #f5f3ff !important;
            }
        </style>
        @endpush
    @endif

    <div class="p-5 pt-4" x-data="teacherUpload()">

        {{-- Header --}}
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('teachers.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Import Data Guru</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Unggah file Excel untuk import massal</p>
            </div>
            <a href="{{ route('teachers.upload.template') }}"
                class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-black text-purple-600 hover:bg-purple-50 hover:border-purple-200 transition-colors shadow-sm shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Template
            </a>
        </div>

        @if(session('error'))
            <div class="bg-red-50 text-red-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-red-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-red-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <div class="space-y-0.5">
                    @foreach($errors->all() as $err)
                        <p>{{ $err }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        @if(!isset($previewRows))
            {{-- Upload Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden relative">
                {{-- Instructions --}}
                <div class="p-5 border-b border-gray-50">
                    <h3 class="text-sm font-black text-gray-900 mb-3 flex items-center gap-2">
                        <div class="w-1 h-4 bg-purple-600 rounded-full"></div>
                        Panduan Import
                    </h3>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-purple-50 rounded-2xl p-3">
                            <p class="text-[10px] font-black text-purple-700 uppercase tracking-wider mb-1">Kolom Wajib</p>
                            <ul class="space-y-0.5">
                                <li class="text-[11px] font-bold text-purple-600 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-purple-400 rounded-full"></div> Nama Lengkap
                                </li>
                                <li class="text-[11px] font-bold text-purple-600 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-purple-400 rounded-full"></div> Alamat Email
                                </li>
                                <li class="text-[11px] font-bold text-purple-600 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-purple-400 rounded-full"></div> Password
                                </li>
                                <li class="text-[11px] font-bold text-purple-600 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-purple-400 rounded-full"></div> Max Hours Per Week
                                </li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 rounded-2xl p-3">
                            <p class="text-[10px] font-black text-gray-600 uppercase tracking-wider mb-1">Kolom Opsional</p>
                            <ul class="space-y-0.5">
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> Employee Number (NIP)
                                </li>
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> Specialization
                                </li>
                            </ul>
                        </div>
                    </div>
                    <p class="text-[10px] font-bold text-gray-400 mt-3">
                        Format: <span class="text-gray-600">.xlsx, .xls, .csv</span> &bull; Maks: <span class="text-gray-600">20 MB</span>
                    </p>
                </div>

                {{-- Upload Zone --}}
                <div class="p-5">
                    <form action="{{ route('teachers.upload.preview') }}" method="POST" enctype="multipart/form-data" id="upload-form" @submit="submitUpload($event)">
                        @csrf
                        <div
                            class="relative border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center transition-all duration-200 cursor-pointer hover:border-purple-400 hover:bg-purple-50/50"
                            :class="{ 'border-purple-500 bg-purple-50': isDragging, 'pointer-events-none opacity-60': isUploading }"
                            @dragover.prevent="if(!isUploading) isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop($event)"
                            @click="if(!isUploading) $refs.fileInput.click()">

                            <input type="file" name="file" id="file-input" x-ref="fileInput" accept=".xlsx,.xls,.csv"
                                class="hidden" @change="handleFileChange($event)">

                            <div x-show="!selectedFile" class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-gray-700">Klik atau seret file ke sini</p>
                                    <p class="text-[11px] font-bold text-gray-400 mt-1">xlsx, xls, atau csv</p>
                                </div>
                            </div>

                            <div x-show="selectedFile" class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-gray-700" x-text="selectedFile?.name"></p>
                                    <p class="text-[11px] font-bold text-green-500 mt-1">File siap diunggah</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" x-show="selectedFile"
                            class="w-full mt-4 py-3.5 bg-purple-600 text-white rounded-2xl text-sm font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30 flex items-center justify-center gap-2">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Preview Data
                            </span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Fullscreen Loading Overlay during file upload --}}
            <div x-show="isUploading" style="display: none;" 
                class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 backdrop-blur-xs transition-opacity"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100">
                <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-sm w-full mx-4 shadow-2xl border border-gray-100 text-center flex flex-col items-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mb-4 relative">
                        <svg class="w-8 h-8 animate-spin text-purple-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <h3 class="text-base font-black text-gray-900">Mengunggah & Membaca Data Guru...</h3>
                    <p class="text-xs font-bold text-gray-500 mt-1.5 leading-relaxed">Sistem sedang membaca dan memvalidasi data guru dari file Excel Anda. Mohon tunggu, jangan tutup halaman ini.</p>
                    <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden mt-5">
                        <div class="bg-purple-600 h-full w-full rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>

        @else
            {{-- Preview Section --}}
            <div>

                {{-- Stats Bar --}}
                <div class="grid grid-cols-3 gap-3 mb-5">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-gray-100 text-center">
                        <p class="text-2xl font-black text-gray-900" id="stat-total-rows">{{ count($previewRows) }}</p>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-0.5">Total Baris</p>
                    </div>
                    <div class="bg-green-50 rounded-2xl p-3.5 shadow-sm border border-green-100 text-center">
                        <p class="text-2xl font-black text-green-600" id="stat-valid-rows">{{ count($previewRows) - count($previewErrors) }}</p>
                        <p class="text-[10px] font-black text-green-500 uppercase tracking-wider mt-0.5">Valid</p>
                    </div>
                    <div class="bg-red-50 rounded-2xl p-3.5 shadow-sm border border-red-100 text-center">
                        <p class="text-2xl font-black text-red-600" id="stat-error-rows">{{ count($previewErrors) }}</p>
                        <p class="text-[10px] font-black text-red-500 uppercase tracking-wider mt-0.5">Error</p>
                    </div>
                </div>

                {{-- Petunjuk Geser / Drag Tabel --}}
                <div class="mb-4 px-4 py-3 bg-purple-50/80 border border-purple-200/80 rounded-2xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-purple-900 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-purple-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-purple-600/20">
                            <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-black text-gray-900 text-xs flex items-center gap-1.5">
                                <span>Petunjuk Navigasi Tabel</span>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700">Drag to Scroll</span>
                            </p>
                            <p class="text-[11px] font-medium text-gray-600 mt-0.5">
                                Arahkan mouse ke tabel (ikon tangan muncul), lalu <span class="font-bold text-purple-700">klik & tahan mouse kemudian geser ke kiri atau kanan</span> untuk melihat seluruh kolom data preview.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] font-bold text-purple-700 bg-white/90 border border-purple-200 px-3 py-1.5 rounded-xl shadow-xs shrink-0 self-end sm:self-auto">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                        <span>Geser Kiri / Kanan Aktif</span>
                    </div>
                </div>

                {{-- Preview Table Container --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-5">
                    <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 bg-gradient-to-r from-gray-50 to-white">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 tracking-tight flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-purple-600"></span>
                                Preview Data Guru
                            </h3>
                            <p class="text-xs text-gray-500 font-medium mt-0.5">
                                File: <span class="font-bold text-gray-700">{{ $previewFileName }}</span> &middot; Total Ditampilkan: <span class="font-bold text-gray-700" id="stat-badge-rows">{{ count($previewRows) }} Guru</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="hidden md:inline-flex items-center gap-1 text-[11px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg border border-gray-200">
                                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" /></svg>
                                Hover & Geser
                            </span>
                            <a href="{{ route('teachers.upload') }}"
                                class="text-[11px] font-black text-purple-600 hover:text-purple-700 bg-white border border-gray-200 px-3 py-1 rounded-lg shrink-0 transition-colors shadow-xs">
                                Ganti File
                            </a>
                        </div>
                    </div>

                    {{-- Drag to Scroll Table Wrapper with Alpine.js --}}
                    <div 
                        x-data="{
                            isDown: false,
                            startX: 0,
                            scrollLeft: 0,
                            startDragging(e) {
                                if (e.target.closest('button, a, input, select')) return;
                                this.isDown = true;
                                this.startX = e.pageX - this.$el.offsetLeft;
                                this.scrollLeft = this.$el.scrollLeft;
                            },
                            stopDragging() {
                                this.isDown = false;
                            },
                            drag(e) {
                                if (!this.isDown) return;
                                e.preventDefault();
                                const x = e.pageX - this.$el.offsetLeft;
                                const walk = (x - this.startX) * 1.5;
                                this.$el.scrollLeft = this.scrollLeft - walk;
                            }
                        }"
                        @mousedown="startDragging($event)"
                        @mouseleave="stopDragging()"
                        @mouseup="stopDragging()"
                        @mousemove="drag($event)"
                        :class="isDown ? 'cursor-grabbing select-none' : 'cursor-grab'"
                        class="overflow-x-auto select-none transition-colors p-4"
                        title="Klik dan tahan untuk menggeser tabel"
                        id="preview-table-container"
                    >
                        <table id="previewTable" class="w-full text-sm text-left min-w-[850px]">
                            <thead>
                                <tr>
                                    <th class="w-20 text-left">#</th>
                                    @foreach($previewHeader as $col)
                                        <th class="whitespace-nowrap">{{ $col }}</th>
                                    @endforeach
                                    <th class="w-24 text-center whitespace-nowrap">Status</th>
                                    <th class="w-16 text-center whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Warning if errors exist --}}
                <div id="preview-error-warning" class="{{ count($previewErrors) > 0 ? '' : 'hidden' }} bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-5 flex items-start gap-3">
                    <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-black text-amber-800">Terdapat baris dengan error</p>
                        <p class="text-[11px] font-bold text-amber-600 mt-0.5">Hapus baris yang error sebelum mengimpor, atau unggah ulang file yang sudah diperbaiki.</p>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-3">
                    <a href="{{ route('teachers.upload') }}"
                        class="flex-1 py-3.5 bg-white border border-gray-200 text-gray-700 rounded-2xl text-sm font-black hover:bg-gray-50 transition-colors text-center shadow-sm">
                        Batal
                    </a>

                    <form action="{{ route('teachers.upload.import') }}" method="POST" class="flex-1 m-0" id="import-form">
                        @csrf
                        <input type="hidden" name="preview_token" value="{{ $previewToken }}">
                        <input type="hidden" name="removed_indices" value="[]" id="removed-indices-input">
                        <button type="button"
                            id="btn-confirm-import"
                            onclick="confirmImport()"
                            {{ (count($previewRows) === 0 || count($previewErrors) > 0) ? 'disabled' : '' }}
                            class="w-full py-3.5 bg-purple-600 text-white rounded-2xl text-sm font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            <span id="import-btn-text">Import {{ count($previewRows) }} Guru</span>
                        </button>
                    </form>
                </div>

            </div>
        @endif

    </div>

    <script>
        function teacherUpload() {
            return {
                isDragging: false,
                isUploading: false,
                selectedFile: null,

                handleFileChange(event) {
                    this.selectedFile = event.target.files[0] || null;
                },

                handleDrop(event) {
                    if (this.isUploading) return;
                    this.isDragging = false;
                    const file = event.dataTransfer.files[0];
                    if (file) {
                        this.selectedFile = file;
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        this.$refs.fileInput.files = dt.files;
                    }
                },

                submitUpload(event) {
                    if (this.isUploading) {
                        event.preventDefault();
                        return;
                    }
                    if (!this.selectedFile) {
                        event.preventDefault();
                        return;
                    }

                    // Pastikan file input terisi
                    if (this.$refs.fileInput && (!this.$refs.fileInput.files || this.$refs.fileInput.files.length === 0)) {
                        try {
                            const dt = new DataTransfer();
                            dt.items.add(this.selectedFile);
                            this.$refs.fileInput.files = dt.files;
                        } catch (e) {}
                    }

                    setTimeout(() => {
                        this.isUploading = true;
                    }, 50);
                }
            };
        }
    </script>

    @if(isset($previewRows))
        @push('scripts')
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script>
            let removedIndices = [];
            let currentTotalCount = {{ count($previewRows) }};
            let currentErrorCount = {{ count($previewErrors) }};

            function updateStats(total, valid, error) {
                currentTotalCount = total;
                currentErrorCount = error;

                $('#stat-total-rows').text(total);
                $('#stat-valid-rows').text(valid);
                $('#stat-error-rows').text(error);
                $('#stat-badge-rows').text(total + ' Guru');
                $('#import-btn-text').text('Import ' + total + ' Guru');

                const btnImport = document.getElementById('btn-confirm-import');
                if (btnImport) {
                    btnImport.disabled = (total === 0 || error > 0);
                }

                const warningEl = document.getElementById('preview-error-warning');
                if (warningEl) {
                    if (error > 0) {
                        warningEl.classList.remove('hidden');
                    } else {
                        warningEl.classList.add('hidden');
                    }
                }
            }

            window.removePreviewRow = function(origIdx) {
                if (!removedIndices.includes(origIdx)) {
                    removedIndices.push(origIdx);
                }
                document.getElementById('removed-indices-input').value = JSON.stringify(removedIndices);
                if (window.previewTable) {
                    window.previewTable.ajax.reload(null, false);
                }
            };

            let isImportSubmitting = false;

            window.confirmImport = function() {
                if (isImportSubmitting || currentTotalCount === 0 || currentErrorCount > 0) {
                    return;
                }

                Swal.fire({
                    title: 'Import ' + currentTotalCount + ' Guru?',
                    text: 'Data akan langsung disimpan ke sistem.',
                    icon: 'question',
                    position: 'bottom',
                    showCancelButton: true,
                    confirmButtonColor: '#7c3aed',
                    cancelButtonColor: '#f3f4f6',
                    confirmButtonText: 'Ya, Import Sekarang',
                    cancelButtonText: '<span class="text-gray-700">Batal</span>',
                    showClass: { popup: 'animate__animated animate__slideInUp animate__faster' },
                    hideClass: { popup: 'animate__animated animate__slideOutDown animate__faster' },
                    customClass: {
                        popup: 'rounded-t-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                        title: 'text-xl font-black text-gray-900',
                        htmlContainer: 'text-sm font-bold text-gray-500',
                        actions: 'w-full flex-col gap-2 mt-6 px-4',
                        confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-purple-500/30 m-0',
                        cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                    },
                    preConfirm: () => {
                        if (isImportSubmitting) {
                            return false;
                        }
                        isImportSubmitting = true;
                        const confirmBtn = Swal.getConfirmButton();
                        const cancelBtn = Swal.getCancelButton();
                        if (confirmBtn) confirmBtn.disabled = true;
                        if (cancelBtn) cancelBtn.disabled = true;
                        return true;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const btnImport = document.getElementById('btn-confirm-import');
                        if (btnImport) {
                            btnImport.disabled = true;
                        }

                        // Show loading state to prevent double clicking/submission
                        Swal.fire({
                            title: 'Mengimpor Data Guru...',
                            text: 'Mohon tunggu, sistem sedang menyimpan data guru ke database.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        document.getElementById('removed-indices-input').value = JSON.stringify(removedIndices);
                        document.getElementById('import-form').submit();
                    } else {
                        isImportSubmitting = false;
                    }
                });
            };

            $(document).ready(function() {
                if ($('#previewTable').length) {
                    window.previewTable = $('#previewTable').DataTable({
                        processing: true,
                        serverSide: true,
                        pageLength: 20,
                        lengthMenu: [[10, 20, 50, 100], [10, 20, 50, 100]],
                        ajax: {
                            url: "{{ route('teachers.upload.preview.data') }}",
                            type: "POST",
                            data: function(d) {
                                d._token = '{{ csrf_token() }}';
                                d.preview_token = '{{ $previewToken }}';
                                d.removed_indices = JSON.stringify(removedIndices);
                            }
                        },
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                        },
                        columnDefs: [
                            { orderable: false, targets: [0, {{ count($previewHeader) + 1 }}, {{ count($previewHeader) + 2 }}] },
                            { className: "text-center", targets: [{{ count($previewHeader) + 1 }}, {{ count($previewHeader) + 2 }}] }
                        ],
                        dom: '<"flex flex-wrap items-center justify-between mb-4 gap-3"<"flex items-center gap-2"l><"relative"f>>rt<"flex flex-wrap items-center justify-between mt-4 gap-3"<"text-xs font-bold text-gray-500"i><"mt-2 md:mt-0"p>>',
                        drawCallback: function(settings) {
                            let json = settings.json;
                            if (json) {
                                updateStats(json.totalCount, json.validCount, json.errorCount);
                            }
                        }
                    });
                }
            });
        </script>
        @endpush
    @endif
</x-app-layout>
