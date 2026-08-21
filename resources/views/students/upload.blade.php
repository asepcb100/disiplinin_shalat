<x-app-layout>
    <div class="p-5 pt-4" x-data="studentUpload()">

        {{-- Header --}}
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('students.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Import Data Siswa</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Unggah file Excel untuk import massal</p>
            </div>
            <a href="{{ route('students.upload.template') }}"
                class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-black text-orange-600 hover:bg-orange-50 hover:border-orange-200 transition-colors shadow-sm shrink-0">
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

        @if(!isset($previewRows))
            {{-- Upload Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                {{-- Instructions --}}
                <div class="p-5 border-b border-gray-50">
                    <h3 class="text-sm font-black text-gray-900 mb-3 flex items-center gap-2">
                        <div class="w-1 h-4 bg-orange-500 rounded-full"></div>
                        Panduan Import
                    </h3>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="bg-orange-50 rounded-2xl p-3">
                            <p class="text-[10px] font-black text-orange-700 uppercase tracking-wider mb-1">Kolom Wajib</p>
                            <ul class="space-y-0.5">
                                <li class="text-[11px] font-bold text-orange-600 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-orange-400 rounded-full"></div> NIS
                                </li>
                                <li class="text-[11px] font-bold text-orange-600 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-orange-400 rounded-full"></div> Nama Lengkap
                                </li>
                                <li class="text-[11px] font-bold text-orange-600 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-orange-400 rounded-full"></div> Jenis Kelamin
                                </li>
                            </ul>
                        </div>
                        <div class="bg-gray-50 rounded-2xl p-3">
                            <p class="text-[10px] font-black text-gray-600 uppercase tracking-wider mb-1">Kolom Opsional</p>
                            <ul class="space-y-0.5">
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> NISN
                                </li>
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> Tanggal Lahir
                                </li>
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> Kelas
                                </li>
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> RFID UID
                                </li>
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> Jenis Absensi
                                </li>
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> Nama Orang Tua
                                </li>
                                <li class="text-[11px] font-bold text-gray-500 flex items-center gap-1.5">
                                    <div class="w-1 h-1 bg-gray-300 rounded-full"></div> No WA Orang Tua
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mt-3 bg-blue-50 rounded-xl px-3 py-2 space-y-1">
                        <p class="text-[10px] font-bold text-blue-700">
                            <span class="font-black">Jenis Kelamin:</span> Gunakan <span class="font-black">male</span> atau <span class="font-black">female</span>
                        </p>
                        <p class="text-[10px] font-bold text-blue-700">
                            <span class="font-black">Jenis Absensi:</span> Gunakan <span class="font-black">full</span>, <span class="font-black">pagi</span>, atau <span class="font-black">sore</span>
                        </p>
                    </div>
                    <p class="text-[10px] font-bold text-gray-400 mt-2">
                        Format: <span class="text-gray-600">.xlsx, .xls, .csv</span> &bull; Maks: <span class="text-gray-600">10 MB</span>
                    </p>
                </div>

                {{-- Upload Zone --}}
                <div class="p-5">
                    <form action="{{ route('students.upload.preview') }}" method="POST" enctype="multipart/form-data" id="upload-form">
                        @csrf
                        <div
                            class="relative border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center transition-all duration-200 cursor-pointer hover:border-orange-400 hover:bg-orange-50/50"
                            :class="{ 'border-orange-500 bg-orange-50': isDragging }"
                            @dragover.prevent="isDragging = true"
                            @dragleave.prevent="isDragging = false"
                            @drop.prevent="handleDrop($event)"
                            @click="$refs.fileInput.click()">

                            <input type="file" name="file" id="file-input" x-ref="fileInput" accept=".xlsx,.xls,.csv"
                                class="hidden" @change="handleFileChange($event)">

                            <div x-show="!selectedFile" class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center">
                                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            class="w-full mt-4 py-3.5 bg-orange-500 text-white rounded-2xl text-sm font-black hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/30 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Preview Data
                        </button>
                    </form>
                </div>
            </div>

        @else
            {{-- Preview Section --}}
            <div x-data="{ rows: {{ json_encode(array_values($previewRows)) }}.map((r, i) => ({ ...r, _orig_idx: i })), errors: {{ json_encode($previewErrors) }}, removedIndices: [] }">

                {{-- Stats Bar --}}
                <div class="grid grid-cols-3 gap-3 mb-5">
                    <div class="bg-white rounded-2xl p-3.5 shadow-sm border border-gray-100 text-center">
                        <p class="text-2xl font-black text-gray-900" x-text="rows.length">{{ count($previewRows) }}</p>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-0.5">Total Baris</p>
                    </div>
                    <div class="bg-green-50 rounded-2xl p-3.5 shadow-sm border border-green-100 text-center">
                        <p class="text-2xl font-black text-green-600" x-text="rows.filter((_,i) => !errors[i]).length">{{ count($previewRows) - count($previewErrors) }}</p>
                        <p class="text-[10px] font-black text-green-500 uppercase tracking-wider mt-0.5">Valid</p>
                    </div>
                    <div class="bg-red-50 rounded-2xl p-3.5 shadow-sm border border-red-100 text-center">
                        <p class="text-2xl font-black text-red-600" x-text="Object.keys(errors).filter(k => rows[k] !== undefined).length">{{ count($previewErrors) }}</p>
                        <p class="text-[10px] font-black text-red-500 uppercase tracking-wider mt-0.5">Error</p>
                    </div>
                </div>

                {{-- File Info --}}
                <div class="bg-white rounded-2xl p-3.5 mb-4 shadow-sm border border-gray-100 flex items-center gap-3">
                    <div class="w-9 h-9 bg-orange-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-black text-gray-800 truncate">{{ $previewFileName }}</p>
                        <p class="text-[10px] font-bold text-gray-400">{{ count($previewRows) }} baris data ditemukan</p>
                    </div>
                    <a href="{{ route('students.upload') }}"
                        class="text-[11px] font-black text-orange-500 hover:text-orange-600 shrink-0">
                        Ganti File
                    </a>
                </div>

                {{-- Preview Table --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-5">
                    <div class="p-4 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="text-sm font-black text-gray-900 flex items-center gap-2">
                            <div class="w-1 h-4 bg-orange-500 rounded-full"></div>
                            Preview Data
                        </h3>
                        <span class="text-[10px] font-black text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full" x-text="rows.length + ' baris'"></span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px]">
                            <thead>
                                <tr class="bg-gray-50/80">
                                    <th class="px-3 py-2.5 text-[10px] font-black text-gray-500 uppercase tracking-wider text-left w-10">#</th>
                                    @foreach($previewHeader as $col)
                                        <th class="px-3 py-2.5 text-[10px] font-black text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">{{ $col }}</th>
                                    @endforeach
                                    <th class="px-3 py-2.5 text-[10px] font-black text-gray-500 uppercase tracking-wider text-center">Status</th>
                                    <th class="px-3 py-2.5 w-10"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(row, index) in rows" :key="index">
                                    <tr class="border-t border-gray-50 transition-all duration-200"
                                        :class="errors[index] ? 'bg-red-50/50' : 'hover:bg-gray-50/50'">
                                        <td class="px-3 py-2.5 text-[11px] font-bold text-gray-400" x-text="index + 1"></td>
                                        @foreach($previewHeader as $headerKey)
                                            @php $snakeKey = \Illuminate\Support\Str::snake($headerKey); @endphp
                                            <td class="px-3 py-2.5">
                                                <span class="text-[11px] font-bold text-gray-700" x-text="row['{{ $snakeKey }}'] ?? row[Object.keys(row)[{{ $loop->index }}]] ?? '-'"></span>
                                            </td>
                                        @endforeach
                                        <td class="px-3 py-2.5 text-center">
                                            <template x-if="errors[index]">
                                                <div class="flex flex-col items-center gap-1.5 py-1">
                                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-600 rounded-lg text-[10px] font-black">
                                                        <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                                        Error
                                                    </span>
                                                    <div class="text-[10px] font-bold text-red-600 bg-red-50/90 px-2 py-1.5 rounded-lg border border-red-200 text-left w-48 shadow-sm">
                                                        <template x-for="err in errors[index]" :key="err">
                                                            <p class="leading-tight mb-0.5 last:mb-0" x-text="'• ' + err"></p>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="!errors[index]">
                                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-600 rounded-lg text-[10px] font-black">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                    Valid
                                                </span>
                                            </template>
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <button type="button" @click="removeRow(index)"
                                                class="w-7 h-7 bg-red-50 hover:bg-red-100 text-red-400 hover:text-red-600 rounded-lg flex items-center justify-center transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="rows.length === 0">
                                    <td :colspan="{{ count($previewHeader) + 3 }}" class="px-4 py-8 text-center text-sm font-bold text-gray-400">
                                        Semua baris telah dihapus
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Warning if errors exist --}}
                <div x-show="Object.keys(errors).filter(k => rows[k] !== undefined).length > 0"
                    class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-5 flex items-start gap-3">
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
                    <a href="{{ route('students.upload') }}"
                        class="flex-1 py-3.5 bg-white border border-gray-200 text-gray-700 rounded-2xl text-sm font-black hover:bg-gray-50 transition-colors text-center shadow-sm">
                        Batal
                    </a>

                    <form action="{{ route('students.upload.import') }}" method="POST" class="flex-1 m-0" id="import-form">
                        @csrf
                        <input type="hidden" name="preview_token" value="{{ $previewToken }}">
                        <input type="hidden" name="removed_indices" x-bind:value="JSON.stringify(removedIndices)" id="removed-indices-input">
                        <button type="button"
                            @click="confirmImport()"
                            x-bind:disabled="rows.length === 0 || Object.keys(errors).filter(k => rows[k] !== undefined).length > 0"
                            class="w-full py-3.5 bg-orange-500 text-white rounded-2xl text-sm font-black hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/30 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                            </svg>
                            Import <span x-text="rows.length"></span> Siswa
                        </button>
                    </form>
                </div>

            </div>
        @endif

    </div>

    <script>
        function studentUpload() {
            return {
                isDragging: false,
                selectedFile: null,

                handleFileChange(event) {
                    this.selectedFile = event.target.files[0] || null;
                },

                handleDrop(event) {
                    this.isDragging = false;
                    const file = event.dataTransfer.files[0];
                    if (file) {
                        this.selectedFile = file;
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        this.$refs.fileInput.files = dt.files;
                    }
                },

                removeRow(index) {
                    const origIdx = (this.rows[index] && this.rows[index]._orig_idx !== undefined) ? this.rows[index]._orig_idx : index;
                    this.removedIndices.push(origIdx);
                    this.rows.splice(index, 1);

                    // Remap errors to new indices
                    const newErrors = {};
                    Object.keys(this.errors).forEach(k => {
                        const ki = parseInt(k);
                        if (ki < index) {
                            newErrors[ki] = this.errors[k];
                        } else if (ki > index) {
                            newErrors[ki - 1] = this.errors[k];
                        }
                    });
                    this.errors = newErrors;
                },

                confirmImport() {
                    const count = this.rows.length;
                    Swal.fire({
                        title: 'Import ' + count + ' Siswa?',
                        text: 'Data akan langsung disimpan ke sistem.',
                        icon: 'question',
                        position: 'bottom',
                        showCancelButton: true,
                        confirmButtonColor: '#f97316',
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
                            confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-orange-500/30 m-0',
                            cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('removed-indices-input').value = JSON.stringify(this.removedIndices);
                            document.getElementById('import-form').submit();
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>
