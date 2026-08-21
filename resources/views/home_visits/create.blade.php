<x-app-layout>
    <div class="p-5 pt-4 pb-20">
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('home-visits.index') }}" class="w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:bg-gray-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-xl font-black text-gray-900 leading-none">Jadwalkan Kunjungan</h1>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6" x-data="{
            showConfirmModal: false,
            confirmData: {
                className: '',
                studentName: '',
                reason: '',
                date: '',
                companion: ''
            },
            openConfirm() {
                if (!$refs.createForm.checkValidity()) {
                    $refs.createForm.reportValidity();
                    return;
                }
                
                let classSel = document.getElementById('class_id');
                this.confirmData.className = classSel.options[classSel.selectedIndex]?.text || '-';
                
                let stuSel = document.getElementById('student_id');
                this.confirmData.studentName = stuSel.options[stuSel.selectedIndex]?.text || '-';
                
                let reasonSel = document.getElementsByName('trigger_reason')[0];
                this.confirmData.reason = reasonSel.options[reasonSel.selectedIndex]?.text || '-';
                
                this.confirmData.date = document.getElementsByName('planned_date')[0].value || '-';
                this.confirmData.companion = document.getElementsByName('companion_names')[0].value || 'Tidak Ada';
                
                this.showConfirmModal = true;
            },
            submitForm() {
                $refs.createForm.submit();
            }
        }">
            <form x-ref="createForm" action="{{ route('home-visits.store') }}" method="POST" class="space-y-5" @submit.prevent="openConfirm">
                @csrf
                
                <div class="space-y-5">
                    <div>
                        <label class="block text-[9px] font-extrabold text-gray-400 uppercase tracking-widest mb-1.5 pl-1">Kelas</label>
                        <select id="class_id" class="select2-enable w-full bg-gray-50 rounded-xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                            <option value="">Pilih Kelas...</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[9px] font-extrabold text-gray-400 uppercase tracking-widest mb-1.5 pl-1">Siswa</label>
                        <select name="student_id" id="student_id" required class="select2-enable w-full bg-gray-50 rounded-xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                            <option value="">Pilih Siswa...</option>
                        </select>
                        <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label class="block text-[9px] font-extrabold text-gray-400 uppercase tracking-widest mb-1.5 pl-1">Alasan Pemicu</label>
                    <select name="trigger_reason" required class="w-full bg-gray-50 rounded-xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4 appearance-none">
                        <option value="poin_ambang">Poin Ambang Batas</option>
                        <option value="tindak_lanjut_sanksi">Tindak Lanjut Pembinaan</option>
                        <option value="permintaan_ortu">Permintaan Orang Tua</option>
                        <option value="kasus_khusus">Kasus Khusus</option>
                        <option value="rutin">Kunjungan Rutin</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                    <x-input-error :messages="$errors->get('trigger_reason')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[9px] font-extrabold text-gray-400 uppercase tracking-widest mb-1.5 pl-1">Rencana Tanggal</label>
                    <input type="date" name="planned_date" required class="w-full bg-gray-50 rounded-xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                    <x-input-error :messages="$errors->get('planned_date')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-[9px] font-extrabold text-gray-400 uppercase tracking-widest mb-1.5 pl-1">Guru Pendamping (Opsional)</label>
                    <input type="text" name="companion_names" placeholder="Contoh: Wali Kelas, Guru BK lain..." class="w-full bg-gray-50 rounded-xl border-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-700 py-3 px-4">
                    <x-input-error :messages="$errors->get('companion_names')" class="mt-2" />
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-3 bg-teal-500 text-white text-sm font-bold rounded-xl shadow-lg shadow-teal-500/30 hover:bg-teal-600 transition-colors">
                        Simpan Rencana Kunjungan
                    </button>
                </div>
            </form>

            <!-- Bottom Modal -->
            <template x-teleport="body">
                <div x-show="showConfirmModal" style="display: none;" class="fixed inset-0 z-[100] overflow-hidden flex flex-col justify-end">
                    <!-- Backdrop -->
                    <div x-show="showConfirmModal" x-transition.opacity class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showConfirmModal = false"></div>
                    
                    <!-- Bottom Sheet -->
                    <div x-show="showConfirmModal" 
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="translate-y-full"
                        x-transition:enter-end="translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="translate-y-0"
                        x-transition:leave-end="translate-y-full"
                        class="relative w-full bg-white rounded-t-3xl shadow-2xl p-6 pb-10 flex flex-col max-h-[90vh]">
                        
                        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>
                        
                        <h3 class="text-xl font-black text-gray-900 mb-4 text-center">Konfirmasi Jadwal</h3>
                        
                        <div class="space-y-4 overflow-y-auto mb-6 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <div>
                                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Siswa Target</p>
                                <p class="font-bold text-gray-800" x-text="confirmData.studentName + ' (Kelas ' + confirmData.className + ')'"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Alasan Pemicu</p>
                                <p class="font-bold text-gray-800" x-text="confirmData.reason"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Tanggal Rencana</p>
                                <p class="font-bold text-gray-800" x-text="confirmData.date"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest">Guru Pendamping</p>
                                <p class="font-bold text-gray-800" x-text="confirmData.companion"></p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="showConfirmModal = false" type="button" class="py-4 bg-gray-100 text-gray-600 font-bold rounded-2xl hover:bg-gray-200 transition-colors">Batal</button>
                            <button @click="submitForm" type="button" class="py-4 bg-teal-500 text-white font-bold rounded-2xl shadow-lg shadow-teal-500/30 hover:bg-teal-600 transition-colors">Ya, Simpan</button>
                        </div>
                    </div>
                </div>
            </template>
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
    $(document).ready(function() {
        let classesData = @json($mappedClasses);
        let classSelect = $('#class_id');
        let studentSelect = $('#student_id');

        classSelect.on('change', function() {
            let classId = $(this).val();
            studentSelect.empty().append('<option value="">Pilih Siswa...</option>');
            
            if (classId) {
                let selectedClass = classesData.find(c => c.id == classId);
                if (selectedClass && selectedClass.students) {
                    selectedClass.students.forEach(function(student) {
                        studentSelect.append('<option value="' + student.id + '">' + student.name + '</option>');
                    });
                }
            }
            studentSelect.trigger('change');
        });
    });
</script>
