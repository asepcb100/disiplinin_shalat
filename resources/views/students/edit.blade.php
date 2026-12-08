<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('students.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Siswa</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Perbarui Data Peserta Didik</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')
                    
                    <!-- Kelas -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Penempatan Kelas</label>
                        <select name="class_id" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('class_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <option value="">Belum Ditentukan</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- NIS & NISN -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">NIS <span class="text-red-500">*</span></label>
                            <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('nis') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('nis')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">NISN</label>
                            <input type="text" name="nisn" value="{{ old('nisn', $student->nisn) }}" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('nisn') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('nisn')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('full_name') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                        @error('full_name')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tempat Lahir -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tempat Lahir</label>
                            <input type="text" name="birthplace" value="{{ old('birthplace', $student->birthplace) }}" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('birthplace') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('birthplace')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Lahir -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Lahir</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('date_of_birth') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('date_of_birth')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-3">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <div class="flex gap-4">
                            <label class="flex-1 flex items-center gap-3 p-3.5 rounded-2xl border border-gray-100 cursor-pointer hover:bg-gray-50 transition-colors {{ old('gender', $student->gender) == 'male' ? 'bg-orange-50 border-orange-200' : '' }}">
                                <input type="radio" name="gender" value="male" required {{ old('gender', $student->gender) == 'male' ? 'checked' : '' }} class="w-4 h-4 text-orange-500 border-gray-300 focus:ring-orange-500">
                                <span class="text-sm font-bold text-gray-700">Laki-laki</span>
                            </label>
                            
                            <label class="flex-1 flex items-center gap-3 p-3.5 rounded-2xl border border-gray-100 cursor-pointer hover:bg-gray-50 transition-colors {{ old('gender', $student->gender) == 'female' ? 'bg-orange-50 border-orange-200' : '' }}">
                                <input type="radio" name="gender" value="female" required {{ old('gender', $student->gender) == 'female' ? 'checked' : '' }} class="w-4 h-4 text-orange-500 border-gray-300 focus:ring-orange-500">
                                <span class="text-sm font-bold text-gray-700">Perempuan</span>
                            </label>
                        </div>
                        @error('gender')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Orang Tua (Opsional) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Orang Tua</label>
                            <input type="text" name="parent_name" value="{{ old('parent_name', $student->parent_name) }}" placeholder="Contoh: Joko Widodo" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('parent_name') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('parent_name')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">No WA Orang Tua</label>
                            <input type="text" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}" placeholder="Contoh: 081234567890" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('parent_phone') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <p class="mt-1 text-xs text-gray-500">Format: 08... tanpa spasi (Opsional).</p>
                            @error('parent_phone')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <!-- Foto Siswa (Dropzone dengan Preview) -->
                        <div x-data="{ 
                            previewUrl: '{{ $student->photo_path ? asset('storage/' . $student->photo_path) : '' }}', 
                            removePhotoFlag: 0,
                            isDragging: false,
                            fileName: '{{ $student->photo_path ? basename($student->photo_path) : '' }}',
                            fileSize: '',
                            isExisting: {{ $student->photo_path ? 'true' : 'false' }},

                            fileChosen(event) { 
                                const file = event.target.files[0]; 
                                this.loadFile(file);
                            },
                            handleDrop(event) {
                                this.isDragging = false;
                                if (event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0]) {
                                    const file = event.dataTransfer.files[0];
                                    if (file.type.startsWith('image/')) {
                                        const dt = new DataTransfer();
                                        dt.items.add(file);
                                        this.$refs.photoInput.files = dt.files;
                                        this.loadFile(file);
                                    }
                                }
                            },
                            loadFile(file) {
                                if (!file) return;
                                this.fileName = file.name;
                                this.fileSize = (file.size / 1024).toFixed(1) + ' KB';
                                this.previewUrl = URL.createObjectURL(file);
                                this.removePhotoFlag = 0;
                                this.isExisting = false;
                            },
                            removePhoto() { 
                                this.previewUrl = ''; 
                                this.fileName = '';
                                this.fileSize = '';
                                this.isExisting = false;
                                this.$refs.photoInput.value = ''; 
                                this.removePhotoFlag = 1;
                            } 
                        }" class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider">
                                    Foto Siswa (Untuk Kartu)
                                </label>
                                <span class="text-[11px] font-bold text-gray-400">Rasio 3:4 disarankan</span>
                            </div>
                            
                            <input type="hidden" name="remove_photo" :value="removePhotoFlag">
                            <input type="file" name="photo" accept="image/*" x-ref="photoInput" @change="fileChosen($event)" class="hidden">

                            <!-- Dropzone Box -->
                            <div 
                                @dragover.prevent="isDragging = true" 
                                @dragleave.prevent="isDragging = false" 
                                @drop.prevent="handleDrop($event)"
                                class="relative border-2 border-dashed rounded-3xl transition-all duration-200 overflow-hidden"
                                :class="isDragging ? 'border-orange-500 bg-orange-50/70 scale-[0.99]' : (previewUrl ? 'border-gray-200 bg-white hover:border-orange-300' : 'border-gray-200 bg-gray-50/50 hover:bg-orange-50/30 hover:border-orange-300')">

                                <!-- State 1: Dropzone Kosong / Belum Ada Foto -->
                                <div x-show="!previewUrl" @click="$refs.photoInput.click()" class="p-8 sm:p-10 flex flex-col items-center justify-center text-center cursor-pointer group">
                                    <div class="w-16 h-16 rounded-2xl bg-orange-100/80 group-hover:bg-orange-100 flex items-center justify-center text-orange-600 mb-3.5 shadow-sm group-hover:scale-105 transition-all">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-black text-gray-800">
                                        Tarik &amp; Lepas Foto Siswa ke Sini
                                    </p>
                                    <p class="text-xs text-gray-500 font-medium mt-1">
                                        atau <span class="text-orange-600 font-bold underline decoration-orange-300 underline-offset-2">pilih file dari perangkat</span>
                                    </p>
                                    <div class="flex items-center gap-2 mt-4 text-[11px] font-bold text-gray-400 bg-white px-3 py-1.5 rounded-full border border-gray-100 shadow-2xs">
                                        <span>JPG, PNG, WEBP</span>
                                        <span>•</span>
                                        <span>Maksimal 2 MB</span>
                                    </div>
                                </div>

                                <!-- State 2: Preview Foto (Foto Lama atau Foto Baru) -->
                                <div x-show="previewUrl" style="display: none;" class="p-5 sm:p-6 bg-gradient-to-b from-gray-50/70 to-white">
                                    <div class="flex flex-col sm:flex-row items-center gap-5">
                                        <!-- Preview Card 3:4 -->
                                        <div class="relative group/img shrink-0">
                                            <div class="w-28 h-36 sm:w-32 sm:h-40 rounded-2xl overflow-hidden border-2 border-white shadow-md bg-gray-100 ring-1 ring-gray-200">
                                                <img :src="previewUrl" alt="Preview Foto Siswa" class="w-full h-full object-cover">
                                            </div>
                                            <div class="absolute -top-2 -right-2">
                                                <span x-show="!isExisting" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500 text-white shadow-sm">
                                                    Baru
                                                </span>
                                                <span x-show="isExisting" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-500 text-white shadow-sm">
                                                    Tersimpan
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Detail File & Aksi -->
                                        <div class="flex-1 text-center sm:text-left min-w-0">
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-orange-50 text-orange-700 text-xs font-black mb-2">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                <span x-text="isExisting ? 'Foto Terpasang Saat Ini' : 'Foto Baru Siap Disimpan'"></span>
                                            </div>
                                            
                                            <h4 class="text-sm font-black text-gray-900 truncate" x-text="fileName || 'foto-siswa.jpg'"></h4>
                                            <p class="text-xs text-gray-400 font-bold mt-0.5" x-text="fileSize ? ('Ukuran: ' + fileSize) : 'Foto Profil Siswa Aktif'"></p>

                                            <p class="text-[11px] text-gray-400 font-medium mt-2">
                                                Anda dapat menarik foto lain langsung ke kotak ini untuk menggantinya.
                                            </p>

                                            <!-- Tombol Kontrol -->
                                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5 mt-4">
                                                <button type="button" @click="$refs.photoInput.click()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-orange-500 text-white text-xs font-bold hover:bg-orange-600 shadow-sm shadow-orange-500/20 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                                    </svg>
                                                    Ganti Foto
                                                </button>
                                                
                                                <button type="button" @click="removePhoto()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 text-xs font-bold transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Hapus Foto
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            @error('photo')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-orange-500 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-orange-500/30 hover:bg-orange-600 transition-colors mt-2">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('students.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
