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
                        <!-- Foto Siswa -->
                        <div x-data="{ 
                            previewUrl: '{{ $student->photo_path ? asset('storage/' . $student->photo_path) : '' }}', 
                            removePhotoFlag: 0,
                            fileChosen(event) { 
                                const file = event.target.files[0]; 
                                if(file) { 
                                    this.previewUrl = URL.createObjectURL(file); 
                                    this.removePhotoFlag = 0;
                                } 
                            }, 
                            removePhoto() { 
                                this.previewUrl = null; 
                                $refs.photoInput.value = ''; 
                                this.removePhotoFlag = 1;
                            } 
                        }">
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Foto Siswa (Untuk Kartu)</label>
                            
                            <input type="hidden" name="remove_photo" :value="removePhotoFlag">

                            <div class="flex items-start gap-4">
                                <!-- Preview Box -->
                                <div class="relative shrink-0 w-24 h-32 bg-gray-100 rounded-xl border border-gray-200 overflow-hidden flex flex-col items-center justify-center">
                                    <template x-if="previewUrl">
                                        <img :src="previewUrl" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!previewUrl">
                                        <div class="text-gray-400 flex flex-col items-center">
                                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-[9px] font-bold uppercase tracking-wider">Preview</span>
                                        </div>
                                    </template>
                                </div>

                                <div class="flex-1">
                                    <input type="file" name="photo" accept="image/*" x-ref="photoInput" @change="fileChosen" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('photo') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                                    
                                    <button type="button" x-show="previewUrl" @click="removePhoto" style="display: none;" class="mt-2 text-xs font-bold text-red-500 hover:text-red-600 flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded-lg transition-colors w-max">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus Foto
                                    </button>

                                    <p class="mt-2 text-xs text-gray-500">Opsional. Format gambar: JPG/PNG, Maksimal 2MB. Disarankan pas foto 3x4.</p>
                                    @error('photo')
                                        <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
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
