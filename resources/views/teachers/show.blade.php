<x-app-layout>
    <x-slot name="title">Detail Guru</x-slot>

    <!-- Modal Alpine Data -->
    <div x-data="{ activeTab: 'mapel', showSubjectModal: false, showEditModal: false, editFormAction: '', editSubjectId: '', editClassId: '', editHours: '' }" class="pt-6 pb-24 px-4 sm:px-6 lg:px-8 max-w-[90rem] mx-auto">
        
        <!-- Header -->
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('teachers.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-purple-600 hover:border-purple-200 transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="flex-1">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Detail Guru</h2>
                <p class="text-[11px] font-bold text-gray-500 mt-0.5">Informasi detail profil dan riwayat mengajar</p>
            </div>
        </div>


        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-2xl mb-6 text-sm font-bold border border-red-100 flex items-center gap-3">
                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Profile Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                <!-- Photo -->
                <div class="w-full md:w-48 shrink-0">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->user->name) }}&size=200&background=random" alt="{{ $teacher->user->name }}" class="w-full aspect-[3/4] md:w-48 md:h-56 object-cover rounded-2xl shadow-sm border border-gray-100">
                </div>
                
                <!-- Info -->
                <div class="flex-1 w-full">
                    <div class="mb-6">
                        <h2 class="text-2xl font-black text-gray-900 tracking-tight">{{ $teacher->user->name }}</h2>
                        <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full bg-teal-50 text-teal-600 text-[11px] font-black uppercase tracking-wider">
                            {{ $teacher->specialization ?? 'Guru Umum' }}
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-12 gap-y-4">
                        <!-- Column 1 -->
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">NIP / NUPTK</p>
                                    <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $teacher->employee_number ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Email</p>
                                    <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $teacher->user->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">No. HP</p>
                                    <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $teacher->user->phone ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status</p>
                                    <p class="text-sm font-bold text-emerald-500 mt-0.5">{{ $teacher->user->is_active ? 'Aktif' : 'Non-Aktif' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Column 2 -->
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Wali Kelas</p>
                                    <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $teacher->homeroomClass->name ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tugas Tambahan</p>
                                    <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $teacher->specialization ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer Buttons -->
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('teachers.edit', $teacher->id) }}" class="px-5 py-2.5 bg-emerald-500 text-white rounded-xl text-sm font-black hover:bg-emerald-600 transition-colors flex items-center justify-center gap-2 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Edit Profil
                        </a>
                        <button type="button" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-50 transition-colors flex items-center justify-center gap-2 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak Profil
                        </button>
                        <button type="button" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-50 transition-colors flex items-center justify-center gap-2 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Reset Password
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Stat 1 -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-none">{{ $teacher->teachingLoads->sum('hours') }} <span class="text-sm font-bold">JP</span></h3>
                    <p class="text-[11px] font-bold text-gray-500 mt-1">Jam Mengajar / Minggu</p>
                </div>
            </div>
            
            <!-- Stat 2 -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-none">{{ $teacher->teachingLoads->groupBy('class_room_id')->count() }}</h3>
                    <p class="text-[11px] font-bold text-gray-500 mt-1">Kelas Diampu</p>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-none">{{ $teacher->teachingLoads->groupBy('subject_id')->count() }}</h3>
                    <p class="text-[11px] font-bold text-gray-500 mt-1">Mata Pelajaran</p>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="bg-white rounded-3xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-gray-900 leading-none">96%</h3>
                    <p class="text-[11px] font-bold text-gray-500 mt-1">Kehadiran (Semester Ini)</p>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6 overflow-x-auto no-scrollbar">
            <div class="flex items-center px-2 min-w-max">
                <button @click="activeTab = 'mapel'" :class="activeTab === 'mapel' ? 'text-emerald-600 border-emerald-500 font-black' : 'text-gray-500 hover:text-gray-700 border-transparent hover:border-gray-300 font-bold'" class="px-6 py-4 text-sm border-b-2 transition-colors flex items-center gap-2">
                    Mata Pelajaran
                    <span class="bg-purple-100 text-purple-600 px-2 py-0.5 rounded-full text-[10px] font-black">{{ $teacher->teachingLoads->groupBy('subject_id')->count() }}</span>
                </button>
                <button @click="activeTab = 'jadwal'" :class="activeTab === 'jadwal' ? 'text-emerald-600 border-emerald-500 font-black' : 'text-gray-500 hover:text-gray-700 border-transparent hover:border-gray-300 font-bold'" class="px-6 py-4 text-sm border-b-2 transition-colors">
                    Jadwal Mengajar
                </button>
                <button @click="activeTab = 'presensi'" :class="activeTab === 'presensi' ? 'text-emerald-600 border-emerald-500 font-black' : 'text-gray-500 hover:text-gray-700 border-transparent hover:border-gray-300 font-bold'" class="px-6 py-4 text-sm border-b-2 transition-colors">
                    Presensi
                </button>
                <button @click="activeTab = 'riwayat'" :class="activeTab === 'riwayat' ? 'text-emerald-600 border-emerald-500 font-black' : 'text-gray-500 hover:text-gray-700 border-transparent hover:border-gray-300 font-bold'" class="px-6 py-4 text-sm border-b-2 transition-colors">
                    Riwayat Aktivitas Mengajar
                </button>
                <button @click="activeTab = 'dokumen'" :class="activeTab === 'dokumen' ? 'text-emerald-600 border-emerald-500 font-black' : 'text-gray-500 hover:text-gray-700 border-transparent hover:border-gray-300 font-bold'" class="px-6 py-4 text-sm border-b-2 transition-colors">
                    Dokumen
                </button>
            </div>
        </div>

        <!-- Tab Contents -->
        <div>
            
            <!-- Tab: Mata Pelajaran -->
            <div x-show="activeTab === 'mapel'" style="display: none;">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <h3 class="text-sm font-black text-gray-900">Mata Pelajaran yang Diampu</h3>
                        </div>
                        <button @click="showSubjectModal = true" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-xs font-black hover:bg-gray-50 transition-colors flex items-center gap-1.5 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Mata Pelajaran
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Kelas</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Jumlah Jam</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($teacher->teachingLoads as $load)
                                <tr class="odd:bg-white even:bg-slate-50 hover:bg-purple-50 transition-colors">
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-900">{{ $load->subject->name }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-600">{{ $load->classRoom->name }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-teal-600 text-center">{{ $load->hours }} JP</td>
                                    <td class="px-3 py-2 border border-gray-200 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <button type="button" @click="showEditModal = true; editFormAction = '{{ route('teachers.subjects.update', [$teacher->id, $load->id]) }}'; editSubjectId = '{{ $load->subject_id }}'; editClassId = '{{ $load->class_room_id }}'; editHours = '{{ $load->hours }}'; $nextTick(() => { $('#edit-subject').val(editSubjectId).trigger('change'); $('#edit-class').val(editClassId).trigger('change'); })" class="w-6 h-6 rounded bg-blue-50 flex items-center justify-center text-blue-500 hover:bg-blue-100 transition-colors border border-blue-100">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            <form action="{{ route('teachers.subjects.destroy', [$teacher->id, $load->id]) }}" method="POST" class="m-0" id="delete-load-{{ $load->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDeleteSubject('{{ $load->id }}')" class="w-6 h-6 rounded bg-red-50 flex items-center justify-center text-red-500 hover:bg-red-100 transition-colors border border-red-100">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-center border border-gray-200 text-xs font-bold text-gray-500">
                                        Belum ada mata pelajaran yang diampu.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab: Jadwal Mengajar -->
            <div x-show="activeTab === 'jadwal'" style="display: none;">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <h3 class="text-sm font-black text-gray-900">Jadwal Mengajar Hari Ini</h3>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center w-16">Jam Ke</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Waktu</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Kelas</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Ruangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todaySchedules as $schedule)
                                <tr class="odd:bg-white even:bg-slate-50 hover:bg-purple-50 transition-colors">
                                    <td class="px-3 py-2 border border-gray-200 font-black text-cyan-600 text-center">{{ $schedule->timeSlot->sequence ?? '-' }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-900 whitespace-nowrap">{{ \Carbon\Carbon::parse($schedule->timeSlot->start_time)->format('H.i') }} - {{ \Carbon\Carbon::parse($schedule->timeSlot->end_time)->format('H.i') }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-700">{{ $schedule->subject->name ?? '-' }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-700">{{ $schedule->schedule->classRoom->name ?? '-' }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-500">{{ $schedule->room->name ?? 'Ruang Kelas' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-4 text-center border border-gray-200 text-xs font-bold text-gray-500">
                                        Tidak ada jadwal mengajar hari ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab: Presensi -->
            <div x-show="activeTab === 'presensi'" style="display: none;">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-gray-500 text-sm font-bold">Data rekapan presensi guru akan ditampilkan di sini.</p>
                </div>
            </div>

            <!-- Tab: Riwayat Mengajar -->
            <div x-show="activeTab === 'riwayat'" style="display: none;">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex items-center gap-3 bg-gray-50/50">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="text-sm font-black text-gray-900">Riwayat Aktivitas Mengajar</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Kelas</th>
                                    <th class="px-3 py-2.5 bg-gray-50 border border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider">Materi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentJournals as $journal)
                                <tr class="odd:bg-white even:bg-slate-50 hover:bg-purple-50 transition-colors">
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-900 whitespace-nowrap">{{ $journal->date->format('d M Y') }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-700">{{ $journal->subject->name ?? '-' }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-700">{{ $journal->classRoom->name ?? '-' }}</td>
                                    <td class="px-3 py-2 border border-gray-200 font-bold text-gray-600">{{ \Illuminate\Support\Str::limit($journal->materi, 50) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-4 text-center border border-gray-200 text-xs font-bold text-gray-500">
                                        Belum ada aktivitas mengajar yang tercatat.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($recentJournals->count() > 0)
                    <div class="border-t border-gray-100 p-3 text-center bg-gray-50/30">
                        <a href="{{ route('teaching-journals.index', ['teacher_id' => $teacher->id]) }}" class="text-xs font-black text-purple-600 hover:text-purple-700 transition-colors inline-flex items-center gap-1">
                            Lihat semua riwayat <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tab: Dokumen -->
            <div x-show="activeTab === 'dokumen'" style="display: none;">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    <p class="text-gray-500 text-sm font-bold">Dokumen dan berkas guru akan ditampilkan di sini.</p>
                </div>
            </div>
            
        </div>

        <!-- Modal Tambah Mapel -->
        <div x-show="showSubjectModal" style="display: none;" class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-0" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showSubjectModal = false"></div>
            
            <!-- Modal Panel -->
            <div class="relative bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden flex flex-col max-h-[90vh] overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-4 sm:scale-95 opacity-0" x-transition:enter-end="translate-y-0 sm:scale-100 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:scale-100 opacity-100" x-transition:leave-end="translate-y-4 sm:scale-95 opacity-0">
                
                <div class="p-6 pb-4 border-b border-gray-100 flex items-center justify-between bg-slate-50">
                    <h3 class="text-lg font-black text-gray-900">Tambah Pelajaran</h3>
                    <button @click="showSubjectModal = false" class="w-8 h-8 flex items-center justify-center bg-white rounded-full text-gray-500 hover:bg-gray-200 transition-colors shadow-sm border border-gray-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('teachers.subjects.store', $teacher->id) }}" method="POST">
                    @csrf
                    <div class="p-6">
                        @if($errors->any())
                            <div class="mb-4 p-3 bg-red-50 border border-red-100 text-red-600 rounded-xl text-xs font-bold">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                                <select name="subject_id" required class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 select2-subject">
                                    <option value="">-- Pilih Mapel --</option>
                                    @foreach($availableSubjects as $subject)
                                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1.5">Kelas</label>
                                <select name="class_room_id" required class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 select2-class">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($classRooms as $class)
                                        <option value="{{ $class->id }}" {{ old('class_room_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1.5">Jumlah Jam</label>
                                <input type="number" name="hours" min="1" max="40" value="{{ old('hours', 2) }}" required class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 placeholder-gray-400" placeholder="Contoh: 2">
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 pt-0 flex flex-col-reverse sm:flex-row gap-3 mt-4">
                        <button type="button" @click="showSubjectModal = false" class="flex-1 py-3.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-3.5 bg-emerald-500 text-white rounded-xl text-sm font-black hover:bg-emerald-600 transition-colors shadow-lg shadow-emerald-500/30">
                            Simpan Beban Mengajar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Mapel -->
        <div x-show="showEditModal" style="display: none;" class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-0" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showEditModal = false"></div>
            
            <!-- Modal Panel -->
            <div class="relative bg-white w-full max-w-md rounded-[2rem] shadow-2xl overflow-hidden flex flex-col max-h-[90vh] overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-4 sm:scale-95 opacity-0" x-transition:enter-end="translate-y-0 sm:scale-100 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:scale-100 opacity-100" x-transition:leave-end="translate-y-4 sm:scale-95 opacity-0">
                
                <div class="p-6 pb-4 border-b border-gray-100 flex items-center justify-between bg-slate-50">
                    <h3 class="text-lg font-black text-gray-900">Edit Beban Mengajar</h3>
                    <button @click="showEditModal = false" class="w-8 h-8 flex items-center justify-center bg-white rounded-full text-gray-500 hover:bg-gray-200 transition-colors shadow-sm border border-gray-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="editFormAction" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1.5">Mata Pelajaran</label>
                                <select name="subject_id" id="edit-subject" required class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 select2-edit-subject">
                                    <option value="">-- Pilih Mapel --</option>
                                    @foreach($availableSubjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                    @foreach($teacher->teachingLoads as $load)
                                        @if(!$availableSubjects->contains('id', $load->subject_id))
                                            <option value="{{ $load->subject_id }}">{{ $load->subject->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1.5">Kelas</label>
                                <select name="class_room_id" id="edit-class" required class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 select2-edit-class">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($classRooms as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-1.5">Jumlah Jam</label>
                                <input type="number" name="hours" x-model="editHours" min="1" max="40" required class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-900 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 placeholder-gray-400">
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 pt-0 flex flex-col-reverse sm:flex-row gap-3 mt-4">
                        <button type="button" @click="showEditModal = false" class="flex-1 py-3.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-black hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-3.5 bg-emerald-500 text-white rounded-xl text-sm font-black hover:bg-emerald-600 transition-colors shadow-lg shadow-emerald-500/30">
                            Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <style>
            .select2-container .select2-selection--single {
                height: 46px;
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                background-color: #f9fafb;
                display: flex;
                align-items: center;
            }
            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #111827;
                font-size: 0.875rem;
                font-weight: 700;
                line-height: normal;
                padding-left: 1rem;
            }
            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 44px;
                right: 10px;
            }
            .select2-dropdown {
                border: 1px solid #e5e7eb;
                border-radius: 0.75rem;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                overflow: hidden;
                z-index: 9999;
            }
            .select2-container--default .select2-results__option--highlighted[aria-selected] {
                background-color: #f3e8ff;
                color: #7e22ce;
            }
            /* Hide scrollbar for tabs */
            .no-scrollbar::-webkit-scrollbar {
                display: none;
            }
            .no-scrollbar {
                -ms-overflow-style: none;  /* IE and Edge */
                scrollbar-width: none;  /* Firefox */
            }
        </style>
    @endpush

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2-subject').select2({
                dropdownParent: $('.select2-subject').parent(),
                width: '100%'
            });
            $('.select2-class').select2({
                dropdownParent: $('.select2-class').parent(),
                width: '100%'
            });
            
            // Re-open modal if there are errors
            @if($errors->any())
                document.querySelector('[x-data]').__x.$data.showSubjectModal = true;
            @endif
        });

        function confirmDeleteSubject(id) {
            Swal.fire({
                title: 'Hapus Pelajaran?',
                text: "Mata pelajaran ini akan dihapus dari daftar ajar guru.",
                icon: 'warning',
                position: 'bottom',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: '<span class="text-gray-700">Batal</span>',
                showClass: { popup: 'animate__animated animate__slideInUp animate__faster' },
                hideClass: { popup: 'animate__animated animate__slideOutDown animate__faster' },
                customClass: {
                    popup: 'rounded-t-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                    title: 'text-xl font-black text-gray-900',
                    htmlContainer: 'text-sm font-bold text-gray-500',
                    actions: 'w-full flex-col gap-2 mt-6 px-4',
                    confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-red-500/30 m-0',
                    cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-load-' + id).submit();
                }
            });
        }
    </script>
</x-app-layout>
