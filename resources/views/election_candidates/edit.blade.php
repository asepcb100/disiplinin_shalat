<x-app-layout>
    <div class="p-5 pt-4" x-data="candidateForm(@js($candidate->programs->map(fn ($p) => ['title' => $p->title, 'description' => $p->description])->values()->all()))">

        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('election-periods.show', $electionPeriod) }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-violet-600 hover:border-violet-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Edit Paslon No. {{ $candidate->candidate_number }}</h2>
                <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">{{ $electionPeriod->title }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-5">
                <form action="{{ route('election-candidates.update', [$electionPeriod, $candidate]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Identitas Paslon
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nomor Urut <span class="text-red-500">*</span></label>
                            <input type="number" name="candidate_number" min="1" value="{{ old('candidate_number', $candidate->candidate_number) }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                            @error('candidate_number') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="h-px bg-gray-100 -mx-5 mb-6"></div>

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Calon Ketua
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Ketua <span class="text-red-500">*</span></label>
                            <input type="text" name="chairman_name" value="{{ old('chairman_name', $candidate->chairman_name) }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                            @error('chairman_name') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tautkan Data Siswa (opsional)</label>
                            <select name="chairman_student_id" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                                <option value="">Pilih siswa</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" {{ old('chairman_student_id', $candidate->chairman_student_id) == $student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->classRoom->name ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Foto Ketua</label>
                            @if ($candidate->chairman_photo_path)
                                <p class="text-[11px] font-bold text-gray-500 mb-2">Foto tersimpan. Unggah baru untuk mengganti.</p>
                            @endif
                            <input type="file" name="chairman_photo" accept="image/*" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                        </div>
                    </div>

                    <div class="h-px bg-gray-100 -mx-5 mb-6"></div>

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Calon Wakil Ketua
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Nama Wakil Ketua <span class="text-red-500">*</span></label>
                            <input type="text" name="vice_chairman_name" value="{{ old('vice_chairman_name', $candidate->vice_chairman_name) }}" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                            @error('vice_chairman_name') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tautkan Data Siswa (opsional)</label>
                            <select name="vice_chairman_student_id" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                                <option value="">Pilih siswa</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" {{ old('vice_chairman_student_id', $candidate->vice_chairman_student_id) == $student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->classRoom->name ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Foto Wakil Ketua</label>
                            @if ($candidate->vice_chairman_photo_path)
                                <p class="text-[11px] font-bold text-gray-500 mb-2">Foto tersimpan. Unggah baru untuk mengganti.</p>
                            @endif
                            <input type="file" name="vice_chairman_photo" accept="image/*" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Foto Pasangan</label>
                            @if ($candidate->pair_photo_path)
                                <p class="text-[11px] font-bold text-gray-500 mb-2">Foto tersimpan. Unggah baru untuk mengganti.</p>
                            @endif
                            <input type="file" name="pair_photo" accept="image/*" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                        </div>
                    </div>

                    <div class="h-px bg-gray-100 -mx-5 mb-6"></div>

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Visi & Misi
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Visi <span class="text-red-500">*</span></label>
                            <textarea name="vision" rows="3" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all resize-none">{{ old('vision', $candidate->vision) }}</textarea>
                            @error('vision') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Misi <span class="text-red-500">*</span></label>
                            <textarea name="mission" rows="4" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all resize-none">{{ old('mission', $candidate->mission) }}</textarea>
                            @error('mission') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Dokumen Visi-Misi (PDF)</label>
                            @if ($candidate->document_path)
                                <p class="text-[11px] font-bold text-gray-500 mb-2">Dokumen tersimpan. Unggah baru untuk mengganti.</p>
                            @endif
                            <input type="file" name="document" accept="application/pdf" class="w-full bg-gray-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all">
                        </div>
                    </div>

                    <div class="h-px bg-gray-100 -mx-5 mb-6"></div>

                    <h3 class="text-[13px] font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Program Unggulan
                    </h3>

                    <div class="space-y-3 mb-4">
                        <template x-for="(program, index) in programs" :key="index">
                            <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-black text-gray-500 uppercase tracking-wider" x-text="'Program #' + (index + 1)"></span>
                                    <button type="button" @click="removeProgram(index)" class="w-7 h-7 bg-white border border-gray-200 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-600 hover:border-red-200 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-600 uppercase tracking-wider mb-1.5">Judul Program <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="program.title" :name="'programs[' + index + '][title]'" class="w-full bg-white border-transparent rounded-xl px-4 py-2.5 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all" placeholder="Contoh: OSIS Peduli">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-600 uppercase tracking-wider mb-1.5">Deskripsi</label>
                                        <textarea x-model="program.description" :name="'programs[' + index + '][description]'" rows="2" class="w-full bg-white border-transparent rounded-xl px-4 py-2.5 text-sm font-bold text-gray-900 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 transition-all resize-none" placeholder="Penjelasan program..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <button type="button" @click="addProgram()" class="w-full flex items-center justify-center gap-2 py-3.5 bg-violet-50 text-violet-700 border-2 border-dashed border-violet-200 rounded-2xl text-sm font-black hover:bg-violet-100 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Program Unggulan
                        </button>
                    </div>

                    <div class="h-px bg-gray-100 -mx-5 mb-6"></div>

                    <label class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl cursor-pointer hover:bg-violet-50 border border-transparent transition-colors mb-8">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $candidate->is_active) ? 'checked' : '' }} class="w-5 h-5 text-violet-600 bg-white border-gray-300 rounded focus:ring-violet-500 focus:ring-2">
                        <span class="block text-sm font-black text-gray-900">Paslon Aktif</span>
                    </label>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-violet-600 text-white rounded-2xl py-4 text-sm font-black shadow-lg shadow-violet-500/30 hover:bg-violet-700 transition-colors">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('election-periods.show', $electionPeriod) }}" class="w-full bg-gray-100 text-gray-700 text-center rounded-2xl py-4 text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function candidateForm(initialPrograms) {
            return {
                programs: initialPrograms || [],
                addProgram() {
                    this.programs.push({ title: '', description: '' });
                },
                removeProgram(index) {
                    this.programs.splice(index, 1);
                }
            }
        }
    </script>
</x-app-layout>
