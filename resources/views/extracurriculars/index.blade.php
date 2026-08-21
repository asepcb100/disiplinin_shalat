<x-app-layout>
    <div class="p-4 md:p-6 space-y-6" x-data="extracurricularSearch()">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 text-teal-600 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <!-- Trophy Icon placeholder -->
                    <svg class="w-6 h-6 absolute" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M19 3v4M5 11h14M5 11c0 3.866 3.134 7 7 7s7-3.134 7-7M9 21h6"></path></svg>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h2 class="text-xl md:text-2xl font-black text-gray-900 tracking-tight">Data Ekstrakurikuler</h2>
                    <p class="text-xs font-bold text-gray-500 mt-0.5">Kegiatan / Ekstrakurikuler</p>
                </div>
            </div>
            
            <button @click="openCreateModal()" class="px-5 py-2.5 bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs rounded-xl shadow-md shadow-teal-500/20 transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Tambah Ekstrakurikuler
            </button>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl p-4 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <p class="text-xs md:text-sm font-bold">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Stats Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1 -->
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Total Ekstrakurikuler</span>
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $totalExtracurriculars }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">Program aktif</span>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Total Peserta</span>
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $totalPeserta }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">Siswa mengikuti</span>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M19 3v4M5 11h14M5 11c0 3.866 3.134 7 7 7s7-3.134 7-7M9 21h6"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Prestasi</span>
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $prestasiCount }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">Tingkat sekolah</span>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Agenda Kegiatan</span>
                    <h3 class="text-2xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $agendaCount }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">Kegiatan bulan ini</span>
                </div>
            </div>
        </div>

        <!-- Main Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- LEFT COLUMN -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                <!-- Data Ekstrakurikuler Table Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <div class="p-5 border-b border-gray-100 bg-white flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M19 3v4M5 11h14M5 11c0 3.866 3.134 7 7 7s7-3.134 7-7M9 21h6"></path></svg>
                            </div>
                            <h3 class="text-base font-black text-gray-900">Daftar Ekstrakurikuler</h3>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <div class="relative w-full sm:w-64">
                                <input type="text" x-model.debounce.500ms="search" placeholder="Cari ekstrakurikuler..." class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 focus:ring-2 focus:ring-teal-200 focus:border-teal-500">
                                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <button @click="openCreateModal()" class="hidden sm:flex px-4 py-2.5 bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs rounded-xl shadow-sm transition-all items-center gap-2 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                Tambah
                            </button>
                        </div>
                    </div>

                    <div class="p-5 overflow-x-auto">
                        <table id="ekskulTable" class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600 rounded-l-xl">No</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Nama Ekstrakurikuler</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Pembina</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Peserta</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Status</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600 rounded-r-xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-xs font-bold text-gray-700">
                                <!-- DataTables will populate this -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Absensi Siswa Section -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <div class="p-5 border-b border-gray-100 bg-white flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-gray-900">Absensi Siswa</h3>
                                <p class="text-[10px] font-bold text-gray-400">Rekap kehadiran siswa per hari</p>
                            </div>
                        </div>

                        <a href="{{ route('extracurricular-attendances.index') }}" class="px-4 py-2.5 bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs rounded-xl shadow-sm transition-all text-center">
                            Lihat Semua Absensi
                        </a>
                    </div>
                    
                    <div class="p-5 overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600 rounded-l-xl">No</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Nama Siswa</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Kelas</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Tanggal</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Ekskul</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600">Status</th>
                                    <th class="py-3 px-4 text-[11px] font-black text-gray-600 rounded-r-xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 text-xs font-bold text-gray-700">
                                @forelse($recentAttendances as $idx => $att)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="py-3.5 px-4 font-mono text-gray-400">{{ $idx + 1 }}</td>
                                    <td class="py-3.5 px-4 text-gray-900">{{ $att->student->full_name }}</td>
                                    <td class="py-3.5 px-4 text-gray-500">{{ $att->student->classRoom->name ?? '-' }}</td>
                                    <td class="py-3.5 px-4 text-gray-500">{{ \Carbon\Carbon::parse($att->session->date)->format('d/m/Y') }}</td>
                                    <td class="py-3.5 px-4 text-gray-500">{{ $att->session->extracurricular->name }}</td>
                                    <td class="py-3.5 px-4">
                                        @if($att->status === 'hadir')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-600 border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hadir
                                            </span>
                                        @elseif($att->status === 'sakit')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-blue-50 text-blue-600 border border-blue-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Sakit
                                            </span>
                                        @elseif($att->status === 'izin')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-50 text-amber-600 border border-amber-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Izin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-red-50 text-red-600 border border-red-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Alpa
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <a href="{{ route('extracurriculars.sessions.show', [$att->session->extracurricular_id, $att->session_id]) }}" class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 flex items-center justify-center hover:bg-teal-50 hover:text-teal-600 transition-colors border border-gray-100">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-400 font-medium text-xs">Belum ada riwayat absensi.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="lg:col-span-4">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 h-full flex flex-col">
                    <div class="flex items-center gap-3 mb-6">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <h3 class="text-base font-black text-gray-900">Statistik Peserta</h3>
                    </div>

                    <div class="relative flex items-center justify-center mb-6">
                        <canvas id="statistikChart" height="250"></canvas>
                        <div class="absolute flex flex-col items-center justify-center text-center pointer-events-none">
                            <span class="text-2xl font-black text-gray-900">{{ $totalPeserta }}</span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Peserta</span>
                        </div>
                    </div>

                    <div class="space-y-3 mt-auto">
                        @php
                            $colors = ['#0d9488', '#3b82f6', '#a855f7', '#f59e0b', '#cbd5e1'];
                            $chartLabels = [];
                            $chartDataVals = [];
                            $chartColors = [];
                        @endphp
                        @foreach($chartData as $idx => $d)
                            @php
                                $color = $colors[$idx % count($colors)];
                                $chartLabels[] = $d->name;
                                $chartDataVals[] = $d->students_count;
                                $chartColors[] = $color;
                            @endphp
                            <div class="flex items-center justify-between text-xs font-bold">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $color }};"></span>
                                    <span class="text-gray-600">{{ $d->name }} ({{ $d->students_count }})</span>
                                </div>
                            </div>
                        @endforeach
                        @if($chartData->isEmpty())
                            <p class="text-xs text-center text-gray-400 font-bold">Belum ada data peserta.</p>
                        @endif
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Create/Edit Modal -->
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4"
            x-transition.opacity>
            <div class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm" @click="closeModal()"></div>

            <div class="relative bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden flex flex-col"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0"
                x-transition:enter-end="scale-100 opacity-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                    <h3 class="text-lg font-black text-gray-900" x-text="isEdit ? 'Edit Ekstrakurikuler' : 'Tambah Ekstrakurikuler'"></h3>
                    <button @click="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:bg-gray-200 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="isEdit ? '{{ url('extracurriculars') }}/' + editId : '{{ route('extracurriculars.store') }}'" method="POST">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Kode <span class="text-red-500">*</span></label>
                            <input type="text" name="code" x-model="formData.code" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500 placeholder-gray-400" placeholder="EKS-001">
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Nama Ekstrakurikuler <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="formData.name" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500 placeholder-gray-400" placeholder="Pramuka">
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Pembina</label>
                            <select name="coach_teacher_id" x-model="formData.coach_teacher_id" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500">
                                <option value="">-- Pilih Pembina --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Hari</label>
                                <select name="schedule_day" x-model="formData.schedule_day" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500">
                                    <option value="">-- Pilih Hari --</option>
                                    <option value="senin">Senin</option>
                                    <option value="selasa">Selasa</option>
                                    <option value="rabu">Rabu</option>
                                    <option value="kamis">Kamis</option>
                                    <option value="jumat">Jumat</option>
                                    <option value="sabtu">Sabtu</option>
                                    <option value="minggu">Minggu</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Waktu (Jam)</label>
                                <input type="time" name="schedule_time" x-model="formData.schedule_time" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Lokasi</label>
                                <input type="text" name="location" x-model="formData.location" placeholder="Lapangan Basket" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Kuota (Siswa)</label>
                                <input type="number" name="quota" x-model="formData.quota" placeholder="30" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-700 focus:ring-teal-500 focus:border-teal-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-widest mb-2">Status</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" x-bind:checked="formData.is_active == 1 || formData.is_active === true">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-teal-500"></div>
                                <span class="ml-3 text-sm font-bold text-gray-700" x-text="(formData.is_active == 1 || formData.is_active === true) ? 'Aktif' : 'Nonaktif'"></span>
                            </label>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                        <button type="button" @click="closeModal()" class="px-5 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-sm rounded-xl transition-colors">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-teal-500/30 transition-colors">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Delete Form (Hidden) -->
    <form id="delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <style>
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: none !important;
            border-radius: 8px !important;
            padding: 4px 12px !important;
            margin: 0 4px !important;
            background: #f9fafb !important;
            color: #4b5563 !important;
            font-weight: 700 !important;
            font-size: 12px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #0d9488 !important;
            color: white !important;
            box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.2);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) {
            background: #f3f4f6 !important;
            color: #111827 !important;
        }
        .dataTables_info {
            font-size: 11px !important;
            font-weight: 700 !important;
            color: #6b7280 !important;
            padding-top: 1rem !important;
        }
        table.dataTable tbody tr {
            background-color: transparent !important;
        }
        table.dataTable.no-footer {
            border-bottom: 1px solid #f3f4f6 !important;
        }
        table.dataTable thead th {
            border-bottom: none !important;
        }
        .dataTables_filter, .dataTables_length {
            display: none !important;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        let table;

        // Inisialisasi Chart
        const ctx = document.getElementById('statistikChart').getContext('2d');
        const dataVals = {!! json_encode($chartDataVals) !!};
        const bgColors = {!! json_encode($chartColors) !!};
        
        // If data empty, render gray donut
        const renderVals = dataVals.length ? dataVals : [1];
        const renderColors = dataVals.length ? bgColors : ['#f3f4f6'];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: renderVals,
                    backgroundColor: renderColors,
                    borderWidth: 0,
                    cutout: '75%',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: dataVals.length > 0
                    }
                }
            }
        });

        document.addEventListener('alpine:init', () => {
            Alpine.data('extracurricularSearch', () => ({
                search: '',
                day: '',
                showModal: false,
                isEdit: false,
                editId: null,
                formData: {
                    code: '',
                    name: '',
                    coach_teacher_id: '',
                    schedule_day: '',
                    schedule_time: '',
                    location: '',
                    quota: '',
                    is_active: 1
                },

                init() {
                    let self = this;
                    
                    table = $('#ekskulTable').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: '{{ route('extracurriculars.index') }}',
                            data: function(d) {
                                d.search.value = self.search;
                                d.day = self.day;
                            }
                        },
                        columns: [
                            { 
                                data: null,
                                searchable: false,
                                orderable: false,
                                render: function (data, type, row, meta) {
                                    return meta.row + meta.settings._iDisplayStart + 1;
                                }
                            },
                            { 
                                data: 'name',
                                render: function(data, type, row) {
                                    let initial = data.charAt(0).toUpperCase();
                                    return `
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-teal-50 text-teal-600 font-black text-sm flex items-center justify-center border border-teal-100">
                                                ${initial}
                                            </div>
                                            <span class="font-bold text-gray-900">${data}</span>
                                        </div>
                                    `;
                                }
                            },
                            { 
                                data: 'coach', 
                                render: function(data) {
                                    return data && data.user ? data.user.name : '-';
                                }
                            },
                            { 
                                data: 'students_count',
                                searchable: false,
                                render: function(data) {
                                    return data;
                                }
                            },
                            { 
                                data: 'is_active',
                                render: function(data) {
                                    if(data) {
                                        return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-600 border border-emerald-100"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif</span>`;
                                    }
                                    return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-red-50 text-red-600 border border-red-100"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Nonaktif</span>`;
                                }
                            },
                            {
                                data: 'id',
                                orderable: false,
                                render: function(data, type, row) {
                                    let showUrl = `{{ url('extracurriculars') }}/${data}`;
                                    // Serialize row to pass to Alpine via click
                                    let rowData = JSON.stringify(row).replace(/'/g, "&apos;").replace(/"/g, '&quot;');
                                    return `
                                        <div class="flex items-center gap-1">
                                            <a href="${showUrl}" class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-teal-600 hover:bg-teal-50 transition-colors border border-gray-100" title="Lihat">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <button type="button" @click='openEditModal(${rowData})' class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-orange-500 hover:bg-orange-50 transition-colors border border-gray-100" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            <button type="button" onclick="confirmDelete('${data}', '${row.name}')" class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors border border-gray-100" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    `;
                                }
                            }
                        ],
                        language: {
                            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                            infoEmpty: "Data tidak ditemukan",
                            emptyTable: "Belum ada data ekstrakurikuler",
                            zeroRecords: "Pencarian tidak menemukan hasil",
                            paginate: {
                                previous: "&lsaquo;",
                                next: "&rsaquo;"
                            }
                        },
                        dom: 'rt<"flex items-center justify-between"ip>'
                    });

                    this.$watch('search', () => {
                        table.ajax.reload();
                    });
                },

                openCreateModal() {
                    this.isEdit = false;
                    this.editId = null;
                    this.formData = {
                        code: '',
                        name: '',
                        coach_teacher_id: '',
                        schedule_day: '',
                        schedule_time: '',
                        location: '',
                        quota: '',
                        is_active: 1
                    };
                    this.showModal = true;
                },

                openEditModal(data) {
                    this.isEdit = true;
                    this.editId = data.id;
                    this.formData = {
                        code: data.code,
                        name: data.name,
                        coach_teacher_id: data.coach_teacher_id || '',
                        schedule_day: data.schedule_day || '',
                        schedule_time: data.schedule_time ? data.schedule_time.substring(0, 5) : '',
                        location: data.location || '',
                        quota: data.quota || '',
                        is_active: data.is_active
                    };
                    this.showModal = true;
                },

                closeModal() {
                    this.showModal = false;
                }
            }));
        });

        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Ekstrakurikuler?',
                html: `Anda yakin ingin menghapus <b>${name}</b>?<br><span class="text-xs text-red-500 font-bold mt-1 block">Aksi ini tidak dapat dibatalkan.</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: '<span class="text-gray-700">Batal</span>',
                customClass: {
                    popup: 'rounded-[2.5rem] pb-8 pt-4 w-full m-0 max-w-full sm:max-w-[400px] sm:rounded-3xl sm:pb-6',
                    title: 'text-xl font-black text-gray-900',
                    htmlContainer: 'text-sm font-medium text-gray-500',
                    actions: 'w-full flex-col gap-2 mt-6 px-4',
                    confirmButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm shadow-lg shadow-red-500/30 m-0',
                    cancelButton: 'w-full rounded-2xl px-6 py-3.5 font-black text-sm m-0 border border-gray-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.getElementById('delete-form');
                    form.action = `{{ url('extracurriculars') }}/${id}`;
                    form.submit();
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
