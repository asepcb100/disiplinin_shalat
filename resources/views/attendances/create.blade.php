<x-app-layout>
    <div class="p-5 pt-4 pb-24" x-data="attendanceForm()">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('attendances.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-black text-gray-900 tracking-tight">Absensi Siswa</h2>
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">Catat Kehadiran Per Kelas</p>
            </div>
        </div>

        <!-- Form Content -->
        <form x-ref="form" action="{{ route('attendances.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-black text-gray-700 uppercase tracking-wider mb-1.5">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="date" x-model="date" class="w-full bg-white border border-gray-100 shadow-sm rounded-xl px-3 py-2.5 text-xs font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all @error('date') border-red-300 focus:border-red-500 focus:ring-red-200 @enderror" required value="{{ old('date', date('Y-m-d')) }}">
                    @error('date')
                        <p class="mt-1 text-[10px] font-bold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-700 uppercase tracking-wider mb-1.5">Kelas <span class="text-red-500">*</span></label>
                    <select x-ref="classSelect" class="select2-enable w-full bg-white border border-gray-100 shadow-sm rounded-xl px-3 py-2.5 text-xs font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all" required>
                        <option value="">Pilih Kelas</option>
                        @foreach ($classRooms as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Matrix Summary Card -->
            <div x-show="students.length > 0" x-transition class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 mt-4">
                <div class="flex justify-between items-center mb-3 border-b border-gray-100 pb-2">
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-wider">Ringkasan (<span x-text="students.length"></span> Siswa)</span>
                    <button type="button" @click="setAllStatus('hadir')" class="bg-purple-100 text-purple-700 rounded-md px-2.5 py-1 text-[9px] font-black uppercase tracking-wider hover:bg-purple-200 transition-colors">
                        Hadir Semua
                    </button>
                </div>
                <div class="grid grid-cols-5 gap-2">
                    <div class="flex flex-col items-center justify-center bg-teal-50 rounded-lg py-2">
                        <span class="text-sm font-black text-teal-700" x-text="students.filter(s => s.status === 'hadir').length"></span>
                        <span class="text-[9px] font-bold text-teal-600 mt-0.5">Hadir</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-yellow-50 rounded-lg py-2">
                        <span class="text-sm font-black text-yellow-700" x-text="students.filter(s => s.status === 'sakit').length"></span>
                        <span class="text-[9px] font-bold text-yellow-600 mt-0.5">Sakit</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-blue-50 rounded-lg py-2">
                        <span class="text-sm font-black text-blue-700" x-text="students.filter(s => s.status === 'izin').length"></span>
                        <span class="text-[9px] font-bold text-blue-600 mt-0.5">Izin</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-red-50 rounded-lg py-2">
                        <span class="text-sm font-black text-red-700" x-text="students.filter(s => s.status === 'alpa').length"></span>
                        <span class="text-[9px] font-bold text-red-600 mt-0.5">Alpa</span>
                    </div>
                    <div class="flex flex-col items-center justify-center bg-orange-50 rounded-lg py-2">
                        <span class="text-sm font-black text-orange-700" x-text="students.filter(s => s.status === 'terlambat').length"></span>
                        <span class="text-[9px] font-bold text-orange-600 mt-0.5">Telat</span>
                    </div>
                </div>
            </div>

            <!-- Loading -->
            <div x-show="loading" x-transition class="flex flex-col items-center justify-center py-10">
                <div class="w-8 h-8 border-4 border-purple-200 border-t-purple-600 rounded-full animate-spin mb-2"></div>
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Memuat data...</span>
            </div>

            <!-- Student List (Zebra Strip) -->
            <div x-show="students.length > 0 && !loading" x-transition class="mt-4 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="divide-y divide-gray-100">
                    <template x-for="(student, index) in students" :key="student.id">
                        <div class="flex items-center justify-between px-3 py-3 transition-colors gap-2" :class="index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50'">
                            
                            <div class="flex-1 min-w-0 pr-1">
                                <span class="text-xs font-bold text-gray-900 truncate block" x-text="student.full_name"></span>
                            </div>
                            
                            <div class="shrink-0 flex items-center gap-1">
                                <input type="hidden" :name="'records[' + index + '][student_id]'" :value="student.id">
                                <input type="hidden" :name="'records[' + index + '][status]'" :value="student.status">

                                <!-- Buttons H S I A T -->
                                <button type="button" @click="student.status = 'hadir'" 
                                    class="w-6 h-6 rounded-full text-[9px] font-black flex items-center justify-center transition-all"
                                    :class="student.status === 'hadir' ? 'bg-teal-500 text-white shadow-md shadow-teal-500/30' : 'bg-gray-100 text-gray-400 hover:bg-gray-200'">
                                    H
                                </button>
                                <button type="button" @click="student.status = 'sakit'" 
                                    class="w-6 h-6 rounded-full text-[9px] font-black flex items-center justify-center transition-all"
                                    :class="student.status === 'sakit' ? 'bg-yellow-400 text-white shadow-md shadow-yellow-400/30' : 'bg-gray-100 text-gray-400 hover:bg-gray-200'">
                                    S
                                </button>
                                <button type="button" @click="student.status = 'izin'" 
                                    class="w-6 h-6 rounded-full text-[9px] font-black flex items-center justify-center transition-all"
                                    :class="student.status === 'izin' ? 'bg-blue-500 text-white shadow-md shadow-blue-500/30' : 'bg-gray-100 text-gray-400 hover:bg-gray-200'">
                                    I
                                </button>
                                <button type="button" @click="student.status = 'alpa'" 
                                    class="w-6 h-6 rounded-full text-[9px] font-black flex items-center justify-center transition-all"
                                    :class="student.status === 'alpa' ? 'bg-red-500 text-white shadow-md shadow-red-500/30' : 'bg-gray-100 text-gray-400 hover:bg-gray-200'">
                                    A
                                </button>
                                <button type="button" @click="student.status = 'terlambat'" 
                                    class="w-6 h-6 rounded-full text-[9px] font-black flex items-center justify-center transition-all"
                                    :class="student.status === 'terlambat' ? 'bg-orange-500 text-white shadow-md shadow-orange-500/30' : 'bg-gray-100 text-gray-400 hover:bg-gray-200'">
                                    T
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Empty State -->
            <div x-show="students.length === 0 && !loading && loaded" x-transition class="bg-white rounded-2xl p-6 text-center border border-gray-100 shadow-sm mt-4">
                <div class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tidak ada siswa di kelas ini.</p>
            </div>

            <!-- Hidden date for form -->
            <input type="hidden" name="date" :value="date">

            <!-- Bottom Actions -->
            <div x-show="students.length > 0" class="mt-6 mb-4">
                <div class="flex gap-2">
                    <a href="{{ route('attendances.index') }}" class="flex-1 text-center bg-gray-100 text-gray-700 rounded-xl py-3.5 text-xs font-black hover:bg-gray-200 transition-colors flex items-center justify-center">
                        Batal
                    </a>
                    <button type="button" @click="confirmSubmit()" class="flex-[2] bg-purple-600 text-white rounded-xl py-3.5 text-xs font-black shadow-lg shadow-purple-500/30 hover:bg-purple-700 transition-colors active:scale-[0.98]">
                        Simpan Absensi
                    </button>
                </div>
            </div>
            
            <!-- Native Alpine Confirmation Modal -->
            <div x-show="showConfirmModal" style="display: none;" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center p-0 sm:p-4" x-cloak>
                <div x-show="showConfirmModal" 
                     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
                     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                     class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showConfirmModal = false"></div>
                     
                <div x-show="showConfirmModal" 
                     x-transition:enter="transform transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:opacity-0" x-transition:enter-end="translate-y-0 sm:opacity-100" 
                     x-transition:leave="transform transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:opacity-0" 
                     class="relative w-full max-w-lg bg-white rounded-t-[2rem] sm:rounded-[2rem] p-6 pb-8 sm:pb-6 shadow-2xl pointer-events-auto">
                    
                    <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>
                    
                    <h3 class="text-xl font-black text-gray-900 mb-6 text-center">Konfirmasi Absensi</h3>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-start pb-3 border-b border-gray-100 gap-4">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider shrink-0 w-24">Tanggal</span>
                            <span class="text-sm font-black text-gray-800 text-right" x-text="formatDate(date)"></span>
                        </div>
                        <div class="flex justify-between items-start pb-3 border-b border-gray-100 gap-4">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider shrink-0 w-24">Kelas</span>
                            <span class="text-sm font-black text-gray-800 text-right" x-text="selectedClassName"></span>
                        </div>
                        
                        <div class="bg-gray-50 rounded-xl p-4 mt-4">
                            <p class="text-[10px] font-black text-gray-500 uppercase tracking-wider mb-3 text-center">Rekapitulasi (<span x-text="students.length"></span> Siswa)</p>
                            <div class="grid grid-cols-5 gap-2">
                                <div class="flex flex-col items-center justify-center bg-teal-100/50 rounded-lg py-2">
                                    <span class="text-sm font-black text-teal-700" x-text="students.filter(s => s.status === 'hadir').length"></span>
                                    <span class="text-[9px] font-bold text-teal-600 mt-0.5">Hadir</span>
                                </div>
                                <div class="flex flex-col items-center justify-center bg-yellow-100/50 rounded-lg py-2">
                                    <span class="text-sm font-black text-yellow-700" x-text="students.filter(s => s.status === 'sakit').length"></span>
                                    <span class="text-[9px] font-bold text-yellow-600 mt-0.5">Sakit</span>
                                </div>
                                <div class="flex flex-col items-center justify-center bg-blue-100/50 rounded-lg py-2">
                                    <span class="text-sm font-black text-blue-700" x-text="students.filter(s => s.status === 'izin').length"></span>
                                    <span class="text-[9px] font-bold text-blue-600 mt-0.5">Izin</span>
                                </div>
                                <div class="flex flex-col items-center justify-center bg-red-100/50 rounded-lg py-2">
                                    <span class="text-sm font-black text-red-700" x-text="students.filter(s => s.status === 'alpa').length"></span>
                                    <span class="text-[9px] font-bold text-red-600 mt-0.5">Alpa</span>
                                </div>
                                <div class="flex flex-col items-center justify-center bg-orange-100/50 rounded-lg py-2">
                                    <span class="text-sm font-black text-orange-700" x-text="students.filter(s => s.status === 'terlambat').length"></span>
                                    <span class="text-[9px] font-bold text-orange-600 mt-0.5">Telat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="w-full flex gap-3 mt-8">
                        <button type="button" @click="showConfirmModal = false" class="flex-1 py-4 px-4 rounded-2xl bg-gray-100 text-gray-700 font-black text-sm hover:bg-gray-200 transition-colors">Periksa Lagi</button>
                        <button type="button" @click="submitForm()" class="flex-1 py-4 px-4 rounded-2xl bg-purple-600 text-white font-black text-sm hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30">Ya, Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function attendanceForm() {
            return {
                date: '{{ old("date", date("Y-m-d")) }}',
                students: [],
                loading: false,
                loaded: false,
                showConfirmModal: false,
                selectedClassName: '-',

                init() {
                    const vm = this;
                    $(this.$refs.classSelect).on('change', function() {
                        const classId = $(this).val();
                        
                        // Always update the class name for the modal
                        vm.selectedClassName = classId ? $(this).find('option:selected').text() : '-';

                        if (!classId) {
                            vm.students = [];
                            vm.loaded = false;
                            return;
                        }
                        vm.loadStudents(classId);
                    });

                    const params = new URLSearchParams(window.location.search);
                    const preselect = params.get('class_id');
                    if (preselect) {
                        this.$nextTick(() => {
                            $(this.$refs.classSelect).val(preselect).trigger('change');
                        });
                    }
                },

                formatDate(dateString) {
                    if (!dateString) return '-';
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    const d = new Date(dateString);
                    if (isNaN(d)) return dateString;
                    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
                },

                async loadStudents(classId) {
                    this.loading = true;
                    this.students = [];
                    this.loaded = false;
                    try {
                        const res = await fetch(`/attendances/students-by-class/${classId}`);
                        const data = await res.json();
                        this.students = data.map(s => ({ ...s, status: 'hadir' }));
                        this.loaded = true;
                    } catch (e) {
                        console.error(e);
                        this.students = [];
                        this.loaded = true;
                    } finally {
                        this.loading = false;
                    }
                },

                setAllStatus(status) {
                    this.students.forEach(s => s.status = status);
                },

                confirmSubmit() {
                    if (this.$refs.form.reportValidity()) {
                        this.showConfirmModal = true;
                    }
                },

                submitForm() {
                    this.$refs.form.submit();
                }
            };
        }
    </script>
</x-app-layout>
