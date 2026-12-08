<x-app-layout>
    <div class="p-5 pt-4 w-full space-y-6">
        <!-- Header -->
        <div class="flex items-center gap-3.5">
            <a href="{{ route('teacher.grades.show', $exam->id) }}" 
               class="w-10 h-10 rounded-2xl bg-white border border-gray-200/80 shadow-xs flex items-center justify-center text-gray-500 hover:text-emerald-600 hover:border-emerald-200 transition-all shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="font-black text-2xl text-gray-900 tracking-tight leading-tight">
                    Edit Sesi Ujian
                </h2>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-0.5">
                    Perbarui konfigurasi sesi ujian, KKM kelulusan, jadwal, atau topik materi
                </p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
            <form action="{{ route('teacher.grades.update', $exam->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="academic_period_id" value="{{ old('academic_period_id', $exam->academic_period_id) }}">

                <!-- Periode Akademik Aktif Banner -->
                <div class="p-4 bg-emerald-50/60 rounded-2xl border border-emerald-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-black text-xs shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-black text-emerald-800 uppercase tracking-wider block">Tahun Pelajaran &amp; Semester</span>
                            <span class="text-xs font-bold text-emerald-700/80">Sesi ujian terdaftar pada periode akademik ini</span>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-white border border-emerald-200 text-emerald-800 text-xs font-black shadow-2xs self-start sm:self-auto">
                        {{ $exam->academicPeriod?->academicYear?->year_label ?? ($activePeriod?->academicYear?->year_label ?? '2026/2027') }} — Semester {{ $exam->academicPeriod?->name ?? ($activePeriod?->name ?? 'Ganjil') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                    <!-- 1. Jenis Ujian -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">
                            Jenis Ujian <span class="text-rose-500">*</span>
                        </label>
                        <select name="exam_type_id" required class="w-full px-4 py-3.5 bg-gray-50/80 border border-gray-200/80 rounded-2xl text-sm font-bold text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none @error('exam_type_id') border-rose-300 focus:border-rose-500 focus:ring-rose-200 @enderror">
                            <option value="">-- Pilih Jenis Ujian --</option>
                            @foreach($examTypes as $type)
                                <option value="{{ $type->id }}" {{ old('exam_type_id', $exam->exam_type_id) == $type->id ? 'selected' : '' }}>
                                    [{{ $type->code }}] {{ $type->name }} (Bobot: {{ $type->weight_percentage }}%)
                                </option>
                            @endforeach
                        </select>
                        <span class="text-[11px] font-semibold text-gray-400 mt-1.5 block">
                            *Jenis ujian distandarkan oleh pihak kurikulum/admin sekolah.
                        </span>
                        @error('exam_type_id')
                            <p class="text-xs font-bold text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 2. Mata Pelajaran -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">
                            Mata Pelajaran <span class="text-rose-500">*</span>
                        </label>
                        <select name="subject_id" required class="w-full px-4 py-3.5 bg-gray-50/80 border border-gray-200/80 rounded-2xl text-sm font-bold text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none @error('subject_id') border-rose-300 focus:border-rose-500 focus:ring-rose-200 @enderror">
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($subjects as $subj)
                                <option value="{{ $subj->id }}" {{ old('subject_id', $exam->subject_id) == $subj->id ? 'selected' : '' }}>
                                    {{ $subj->name }} ({{ $subj->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <p class="text-xs font-bold text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 3. Kelas Ajar -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">
                            Kelas yang Diampu <span class="text-rose-500">*</span>
                        </label>
                        <select name="class_id" required class="w-full px-4 py-3.5 bg-gray-50/80 border border-gray-200/80 rounded-2xl text-sm font-bold text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none @error('class_id') border-rose-300 focus:border-rose-500 focus:ring-rose-200 @enderror">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ old('class_id', $exam->class_id) == $c->id ? 'selected' : '' }}>
                                    Kelas {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <p class="text-xs font-bold text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 4. KKM (Passing Grade) -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">
                            KKM / Nilai Minimal Lulus <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.5" name="passing_grade" value="{{ old('passing_grade', $exam->passing_grade) }}" min="0" max="100" required 
                                   class="w-full px-4 py-3.5 bg-gray-50/80 border border-gray-200/80 rounded-2xl text-sm font-bold text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none @error('passing_grade') border-rose-300 focus:border-rose-500 focus:ring-rose-200 @enderror">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">Poin</span>
                        </div>
                        <span class="text-[11px] font-semibold text-gray-400 mt-1.5 block">
                            *Jika KKM diubah, status kelulusan nilai siswa akan dihitung ulang secara otomatis.
                        </span>
                        @error('passing_grade')
                            <p class="text-xs font-bold text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 5. Judul Ujian -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">
                            Judul / Topik Ujian <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title', $exam->title) }}" placeholder="Contoh: Ulangan Harian 1 - Aljabar &amp; Persamaan Linear" required 
                               class="w-full px-4 py-3.5 bg-gray-50/80 border border-gray-200/80 rounded-2xl text-sm font-bold text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none @error('title') border-rose-300 focus:border-rose-500 focus:ring-rose-200 @enderror">
                        @error('title')
                            <p class="text-xs font-bold text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 6. Tanggal Ujian -->
                    <div>
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">
                            Tanggal Pelaksanaan Ujian
                        </label>
                        <input type="date" name="exam_date" value="{{ old('exam_date', $exam->exam_date ? $exam->exam_date->format('Y-m-d') : '') }}" 
                               class="w-full px-4 py-3.5 bg-gray-50/80 border border-gray-200/80 rounded-2xl text-sm font-bold text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none @error('exam_date') border-rose-300 focus:border-rose-500 focus:ring-rose-200 @enderror">
                        @error('exam_date')
                            <p class="text-xs font-bold text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 7. Keterangan / Deskripsi -->
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">
                            Keterangan / Catatan Tambahan (Opsional)
                        </label>
                        <textarea name="description" rows="3" placeholder="Tuliskan petunjuk materi, kompetensi dasar (KD), atau catatan untuk siswa..." 
                                  class="w-full px-4 py-3.5 bg-gray-50/80 border border-gray-200/80 rounded-2xl text-sm font-medium text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none @error('description') border-rose-300 focus:border-rose-500 focus:ring-rose-200 @enderror">{{ old('description', $exam->description) }}</textarea>
                        @error('description')
                            <p class="text-xs font-bold text-rose-500 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="pt-6 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                    <a href="{{ route('teacher.grades.show', $exam->id) }}" 
                       class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-black text-sm transition-colors text-center">
                        Batal
                    </a>
                    <button type="submit" 
                            class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm shadow-lg shadow-emerald-600/25 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                        <span>Simpan Perubahan Sesi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

