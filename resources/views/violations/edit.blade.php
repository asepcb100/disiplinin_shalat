<x-app-layout>
    <div class="p-5 pt-4" x-data="imageUploader()">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('violations.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Pelanggaran</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Ubah Catatan Pelanggaran</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('violations.update', $violation) }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-ref="form">
                    @csrf
                    @method('PUT')

                    <!-- Student Info (read-only) -->
                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                                <span class="text-blue-700 font-black text-lg">{{ strtoupper(substr($violation->student->full_name ?? '?', 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-900">{{ $violation->student->full_name ?? '-' }}</p>
                                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Poin: <span class="text-red-600">-{{ $violation->point_deducted }}</span></p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Kategori Pelanggaran <span class="text-red-500">*</span></label>
                        <select name="violation_category_id" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('violation_category_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('violation_category_id', $violation->violation_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }} ({{ ucfirst($category->severity) }}) — {{ $category->point_value }} pts</option>
                            @endforeach
                        </select>
                        @error('violation_category_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Kejadian <span class="text-red-500">*</span></label>
                            <input type="date" name="date" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('date') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" value="{{ old('date', $violation->date->format('Y-m-d')) }}" required>
                            @error('date')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('status') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required>
                                <option value="tercatat" {{ old('status', $violation->status) === 'tercatat' ? 'selected' : '' }}>Tercatat</option>
                                <option value="diverifikasi" {{ old('status', $violation->status) === 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                                <option value="ditindaklanjuti" {{ old('status', $violation->status) === 'ditindaklanjuti' ? 'selected' : '' }}>Ditindaklanjuti</option>
                            </select>
                            @error('status')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3" placeholder="Deskripsikan kronologi pelanggaran..." class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none @error('description') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">{{ old('description', $violation->description) }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Existing Images -->
                    <div x-data="existingImages(@js($violation->images->map(fn($img) => ['id' => $img->id, 'url' => Storage::disk('public')->url($img->image_path)])->values()->all()))">
                        <template x-if="existing.length > 0 || files.length > 0">
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Bukti Foto</label>
                                <div class="flex flex-wrap gap-3">
                                    <!-- Existing images -->
                                    <template x-for="(img, index) in existing" :key="img.id">
                                        <div class="relative w-20 h-20 rounded-xl overflow-hidden border border-gray-200 group">
                                            <img :src="img.url" class="w-full h-full object-cover" alt="Bukti">
                                            <button type="button" @click="existing.splice(index, 1)" class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                            <div class="absolute bottom-0 inset-x-0 bg-black/40 px-1 py-0.5">
                                                <p class="text-[8px] font-bold text-white">Existing</p>
                                            </div>
                                        </div>
                                    </template>
                                    <!-- New images -->
                                    <template x-for="(file, index) in files" :key="index">
                                        <div class="relative w-20 h-20 rounded-xl overflow-hidden border border-gray-200 group">
                                            <img :src="file.preview" class="w-full h-full object-cover" alt="Preview">
                                            <button type="button" @click="removeFile(index)" class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                            <div class="absolute bottom-0 inset-x-0 bg-black/40 px-1 py-0.5">
                                                <p class="text-[8px] font-bold text-white truncate" x-text="file.name"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <!-- Delete existing image IDs -->
                                <template x-for="img in existing" :key="'del-'+img.id">
                                    <input type="hidden" name="delete_images[]" :value="img.id">
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- Add More Images -->
                    <div>
                        <div @click="$refs.fileInput.click()" class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center cursor-pointer hover:border-purple-300 hover:bg-purple-50/30 transition-all">
                            <input type="file" x-ref="fileInput" @change="addFiles($event)" multiple accept="image/*" class="hidden">
                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <p class="text-xs font-bold text-gray-500">Klik untuk menambah foto baru</p>
                            <p class="text-[10px] font-bold text-gray-400 mt-1">Bisa pilih lebih dari 1 foto (Maks. 2MB/file)</p>
                        </div>
                        @error('images')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-purple-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('violations.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function existingImages(existing) {
            return { existing };
        }

        function imageUploader() {
            return {
                files: [],
                addFiles(event) {
                    const newFiles = Array.from(event.target.files);
                    newFiles.forEach(file => {
                        if (!file.type.startsWith('image/')) return;
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.files.push({ name: file.name, file: file, preview: e.target.result });
                        };
                        reader.readAsDataURL(file);
                    });
                    event.target.value = '';
                },
                removeFile(index) {
                    this.files.splice(index, 1);
                    this.syncFiles();
                },
                syncFiles() {
                    const dt = new DataTransfer();
                    this.files.forEach(f => dt.items.add(f.file));
                    this.$refs.fileInput.files = dt.files;
                }
            };
        }
    </script>
</x-app-layout>
