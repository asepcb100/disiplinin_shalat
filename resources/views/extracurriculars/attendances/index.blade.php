<x-app-layout>
    <div x-data="{ showSessionModal: false }" class="p-4 md:p-6 space-y-6">

        <!-- ===== HEADER ===== -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Rekap Kehadiran</h2>
                    @if($isAdmin)
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-purple-100 text-purple-700 border border-purple-200">
                            Akses Administrator
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-teal-100 text-teal-800 border border-teal-200">
                            Pembina: {{ $teacher->user->name ?? 'Guru' }}
                        </span>
                    @endif
                </div>
                <p class="text-xs font-bold text-gray-400 mt-0.5">Kelola sesi latihan, presensi anggota, dan dokumentasi kegiatan ekskul</p>
            </div>

            <button type="button" @click="showSessionModal = true"
                class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs rounded-xl shadow-md shadow-emerald-500/20 transition-all flex items-center justify-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Buat Sesi Cepat
            </button>
        </div>

        @include('attendances._tabs')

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

        <!-- ===== STATS SUMMARY CARDS ===== -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Ekskul -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Ekskul Active</span>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $extracurriculars->count() }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">{{ $isAdmin ? 'Seluruh ekskul sekolah' : 'Ekskul yang Anda bina' }}</span>
                </div>
            </div>

            <!-- Sesi Hari Ini -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Sesi Hari Ini</span>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $todaySessions->count() }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">{{ \Carbon\Carbon::today()->translatedFormat('d M Y') }}</span>
                </div>
            </div>

            <!-- Total Kehadiran Hari Ini -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Absen Masuk Hari Ini</span>
                    @php
                        $todayHadirCount = $todaySessions->sum(fn($s) => $s->attendances->where('status', 'hadir')->count());
                    @endphp
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $todayHadirCount }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">Peserta terkonfirmasi hadir</span>
                </div>
            </div>

            <!-- Total Riwayat Sesi -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Riwayat Sesi</span>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ $pastSessions->count() }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight">Sesi pertemuan lalu</span>
                </div>
            </div>
        </div>

        <!-- ===== DAFTAR EKSKUL ACTIVE (QUICK ACCESS) ===== -->
        @if($extracurriculars->isNotEmpty())
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-black text-gray-900 tracking-tight flex items-center gap-2">
                    <div class="w-1.5 h-4 bg-orange-500 rounded-full"></div>
                    Daftar Ekstrakurikuler Active
                </h3>
                <a href="{{ route('extracurriculars.index') }}" class="text-xs font-bold text-teal-700 hover:underline">Kelola Ekskul &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($extracurriculars as $ekskul)
                    <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex flex-col justify-between space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-500 font-black text-base border border-orange-100 flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($ekskul->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs font-black text-gray-900 truncate" title="{{ $ekskul->name }}">{{ $ekskul->name }}</h4>
                                <p class="text-[10px] font-bold text-gray-400 truncate mt-0.5">Pembina: {{ $ekskul->coach->user->name ?? 'Belum ada' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-gray-50 text-[11px] font-bold text-gray-500">
                            <span>{{ $ekskul->students->count() }} Anggota</span>
                            <a href="{{ route('extracurriculars.show', $ekskul->id) }}" class="text-teal-700 font-black hover:underline">Detail &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- ===== SESI HARI INI ===== -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-black text-gray-900 tracking-tight flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        Sesi Pertemuan Hari Ini
                    </h3>
                    <p class="text-xs font-bold text-gray-400 mt-0.5">{{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                @if($todaySessions->isNotEmpty())
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-wider border-b border-gray-100">
                            <th class="py-3 px-6">Ekstrakurikuler</th>
                            <th class="py-3 px-6">Agenda / Catatan</th>
                            <th class="py-3 px-6 text-center">Rekap Kehadiran</th>
                            <th class="py-3 px-6 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs font-bold text-gray-700">
                        @foreach($todaySessions as $session)
                        <tr class="hover:bg-emerald-50/50 transition-colors even:bg-gray-50/50">
                            <td class="py-2.5 px-6">
                                <div class="min-w-0">
                                    <div class="text-xs font-black text-gray-900">{{ $session->extracurricular->name }}</div>
                                    <div class="text-[9.5px] font-mono font-bold text-gray-400 uppercase">{{ $session->extracurricular->code }}</div>
                                </div>
                            </td>
                            <td class="py-2.5 px-6">
                                <div class="text-xs font-bold text-gray-900">{{ $session->agenda ?? 'Tanpa Agenda' }}</div>
                            </td>
                            <td class="py-2.5 px-6 text-center">
                                @php
                                    $hadir = $session->attendances->where('status', 'hadir')->count();
                                    $total = $session->extracurricular->students->count();
                                @endphp
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[11px] font-black">
                                    {{ $hadir }} / {{ $total }} Hadir
                                </span>
                            </td>
                            <td class="py-2.5 px-6 text-center">
                                <a href="{{ route('extracurriculars.sessions.show', [$session->extracurricular_id, $session->id, 'from' => 'dashboard']) }}"
                                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-md shadow-emerald-500/20 inline-flex items-center gap-1.5">
                                    <span>Isi Presensi</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="py-10 text-center text-gray-400">
                    <div class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-2 text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-xs font-bold">Belum ada sesi ekskul untuk hari ini.</p>
                    <button type="button" @click="showSessionModal = true" class="text-xs font-black text-emerald-600 hover:underline mt-1">Buat Sesi Baru Sekarang &rarr;</button>
                </div>
                @endif
            </div>
        </div>

        <!-- ===== RIWAYAT SESI SEBELUMNYA ===== -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-black text-gray-900 tracking-tight flex items-center gap-2">
                    <div class="w-1.5 h-4 bg-purple-500 rounded-full"></div>
                    Riwayat Sesi Sebelumnya
                </h3>
            </div>
            
            <div class="overflow-x-auto max-h-[380px]">
                @if($pastSessions->isNotEmpty())
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-gray-50 z-10 border-b border-gray-100">
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-wider">
                            <th class="py-3 px-6">Tanggal</th>
                            <th class="py-3 px-6">Ekstrakurikuler</th>
                            <th class="py-3 px-6">Agenda</th>
                            <th class="py-3 px-6 text-center">Total Hadir</th>
                            <th class="py-3 px-6 text-center w-24">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs font-bold text-gray-700">
                        @foreach($pastSessions as $session)
                        <tr class="hover:bg-purple-50/30 transition-colors even:bg-gray-50/50">
                            <td class="py-2.5 px-6">
                                <div class="font-black text-gray-900">{{ \Carbon\Carbon::parse($session->date)->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="py-2.5 px-6">
                                <div class="font-bold text-gray-900">{{ $session->extracurricular->name }}</div>
                            </td>
                            <td class="py-2.5 px-6">
                                <div class="font-medium text-gray-600">{{ $session->agenda ?? '-' }}</div>
                            </td>
                            <td class="py-2.5 px-6 text-center">
                                @php
                                    $hadir = $session->attendances->where('status', 'hadir')->count();
                                @endphp
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-700 rounded-full text-[11px] font-bold">
                                    {{ $hadir }} Hadir
                                </span>
                            </td>
                            <td class="py-2.5 px-6 text-center">
                                <a href="{{ route('extracurriculars.sessions.show', [$session->extracurricular_id, $session->id, 'from' => 'dashboard']) }}"
                                    class="w-8 h-8 rounded-xl bg-gray-50 hover:bg-purple-100 text-gray-400 hover:text-purple-600 transition-all inline-flex items-center justify-center shadow-xs" title="Lihat/Edit Presensi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="py-10 text-center text-gray-400">
                    <p class="text-xs font-bold">Belum ada riwayat sesi pertemuan.</p>
                </div>
                @endif
            </div>
        </div>

        <!-- ===== MODAL: BUAT SESI CEPAT ===== -->
        <div x-show="showSessionModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4" style="display: none;">
            <div x-show="showSessionModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                @click.away="showSessionModal = false" class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
                
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-base font-black text-gray-900">Buat Sesi Ekskul Cepat</h3>
                    <button type="button" @click="showSessionModal = false" class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('extracurricular-attendances.sessions.store') }}" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-[11px] font-black text-gray-700 uppercase tracking-wider mb-2">Pilih Ekstrakurikuler <span class="text-red-500">*</span></label>
                            <select name="extracurricular_id" required class="w-full bg-gray-50 border border-gray-200 text-xs font-bold text-gray-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500">
                                <option value="">-- Pilih Ekstrakurikuler --</option>
                                @foreach($extracurriculars as $ekskul)
                                    <option value="{{ $ekskul->id }}">{{ $ekskul->name }}</option>
                                @endforeach
                            </select>
                        </div>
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

    </div>
</x-app-layout>
