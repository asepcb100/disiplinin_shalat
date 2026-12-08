<x-app-layout>
    <div class="p-5 pt-4">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('student-cards.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-orange-600 hover:border-orange-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Terbitkan Kartu Baru</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Pendaftaran Chip RFID</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-24 max-w-3xl">
            <div class="p-6">
                <form action="{{ route('student-cards.store') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <!-- Siswa -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Pilih Siswa <span class="text-red-500">*</span></label>
                        <select name="student_id" required class="select2-enable w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('student_id') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <option value="">-- Cari dan Pilih Siswa --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->nis }} - {{ $student->full_name }} ({{ $student->classRoom?->name ?? 'Belum ada kelas' }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- RFID UID -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">RFID UID <span class="text-red-500">*</span></label>
                        <div class="flex">
                            <input type="text" name="rfid_uid" id="rfid_uid" value="{{ old('rfid_uid') }}" required autofocus placeholder="Tap kartu ke reader..." class="w-full bg-gray-50 border-transparent rounded-l-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('rfid_uid') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            <button type="button" onclick="document.getElementById('rfid_uid').focus()" class="bg-gray-100 hover:bg-gray-200 border-none rounded-r-2xl px-5 text-gray-500 font-bold text-sm transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                                Fokus
                            </button>
                        </div>
                        <p class="mt-2 text-xs font-bold text-gray-400 leading-relaxed">Tap kartu ke alat pembaca (reader) RFID, pastikan kursor berada di kolom ini. UID akan terisi otomatis.</p>
                        @error('rfid_uid')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Tanggal Terbit -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Terbit <span class="text-red-500">*</span></label>
                            <input type="date" name="issued_date" value="{{ old('issued_date', date('Y-m-d')) }}" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('issued_date') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('issued_date')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Masa Berlaku -->
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Berlaku s/d <span class="text-red-500">*</span></label>
                            <input type="date" name="valid_until" value="{{ old('valid_until', date('Y-m-d', strtotime('+3 years'))) }}" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @error('valid_until') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror">
                            @error('valid_until')
                                <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Tahun Ajaran -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tahun Ajaran <span class="text-red-500">*</span></label>
                        <select name="academic_period_id" required class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-bold text-gray-900 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all @if($errors->has('academic_period_id') || $errors->has('academic_year_id')) border-red-300 focus:border-red-500 focus:ring-red-200 @endif">
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" {{ ($year->is_active || old('academic_period_id') == $year->id || old('academic_year_id') == $year->id) ? 'selected' : '' }}>
                                    {{ $year->name }} {{ $year->is_active ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_period_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                        @error('academic_year_id')
                            <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-orange-500 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-orange-500/30 hover:bg-orange-600 transition-colors">
                            Simpan & Terbitkan Kartu
                        </button>
                        <a href="{{ route('student-cards.index') }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
