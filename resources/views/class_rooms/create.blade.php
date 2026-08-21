<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('class-rooms.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-blue-600 hover:border-blue-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Tambah Kelas</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Formulir Data Baru</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24">
            <div class="p-6">
                <form action="{{ route('class-rooms.store') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <!-- Tahun Pelajaran -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tahun Pelajaran <span class="text-red-500">*</span></label>
                        <select name="academic_year_id" required class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all @error('academic_year_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <option value="">Pilih Tahun Pelajaran</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                    {{ $year->year_label }} - {{ $year->semester }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Wali Kelas -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Wali Kelas</label>
                        <select name="homeroom_teacher_id" class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all @error('homeroom_teacher_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <option value="">Tanpa Wali Kelas</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('homeroom_teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user->name ?? 'Tanpa Nama' }}
                                </option>
                            @endforeach
                        </select>
                        @error('homeroom_teacher_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Grid for Grade and Capacity -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Tingkat Kelas -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tingkat <span class="text-red-500">*</span></label>
                            <input type="number" name="grade" value="{{ old('grade') }}" required min="1" max="13" placeholder="Contoh: 10" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all @error('grade') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('grade')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kapasitas -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Kapasitas <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" value="{{ old('capacity', 32) }}" required min="1" placeholder="32" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all @error('capacity') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('capacity')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Nama Kelas -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Kelas <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: 10 IPA 1" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all @error('name') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                        @error('name')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jurusan -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Jurusan</label>
                        <input type="text" name="major" value="{{ old('major') }}" placeholder="Contoh: MIPA, IPS, dll (Opsional)" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all @error('major') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                        @error('major')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Shift Absensi -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Shift Absensi <span class="text-red-500">*</span></label>
                        <select name="shift" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all @error('shift') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <option value="full" {{ old('shift') == 'full' ? 'selected' : '' }}>Full Day (Pagi s/d Sore)</option>
                            <option value="pagi" {{ old('shift') == 'pagi' ? 'selected' : '' }}>Shift Pagi</option>
                            <option value="sore" {{ old('shift') == 'sore' ? 'selected' : '' }}>Shift Sore</option>
                        </select>
                        @error('shift')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-blue-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-colors">
                            Simpan Data Kelas
                        </button>
                        <a href="{{ route('class-rooms.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
