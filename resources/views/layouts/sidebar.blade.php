        <!-- Desktop Sidebar -->
        <aside :class="sidebarOpen ? 'w-[17rem]' : 'w-[4.5rem]'"
            class="hidden md:flex flex-col h-full bg-white border-r border-gray-200 shadow-xl shadow-gray-200/60 z-20 transition-all duration-300 relative">
            <div :class="sidebarOpen ? 'p-4 justify-between' : 'py-3.5 px-2 flex-col gap-2.5'" class="flex items-center border-b border-gray-200">
                 <div x-show="sidebarOpen" class="flex items-center gap-3 overflow-hidden">
                     <img src="{{ asset('images/logo_disiplin.png') }}" alt="Logo" class="h-10 w-auto shrink-0">
                     <div class="flex flex-col flex-1 min-w-0">
                         <span class="text-[8px] font-bold uppercase tracking-wider text-gray-500">Sekolah Terdaftar</span>
                         <span class="font-black text-[11px] text-gray-900 leading-tight whitespace-normal break-words">{{ $schoolProfile->name ?? 'NAMA SEKOLAH' }}</span>
                         @php
                             $activeAcademicPeriod = \App\Models\AcademicPeriod::current();
                             $activeAcademicYear = $activeAcademicPeriod?->academicYear ?? \App\Models\AcademicYear::where('is_active', true)->first();
                             $activeSemesterLabel = $activeAcademicPeriod ? ($activeAcademicPeriod->semester ?? 'Aktif') : ($activeAcademicYear ? 'Aktif' : null);
                         @endphp
                         @if($activeAcademicYear)
                             <span class="text-[8px] font-bold uppercase tracking-wider text-gray-600 leading-tight whitespace-normal break-words">
                                 {{ $activeAcademicYear->year_label }}
                                 @if($activeSemesterLabel)
                                     &bull; Semester {{ $activeSemesterLabel }}
                                 @endif
                             </span>
                         @endif
                     </div>
                 </div>

                 <!-- Collapsed Logo Icon -->
                 <div x-show="!sidebarOpen" class="flex items-center justify-center cursor-pointer shrink-0"
                      @click="sidebarOpen = true; hideFloating(0)"
                      title="{{ $schoolProfile->name ?? 'SMK Negeri 1 Contoh' }}">
                     <img src="{{ asset('images/logo_disiplin.png') }}" alt="Logo" class="h-8 w-8 object-contain">
                 </div>

                <!-- Toggle Collapse/Expand Button -->
                <button @click="sidebarOpen = !sidebarOpen; hideFloating(0)" :class="sidebarOpen ? '' : 'mx-auto'"
                    class="w-6 h-6 flex items-center justify-center rounded-lg border border-white/20 text-gray-600 hover:text-white hover:bg-white/10 transition-all shrink-0">
                    <svg class="w-3.5 h-3.5 transition-transform duration-300" :class="sidebarOpen ? '' : 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                $sbActiveAcademic = \App\Models\AcademicPeriod::current();
                $isWalikelas = $sbTeacher && \App\Models\ClassRoom::where('homeroom_teacher_id', $sbTeacher->id)
                    ->when($sbActiveAcademic, fn($q) => $q->where('academic_period_id', $sbActiveAcademic->id))
                    ->exists();

                $isPembinaEkskul = $sbTeacher && \App\Models\Extracurricular::where('coach_teacher_id', $sbTeacher->id)
                    ->where('is_active', true)
                    ->when($sbActiveAcademic, fn($q) => $q->where('academic_period_id', $sbActiveAcademic->id))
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
                        ['route' => 'discipline-stages.index', 'active' => 'discipline-stages.*', 'label' => 'Tahapan Pembinaan'],
                        ['route' => 'sanctions.index', 'active' => 'sanctions.*', 'label' => 'Pembinaan'],
                        ['route' => 'student-rewards.index', 'active' => 'student-rewards.index', 'label' => 'Reward Siswa'],
                        ['route' => 'student-rewards.leaderboard', 'active' => 'student-rewards.leaderboard', 'label' => 'Leaderboard Siswa'],
                        ['route' => 'reward-categories.index', 'active' => 'reward-categories.*', 'label' => 'Kategori Reward'],
                        ['route' => 'home-visits.index', 'active' => 'home-visits.*', 'label' => 'Kunjungan Rumah'],
                        ['route' => 'scholarships.index', 'active' => 'scholarships.*', 'label' => 'Beasiswa Siswa'],
                        ['route' => 'scholarship-programs.index', 'active' => 'scholarship-programs.*', 'label' => 'Master Beasiswa'],
                        ['route' => 'duty-schedules.index', 'active' => 'duty-schedules.*', 'label' => 'Piket Guru'],
                        ['route' => 'extracurriculars.index', 'active' => 'extracurriculars.*', 'label' => 'Ekstrakurikuler'],
                    ],
                    $isBk || $isWakasis => [
                        ['route' => 'violations.index', 'active' => 'violations.*', 'label' => 'Pelanggaran'],
                        ['route' => 'violation-categories.index', 'active' => 'violation-categories.*', 'label' => 'Kategori Pelanggaran'],
                        ['route' => 'discipline-stages.index', 'active' => 'discipline-stages.*', 'label' => 'Tahapan Pembinaan'],
                        ['route' => 'sanctions.index', 'active' => 'sanctions.*', 'label' => 'Pembinaan'],
                        ['route' => 'student-rewards.index', 'active' => 'student-rewards.index', 'label' => 'Reward Siswa'],
                        ['route' => 'student-rewards.leaderboard', 'active' => 'student-rewards.leaderboard', 'label' => 'Leaderboard Siswa'],
                        ['route' => 'home-visits.index', 'active' => 'home-visits.*', 'label' => 'Kunjungan Rumah'],
                        ['route' => 'scholarships.index', 'active' => 'scholarships.*', 'label' => 'Beasiswa Siswa'],
                        ['route' => 'scholarship-programs.index', 'active' => 'scholarship-programs.*', 'label' => 'Master Beasiswa'],
                    ],
                    $isTeacher => [
                        ['route' => 'student-rewards.create', 'active' => 'student-rewards.create', 'label' => 'Input Reward Siswa'],
                        ['route' => 'student-rewards.index', 'active' => 'student-rewards.index', 'label' => 'Reward Siswa'],
                        ['route' => 'student-rewards.leaderboard', 'active' => 'student-rewards.leaderboard', 'label' => 'Leaderboard Siswa'],
                        ['route' => 'duty-schedules.index', 'active' => 'duty-schedules.*', 'label' => 'Piket Guru'],
                    ],
                    default => [],
                };

                $akademikItems = match(true) {
                    $isAdmin => [
                        ['route' => 'academic-years.index', 'active' => 'academic-years.*', 'label' => 'Tahun Pelajaran'],
                        ['route' => 'academic-years.index', 'active' => 'academic-years.*', 'label' => 'Promosi Kelas'],
                        ['route' => 'holidays.index', 'active' => 'holidays.*', 'label' => 'Hari Libur'],
                        ['route' => 'class-rooms.index', 'active' => 'class-rooms.*', 'label' => 'Data Kelas'],
                        ['route' => 'subjects.index', 'active' => 'subjects.*', 'label' => 'Mata Pelajaran'],
                        ['route' => 'time-slots.index', 'active' => 'time-slots.*', 'label' => 'Jam Pelajaran'],
                        ['route' => 'schedules.index', 'active' => 'schedules.*', 'label' => 'Jadwal Pelajaran'],
                        ['route' => 'teacher.grades.index', 'active' => 'teacher.grades.*', 'label' => 'Nilai & Ujian'],
                        ['route' => 'exam-types.index', 'active' => 'exam-types.*', 'label' => 'Jenis Ujian'],
                    ],
                    $isTeacher => [
                        ['route' => 'teacher.grades.index', 'active' => 'teacher.grades.*', 'label' => 'Nilai & Ujian'],
                    ],
                    default => [],
                };

                $kartuPelajarItems = match(true) {
                    $isAdmin => [
                        ['route' => 'student-cards.index', 'active' => 'student-cards.*', 'label' => 'Kartu Pelajar Digital'],
                    ],
                    default => [],
                };

                $evoteItems = [
                    ['route' => 'evote.index', 'active' => 'evote.index', 'label' => 'E-Vote OSIS'],
                    ['route' => 'evote.history', 'active' => 'evote.history', 'label' => 'Riwayat Pemilihan'],
                    ...($isAdmin ? [
                        ['route' => 'election-periods.index', 'active' => 'election-periods.*', 'label' => 'Periode Pemilihan'],
                        ['route' => 'evote.results', 'active' => 'evote.results', 'label' => 'Rekapitulasi Suara'],
                    ] : []),
                ];

                $personaliaItems = match(true) {
                    $isAdmin => [
                        ['route' => 'students.index', 'active' => 'students.index', 'label' => 'Data Siswa'],
                        ['route' => 'students.upload', 'active' => 'students.upload', 'label' => 'Import Data Siswa'],
                        ['route' => 'students.photos.upload', 'active' => 'students.photos.upload', 'label' => 'Upload Foto Siswa'],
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
                    ['route' => 'student.gps', 'active' => 'student.gps*', 'label' => 'Presensi GPS', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['route' => 'student.absensi', 'active' => 'student.absensi*', 'label' => 'Riwayat Presensi', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['route' => 'student.jadwal', 'active' => 'student.jadwal*', 'label' => 'Jadwal Pelajaran', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['route' => 'student.pelanggaran', 'active' => 'student.pelanggaran*', 'label' => 'Poin & Pelanggaran', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    ['route' => 'student.sanksi', 'active' => 'student.sanksi*', 'label' => 'Bimbingan & Sanksi', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['route' => 'student.reward', 'active' => 'student.reward*', 'label' => 'Reward & Prestasi', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                    ['route' => 'student.beasiswa', 'active' => 'student.beasiswa*', 'label' => 'Beasiswa Saya', 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222'],
                    ['route' => 'student-rewards.leaderboard', 'active' => 'student-rewards.leaderboard', 'label' => 'Leaderboard Siswa', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
                    ['route' => 'student.kartu-digital', 'active' => 'student.kartu-digital*', 'label' => 'Kartu Pelajar Digital', 'icon' => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2'],
                ] : [];

                $parentFlatItems = $isParent ? [
                    ['route' => 'attendances.index', 'active' => 'attendances.*', 'label' => 'Absensi Anak', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['route' => 'violations.index', 'active' => 'violations.*', 'label' => 'Pelanggaran Anak', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                    ['route' => 'sanctions.index', 'active' => 'sanctions.*', 'label' => 'Pembinaan Anak', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                ] : [];

                $teacherFlatItems = ($isTeacher && ! $isAdmin) ? array_merge(
                    [['route' => 'teacher.my-subjects', 'active' => 'teacher.my-subjects', 'label' => 'Mata Pelajaran Saya', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253']],
                    [['route' => 'teacher.grades.index', 'active' => 'teacher.grades.*', 'label' => 'Nilai & Ujian', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01']],
                    [['route' => 'student-rewards.index', 'active' => 'student-rewards.*', 'label' => 'Reward Siswa', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z']],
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
                    ['route' => 'admin.docs.index', 'active' => 'admin.docs.*', 'label' => 'Kelola Dokumentasi'],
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
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Presensi', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'];
                }
                foreach ($rekapPresensiItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Rekap Presensi', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'];
                }
                foreach ($jurnalMengajarItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Jurnal Mengajar', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'];
                }
                foreach ($kesiswaanItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Kesiswaan', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'];
                }
                foreach ($akademikItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Akademik', 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222'];
                }
                foreach ($kartuPelajarItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'Kartu Pelajar', 'icon' => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2'];
                }
                foreach ($evoteItems as $item) {
                    $allSearchableMenus[] = ['label' => $item['label'], 'route' => route($item['route']), 'category' => 'E-Vote OSIS', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'];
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

                $toSubmenu = fn($items) => array_values(array_map(fn($i) => [
                    'label' => $i['label'],
                    'url' => route($i['route']),
                    'active' => request()->routeIs($i['active'])
                ], $items));

                $personaliaSub = $toSubmenu($personaliaItems);
                $absensiSub = $toSubmenu($absensiItems);
                $rekapPresensiSub = $toSubmenu($rekapPresensiItems);
                $kesiswaanSub = $toSubmenu($kesiswaanItems);
                $akademikSub = $toSubmenu($akademikItems);
                $evoteSub = $toSubmenu($evoteItems);
                $reportSub = $toSubmenu($reportItems);
                $settingSub = $toSubmenu($settingItems);
                $authSub = $toSubmenu($authItems);
            @endphp

            <div class="flex-1 flex flex-col overflow-hidden" x-data="{ searchMenu: '', allMenus: {{ json_encode($allSearchableMenus) }} }">
                <!-- Static Search Box -->
                <div :class="sidebarOpen ? 'px-3 py-3 border-b border-gray-200' : 'py-2 px-2 border-b border-gray-200'">
                    @include('layouts._sidebar_search')
                </div>

                <nav :class="sidebarOpen ? 'px-4 py-4 space-y-1' : 'px-2 py-3 space-y-1.5'" class="flex-1 overflow-y-auto sidebar-scrollbar">
                    <!-- Regular Sidebar Navigation (Hidden when searching) -->
                    <div x-show="searchMenu.trim() === ''" :class="sidebarOpen ? 'space-y-1' : 'space-y-1.5'">

                    <a href="{{ route('dashboard') }}" 
                         :class="sidebarOpen ? 'w-full px-3.5 py-2 gap-2.5' : 'w-10 h-10 mx-auto justify-center p-0'"
                         @mouseenter="!sidebarOpen && showFloating('Dashboard', [], $event.currentTarget)"
                         @mouseleave="hideFloating()"
                         class="flex items-center rounded-2xl transition-all {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }}"
                        >
                        <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zm0 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                        </svg>
                        <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Dashboard</span>
                    </a>

                    @if(!empty($personaliaItems))
                    @php $personaliaActive = collect($personaliaItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $personaliaActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Data Siswa & Guru', {{ json_encode($personaliaSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $personaliaActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Data Siswa & Guru</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($personaliaItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($absensiItems))
                    @php $absensiActive = collect($absensiItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $absensiActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Presensi', {{ json_encode($absensiSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $absensiActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Presensi</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($absensiItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($rekapPresensiItems))
                    @php $rekapPresensiActive = collect($rekapPresensiItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $rekapPresensiActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Rekap Presensi', {{ json_encode($rekapPresensiSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $rekapPresensiActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Rekap Presensi</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($rekapPresensiItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

            @if(!empty($jurnalMengajarItems))
                @foreach($jurnalMengajarItems as $item)
                <a href="{{ route($item['route']) }}" 
                    :class="sidebarOpen ? 'w-full px-3.5 py-2 gap-2.5' : 'w-10 h-10 mx-auto justify-center p-0'" 
                    @mouseenter="!sidebarOpen && showFloating('{{ addslashes($item['label']) }}', [], $event.currentTarget)" 
                    @mouseleave="hideFloating()"
                    class="mt-1 flex items-center rounded-2xl transition-all {{ request()->routeIs($item['active']) ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }}"
                    >
                    <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">{{ $item['label'] }}</span>
                </a>
                @endforeach
            @endif

                    @if(!empty($kesiswaanItems))
                    @php $kesiswaanActive = collect($kesiswaanItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $kesiswaanActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Kesiswaan', {{ json_encode($kesiswaanSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $kesiswaanActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Kesiswaan</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($kesiswaanItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($akademikItems))
                    @php $akademikActive = collect($akademikItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $akademikActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Akademik', {{ json_encode($akademikSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $akademikActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Akademik</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($akademikItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($kartuPelajarItems))
                    <a href="{{ route('student-cards.index') }}" 
                        :class="sidebarOpen ? 'w-full px-3.5 py-2 gap-2.5' : 'w-10 h-10 mx-auto justify-center p-0'" 
                        @mouseenter="!sidebarOpen && showFloating('Kartu Pelajar', [], $event.currentTarget)" 
                        @mouseleave="hideFloating()"
                        class="mt-1 flex items-center rounded-2xl transition-all {{ request()->routeIs('student-cards.*') ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }}"
                        >
                        <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Kartu Pelajar</span>
                    </a>
                    @endif

                    @if(!empty($evoteItems))
                    @php $evoteActive = collect($evoteItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $evoteActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('E-Vote OSIS', {{ json_encode($evoteSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $evoteActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">E-Vote OSIS</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($evoteItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($canReport)
                    @php $reportActive = request()->routeIs('reports.*'); @endphp
                    <div x-data="{ open: {{ $reportActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Laporan', {{ json_encode($reportSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $reportActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Laporan</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($reportItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($isAdmin)
                    @php $settingActive = request()->routeIs('school-profiles.*') || request()->routeIs('master') || request()->routeIs('admin.docs.*') || request()->routeIs('gps-attendance.locations.*') || request()->routeIs('attendance-rules.*') || request()->routeIs('whatsapp-gateway.*'); @endphp
                    <div x-data="{ open: {{ $settingActive ? 'true' : 'false' }} }" class="mt-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Pengaturan', {{ json_encode($settingSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $settingActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Pengaturan</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($settingItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($isStudent && !empty($studentFlatItems))
                        <div x-show="sidebarOpen" class="pt-3 pb-1 px-3">
                            <p class="text-[9px] font-black uppercase tracking-wider text-gray-400">Portal Siswa</p>
                        </div>
                    @endif

                    @foreach([...$studentFlatItems, ...$parentFlatItems, ...$teacherFlatItems] as $item)
                        <a href="{{ route($item['route']) }}" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 gap-2.5' : 'w-10 h-10 mx-auto justify-center p-0'"
                            @mouseenter="!sidebarOpen && showFloating('{{ addslashes($item['label']) }}', [], $event.currentTarget)"
                            @mouseleave="hideFloating()"
                            class="mt-1 flex items-center rounded-2xl transition-all {{ request()->routeIs($item['active']) ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }}"
                            >
                            <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                            </svg>
                            <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    @if(!empty($authItems))
                    @php $authActive = collect($authItems)->contains(fn($i) => request()->routeIs($i['active'])); @endphp
                    <div x-data="{ open: {{ $authActive ? 'true' : 'false' }} }" class="mt-1 mb-1">
                        <button @click="sidebarOpen ? open = !open : null" 
                            :class="sidebarOpen ? 'w-full px-3.5 py-2 justify-between' : 'w-10 h-10 mx-auto justify-center p-0'" 
                            @mouseenter="!sidebarOpen && showFloating('Pengguna & Hak Akses', {{ json_encode($authSub) }}, $event.currentTarget)" 
                            @mouseleave="hideFloating()"
                            class="flex items-center rounded-2xl transition-all outline-none focus:outline-none focus:ring-0 {{ $authActive ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }} group">
                            <div class="flex items-center gap-3" :class="sidebarOpen ? '' : 'justify-center'">
                                <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Pengguna & Hak Akses</span>
                            </div>
                            <svg x-show="sidebarOpen" :class="open ? 'rotate-90' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <div x-show="open && sidebarOpen" class="ml-6 pl-0 mt-1 py-1 space-y-0.5 border-l border-emerald-200/80">
                            @foreach($authItems as $item)
                            <a href="{{ route($item['route']) }}" class="relative flex items-center gap-2 py-2 pr-3 pl-5 ml-3 rounded-xl text-[11px] font-semibold transition-all before:content-[''] before:absolute before:left-[-13px] before:top-1/2 before:w-3 before:border-t before:border-emerald-200/80 {{ request()->routeIs($item['active']) ? 'text-emerald-700 bg-emerald-50 font-bold border border-emerald-100' : 'text-gray-500 hover:text-emerald-700 hover:bg-emerald-50 border border-transparent' }}">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ request()->routeIs($item['active']) ? 'bg-emerald-500' : 'bg-emerald-300/70' }}"></span>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <a href="{{ route('public.docs', 'help-support') }}" 
                        :class="sidebarOpen ? 'w-full px-3.5 py-2 gap-2.5' : 'w-10 h-10 mx-auto justify-center p-0'" 
                        @mouseenter="!sidebarOpen && showFloating('Bantuan & Dokumentasi', [], $event.currentTarget)" 
                        @mouseleave="hideFloating()"
                        class="mt-1 flex items-center rounded-2xl transition-all {{ request()->is('docs*') ? 'bg-gradient-to-r from-emerald-600 to-green-500 text-white border border-emerald-500 shadow-md shadow-emerald-200/60' : 'text-gray-600 hover:bg-emerald-50 hover:text-emerald-700 border border-transparent' }}"
                        >
                        <svg class="w-[1.1rem] h-[1.1rem] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span x-show="sidebarOpen" class="font-bold text-[11px] whitespace-nowrap">Bantuan & Dokumentasi</span>
                    </a>

                    </div> <!-- Close x-show searchMenu.trim() === '' -->
                </nav>

                <!-- Static Profile at the bottom -->
                <div :class="sidebarOpen ? 'px-1.5 pb-1.5 pt-1 mt-0.5 mb-0.5' : 'px-1 py-1 mt-0.5 mb-0.5'" class="border-t border-gray-200 bg-white">
                    @include('layouts._sidebar_profile')
                </div>
        


        </aside>













