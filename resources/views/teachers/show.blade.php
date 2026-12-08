<x-app-layout>
    <x-slot name="title">Detail Guru</x-slot>

    <!-- Modal Alpine Data -->
    <div x-data="{ activeTab: @js($initialTab ?? 'mapel'), showSubjectModal: false, showEditModal: false, editFormAction: '', editSubjectId: '', editClassId: '', editHours: '' }" class="pt-6 pb-24 px-4 sm:px-6 lg:px-8 max-w-[90rem] mx-auto">
        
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
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-600 via-teal-500 to-blue-600 shadow-lg shadow-emerald-600/20 p-6 sm:p-8 mb-6">
            <div class="pointer-events-none absolute -top-16 -right-16 h-56 w-56 rounded-full bg-white/10 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-12 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>

            <div class="relative">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ $teacher->user->name }}</h2>
                        <div class="mt-3 inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-white ring-1 ring-inset ring-white/30 backdrop-blur">
                            {{ $teacher->specialization ?? 'Guru Umum' }}
                        </div>
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 ring-1 ring-inset ring-white/25 backdrop-blur">
                        <span class="h-2 w-2 rounded-full {{ $teacher->user->is_active ? 'bg-emerald-300' : 'bg-red-300' }}"></span>
                        <span class="text-xs font-black uppercase tracking-wider text-white">{{ $teacher->user->is_active ? 'Aktif' : 'Non-Aktif' }}</span>
                    </div>
                </div>

                <div class="mt-6 h-px bg-white/20"></div>

                <div class="mt-6 grid grid-cols-1 gap-3 lg:grid-cols-2 lg:gap-x-4">
                    <div class="flex items-start gap-3 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/70">NIP / NUPTK</p>
                            <p class="mt-0.5 break-all text-sm font-black text-white">{{ $teacher->employee_number ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/70">Email</p>
                            <p class="mt-0.5 break-all text-sm font-black text-white">{{ $teacher->user->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/70">No. HP</p>
                            <p class="mt-0.5 break-all text-sm font-black text-white">{{ $teacher->user->phone ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/70">Wali Kelas</p>
                            <p class="mt-0.5 break-all text-sm font-black text-white">{{ $teacher->homeroomClass->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/70">Tugas Tambahan</p>
                            <p class="mt-0.5 break-all text-sm font-black text-white">{{ $teacher->specialization ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-inset ring-white/15 backdrop-blur-sm">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/20 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/70">Status</p>
                            <p class="mt-0.5 break-all text-sm font-black text-white">{{ $teacher->user->is_active ? 'Aktif' : 'Non-Aktif' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('teachers.edit', $teacher->id) }}" class="flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-black text-emerald-700 shadow-sm transition-colors hover:bg-emerald-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Edit Profil
                    </a>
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
                    <h3 class="text-2xl font-black text-gray-900 leading-none">{{ $totalTeachingHours }} <span class="text-sm font-bold">JP</span></h3>
                    <p class="text-[11px] font-bold text-gray-500 mt-1">Jam Mengajar / Minggu{{ $activeYear ? ' · '.$activeYear->year_label : '' }}</p>
                    <p class="text-[10px] font-bold mt-0.5">
                        <span class="text-purple-600">{{ $scheduledTeachingHours }} terjadwal</span>
                        <span class="text-gray-300"> &middot; </span>
                        <span class="{{ $totalTeachingHours - $scheduledTeachingHours > 0 ? 'text-orange-600' : 'text-emerald-600' }}">{{ max($totalTeachingHours - $scheduledTeachingHours, 0) }} sisa</span>
                    </p>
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
                    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-gray-50/50">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <div>
                                <h3 class="text-sm font-black text-gray-900">Jadwal Mengajar</h3>
                                <p class="text-[11px] font-bold text-gray-500">{{ $activeYear ? 'Tahun Ajaran '.$activeYear->year_label.' Semester '.ucfirst($activeYear->semester) : 'Tidak ada tahun ajaran aktif' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('schedules.preview.teacher', $teacher) }}" target="_blank" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-xs font-black hover:bg-gray-50 transition-colors flex items-center gap-1.5 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z"></path></svg>
                                Atur Jadwal
                            </a>
                            <a href="{{ route('schedules.preview.teacher.pdf', $teacher) }}" target="_blank" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-xs font-black hover:bg-gray-50 transition-colors flex items-center gap-1.5 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                PDF
                            </a>
                        </div>
                    </div>

                    @if($timeSlots->isEmpty())
                        <div class="p-10 flex flex-col items-center justify-center text-center">
                            <div class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-sm font-bold text-gray-500">Belum ada jam pelajaran yang mengatur jadwal.</p>
                        </div>
                    @else
                        @php
                            $todayDayKey = \App\Models\Teacher::scheduleDayKey(now()->dayOfWeekIso);
                        @endphp
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse" style="min-width: 800px;">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-3 bg-gray-50 border-b border-r border-gray-200 text-[11px] font-black text-gray-500 uppercase tracking-wider w-28">Waktu</th>
                                        @foreach($scheduleDays as $dayKey => $dayLabel)
                                            <th @class([
                                                'px-3 py-3 border-b border-r border-gray-200 text-[11px] font-black uppercase tracking-wider text-center',
                                                'bg-emerald-50 text-emerald-700' => $dayKey === $todayDayKey,
                                                'bg-gray-50 text-gray-500' => $dayKey !== $todayDayKey,
                                            ])>
                                                {{ $dayLabel }}
                                                @if($dayKey === $todayDayKey)
                                                    <span class="block text-[9px] font-black uppercase tracking-widest text-emerald-500">Hari Ini</span>
                                                @endif
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($timeSlots as $slot)
                                        <tr class="{{ $slot->is_break ? 'bg-orange-50/50' : 'hover:bg-gray-50/50 transition-colors' }}">
                                            <td class="px-3 py-2 bg-gray-50 border-b border-r border-gray-200 align-top">
                                                <div class="text-[11px] font-black text-gray-800 leading-tight whitespace-nowrap">{{ \Carbon\Carbon::parse($slot->start_time)->format('H.i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H.i') }}</div>
                                                <div class="text-[9px] font-bold text-gray-400 uppercase mt-0.5">{{ $slot->label ?? 'Jam ke-'.($slot->sequence ?? '-') }}</div>
                                            </td>

                                            @if($slot->is_break)
                                                <td colspan="{{ count($scheduleDays) }}" class="px-3 py-2 bg-orange-50/50 border-b border-orange-100 text-center text-[10px] font-black text-orange-600 tracking-widest uppercase">&#9749; Istirahat</td>
                                            @else
                                                @foreach($scheduleDays as $dayKey => $dayLabel)
                                                    @php
                                                        $entries = $weeklyTeachingGrid[$dayKey][$slot->id] ?? [];
                                                    @endphp
                                                    <td @class([
                                                        'p-1 border-b border-r border-gray-100 align-top h-20',
                                                        'bg-emerald-50/30' => $dayKey === $todayDayKey,
                                                    ])>
                                                        @foreach($entries as $entry)
                                                            @php
                                                                $colorHex = $entry->subject->color_hex ?? '#6366f1';
                                                            @endphp
                                                            <div class="h-full w-full rounded-lg p-2 flex flex-col justify-between shadow-sm border-l-[3px]"
                                                                 style="background-color: {{ $colorHex }}15; border-left-color: {{ $colorHex }};">
                                                                <span class="text-[11px] font-black text-gray-800 leading-tight">{{ $entry->subject->name ?? '-' }}</span>
                                                                <div class="mt-1 pt-1 border-t border-black/5">
                                                                    <div class="text-[9px] font-bold text-gray-600 leading-tight">{{ $entry->schedule->classRoom->name ?? '-' }}</div>
                                                                    <div class="text-[9px] font-bold text-gray-400 leading-tight">{{ $entry->room->name ?? 'Ruang Kelas' }}</div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </td>
                                                @endforeach
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tab: Presensi -->
            <div x-show="activeTab === 'presensi'" style="display: none;">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-gray-50/50">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <h3 class="text-sm font-black text-gray-900">Rekap Presensi</h3>
                                <p class="text-[11px] font-bold text-gray-500">Daftar Kehadiran GPS Guru</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.teacher-attendances.index') }}" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-xs font-black hover:bg-gray-50 transition-colors flex items-center gap-1.5 shadow-sm">
                            Rekap Semua Guru
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>

                    <!-- Filter (sama dengan halaman Rekap Presensi Guru) -->
                    <form method="GET" action="{{ route('teachers.show', $teacher) }}" class="p-4 border-b border-gray-100 flex flex-col sm:flex-row gap-2">
                        <input type="hidden" name="tab" value="presensi">
                        <select name="attendance_status" class="bg-gray-50 border-gray-100 rounded-2xl px-4 py-2.5 text-[13px] font-bold text-gray-700 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                            <option value="">Semua Status</option>
                            <option value="selesai" @selected($attendanceStatus === 'selesai')>Selesai (Sudah Pulang)</option>
                            <option value="belum_pulang" @selected($attendanceStatus === 'belum_pulang')>Belum Pulang</option>
                        </select>
                        <input type="date" name="attendance_date_from" value="{{ $attendanceDateFrom }}" class="flex-1 sm:flex-none bg-gray-50 border-gray-100 rounded-2xl px-4 py-2.5 text-[13px] font-bold text-gray-700 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all" title="Tanggal Mulai">
                        <input type="date" name="attendance_date_to" value="{{ $attendanceDateTo }}" class="flex-1 sm:flex-none bg-gray-50 border-gray-100 rounded-2xl px-4 py-2.5 text-[13px] font-bold text-gray-700 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all" title="Tanggal Akhir">
                        <button type="submit" class="px-4 py-2.5 bg-purple-600 text-white rounded-2xl text-xs font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30 shrink-0">Terapkan</button>
                        @if($attendanceStatus || $attendanceDateFrom || $attendanceDateTo)
                            <a href="{{ route('teachers.show', [$teacher, 'tab' => 'presensi']) }}" class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-2xl text-xs font-black hover:bg-gray-100 transition-colors flex items-center shrink-0">Reset</a>
                        @endif
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse" style="min-width: 720px;">
                            <thead>
                                <tr class="bg-gray-50/50 border-b border-gray-100">
                                    <th class="px-4 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center w-10">No</th>
                                    <th class="px-4 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Tanggal</th>
                                    <th class="px-4 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Waktu Masuk</th>
                                    <th class="px-4 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Waktu Pulang</th>
                                    <th class="px-4 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-left">Lokasi Absen</th>
                                    <th class="px-4 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Radius</th>
                                    <th class="px-4 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($attendanceRecords as $index => $record)
                                    @php $statusClasses = $record->attendanceStatusClasses(); @endphp
                                <tr class="hover:bg-purple-50/40 transition-colors">
                                    <td class="px-4 py-3 text-center text-xs font-black text-gray-400">{{ $attendanceRecords->firstItem() + $index }}</td>
                                    <td class="px-4 py-3 text-center text-xs font-bold text-gray-900">{{ $record->date?->translatedFormat('d M Y') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center text-xs font-black text-gray-900">{{ $record->check_in_time?->format('H:i') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center text-xs font-black text-gray-900">{{ $record->check_out_time?->format('H:i') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-xs font-bold text-gray-600">{{ $record->location->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($record->location)
                                            @php
                                                $checkInDistance = $record->checkInDistanceInMeters();
                                                $checkOutDistance = $record->checkOutDistanceInMeters();
                                            @endphp
                                            <div class="text-[10px] whitespace-nowrap">
                                                <span class="text-gray-500 font-bold">Batas: {{ $record->location->radius_meters }}m</span><br>
                                                @if($checkInDistance !== null)
                                                    Masuk: <span @class(['font-black', 'text-green-600' => $record->isWithinRadius($checkInDistance), 'text-red-500' => ! $record->isWithinRadius($checkInDistance)])>{{ round($checkInDistance) }}m</span>
                                                @endif
                                                @if($checkOutDistance !== null)
                                                    | Pulang: <span @class(['font-black', 'text-green-600' => $record->isWithinRadius($checkOutDistance), 'text-red-500' => ! $record->isWithinRadius($checkOutDistance)])>{{ round($checkOutDistance) }}m</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-black uppercase {{ $statusClasses['background'] }} {{ $statusClasses['text'] }}">{{ $record->attendanceStatusLabel() }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-xs font-bold text-gray-500">
                                        Tidak ada presensi guru yang tercatat untuk filter ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($attendanceRecords instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $attendanceRecords->hasMorePages())
                        <div class="border-t border-gray-100 px-6 py-3 bg-gray-50/30">
                            {{ $attendanceRecords->onEachSide(1)->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tab: Riwayat Mengajar -->
            <div x-show="activeTab === 'riwayat'" style="display: none;">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-gray-50/50">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <h3 class="text-sm font-black text-gray-900">Riwayat Aktivitas Mengajar</h3>
                                <p class="text-[11px] font-bold text-gray-500">{{ $journalTotal }} jurnal tercatat</p>
                            </div>
                        </div>
                        <a href="{{ route('teaching-journals.index', ['teacher_id' => $teacher->id]) }}" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-xs font-black hover:bg-gray-50 transition-colors flex items-center gap-1.5 shadow-sm">
                            Kelola Jurnal
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>

                    <!-- Search & Filter (sama dengan halaman Jurnal Mengajar) -->
                    <form method="GET" action="{{ route('teachers.show', $teacher) }}" class="p-4 border-b border-gray-100 flex flex-col sm:flex-row gap-2">
                        <input type="hidden" name="tab" value="riwayat">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="journal_search" value="{{ $journalSearch }}" placeholder="Cari mata pelajaran, kelas, atau materi..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-100 rounded-2xl text-[13px] font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all">
                        </div>
                        <div class="flex gap-2">
                            <input type="date" name="journal_date_from" value="{{ $journalDateFrom }}" class="flex-1 sm:flex-none bg-gray-50 border-gray-100 rounded-2xl px-4 py-2.5 text-[13px] font-bold text-gray-700 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all" title="Tanggal Mulai">
                            <input type="date" name="journal_date_to" value="{{ $journalDateTo }}" class="flex-1 sm:flex-none bg-gray-50 border-gray-100 rounded-2xl px-4 py-2.5 text-[13px] font-bold text-gray-700 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all" title="Tanggal Akhir">
                            <button type="submit" class="px-4 py-2.5 bg-purple-600 text-white rounded-2xl text-xs font-black hover:bg-purple-700 transition-colors shadow-lg shadow-purple-500/30 shrink-0">Terapkan</button>
                            @if($journalSearch || $journalDateFrom || $journalDateTo)
                                <a href="{{ route('teachers.show', [$teacher, 'tab' => 'riwayat']) }}" class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-2xl text-xs font-black hover:bg-gray-100 transition-colors flex items-center shrink-0">Reset</a>
                            @endif
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse" style="min-width: 760px;">
                            <thead>
                                <tr class="bg-gray-50/50 border-b border-gray-100">
                                    <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center w-10">No</th>
                                    <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Tanggal &amp; Jam</th>
                                    <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Kelas</th>
                                    <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                                    <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider">Materi</th>
                                    <th class="px-6 py-4 text-[11px] font-black text-gray-500 uppercase tracking-wider text-center">Tugas</th>
                                    <th class="px-6 py-4 text-center text-[11px] font-black text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($recentJournals as $index => $journal)
                                <tr class="hover:bg-purple-50/40 transition-colors">
                                    <td class="px-6 py-3 text-center text-xs font-black text-gray-400">{{ $recentJournals->firstItem() + $index }}</td>
                                    <td class="px-6 py-3">
                                        <div class="font-bold text-gray-900 text-xs">{{ $journal->date->format('d M Y') }}</div>
                                        <div class="text-[10px] font-bold text-gray-500 mt-1">Jam ke-{{ $journal->timeSlot->sequence ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-600 font-black text-xs">{{ $journal->classRoom->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="font-bold text-gray-600 text-xs">{{ $journal->subject->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="text-xs text-gray-600 font-medium line-clamp-2" title="{{ $journal->materi }}">{{ $journal->materi }}</div>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($journal->assignments->count() > 0)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-orange-50 text-orange-600 text-[10px] font-black uppercase tracking-wider">Ada Tugas</span>
                                        @else
                                            <span class="text-gray-400 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('teaching-journals.export-pdf', $journal->id) }}" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors" title="Export PDF"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></a>
                                            <a href="{{ route('teaching-journals.show', $journal->id) }}" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors" title="Lihat Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></a>
                                            <a href="{{ route('teaching-journals.edit', $journal->id) }}" target="_blank" class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition-colors" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-xs font-bold text-gray-500">
                                        Belum ada aktivitas mengajar yang tercatat.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($recentJournals instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $recentJournals->hasMorePages())
                        <div class="border-t border-gray-100 px-6 py-3 bg-gray-50/30">
                            {{ $recentJournals->onEachSide(1)->links() }}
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
