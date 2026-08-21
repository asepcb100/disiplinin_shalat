<x-app-layout>
    <div x-data="extracurricularDetail()" class="p-4 md:p-6 space-y-6">

        <!-- ===== HEADER ===== -->
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('extracurriculars.index') }}" class="w-10 h-10 bg-white rounded-2xl flex items-center justify-center shadow-sm border border-gray-200 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-all shrink-0" title="Kembali ke Daftar Ekskul">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl md:text-2xl font-black text-gray-900 tracking-tight">{{ $extracurricular->name }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-purple-100 text-purple-700 border border-purple-200">{{ $extracurricular->code }}</span>
                    </div>
                    <p class="text-xs font-bold text-gray-400 mt-0.5">Detail Ekstrakurikuler, Anggota & Log Presensi Sesi</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($extracurricular->is_active)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Aktif
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        Nonaktif
                    </span>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl p-4 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="text-xs md:text-sm font-bold">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <p class="text-xs md:text-sm font-bold">{{ session('error') }}</p>
            </div>
        @endif

        <!-- ===== MAIN CONTENT GRID ===== -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- LEFT COLUMN: Card Informasi Ekskul -->
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between space-y-5">
                    
                    {{-- Avatar / Header Icon --}}
                    <div class="flex items-center gap-4 border-b border-gray-100 pb-4">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-400 to-amber-500 text-white flex items-center justify-center font-black text-2xl shadow-md shadow-orange-500/20 shrink-0">
                            {{ strtoupper(substr($extracurricular->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-black text-gray-900 truncate" title="{{ $extracurricular->name }}">{{ $extracurricular->name }}</h3>
                            <p class="text-xs font-bold text-gray-400 mt-0.5">Ekstrakurikuler Sekolah</p>
                        </div>
                    </div>

                    {{-- Attribute Grid --}}
                    <div class="space-y-3.5 text-xs">
                        <div class="flex justify-between items-center py-1 border-b border-gray-50">
                            <span class="font-bold text-gray-400 uppercase tracking-wider text-[10px]">Pembina</span>
                            <span class="font-black text-gray-800">{{ $extracurricular->coach->user->name ?? 'Belum Ditentukan' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-gray-50">
                            <span class="font-bold text-gray-400 uppercase tracking-wider text-[10px]">Jadwal Rutin</span>
                            <span class="font-black text-gray-800 capitalize">{{ $extracurricular->schedule_day ?? '-' }}, {{ $extracurricular->schedule_time ? substr($extracurricular->schedule_time, 0, 5) : '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-gray-50">
                            <span class="font-bold text-gray-400 uppercase tracking-wider text-[10px]">Lokasi</span>
                            <span class="font-black text-gray-800">{{ $extracurricular->location ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-gray-50">
                            <span class="font-bold text-gray-400 uppercase tracking-wider text-[10px]">Total Anggota</span>
                            <span class="font-black text-[#0F4C5C] text-sm">
                                {{ $extracurricular->students->count() }}
                                @if($extracurricular->quota)
                                    <span class="text-xs text-gray-400 font-bold">/ {{ $extracurricular->quota }} siswa</span>
                                @endif
                            </span>
                        </div>
                        @if($extracurricular->description)
                        <div class="pt-1">
                            <span class="font-bold text-gray-400 uppercase tracking-wider text-[10px] block mb-1">Deskripsi</span>
                            <p class="text-xs font-medium text-gray-600 leading-relaxed bg-gray-50 p-3 rounded-2xl border border-gray-100">{{ $extracurricular->description }}</p>
                        </div>
                        @endif
                    </div>

                </div>
            </div>

            <!-- RIGHT COLUMN: Tabs Peserta & Sesi -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col min-h-[480px]">
                    
                    {{-- Tabs Header Bar --}}
                    <div class="p-4 bg-gray-50/70 border-b border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div class="flex bg-gray-200/80 p-1 rounded-2xl w-full sm:w-auto">
                            <button type="button" @click="activeTab = 'peserta'"
                                :class="activeTab === 'peserta' ? 'bg-white text-purple-700 shadow-sm font-black' : 'text-gray-500 font-bold hover:text-gray-700'"
                                class="px-5 py-2 rounded-xl text-xs transition-all flex-1 sm:flex-none flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                Anggota ({{ $extracurricular->students->count() }})
                            </button>
                            <button type="button" @click="activeTab = 'sesi'"
                                :class="activeTab === 'sesi' ? 'bg-white text-emerald-700 shadow-sm font-black' : 'text-gray-500 font-bold hover:text-gray-700'"
                                class="px-5 py-2 rounded-xl text-xs transition-all flex-1 sm:flex-none flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Sesi Pertemuan ({{ $extracurricular->sessions()->count() }})
                            </button>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="w-full sm:w-auto">
                            <button type="button" x-show="activeTab === 'peserta'" @click="showAddModal = true"
                                class="w-full sm:w-auto px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 shadow-md shadow-purple-500/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                Tambah Peserta
                            </button>
                            <button type="button" x-show="activeTab === 'sesi'" @click="showSessionModal = true" style="display: none;"
                                class="w-full sm:w-auto px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 shadow-md shadow-emerald-500/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                Buat Sesi Baru
                            </button>
                        </div>
                    </div>

                    {{-- TAB CONTENT: PESERTA --}}
                    <div x-show="activeTab === 'peserta'" class="p-4 flex-1 flex flex-col">
                        
                        {{-- Search Filter Input --}}
                        <div class="mb-4 relative">
                            <input x-model="searchQuery" type="text" placeholder="Cari nama siswa, NIS atau kelas..."
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-purple-200 focus:border-purple-500 transition-all">
                            <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>

                        {{-- Table List --}}
                        <div class="overflow-x-auto rounded-2xl border border-gray-100 flex-1">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                        <th class="py-3 px-4 w-12 text-center">No</th>
                                        <th class="py-3 px-4">Nama Siswa</th>
                                        <th class="py-3 px-4">Kelas</th>
                                        <th class="py-3 px-4">NIS / NISN</th>
                                        <th class="py-3 px-4 text-center w-20">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs font-bold text-gray-700">
                                    @forelse($extracurricular->students as $index => $student)
                                    <tr x-show="searchQuery === '' || '{{ strtolower(addslashes($student->full_name)) }}'.includes(searchQuery.toLowerCase()) || '{{ $student->nis }}'.includes(searchQuery)"
                                        class="hover:bg-purple-50/50 transition-colors">
                                        <td class="py-3 px-4 text-center text-gray-400 font-mono">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-black text-gray-900">{{ $student->full_name }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-gray-600">{{ $student->classRoom->name ?? '-' }}</td>
                                        <td class="py-3 px-4 font-mono text-gray-500">
                                            {{ $student->nis }} <span class="text-gray-300 text-[10px]">/ {{ $student->nisn }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <form action="{{ route('extracurriculars.unenroll', [$extracurricular->id, $student->id]) }}" method="POST" id="unenroll-form-{{ $student->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmUnenroll('unenroll-form-{{ $student->id }}')"
                                                    class="w-7 h-7 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all inline-flex items-center justify-center shadow-xs" title="Keluarkan Siswa">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-gray-400">
                                            <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-2 text-gray-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                            </div>
                                            <p class="text-xs font-bold">Belum ada peserta terdaftar.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TAB CONTENT: SESI PERTEMUAN --}}
                    <div x-show="activeTab === 'sesi'" style="display: none;" class="p-4 flex-1 flex flex-col">
                        <div class="overflow-x-auto rounded-2xl border border-gray-100 flex-1">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                        <th class="py-3 px-4 w-12 text-center">No</th>
                                        <th class="py-3 px-4">Tanggal Sesi</th>
                                        <th class="py-3 px-4">Agenda / Catatan</th>
                                        <th class="py-3 px-4 text-center">Kehadiran</th>
                                        <th class="py-3 px-4 text-center w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs font-bold text-gray-700">
                                    @forelse($extracurricular->sessions()->orderByDesc('date')->get() as $index => $session)
                                    <tr class="hover:bg-emerald-50/50 transition-colors">
                                        <td class="py-3 px-4 text-center text-gray-400 font-mono">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-black text-gray-900">{{ \Carbon\Carbon::parse($session->date)->translatedFormat('d M Y') }}</div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-gray-800">{{ $session->agenda ?? '-' }}</div>
                                            @if($session->notes)
                                                <div class="text-[11px] text-gray-400 mt-0.5 truncate max-w-xs">{{ $session->notes }}</div>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            @php
                                                $hadir = $session->attendances()->where('status', 'hadir')->count();
                                                $total = $extracurricular->students->count();
                                            @endphp
                                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black">
                                                {{ $hadir }} / {{ $total }} Hadir
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <a href="{{ route('extracurriculars.sessions.show', [$extracurricular->id, $session->id]) }}"
                                                class="px-3 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white rounded-xl text-[11px] font-bold transition-all inline-flex items-center gap-1 shadow-xs">
                                                <span>Presensi</span>
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-gray-400">
                                            <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-2 text-gray-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                            <p class="text-xs font-bold">Belum ada sesi pertemuan yang dibuat.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- ===== MODAL: BUAT SESI PERTEMUAN ===== -->
        <div x-show="showSessionModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4" style="display: none;">
            <div x-show="showSessionModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                @click.away="showSessionModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
                
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-base font-black text-gray-900">Buat Sesi Pertemuan</h3>
                    <button type="button" @click="showSessionModal = false" class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('extracurriculars.sessions.store', $extracurricular->id) }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Tanggal Pertemuan <span class="text-red-500">*</span></label>
                            <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full bg-gray-50 border border-gray-200 text-xs font-bold text-gray-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Agenda / Materi</label>
                            <input type="text" name="agenda" placeholder="Contoh: Latihan Rutin, Persiapan Lomba..." class="w-full bg-gray-50 border border-gray-200 text-xs font-bold text-gray-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500">
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" @click="showSessionModal = false" class="px-4 py-2.5 rounded-xl font-bold text-xs text-gray-500 hover:bg-gray-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl font-black text-xs text-white bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-500/20 transition-all">Simpan & Isi Presensi</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ===== MODAL: TAMBAH PESERTA (SELECT2) ===== -->
        <div x-show="showAddModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4" style="display: none;">
            <div x-show="showAddModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                @click.away="showAddModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden flex flex-col max-h-[90vh]">
                
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 shrink-0">
                    <h3 class="text-base font-black text-gray-900">Tambah Peserta Ekskul</h3>
                    <button type="button" @click="showAddModal = false" class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('extracurriculars.enroll', $extracurricular->id) }}" method="POST" class="flex flex-col flex-1 overflow-hidden" id="enroll-form">
                    @csrf
                    <div class="p-6 overflow-y-auto space-y-4">
                        <div class="bg-purple-50 text-purple-700 p-3.5 rounded-2xl text-xs font-bold leading-relaxed border border-purple-100">
                            Pilih satu atau lebih siswa untuk didaftarkan ke ekskul ini. Siswa yang sudah terdaftar tidak akan muncul kembali dalam pilihan.
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Pilih Siswa <span class="text-red-500">*</span></label>
                            <select name="student_ids[]" id="student-select" class="w-full text-xs" multiple="multiple" required>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->full_name }} - {{ $student->classRoom->name ?? 'Belum ada kelas' }} (NIS: {{ $student->nis }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2 shrink-0">
                        <button type="button" @click="showAddModal = false" class="px-4 py-2.5 rounded-xl font-bold text-xs text-gray-500 hover:bg-gray-200 transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl font-black text-xs text-white bg-purple-600 hover:bg-purple-700 shadow-md shadow-purple-500/20 transition-all">Simpan Peserta</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function extracurricularDetail() {
            return {
                activeTab: 'peserta',
                showAddModal: false,
                showSessionModal: false,
                searchQuery: '',
                init() {
                    this.$watch('showAddModal', value => {
                        if (value) {
                            setTimeout(() => {
                                $('#student-select').select2({
                                    placeholder: 'Ketik nama atau NISN siswa...',
                                    width: '100%',
                                    dropdownParent: $('#enroll-form')
                                });
                            }, 50);
                        } else {
                            if ($('#student-select').hasClass('select2-hidden-accessible')) {
                                $('#student-select').select2('destroy');
                            }
                        }
                    });
                }
            }
        }

        function confirmUnenroll(formId) {
            Swal.fire({
                title: 'Keluarkan Siswa?',
                text: "Siswa akan dihapus dari daftar peserta ekskul ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Keluarkan',
                cancelButtonText: '<span class="text-gray-700">Batal</span>',
                customClass: {
                    popup: 'rounded-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                    title: 'text-xl font-black text-gray-900',
                    htmlContainer: 'text-sm font-bold text-gray-500',
                    actions: 'w-full flex-col gap-2 mt-6 px-4',
                    confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-red-500/30 m-0',
                    cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
