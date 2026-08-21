<x-app-layout>
    <x-slot name="title">Isi Jurnal Mengajar</x-slot>

    <div class="p-5 pt-4 relative" x-data="journalForm()">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('teaching-journals.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Isi Jurnal Mengajar</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5 uppercase tracking-wider">Catat KBM dan Absensi Kelas</p>
            </div>
        </div>

        <form x-ref="journalForm" action="{{ route('teaching-journals.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            @if($errors->any())
                <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-sm font-bold border border-red-100">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tabs Navigation -->
            <div class="flex bg-gray-100 rounded-xl p-1 mb-2">
                <button type="button" @click="activeTab = 'jurnal'" 
                    class="flex-1 py-3 px-2 rounded-lg text-xs font-black uppercase tracking-wider transition-all duration-200 whitespace-normal break-words leading-tight"
                    :class="activeTab === 'jurnal' ? 'bg-white text-purple-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'">
                    1. Jurnal & Penugasan
                </button>
                <button type="button" @click="activeTab = 'presensi'" 
                    class="flex-1 py-3 px-2 rounded-lg text-xs font-black uppercase tracking-wider transition-all duration-200 flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-2 whitespace-normal break-words leading-tight"
                    :class="activeTab === 'presensi' ? 'bg-white text-purple-700 shadow-sm' : 'text-gray-400 hover:text-gray-600'">
                    <span>2. Presensi Siswa</span>
                    <span x-show="students.length > 0" class="bg-purple-100 text-purple-700 py-0.5 px-2 rounded-md text-[10px]" x-text="students.length"></span>
                </button>
            </div>

            <!-- Tab 1: Jurnal -->
            <div x-show="activeTab === 'jurnal'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Kolom Kiri -->
                    <div class="lg:col-span-8 space-y-6">
                        <!-- Detail Pelajaran -->
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                                <h3 class="text-sm font-black text-gray-900">Detail Pelajaran</h3>
                            </div>
                            <div class="p-6 space-y-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Pilih Jadwal (Opsional)</label>
                                        <select x-model="selectedSchedule" @change="fillFromSchedule()" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                            <option value="">-- Isi Manual --</option>
                                            @foreach($schedules as $entry)
                                                <option value="{{ $entry->id }}" 
                                                    data-class="{{ $entry->schedule->class_id }}"
                                                    data-subject="{{ $entry->subject_id }}"
                                                    data-timeslot="{{ $entry->time_slot_id }}">
                                                    Jam ke-{{ $entry->timeSlot->sequence }} : {{ $entry->subject->name }} di {{ $entry->schedule->classRoom->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="schedule_entry_id" x-model="selectedSchedule">
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Tanggal <span class="text-red-500">*</span></label>
                                        <input type="date" name="date" required value="{{ old('date', $today->format('Y-m-d')) }}" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Jam Ke (Opsional)</label>
                                        <select name="time_slot_id" x-model="formData.time_slot_id" :tabindex="selectedSchedule ? -1 : 0" :class="selectedSchedule ? 'pointer-events-none bg-gray-200 text-gray-500 opacity-80' : 'bg-gray-50 text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200'" class="w-full border-transparent rounded-2xl px-4 py-3 text-sm font-bold transition-all">
                                            <option value="">-- Pilih Jam --</option>
                                            @foreach($timeSlots as $slot)
                                                <option value="{{ $slot->id }}">Jam ke-{{ $slot->sequence }} ({{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Kelas <span class="text-red-500">*</span></label>
                                        <select name="class_id" x-model="formData.class_id" @change="loadStudents()" required :tabindex="selectedSchedule ? -1 : 0" :class="selectedSchedule ? 'pointer-events-none bg-gray-200 text-gray-500 opacity-80' : 'bg-gray-50 text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200'" class="w-full border-transparent rounded-2xl px-4 py-3 text-sm font-bold transition-all">
                                            <option value="">-- Pilih Kelas --</option>
                                            @foreach($classes as $c)
                                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Mata Pelajaran <span class="text-red-500">*</span></label>
                                        <select name="subject_id" x-model="formData.subject_id" required :tabindex="selectedSchedule ? -1 : 0" :class="selectedSchedule ? 'pointer-events-none bg-gray-200 text-gray-500 opacity-80' : 'bg-gray-50 text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200'" class="w-full border-transparent rounded-2xl px-4 py-3 text-sm font-bold transition-all">
                                            <option value="">-- Pilih Mapel --</option>
                                            @foreach($subjects as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Materi & Jurnal -->
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                                <h3 class="text-sm font-black text-gray-900">Jurnal & Materi</h3>
                            </div>
                            <div class="p-6 space-y-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div class="space-y-1.5">
                                        <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Standar Kompetensi (Opsional)</label>
                                        <textarea name="standar_kompetensi" rows="2" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none">{{ old('standar_kompetensi') }}</textarea>
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Kompetensi Dasar (Opsional)</label>
                                        <textarea name="kompetensi_dasar" rows="2" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none">{{ old('kompetensi_dasar') }}</textarea>
                                    </div>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Materi Pembelajaran <span class="text-red-500">*</span></label>
                                    <textarea name="materi" required rows="3" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none" placeholder="Tuliskan ringkasan materi yang diajarkan...">{{ old('materi') }}</textarea>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Catatan Tambahan (Opsional)</label>
                                    <textarea name="catatan" rows="2" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none" placeholder="Misal: Proyektor rusak, jam potong acara sekolah...">{{ old('catatan') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="lg:col-span-4 space-y-6">
                        <!-- Tugas -->
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex items-center justify-between">
                                <h3 class="text-sm font-black text-gray-900">Penugasan</h3>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="has_assignment" value="1" x-model="hasAssignment" class="sr-only peer">
                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                                </label>
                            </div>
                            
                            <div x-show="hasAssignment" x-transition.opacity class="p-6 space-y-5">
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Jenis Tugas</label>
                                    <div class="flex gap-2">
                                        <label class="flex-1 cursor-pointer">
                                            <input type="radio" name="assignment_type" value="individu" x-model="assignmentType" class="peer sr-only" checked>
                                            <div class="text-center px-4 py-2 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-600 transition-colors">Individu</div>
                                        </label>
                                        <label class="flex-1 cursor-pointer">
                                            <input type="radio" name="assignment_type" value="kelompok" x-model="assignmentType" class="peer sr-only">
                                            <div class="text-center px-4 py-2 rounded-xl text-xs font-bold border border-gray-200 text-gray-500 peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-600 transition-colors">Kelompok</div>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Judul Tugas <span class="text-red-500">*</span></label>
                                    <input type="text" name="assignment_title" :required="hasAssignment" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                </div>
                                
                                <div class="space-y-1.5" x-show="assignmentType === 'kelompok'">
                                    <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Catatan Pembagian Kelompok</label>
                                    <textarea name="assignment_group_notes" rows="2" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-medium text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all resize-none"></textarea>
                                </div>
                                
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">Tenggat Waktu (Opsional)</label>
                                    <input type="date" name="assignment_due_date" class="w-full bg-gray-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                                </div>
                                
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-black text-gray-500 uppercase tracking-wider">File Lampiran (PDF/DOCX, Max 5MB)</label>
                                    <input type="file" name="assignment_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.rar" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-purple-50 file:text-purple-600 hover:file:bg-purple-100 transition-colors bg-gray-50 rounded-2xl">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Presensi Siswa -->
            <div x-show="activeTab === 'presensi'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;" x-cloak>
                <div x-show="students.length === 0" class="bg-white rounded-2xl p-6 text-center shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-gray-400">Silakan pilih kelas pada tab Jurnal terlebih dahulu.</p>
                </div>
                
                <div x-show="students.length > 0" class="space-y-4">
                    <!-- Label Kelas & Mapel -->
                    <div class="bg-purple-50 text-purple-700 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm border border-purple-100">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <div>
                                <p class="text-[9px] font-bold uppercase tracking-wider text-purple-500 mb-0.5">Mata Pelajaran & Kelas</p>
                                <p class="text-xs font-black text-purple-900" x-text="getSubjectName() + ' • ' + getClassName()"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Matrix Summary Card -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3">
                        <div class="flex justify-between items-center mb-3 border-b border-gray-100 pb-2">
                            <span class="text-[10px] font-black text-gray-500 uppercase tracking-wider">Ringkasan (<span x-text="students.length"></span> Siswa)</span>
                            <button type="button" @click="setAllStatus('hadir')" class="bg-purple-100 text-purple-700 rounded-md px-2.5 py-1 text-[9px] font-black uppercase tracking-wider hover:bg-purple-200 transition-colors">
                                Hadir Semua
                            </button>
                        </div>
                        <div class="grid grid-cols-4 gap-2">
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
                        </div>
                    </div>
                    
                    <!-- Student List (Zebra Strip) -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="divide-y divide-gray-100">
                            <template x-for="(student, index) in students" :key="student.id">
                                <div class="flex items-center justify-between px-3 py-3 transition-colors gap-2" :class="index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50'">
                                    
                                    <div class="flex-1 min-w-0 pr-1">
                                        <span class="text-xs font-bold text-gray-900 truncate block" x-text="student.full_name"></span>
                                    </div>
                                    
                                    <div class="shrink-0 flex items-center gap-1">
                                        <input type="hidden" :name="'attendances[' + student.id + ']'" :value="student.status">

                                        <!-- Buttons H S I A -->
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
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <button type="button" @click="showConfirmationModal = true" class="w-full px-6 py-4 bg-purple-600 text-white rounded-2xl text-sm font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30 flex items-center justify-center gap-2 mt-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                Simpan Jurnal Mengajar
            </button>

            <!-- Modal Konfirmasi -->
            <div x-show="showConfirmationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm" style="display: none;" x-cloak>
                <div @click.away="showConfirmationModal = false" class="bg-white rounded-3xl shadow-xl w-full max-w-md overflow-hidden transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-black text-gray-900">Konfirmasi Simpan</h3>
                            <button type="button" @click="showConfirmationModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="bg-purple-50 p-4 rounded-xl border border-purple-100">
                                <p class="text-[10px] font-bold text-purple-600 uppercase tracking-wider mb-1">Materi & Kelas</p>
                                <p class="text-sm font-black text-purple-900" x-text="getSubjectName() + ' • ' + getClassName()"></p>
                                <p class="text-xs text-purple-800 mt-2 line-clamp-2" x-text="document.querySelector('textarea[name=\'topic\']') ? (document.querySelector('textarea[name=\'topic\']').value || 'Materi belum diisi') : 'Materi belum diisi'"></p>
                            </div>
                            
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-3">Ringkasan Presensi</p>
                                <div class="grid grid-cols-4 gap-2 text-center">
                                    <div>
                                        <p class="text-lg font-black text-teal-600" x-text="students.filter(s => s.status === 'hadir').length"></p>
                                        <p class="text-[9px] font-bold text-teal-600 mt-0.5 uppercase tracking-wider">Hadir</p>
                                    </div>
                                    <div>
                                        <p class="text-lg font-black text-yellow-600" x-text="students.filter(s => s.status === 'sakit').length"></p>
                                        <p class="text-[9px] font-bold text-yellow-600 mt-0.5 uppercase tracking-wider">Sakit</p>
                                    </div>
                                    <div>
                                        <p class="text-lg font-black text-blue-600" x-text="students.filter(s => s.status === 'izin').length"></p>
                                        <p class="text-[9px] font-bold text-blue-600 mt-0.5 uppercase tracking-wider">Izin</p>
                                    </div>
                                    <div>
                                        <p class="text-lg font-black text-red-600" x-text="students.filter(s => s.status === 'alpa').length"></p>
                                        <p class="text-[9px] font-bold text-red-600 mt-0.5 uppercase tracking-wider">Alpa</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex gap-3">
                            <button type="button" @click="showConfirmationModal = false" class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl text-xs font-bold hover:bg-gray-200 transition-colors uppercase tracking-wider">
                                Kembali
                            </button>
                            <button type="button" @click="$refs.journalForm.submit()" class="flex-1 px-4 py-3 bg-purple-600 text-white rounded-xl text-xs font-black hover:bg-purple-700 transition-colors shadow-md shadow-purple-500/30 uppercase tracking-wider">
                                Ya, Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('journalForm', () => ({
                showConfirmationModal: false,
                activeTab: 'jurnal',
                selectedSchedule: '{{ request('schedule_id') }}',
                formData: {
                    class_id: '{{ old('class_id') }}',
                    subject_id: '{{ old('subject_id') }}',
                    time_slot_id: '{{ old('time_slot_id') }}'
                },
                students: [],
                hasAssignment: {{ old('has_assignment') ? 'true' : 'false' }},
                assignmentType: '{{ old('assignment_type', 'individu') }}',
                
                init() {
                    if (this.selectedSchedule) {
                        this.$nextTick(() => {
                            this.fillFromSchedule();
                        });
                    } else if (this.formData.class_id) {
                        this.loadStudents();
                    }
                },
                
                fillFromSchedule() {
                    if (!this.selectedSchedule) return;
                    
                    const select = document.querySelector(`select[x-model="selectedSchedule"]`);
                    if (!select) return;
                    const option = select.querySelector(`option[value="${this.selectedSchedule}"]`);
                    
                    if (option) {
                        this.formData.class_id = option.dataset.class;
                        this.formData.subject_id = option.dataset.subject;
                        this.formData.time_slot_id = option.dataset.timeslot;
                        this.loadStudents();
                    }
                },
                
                loadStudents() {
                    if (!this.formData.class_id) {
                        this.students = [];
                        return;
                    }
                    
                    fetch(`/attendances/students-by-class/${this.formData.class_id}`)
                        .then(res => res.json())
                        .then(data => {
                            // Assign default status "hadir"
                            this.students = data.map(s => ({...s, status: 'hadir'}));
                        });
                },
                
                setAllStatus(status) {
                    this.students = this.students.map(s => ({...s, status: status}));
                },
                
                getClassName() {
                    if (!this.formData.class_id) return '-';
                    const select = document.querySelector('select[name="class_id"]');
                    if (!select) return '-';
                    const option = select.querySelector(`option[value="${this.formData.class_id}"]`);
                    return option ? option.text : '-';
                },
                
                getSubjectName() {
                    if (!this.formData.subject_id) return '-';
                    const select = document.querySelector('select[name="subject_id"]');
                    if (!select) return '-';
                    const option = select.querySelector(`option[value="${this.formData.subject_id}"]`);
                    return option ? option.text : '-';
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
