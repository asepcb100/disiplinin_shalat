<x-app-layout>
    <div class="p-5 pt-4 pb-20">
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('home-visits.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-2xl font-black text-gray-900">Isi Laporan Kunjungan</h1>
        </div>

        <div class="mb-4" x-data="imageUploader()">
            <form x-ref="form" action="{{ route('home-visits.update', $homeVisit->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5" @submit="confirmSubmit">
                @csrf
                @method('PUT')

            <div class="mb-6 p-5 bg-teal-50 rounded-2xl border border-teal-100 space-y-5">
                <p class="text-sm font-black text-teal-900 border-b border-teal-200 pb-2 mb-3">Detail Perencanaan</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-extrabold text-teal-800 uppercase tracking-widest mb-2 pl-1">Kelas</label>
                        <select id="class_id" class="select2-enable w-full bg-white rounded-xl border border-teal-200 focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                            <option value="">Pilih Kelas...</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" @selected($c->id == $homeVisit->student->class_id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-extrabold text-teal-800 uppercase tracking-widest mb-2 pl-1">Siswa Target</label>
                        <select name="student_id" id="student_id" required class="select2-enable w-full bg-white rounded-xl border border-teal-200 focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                            <option value="">Pilih Siswa...</option>
                        </select>
                        <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-extrabold text-teal-800 uppercase tracking-widest mb-2 pl-1">Alasan Pemicu</label>
                        <select name="trigger_reason" required class="w-full bg-white rounded-xl border border-teal-200 focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4 appearance-none">
                            <option value="poin_ambang" @selected(old('trigger_reason', $homeVisit->trigger_reason) == 'poin_ambang')>Poin Ambang Batas</option>
                            <option value="tindak_lanjut_sanksi" @selected(old('trigger_reason', $homeVisit->trigger_reason) == 'tindak_lanjut_sanksi')>Tindak Lanjut Pembinaan</option>
                            <option value="permintaan_ortu" @selected(old('trigger_reason', $homeVisit->trigger_reason) == 'permintaan_ortu')>Permintaan Orang Tua</option>
                            <option value="kasus_khusus" @selected(old('trigger_reason', $homeVisit->trigger_reason) == 'kasus_khusus')>Kasus Khusus</option>
                            <option value="rutin" @selected(old('trigger_reason', $homeVisit->trigger_reason) == 'rutin')>Kunjungan Rutin</option>
                            <option value="lainnya" @selected(old('trigger_reason', $homeVisit->trigger_reason) == 'lainnya')>Lainnya</option>
                        </select>
                        <x-input-error :messages="$errors->get('trigger_reason')" class="mt-2" />
                    </div>
                    <div>
                        <label class="block text-[10px] font-extrabold text-teal-800 uppercase tracking-widest mb-2 pl-1">Rencana Tanggal</label>
                        <input type="date" name="planned_date" value="{{ old('planned_date', $homeVisit->planned_date->format('Y-m-d')) }}" required class="w-full bg-white rounded-xl border border-teal-200 focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                        <x-input-error :messages="$errors->get('planned_date')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-extrabold text-teal-800 uppercase tracking-widest mb-2 pl-1">Guru Pendamping (Opsional)</label>
                    <input type="text" name="companion_names" value="{{ old('companion_names', $homeVisit->companion_names) }}" placeholder="Contoh: Wali Kelas, Guru BK lain..." class="w-full bg-white rounded-xl border border-teal-200 focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                    <x-input-error :messages="$errors->get('companion_names')" class="mt-2" />
                </div>
            </div> <!-- End Detail Perencanaan card -->

            <input type="hidden" name="status" value="dilaksanakan">

            <div class="mb-6 p-5 bg-white rounded-2xl shadow-sm border border-gray-100 space-y-5">
                <p class="text-sm font-black text-gray-900 border-b border-gray-100 pb-2 mb-3">Laporan Pelaksanaan</p>
                <div>
                    <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Tanggal Pelaksanaan</label>
                    <input type="date" name="visit_date" value="{{ old('visit_date', $homeVisit->visit_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required class="w-full bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-4 px-5">
                    <x-input-error :messages="$errors->get('visit_date')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Alamat yang Dikunjungi</label>
                    <textarea name="address_visited" rows="2" placeholder="Sesuai alamat siswa atau lokasi lain..." class="w-full bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-4 px-5">{{ old('address_visited', $homeVisit->address_visited ?? $homeVisit->student->address) }}</textarea>
                    <x-input-error :messages="$errors->get('address_visited')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Keluarga yang Ditemui</label>
                    <input type="text" name="family_met" value="{{ old('family_met', $homeVisit->family_met) }}" placeholder="Contoh: Bpk. Budi (Ayah Kandung)" class="w-full bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-4 px-5">
                    <x-input-error :messages="$errors->get('family_met')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Hasil Observasi / Temuan</label>
                    <textarea name="findings" rows="3" placeholder="Kondisi di lapangan, fakta baru, dll..." class="w-full bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-4 px-5">{{ old('findings', $homeVisit->findings) }}</textarea>
                    <x-input-error :messages="$errors->get('findings')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Tanggapan & Komitmen Orang Tua</label>
                    <textarea name="parent_response" rows="3" placeholder="Apa respon ortu dan komitmen yang disepakati..." class="w-full bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-4 px-5">{{ old('parent_response', $homeVisit->parent_response) }}</textarea>
                    <x-input-error :messages="$errors->get('parent_response')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 pl-1">Rencana Tindak Lanjut</label>
                    <textarea name="follow_up_plan" rows="2" placeholder="Langkah selanjutnya setelah kunjungan ini..." class="w-full bg-gray-50 rounded-2xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-4 px-5">{{ old('follow_up_plan', $homeVisit->follow_up_plan) }}</textarea>
                    <x-input-error :messages="$errors->get('follow_up_plan')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Lampiran Foto (Opsional)</label>
                    <div @click="$refs.fileInput.click()" class="border-2 border-dashed border-gray-200 rounded-2xl p-6 text-center cursor-pointer hover:border-teal-300 hover:bg-teal-50/30 transition-all bg-white">
                        <input type="file" name="attachments[]" x-ref="fileInput" @change="addFiles($event)" multiple accept="image/*,.pdf" class="hidden">
                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="text-xs font-bold text-gray-500">Klik untuk memilih lampiran</p>
                        <p class="text-[10px] font-bold text-gray-400 mt-1">Bisa pilih lebih dari 1 file (Maks. 5MB/file)</p>
                    </div>

                    <!-- Preview Grid -->
                    <div x-show="files.length > 0" class="flex flex-wrap gap-3 mt-3">
                        <template x-for="(file, index) in files" :key="index">
                            <div class="relative w-20 h-20 rounded-xl overflow-hidden border border-gray-200 group bg-gray-50">
                                <template x-if="file.isImage">
                                    <img :src="file.preview" class="w-full h-full object-cover" alt="Preview">
                                </template>
                                <template x-if="!file.isImage">
                                    <div class="w-full h-full flex flex-col items-center justify-center text-teal-600">
                                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <span class="text-[8px] font-bold">PDF</span>
                                    </div>
                                </template>
                                <button type="button" @click.stop="removeFile(index)" class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                                <div class="absolute bottom-0 inset-x-0 bg-black/40 px-1 py-0.5">
                                    <p class="text-[8px] font-bold text-white truncate" x-text="file.name"></p>
                                </div>
                            </div>
                        </template>
                    </div>

                    <x-input-error :messages="$errors->get('attachments.*')" class="mt-2" />
                </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full py-4 bg-teal-500 text-white font-bold rounded-2xl shadow-lg shadow-teal-500/30 hover:bg-teal-600 transition-colors text-sm">
                                Simpan Laporan & Selesai
                            </button>
                        </div>
                    </div>
            </form>

            <!-- Native Alpine Confirmation Modal -->
            <div x-show="showConfirmModal" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center p-0 sm:p-4" x-cloak>
                <div x-show="showConfirmModal" 
                     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                     class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showConfirmModal = false"></div>
                     
                <div x-show="showConfirmModal" 
                     x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:opacity-0" x-transition:enter-end="translate-y-0 sm:opacity-100" 
                     x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:opacity-0" 
                     class="relative w-full max-w-lg bg-white rounded-t-[2rem] sm:rounded-[2rem] p-6 pb-8 sm:pb-6 shadow-2xl pointer-events-auto max-h-[90vh] overflow-y-auto hide-scrollbar">
                    
                    <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>
                    
                    <h3 class="text-xl font-black text-gray-900 mb-6 text-center">Konfirmasi Laporan</h3>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-start pb-3 border-b border-gray-100 gap-4">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider shrink-0 w-24">Siswa</span>
                            <span class="text-sm font-black text-gray-800 text-right" x-text="confirmData.student"></span>
                        </div>
                        <div class="flex justify-between items-start pb-3 border-b border-gray-100 gap-4">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider shrink-0 w-24">Alasan</span>
                            <span class="text-sm font-bold text-gray-800 text-right" x-text="confirmData.triggerReason"></span>
                        </div>
                        <div class="flex justify-between items-start pb-3 border-b border-gray-100 gap-4">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider shrink-0 w-24">Tanggal</span>
                            <span class="text-sm font-bold text-gray-800 text-right" x-text="confirmData.visitDate"></span>
                        </div>
                        <div class="flex justify-between items-start pb-3 border-b border-gray-100 gap-4">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider shrink-0 w-24">Keluarga</span>
                            <span class="text-sm font-bold text-gray-800 text-right" x-text="confirmData.familyMet"></span>
                        </div>
                        <div class="flex flex-col gap-1 pb-3 border-b border-gray-100">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Temuan</span>
                            <span class="text-sm font-medium text-gray-700" x-text="confirmData.findings"></span>
                        </div>
                        <div class="flex flex-col gap-1 pb-3 border-b border-gray-100">
                            <span class="text-xs font-bold text-teal-600 uppercase tracking-wider">Tindak Lanjut</span>
                            <span class="text-sm font-black text-teal-900" x-text="confirmData.followUp"></span>
                        </div>
                        
                        <template x-if="files.length > 0">
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Lampiran (<span x-text="files.length"></span>)</span>
                                <div class="flex overflow-x-auto gap-3 pb-2 pt-1 snap-x hide-scrollbar">
                                    <template x-for="(f, i) in files" :key="i">
                                        <div class="w-20 h-20 flex-shrink-0 rounded-2xl overflow-hidden snap-center border border-gray-200 shadow-sm relative bg-gray-50">
                                            <template x-if="f.isImage">
                                                <img :src="f.preview" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!f.isImage">
                                                <div class="w-full h-full flex flex-col items-center justify-center text-teal-600 bg-teal-50/50">
                                                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    <span class="text-[8px] font-bold">PDF</span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    <div class="w-full flex gap-3 mt-8">
                        <button type="button" @click="showConfirmModal = false" class="flex-1 py-4 px-4 rounded-2xl bg-gray-100 text-gray-700 font-black text-sm hover:bg-gray-200 transition-colors">Batal</button>
                        <button type="button" @click="submitForm()" class="flex-1 py-4 px-4 rounded-2xl bg-teal-500 text-white font-black text-sm hover:bg-teal-600 transition-colors shadow-lg shadow-teal-500/30">Ya, Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@stack('scripts')
@php
    $mappedClasses = $classes->map(function($c) {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'students' => $c->students->map(function($s) {
                return ['id' => $s->id, 'name' => $s->full_name];
            })
        ];
    });
@endphp
    <script>
        function imageUploader() {
            return {
                files: [],
                showConfirmModal: false,
                confirmData: {},
                addFiles(event) {
                    const newFiles = Array.from(event.target.files);
                    newFiles.forEach(file => {
                        const isImage = file.type.startsWith('image/');
                        if (isImage) {
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                this.files.push({ name: file.name, file: file, preview: e.target.result, isImage: true });
                                this.syncFiles();
                            };
                            reader.readAsDataURL(file);
                        } else {
                            this.files.push({ name: file.name, file: file, preview: null, isImage: false });
                            this.syncFiles();
                        }
                    });
                },
                removeFile(index) {
                    this.files.splice(index, 1);
                    this.syncFiles();
                },
                syncFiles() {
                    const dt = new DataTransfer();
                    this.files.forEach(f => dt.items.add(f.file));
                    this.$refs.fileInput.files = dt.files;
                },
                confirmSubmit(e) {
                    e.preventDefault();

                    const className = document.getElementById('class_id').options[document.getElementById('class_id').selectedIndex]?.text || '-';
                    const studentName = document.getElementById('student_id').options[document.getElementById('student_id').selectedIndex]?.text || '-';
                    const triggerReason = document.querySelector('select[name="trigger_reason"]').options[document.querySelector('select[name="trigger_reason"]').selectedIndex]?.text || '-';
                    
                    const visitDate = document.querySelector('input[name="visit_date"]').value || '-';
                    const findings = document.querySelector('textarea[name="findings"]').value || '-';
                    const parentResponse = document.querySelector('textarea[name="parent_response"]').value || '-';
                    const followUp = document.querySelector('textarea[name="follow_up_plan"]').value || '-';
                    const familyMet = document.querySelector('input[name="family_met"]').value || '-';
                    
                    this.confirmData = {
                        student: `${studentName} (${className})`,
                        triggerReason,
                        visitDate,
                        familyMet,
                        findings: findings || '-',
                        followUp: followUp || '-'
                    };

                    this.showConfirmModal = true;
                },
                submitForm() {
                    this.$refs.form.submit();
                }
            };
        }

        $(document).ready(function() {
            let classesData = @json($mappedClasses);
            let classSelect = $('#class_id');
            let studentSelect = $('#student_id');
            let currentStudentId = '{{ $homeVisit->student_id }}';

            function populateStudents(classId) {
                studentSelect.empty().append('<option value="">Pilih Siswa...</option>');
                if (classId) {
                    let selectedClass = classesData.find(c => c.id == classId);
                    if (selectedClass && selectedClass.students) {
                        selectedClass.students.forEach(function(student) {
                            let selected = student.id == currentStudentId ? 'selected' : '';
                            studentSelect.append('<option value="' + student.id + '" ' + selected + '>' + student.name + '</option>');
                        });
                    }
                }
                studentSelect.trigger('change');
            }

            // Initialize students on load
            if (classSelect.val()) {
                populateStudents(classSelect.val());
            }

            classSelect.on('change', function() {
                currentStudentId = ''; // Reset when class changes manually
                populateStudents($(this).val());
            });
        });
    </script>
