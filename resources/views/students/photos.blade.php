<x-app-layout>
    <div class="p-5 pt-4" x-data="photoUpload()">

        {{-- Header --}}
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('students.index') }}"
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Upload Foto Siswa</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Unggah ZIP berisi foto siswa untuk import massal</p>
            </div>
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

        {{-- Result --}}
        @if(session('photo_import_result'))
            @php $result = session('photo_import_result'); @endphp
            @if($result['imported'] > 0)
                <div class="bg-green-50 border border-green-100 rounded-3xl p-5 mb-6">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-black text-green-800">Foto berhasil diproses!</p>
                            <p class="text-[11px] font-bold text-green-600 mt-0.5">File: {{ $result['fileName'] }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mt-4">
                        <div class="bg-white rounded-2xl p-3.5 text-center">
                            <p class="text-2xl font-black text-green-600">{{ $result['imported'] }}</p>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-0.5">Berhasil Diproses</p>
                        </div>
                        <div class="bg-white rounded-2xl p-3.5 text-center">
                            <p class="text-2xl font-black text-amber-500">{{ $result['overwritten'] }}</p>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-wider mt-0.5">Foto Lama Ditimpa</p>
                        </div>
                    </div>
                    @if(($result['unmatchedCount'] ?? 0) > 0 || ($result['invalidCount'] ?? 0) > 0)
                        <div class="mt-4 bg-amber-50 border border-amber-100 rounded-2xl p-4">
                            @if(($result['unmatchedCount'] ?? 0) > 0)
                                <p class="text-[11px] font-black text-amber-800 mb-1.5">{{ $result['unmatchedCount'] }} foto tidak ditemukan siswa-nya (nama file bukan NIS):</p>
                                <div class="flex flex-wrap gap-1.5 mb-2">
                                    @foreach($result['unmatched'] ?? [] as $name)
                                        <span class="text-[10px] font-bold text-amber-700 bg-white px-2 py-1 rounded-lg border border-amber-200">{{ $name }}</span>
                                    @endforeach
                                </div>
                            @endif
                            @if(($result['invalidCount'] ?? 0) > 0)
                                <p class="text-[11px] font-black text-amber-800 mb-1.5">{{ $result['invalidCount'] }} file bukan gambar yang valid:</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($result['invalid'] ?? [] as $name)
                                        <span class="text-[10px] font-bold text-amber-700 bg-white px-2 py-1 rounded-lg border border-amber-200">{{ $name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-red-50 border border-red-100 rounded-3xl p-5 mb-6">
                    <p class="text-sm font-black text-red-700">Tidak ada foto yang diproses.</p>
                    <p class="text-[11px] font-bold text-red-500 mt-0.5">Periksa kembali penamaan file (harus NIS) dan format file.</p>
                </div>
            @endif
        @endif

        {{-- Upload Card --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Instructions --}}
            <div class="p-5 border-b border-gray-50">
                <h3 class="text-sm font-black text-gray-900 mb-3 flex items-center gap-2">
                    <div class="w-1 h-4 bg-orange-500 rounded-full"></div>
                    Cara Pakai
                </h3>
                <div class="grid sm:grid-cols-3 gap-2">
                    <div class="bg-orange-50 rounded-2xl p-3">
                        <p class="text-[10px] font-black text-orange-700 uppercase tracking-wider mb-1">1. Susun Foto</p>
                        <p class="text-[11px] font-bold text-orange-600">Beri nama setiap file foto sesuai <span class="font-black">NIS</span> siswa.
                            Contoh: <span class="font-black">12345.jpg</span></p>
                    </div>
                    <div class="bg-green-50 rounded-2xl p-3">
                        <p class="text-[10px] font-black text-green-700 uppercase tracking-wider mb-1">2. Kompres ke ZIP</p>
                        <p class="text-[11px] font-bold text-green-600">Masukkan semua foto ke dalam satu file <span class="font-black">.zip</span></p>
                    </div>
                    <div class="bg-blue-50 rounded-2xl p-3">
                        <p class="text-[10px] font-black text-blue-700 uppercase tracking-wider mb-1">3. Unggah</p>
                        <p class="text-[11px] font-bold text-blue-600">Upload ZIP di bawah. Foto otomatis terpasang; yang sudah ada <span class="font-black">ditimpa</span>.</p>
                    </div>
                </div>
                <div class="mt-3 bg-amber-50 rounded-xl px-3 py-2 space-y-1">
                    <p class="text-[10px] font-bold text-amber-700">
                        <span class="font-black">Format didukung:</span> .jpg, .jpeg, .png, .webp
                    </p>
                    <p class="text-[10px] font-bold text-amber-700">
                        NIS dengan angka 0 di depan (mis. <span class="font-black">00123</span>) juga otomatis dikenali dari file <span class="font-black">123.jpg</span>
                    </p>
                </div>
                <p class="text-[10px] font-bold text-gray-400 mt-2">
                    Format: <span class="text-gray-600">.zip</span> &bull; Maks: <span class="text-gray-600">100 MB</span>
                </p>
            </div>

            {{-- Upload Zone --}}
            <div class="p-5">
                <form action="{{ route('students.photos.import') }}" method="POST" enctype="multipart/form-data" id="photo-upload-form">
                    @csrf
                    <div
                        class="relative border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center transition-all duration-200 cursor-pointer hover:border-orange-400 hover:bg-orange-50/50"
                        :class="{ 'border-orange-500 bg-orange-50': isDragging }"
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="handleDrop($event)"
                        @click="$refs.fileInput.click()">

                        <input type="file" name="file" id="file-input" x-ref="fileInput" accept=".zip"
                            class="hidden" @change="handleFileChange($event)">

                        <div x-show="!selectedFile" class="flex flex-col items-center gap-3">
                            <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-700">Klik atau seret file ZIP ke sini</p>
                                <p class="text-[11px] font-bold text-gray-400 mt-1">Satu file .zip berisi semua foto siswa</p>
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
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                        </svg>
                        Proses Foto
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        function photoUpload() {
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
                }
            }
        }
    </script>
</x-app-layout>