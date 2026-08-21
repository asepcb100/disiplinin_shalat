        <!-- Desktop Sidebar -->
        <aside :class="sidebarOpen ? 'w-72' : 'w-20'"
            class="hidden md:flex flex-col h-full bg-white border-r border-gray-100 shadow-xl shadow-gray-200/50 z-20 transition-all duration-300 relative">
            <div class="p-4 flex items-center justify-between border-b border-gray-100">
                 <div x-show="sidebarOpen" class="flex items-center gap-3 overflow-hidden">
                     <img src="{{ asset('images/logo_disiplin.png') }}" alt="Logo" class="h-10 w-auto shrink-0">
                     <div class="flex flex-col flex-1 min-w-0">
                         <span class="text-[9px] font-bold uppercase tracking-wider text-gray-400">Sekolah Terdaftar</span>
                         <span class="font-black text-xs text-gray-800 leading-tight whitespace-normal break-words">{{ $schoolProfile->name ?? 'NAMA SEKOLAH' }}</span>
                     </div>
                 </div>
                <button @click="sidebarOpen = !sidebarOpen" :class="sidebarOpen ? '' : 'mx-auto'"
                    class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
            </div>

            @php
                $sb = auth()->user();
                $isAdmin = $sb?->hasRole('admin') ?? false;
                $isTeacher = $sb?->hasRole('teacher') ?? false;
                $isGuruPiket = $sb?->hasRole('Guru Piket') ?? false;
                $isWakasis = ($sb?->hasRole('Wakasis') || $sb?->hasRole('walikelas')) ?? false;
                $isBk = $sb?->hasRole('bk') ?? false;
                $isStudent = $sb?->hasRole('student') ?? false;
                $isParent = $sb?->hasRole('parent') ?? false;

                $sbTeacher = $sb?->teacher ?? null;
                $sbActiveAcademic = \App\Models\AcademicYear::where('is_active', true)->first();
                $isWalikelas = $sbTeacher && \App\Models\ClassRoom::where('homeroom_teacher_id', $sbTeacher->id)
                    ->when($sbActiveAcademic, fn($q) => $q->where('academic_year_id', $sbActiveAcademic->id))
                    ->exists();

                $isPembinaEkskul = $sbTeacher && \App\Models\Extracurricular::where('coach_teacher_id', $sbTeacher->id)
                    ->where('is_active', true)
                    ->when($sbActiveAcademic, fn($q) => $q->where('academic_year_id', $sbActiveAcademic->id))
                    ->exists();

                $absensiItems = match(true) {
                    $isAdmin => [
                        ['route' => 'live-monitoring.index', 'active' => 'live-monitoring.*', 'label' => 'Live Monitoring'],
                        ['route' => 'qr-scan.index', 'active' => 'qr-scan.*', 'label' => 'Siswa Scan QR Code'],
                        ['route' => 'gate-scan.index', 'active' => 'gate-scan.*', 'label' => 'Siswa RFID'],
                        ['route' => 'teacher.presensi-gps', 'active' => 'teacher.presensi-gps', 'label' => 'Guru GPS Location'],
                    ],
                    $isBk => [
                        ['route' => 'live-monitoring.index', 'active' => 'live-monitoring.*', 'label' => 'Live Monitoring'],
                        ['route' => 'qr-scan.index', 'active' => 'qr-scan.*', 'label' => 'Siswa Scan QR Code'],
                        ['route' => 'gate-scan.index', 'active' => 'gate-scan.*', 'label' => 'Siswa RFID'],
                    ],
                    $isTeacher || $isGuruPiket => [
                        ['route' => 'live-monitoring.index', 'active' => 'live-monitoring.*', 'label' => 'Live Monitoring'],
                        ['route' => 'qr-scan.index', 'active' => 'qr-scan.*', 'label' => 'Siswa Scan QR Code'],
                        ['route' => 'gate-scan.index', 'active' => 'gate-scan.*', 'label' => 'Siswa RFID'],
                        ['route' => 'teacher.presensi-gps', 'active' => 'teacher.presensi-gps', 'label' => 'Guru GPS Location'],
                    ],
                    default => [],
                };

                $rekapPresensiItems = match(true) {
                    $isAdmin => [
                        ['route' => 'attendances.index', 'active' => 'attendances.*', 'label' => 'Siswa'],
                        ['route' => 'admin.teacher-attendances.index', 'active' => 'admin.teacher-attendances.*', 'label' => 'Guru'],
                    ],
                    $isBk => [
                        ['route' => 'attendances.index', 'active' => 'attendances.*', 'label' => 'Siswa'],
                    ],
                    $isTeacher || $isGuruPiket => [
                        ['route' => 'attendances.index', 'active' => 'attendances.*', 'label' => 'Siswa'],
                    ],
                    default => [],
                };

                $jurnalMengajarItems = match(true) {
                    $isAdmin => [
                        ['route' => 'teaching-journals.index', 'active' => 'teaching-journals.*', 'label' => 'Riwayat Jurnal Sekolah'],
                    ],
                    $isTeacher || $isGuruPiket || $isWakasis => [
                        ['route' => 'teaching-journals.create', 'active' => 'teaching-journals.create', 'label' => 'Isi Jurnal Hari Ini'],
                        ['route' => 'teaching-journals.index', 'active' => 'teaching-journals.index', 'label' => 'Riwayat Jurnal Saya'],
                    ],
                    default => [],
                };

                $kesiswaanItems = match(true) {
                    $isAdmin => [
                        ['route' => 'violations.index', 'active' => 'violations.*', 'label' => 'Pelanggaran'],
                        ['route' => 'violation-categories.index', 'active' => 'violation-categories.*', 'label' => 'Kategori Pelanggaran'],
                        ['route' => 'sanctions.index', 'active' => 'sanctions.*', 'label' => 'Pembinaan'],
                        ['route' => 'home-visits.index', 'active' => 'home-visits.*', 'label' => 'Kunjungan Rumah'],
                        ['route' => 'duty-schedules.index', 'active' => 'duty-schedules.*', 'label' => 'Piket Guru'],
                        ['route' => 'extracurriculars.index', 'active' => 'extracurriculars.*', 'label' => 'Ekstrakurikuler'],
                    ],
                    $isBk => [
                        ['route' => 'violations.index', 'active' => 'violations.*', 'label' => 'Pelanggaran'],
                        ['route' => 'violation-categories.index', 'active' => 'violation-categories.*', 'label' => 'Kategori Pelanggaran'],
                        ['route' => 'sanctions.index', 'active' => 'sanctions.*', 'label' => 'Pembinaan'],
                        ['route' => 'home-visits.index', 'active' => 'home-visits.*', 'label' => 'Kunjungan Rumah'],
                    ],
                    $isTeacher && $isGuruPiket => [
                        ['route' => 'duty-schedules.index', 'active' => 'duty-schedules.*', 'label' => 'Piket Guru'],
                    ],
                    $isTeacher && ! $isGuruPiket => [
                        ['route' => 'duty-schedules.index', 'active' => 'duty-schedules.*', 'label' => 'Piket Guru'],
                    ],
                    default => [],
                };

                $akademikItems = match(true) {
                    $isAdmin => [
                        ['route' => 'academic-years.index', 'active' => 'academic-years.*', 'label' => 'Tahun Pelajaran'],
                        ['route' => 'class-rooms.index', 'active' => 'class-rooms.*', 'label' => 'Data Kelas'],
                        ['route' => 'subjects.index', 'active' => 'subjects.*', 'label' => 'Mata Pelajaran'],
                        ['route' => 'time-slots.index', 'active' => 'time-slots.*', 'label' => 'Jam Pelajaran'],
                        ['route' => 'schedules.index', 'active' => 'schedules.*', 'label' => 'Jadwal Pelajaran'],
                    ],
                    $isTeacher => [],
                    default => [],
                };

                $kartuPelajarItems = match(true) {
                    $isAdmin => [
                        ['route' => 'student-cards.index', 'active' => 'student-cards.*', 'label' => 'Kartu Pelajar Digital'],
                    ],
                    default => [],
                };

                $personaliaItems = match(true) {
                    $isAdmin => [
                        ['route' => 'students.index', 'active' => 'students.index', 'label' => 'Data Siswa'],
                        ['route' => 'students.upload', 'active' => 'students.upload', 'label' => 'Import Data Siswa'],
                        ['route' => 'teachers.index', 'active' => 'teachers.*', 'label' => 'Data Guru'],
                        ['route' => 'parents.index', 'active' => 'parents.*', 'label' => 'Data Orang Tua'],
                    ],
                    $isBk || $isWakasis => [
                        ['route' => 'students.index', 'active' => 'students.*', 'label' => 'Data Siswa'],
                    ],
                    default => [],
                };

                $authItems = match(true) {
                    $isAdmin => [
                        ['route' => 'users.index', 'active' => 'users.*', 'label' => 'Data Pengguna'],
                        ['route' => 'roles.index', 'active' => 'roles.*', 'label' => 'Data Jabatan'],
                        ['route' => 'activity-logs.index', 'active' => 'activity-logs.*', 'label' => 'Riwayat Aktivitas'],
                    ],
                    default => [],
                };

                $studentFlatItems = $isStudent ? [
                    ['route' => 'student.jadwal', 'active' => 'student.jadwal', 'label' => 'Jadwal', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['route' => 'student.absensi', 'active' => 'student.absensi', 'label' => 'Absensi', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['route' => 'student.pelanggaran', 'active' => 'student.pelanggaran', 'label' => 'Pelanggaran', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    ['route' => 'student.sanksi', 'active' => 'student.sanksi', 'label' => 'Pembinaan', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ['route' => 'student.kartu-digital', 'active' => 'student.kartu-digital', 'label' => 'Kartu Digital', 'icon' => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2'],
                ] : [];

                $parentFlatItems = $isParent ? [
                    ['route' => 'attendances.index', 'active' => 'attendances.*', 'label' => 'Absensi Anak', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['route' => 'violations.index', 'active' => 'violations.*', 'label' => 'Pelanggaran Anak', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    ['route' => 'sanctions.index', 'active' => 'sanctions.*', 'label' => 'Pembinaan Anak', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                ] : [];

                $teacherFlatItems = ($isTeacher && ! $isAdmin) ? array_merge(
                    [['route' => 'teacher.my-subjects', 'active' => 'teacher.my-subjects', 'label' => 'Mata Pelajaran Saya', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253']],
                    [['route' => 'teacher.presensi-history', 'active' => 'teacher.presensi-history', 'label' => 'Riwayat Presensi', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z']],
                    $isWalikelas ? [['route' => 'walikelas.my-class', 'active' => 'walikelas.*', 'label' => 'Kelas Saya', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4']] : [],
                    $isPembinaEkskul ? [['route' => 'pembina.ekskul.mine', 'active' => 'pembina.ekskul.*', 'label' => 'Ekskul Saya', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10']] : [],
                    [['route' => 'teacher.my-schedule', 'active' => 'teacher.my-schedule', 'label' => 'Jadwal Pelajaran Saya', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z']],
                    $isWalikelas ? [['route' => 'attendances.index', 'active' => 'attendances.*', 'label' => 'Absensi Saya', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z']] : [],
                ) : [];

                $canReport = $isAdmin || $isBk || $isTeacher || $isWakasis;
                $reportItems = $canReport ? [
                    ['route' => 'reports.attendance', 'active' => 'reports.attendance*', 'label' => 'Laporan Absensi'],
                    ['route' => 'reports.discipline', 'active' => 'reports.discipline*', 'label' => 'Laporan Kedisiplinan'],
                ] : [];

                $settingItems = $isAdmin ? [
                    ['route' => 'master', 'active' => 'master', 'label' => 'Data Master'],
                    ['route' => 'school-profiles.edit', 'active' => 'school-profiles.*', 'label' => 'Profil Sekolah'],
                    ['route' => 'attendance-rules.index', 'active' => 'attendance-rules.*', 'label' => 'Waktu Presensi'],
                    ['route' => 'gps-attendance.locations.index', 'active' => 'gps-attendance.locations.*', 'label' => 'GPS Lokasi Sekolah'],
                    ['route' => 'whatsapp-gateway.index', 'active' => 'whatsapp-gateway.*', 'label' => 'WhatsApp Gateway'],
                ] : [];

                $allSearchableMenus = [
                    ['label' => 'Dashboard', 'route' => route('dashboard'), 'category' => 'Menu Utama', 'icon' => 'M12 3l-10 9h3v9h5v-6h4v6h5v-9h3L12 3z']
                ];
                if ($isAdmin) {
                }
                foreach ($absensiItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Presensi', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'];
                }
                foreach ($rekapPresensiItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Rekap Presensi', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'];
                }
                foreach ($jurnalMengajarItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Jurnal Mengajar', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'];
                }
                foreach ($kesiswaanItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Kesiswaan', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'];
                }
                foreach ($akademikItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Akademik', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'];
                }
                foreach ($kartuPelajarItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Kartu Pelajar', 'icon' => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2'];
                }
                foreach ($personaliaItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Data Siswa & Guru', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'];
                }
                foreach ($authItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Pengguna & Hak Akses', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'];
                }
                foreach ($reportItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Laporan', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'];
                }
                foreach ($settingItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Pengaturan', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'];
                }
                foreach (array_merge($studentFlatItems, $parentFlatItems, $teacherFlatItems) as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Menu Saya', 'icon' => $item['icon'] ?? 'M4 6h16M4 12h16M4 18h16'];
                }
                $allSearchableMenus[] = ['label' => 'Bantuan & Dokumentasi', 'route' => route('public.docs', 'help-support'), 'category' => 'Bantuan & Dukungan', 'icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'];
            @endphp

            <div class="flex-1 flex flex-col overflow-hidden" x-data="{ searchMenu: '', allMenus: {{ json_encode($allSearchableMenus) }}, megaMenu: null, megaTop: 0 }" @mouseleave="megaMenu = null">
                <!-- Static Search Box -->
                <div class="px-3 py-3 border-b border-gray-100">
                    @include('layouts._sidebar_search')
                </div>

                <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto sidebar-scrollbar">
                    <!-- Regular Sidebar Navigation (Hidden when searching) -->
                    <div x-show="searchMenu.trim() === ''" class="space-y-1">

                    <a href="{{ route('dashboard') }}" :class="sidebarOpen ? 'px-4' : 'justify-center'"
                         class="flex items-center gap-3 py-2.5 rounded-2xl transition-all {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }}"
                        >
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zm0 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                        </svg>
                        <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Dashboard</span>
                    </a>

                    @if(!empty($personaliaItems))
                    @php $personaliaActive = collect($personaliaItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $personaliaActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Data Siswa & Guru', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $personaliaActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Data Siswa & Guru</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($personaliaItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @php
                        // Helper macro to render an accordion group
                        $groups = [];
                    @endphp

                    @if(!empty($absensiItems))
                    @php $absensiActive = collect($absensiItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $absensiActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Presensi', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $absensiActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Presensi</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($absensiItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($rekapPresensiItems))
                    @php $rekapPresensiActive = collect($rekapPresensiItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $rekapPresensiActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Rekap Presensi', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $rekapPresensiActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Rekap Presensi</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($rekapPresensiItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

            @if(!empty($jurnalMengajarItems))
                @foreach($jurnalMengajarItems as $item)
                <a href="{{ route($item['route']) }}" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = '{{ $item['label'] }}', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                    class="mt-1 flex items-center gap-3 py-2.5 rounded-2xl transition-all {{ request()->routeIs($item['active']) ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }}"
                    >
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">{{ $item['label'] }}</span>
                </a>
                @endforeach
            @endif

                    @if(!empty($kesiswaanItems))
                    @php $kesiswaanActive = collect($kesiswaanItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $kesiswaanActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Kesiswaan', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $kesiswaanActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Kesiswaan</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($kesiswaanItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($akademikItems))
                    @php $akademikActive = collect($akademikItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $akademikActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Akademik', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $akademikActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Akademik</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($akademikItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($kartuPelajarItems))
                    <a href="{{ route('student-cards.index') }}" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Kartu Pelajar', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                        class="mt-1 flex items-center gap-3 py-2.5 rounded-2xl transition-all {{ request()->routeIs('student-cards.*') ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }}"
                        >
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Kartu Pelajar</span>
                    </a>
                    @endif



                    @if($canReport)
                    @php $reportActive = request()->routeIs('reports.*'); @endphp
                    <div x-data="{ open: {{ $reportActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Laporan', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $reportActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Laporan</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($reportItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($isAdmin)
                    @php $settingActive = request()->routeIs('school-profiles.*') || request()->routeIs('master') || request()->routeIs('gps-attendance.locations.*') || request()->routeIs('attendance-rules.*') || request()->routeIs('whatsapp-gateway.*'); @endphp
                    <div x-data="{ open: {{ $settingActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Pengaturan', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $settingActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Pengaturan</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($settingItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @foreach([...$studentFlatItems, ...$parentFlatItems, ...$teacherFlatItems] as $item)
                        <a href="{{ route($item['route']) }}" :class="sidebarOpen ? 'px-4' : 'justify-center'"
                            class="flex items-center gap-3 py-2.5 rounded-2xl transition-all {{ request()->routeIs($item['active']) ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }}"
                            >
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                            </svg>
                            <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    @if(!empty($authItems))
                    @php $authActive = collect($authItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $authActive ? 'true' : 'false' }} }" class="mt-1 mb-1">
                        <button @click="sidebarOpen ? open = !open : null" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Pengguna & Hak Akses', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                            class="w-full flex items-center justify-between py-2.5 rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $authActive ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }} group">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Pengguna & Hak Akses</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-300 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="pl-9 mt-1 space-y-0.5">
                            @foreach($authItems as $item)
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-2 py-2 px-3 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs($item['active']) ? 'text-emerald-600 bg-emerald-50' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60 shrink-0"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <a href="{{ route('public.docs', 'help-support') }}" :class="sidebarOpen ? 'px-4' : 'justify-center'" @mouseenter="!sidebarOpen && (tooltipText = 'Bantuan & Dokumentasi', tooltipTop = $event.currentTarget.getBoundingClientRect().top, tooltipShow = true)" @mouseleave="tooltipShow = false"
                        class="mt-1 flex items-center gap-3 py-2.5 rounded-2xl transition-all {{ request()->is('docs*') ? 'bg-emerald-50 text-emerald-600 border border-emerald-100/50 shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 border border-transparent' }}"
                        >
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span x-show="sidebarOpen" class="font-bold text-xs whitespace-nowrap">Bantuan & Dokumentasi</span>
                    </a>

                    </div> <!-- Close x-show searchMenu.trim() === '' -->
                </nav>

                <!-- Static Profile at the bottom -->
                <div class="px-3 pb-3 pt-2 border-t border-gray-100">
                    @include('layouts._sidebar_profile')
                </div>
        


        </aside>