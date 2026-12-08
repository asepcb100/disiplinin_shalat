<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#7c3aed">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    @php
        $schoolProfile = \App\Models\SchoolProfile::first();
        $appLogo = $schoolProfile && $schoolProfile->logo_path ? asset($schoolProfile->logo_path) : asset('images/logosmkn1-gunjat.png');
        $appName = $schoolProfile && $schoolProfile->name ? config('app.name', 'Disiplin.in') . ' - ' . $schoolProfile->name : config('app.name', 'Disiplin.in');
    @endphp

    <meta name="apple-mobile-web-app-title" content="{{ $appName }}">
    <link rel="apple-touch-icon" href="{{ $appLogo }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $appLogo }}">
    <link rel="shortcut icon" href="{{ $appLogo }}">
    
    @php
        if (isset($title) && $title) {
            $pageTitle = $title;
        } else {
            $routePrefix = request()->segment(1);
            $pageTitle = '';

            switch ($routePrefix) {
                case 'dashboard':
                    $pageTitle = 'Dashboard';
                    break;
                case 'teachers':
                    $pageTitle = 'Data Guru';
                    break;
                case 'students':
                    $pageTitle = 'Data Siswa';
                    break;
                case 'class-rooms':
                    $pageTitle = 'Data Kelas';
                    break;
                case 'subjects':
                    $pageTitle = 'Mata Pelajaran';
                    break;
                case 'schedules':
                    $pageTitle = 'Jadwal';
                    break;
                case 'master':
                    $pageTitle = 'Data Master';
                    break;
                case 'profile':
                    $pageTitle = 'Profile';
                    break;
                case 'academic-years':
                    $pageTitle = 'Tahun Ajaran';
                    break;
                case 'holidays':
                    $pageTitle = 'Hari Libur';
                    break;
                case 'time-slots':
                    $pageTitle = 'Jam Pelajaran';
                    break;
                case 'users':
                    $pageTitle = 'Pengguna';
                    break;
                case 'violations':
                    $pageTitle = 'Pelanggaran Siswa';
                    break;
                case 'violation-categories':
                    $pageTitle = 'Kategori Pelanggaran';
                    break;
                case 'attendances':
                    $pageTitle = 'Absensi Siswa';
                    break;
                case 'duty-schedules':
                    $pageTitle = 'Piket Guru';
                    break;
                case 'my-class':
                    $pageTitle = 'Kelas Saya';
                    break;
                case 'sanctions':
                    $pageTitle = 'Pembinaan Siswa';
                    break;
                case 'student':
                    $pageTitle = match(request()->segment(2)) {
                        'jadwal' => 'Jadwal',
                        'absensi' => 'Absensi',
                        'pelanggaran' => 'Pelanggaran',
                        'sanksi' => 'Pembinaan',
                        default => 'Siswa',
                    };
                    break;
                default:
                    $pageTitle = $routePrefix ? ucwords(str_replace('-', ' ', $routePrefix)) : '';
            }
        }
    @endphp
    <title>@if($pageTitle){{ $pageTitle }} &mdash; @endif{{ config('app.name', 'Disiplin.in') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=nunito:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Custom Select2 Styling for Tailwind */
        .select2-container .select2-selection--single,
        .select2-container .select2-selection--multiple {
            height: auto !important;
            padding: 0.75rem 1rem !important;
            background-color: #f9fafb !important;
            border: 2px solid transparent !important;
            border-radius: 1rem !important;
            font-size: 0.875rem !important;
            font-weight: 700 !important;
            color: #111827 !important;
            transition: all 0.2s;
            min-height: 52px;
        }

        .select2-container .select2-selection--multiple {
            padding: 0.5rem 1rem !important;
        }

        .select2-container--focus .select2-selection--single,
        .select2-container--focus .select2-selection--multiple {
            border-color: #3b82f6 !important;
            /* focus:border-blue-500 */
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered,
        .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            color: #111827 !important;
            line-height: normal !important;
            padding-left: 0 !important;
            margin: 0 !important;
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #f3f4f6 !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 0.5rem !important;
            padding: 0.25rem 0.5rem 0.25rem 0.75rem !important;
            margin: 0 !important;
            color: #4b5563 !important;
            font-size: 0.75rem !important;
            display: flex !important;
            align-items: center;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #9ca3af !important;
            margin-right: 0.35rem !important;
            border-right: 1px solid #e5e7eb !important;
            padding-right: 0.35rem !important;
            font-weight: normal !important;
            position: relative !important;
            border: none !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100% !important;
            right: 1rem !important;
        }

        .select2-dropdown {
            border-radius: 1rem !important;
            border: 1px solid #f3f4f6 !important;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1) !important;
            overflow: hidden;
        }

        .select2-dropdown .select2-search__field {
            border-radius: 0.5rem !important;
            border: 1px solid #e5e7eb !important;
            padding: 0.5rem !important;
        }

        .select2-container--default .select2-selection--multiple .select2-search__field {
            border: none !important;
            background: transparent !important;
            margin-top: 0.25rem !important;
            padding: 0 !important;
            color: #4b5563 !important;
        }

        .select2-results__option {
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            padding: 0.5rem 1rem !important;
        }

        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #eff6ff !important;
            color: #2563eb !important;
        }

        /* Custom Scrollbar for Sidebar */
        .sidebar-scrollbar::-webkit-scrollbar {
            width: 3px;
        }
        .sidebar-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scrollbar::-webkit-scrollbar-thumb {
            background-image: linear-gradient(to bottom, #60a5fa, #2563eb);
            background-clip: padding-box;
            border-top: 25px solid transparent;
            border-bottom: 25px solid transparent;
            border-radius: 100px;
        }
        .sidebar-scrollbar::-webkit-scrollbar-thumb:hover {
            background-image: linear-gradient(to bottom, #3b82f6, #1d4ed8);
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('status') === 'profile-updated')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Profil berhasil disimpan', showConfirmButton: false, timer: 2200, timerProgressBar: true });
            });
        </script>
    @endif
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Custom Styles Stack -->
    @stack('styles')
</head>

<body class="font-sans antialiased text-gray-900 bg-[#ebf2f6] h-[100dvh] overflow-hidden" x-data="{ logoutModal: false }" @confirm-logout.window="logoutModal = true">

    <div x-data="{
        sidebarOpen: true,
        tooltipShow: false,
        tooltipText: '',
        tooltipTop: 0,
        floatingMenu: {
            show: false,
            title: '',
            top: 0,
            items: [],
            timer: null
        },
        init() {
            this.$watch('sidebarOpen', value => {
                this.hideFloating(0);
            });
        },
        showFloating(title, items, el) {
            if (this.sidebarOpen) {
                this.hideFloating(0);
                return;
            }
            if (this.floatingMenu.timer) {
                clearTimeout(this.floatingMenu.timer);
                this.floatingMenu.timer = null;
            }
            this.floatingMenu.title = title;
            this.floatingMenu.items = items || [];
            this.tooltipText = title;
            this.tooltipShow = true;

            const rect = el.getBoundingClientRect();
            if (items && items.length > 0) {
                const estimatedHeight = 44 + (items.length * 36);
                let targetTop = rect.top;
                if (targetTop + estimatedHeight > window.innerHeight - 16) {
                    targetTop = Math.max(16, window.innerHeight - estimatedHeight - 16);
                }
                this.floatingMenu.top = Math.max(16, targetTop);
            } else {
                this.floatingMenu.top = rect.top + (rect.height / 2);
            }
            this.tooltipTop = this.floatingMenu.top;
            this.floatingMenu.show = true;
        },
        hideFloating(delay = 80) {
            if (this.floatingMenu.timer) clearTimeout(this.floatingMenu.timer);
            if (delay === 0) {
                this.floatingMenu.show = false;
                this.tooltipShow = false;
                this.floatingMenu.items = [];
                return;
            }
            this.floatingMenu.timer = setTimeout(() => {
                this.floatingMenu.show = false;
                this.tooltipShow = false;
                this.floatingMenu.items = [];
            }, delay);
        },
        keepFloating() {
            if (this.floatingMenu.timer) {
                clearTimeout(this.floatingMenu.timer);
                this.floatingMenu.timer = null;
            }
        }
    }" class="flex h-full w-full justify-center md:justify-start bg-[#ebf2f6]">

        @include('layouts.sidebar')

        <!-- Unified Floating Sidebar Menu / Tooltip -->
        <div x-show="!sidebarOpen && floatingMenu.show"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 translate-x-[-6px]"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 translate-x-[-6px]"
            @mouseenter="keepFloating()"
            @mouseleave="hideFloating(120)"
            :style="'top: ' + floatingMenu.top + 'px'"
            :class="floatingMenu.items.length > 0 ? 'left-[76px] z-[100]' : 'left-[84px] -translate-y-1/2 z-[100] pointer-events-none'"
            class="fixed"
            style="display: none;">

            <!-- Tooltip mode: Single text badge without submenus -->
            <template x-if="floatingMenu.items.length === 0">
                <div class="flex items-center drop-shadow-xl">
                    <div class="w-2 h-2 bg-slate-900 rotate-45 -mr-1 shadow-sm shrink-0"></div>
                    <div class="px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-xl shadow-xl border border-slate-700/60 whitespace-nowrap">
                        <span x-text="floatingMenu.title"></span>
                    </div>
                </div>
            </template>

            <!-- Flyout mode: Card with title header + clickable sub-items -->
            <template x-if="floatingMenu.items.length > 0">
                <div class="min-w-[210px] max-w-[280px] bg-white rounded-2xl shadow-2xl shadow-blue-950/20 border border-gray-100 overflow-hidden">
                    <div class="px-4 py-2.5 bg-gradient-to-r from-blue-50 to-sky-50/40 border-b border-gray-100 flex items-center justify-between">
                        <span class="font-extrabold text-xs text-gray-800 tracking-wide" x-text="floatingMenu.title"></span>
                        <span class="w-2 h-2 rounded-full bg-blue-500 shadow-sm"></span>
                    </div>
                    <div class="p-1.5 space-y-0.5 max-h-[calc(100vh-160px)] overflow-y-auto sidebar-scrollbar">
                        <template x-for="item in floatingMenu.items" :key="item.url">
                            <a :href="item.url"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all group"
                                :class="item.active ? 'text-blue-700 bg-blue-50 font-bold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'">
                                <span class="w-1.5 h-1.5 rounded-full transition-transform group-hover:scale-125 shrink-0"
                                    :class="item.active ? 'bg-blue-500 ring-2 ring-blue-200' : 'bg-gray-300 group-hover:bg-gray-400'"></span>
                                <span x-text="item.label" class="truncate"></span>
                            </a>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        <!-- Content Container -->
        <div
            class="w-full max-w-[420px] sm:max-w-[400px] md:flex-1 md:max-w-none bg-slate-50 h-full sm:h-[96dvh] sm:my-auto md:h-full md:my-0 sm:rounded-[2.5rem] md:rounded-none flex flex-col relative shadow-2xl md:shadow-none overflow-hidden sm:border sm:border-gray-200 md:border-none">

            <!-- Page Content (Scrollable) -->
            <main class="flex-1 overflow-y-auto pb-24 md:pb-8 md:px-4">
                <div class="w-full">
                    {{ $slot }}
                </div>
            </main>

            <!-- Logout Confirmation Modal -->
            <div x-show="logoutModal" x-cloak class="fixed inset-0 z-[120] flex items-end sm:items-center justify-center">
                <div x-show="logoutModal" x-transition.opacity class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="logoutModal = false"></div>
                <div x-show="logoutModal" x-transition class="relative z-10 w-full max-w-md bg-white rounded-t-[2rem] sm:rounded-3xl p-6 sm:p-7 shadow-2xl">
                    <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </div>
                    <h3 class="text-xl font-black text-gray-900">Keluar Akun?</h3>
                    <p class="text-sm font-medium text-gray-500 mt-1 mb-6">Anda harus login kembali untuk mengakses sistem.</p>
                    <div class="flex gap-3">
                        <button type="button" @click="logoutModal = false" class="flex-1 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold transition-colors">Batal</button>
                        <form method="POST" action="{{ route('logout') }}" class="flex-1 m-0">
                            @csrf
                            <button type="submit" class="w-full py-3 rounded-xl bg-red-500 hover:bg-red-600 text-white font-bold transition-colors">Ya, Keluar</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bottom Navigation Bar (Mobile Only) -->
            @auth
            @php
                $bn = auth()->user();
                $bnIsAdmin = $bn->hasRole('admin');
                $bnIsTeacher = $bn->hasRole('teacher');
                $bnIsGuruPiket = $bn->hasRole('Guru Piket');
                $bnIsWakasis = $bn->hasRole('Wakasis') || $bn->hasRole('walikelas');
                $bnIsBk = $bn->hasRole('bk');
                $bnIsStudent = $bn->hasRole('student');
                $bnIsParent = $bn->hasRole('parent');

                $bottomTabs = match(true) {
                    $bnIsAdmin => [
                        ['route' => 'dashboard', 'label' => 'Home', 'icon' => '<path d="M12 3l-10 9h3v9h5v-6h4v6h5v-9h3L12 3z" />', 'active' => 'dashboard', 'type' => 'filled'],
                        ['route' => 'schedules.index', 'label' => 'Jadwal', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />', 'active' => 'schedules.*', 'type' => 'outline'],
                        ['route' => 'attendances.index', 'label' => 'Disiplin', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />', 'active' => 'attendances.*|violations.*|sanctions.*', 'type' => 'center'],
                        ['route' => 'master', 'label' => 'Data', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />', 'active' => 'master|teachers.*|students.*|class-rooms.*|subjects.*', 'type' => 'outline'],
                        ['route' => 'profile.edit', 'label' => 'Profile', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />', 'active' => 'profile.*', 'type' => 'outline'],
                    ],
                    $bnIsTeacher => [
                        ['route' => 'dashboard', 'label' => 'Home', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>', 'active' => 'dashboard', 'type' => 'outline'],
                        ['route' => 'teacher.presensi-history', 'label' => 'Riwayat', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />', 'active' => 'teacher.presensi-history', 'type' => 'outline'],
                        ['route' => 'teacher.presensi-gps', 'label' => 'Presensi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>', 'active' => 'teacher.presensi-gps', 'type' => 'center'],
                        ['route' => 'teacher.my-schedule', 'label' => 'Jadwal', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />', 'active' => 'teacher.my-schedule', 'type' => 'outline'],
                        ['route' => 'profile.edit', 'label' => 'Profil', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />', 'active' => 'profile.*', 'type' => 'outline'],
                    ],
                    $bnIsStudent => [
                        ['route' => 'dashboard', 'label' => 'Beranda', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>', 'active' => 'dashboard', 'type' => 'outline'],
                        ['route' => 'student.absensi', 'label' => 'Riwayat', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />', 'active' => 'student.absensi', 'type' => 'outline'],
                        ['route' => 'student.gps', 'params' => ['type' => 'in'], 'label' => 'Presensi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>', 'active' => 'student.gps', 'type' => 'center'],
                        ['route' => 'student.jadwal', 'label' => 'Jadwal', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />', 'active' => 'student.jadwal', 'type' => 'outline'],
                        ['route' => 'profile.edit', 'label' => 'Profil', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />', 'active' => 'profile.*', 'type' => 'outline'],
                    ],
                    default => [
                        ['route' => 'dashboard', 'label' => 'Home', 'icon' => '<path d="M12 3l-10 9h3v9h5v-6h4v6h5v-9h3L12 3z" />', 'active' => 'dashboard', 'type' => 'filled'],
                        ['route' => 'schedules.index', 'label' => 'Jadwal', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />', 'active' => 'schedules.*', 'type' => 'outline'],
                        ['route' => 'attendances.index', 'label' => 'Absensi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />', 'active' => 'attendances.*', 'type' => 'center'],
                        ['route' => 'violations.index', 'label' => 'Pelanggaran', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />', 'active' => 'violations.*', 'type' => 'outline'],
                        ['route' => 'profile.edit', 'label' => 'Profile', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />', 'active' => 'profile.*', 'type' => 'outline'],
                    ],
                };
            @endphp
            <div class="md:hidden absolute bottom-0 left-0 w-full z-50">
                <div class="bg-white shadow-[0_-10px_20px_rgba(0,0,0,0.03)] px-4 pt-3 pb-2 flex justify-between items-center relative border-t border-gray-100">
                    @foreach($bottomTabs as $tab)
                        @php
                            $isActive = request()->routeIs($tab['active']);
                            $isCenter = $tab['type'] === 'center';
                            $tabUrl = isset($tab['params']) ? route($tab['route'], $tab['params']) : route($tab['route']);
                        @endphp
                        <a href="{{ $tabUrl }}" class="flex flex-col items-center gap-0.5 group min-w-0 {{ $isCenter ? '-mt-4' : '' }}">
                            @if($isCenter)
                                <div class="w-12 h-12 bg-[#FF7A00] rounded-full flex items-center justify-center shadow-lg shadow-[#FF7A00]/40 group-hover:scale-105 transition-transform">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $tab['icon'] !!}</svg>
                                </div>
                            @else
                                <svg class="w-6 h-6 transition-colors {{ $isActive ? 'text-[#FF7A00]' : 'text-gray-400 group-hover:text-[#FF7A00]' }}" fill="{{ $tab['type'] === 'filled' ? 'currentColor' : 'none' }}" stroke="{{ $tab['type'] === 'filled' ? 'none' : 'currentColor' }}" viewBox="0 0 24 24">
                                    {!! $tab['icon'] !!}
                                </svg>
                            @endif
                            @if(!empty($tab['label']))
                                <span class="text-[9px] font-bold transition-colors {{ $isActive ? 'text-[#FF7A00]' : 'text-gray-400 group-hover:text-[#FF7A00]' }}">{{ $tab['label'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
            @endauth

        </div>

    </div>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-xl' }
                });
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: '{!! implode('\\n', $errors->all()) !!}',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-xl' }
                });
            });
        </script>
    @endif

    <!-- jQuery and Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2-enable').select2({
                width: '100%',
                language: {
                    noResults: function() {
                        return "Data tidak ditemukan";
                    }
                }
            });
        });

        function confirmDelete(formId) {
            Swal.fire({
                title: 'Hapus Data?',
                text: "Data yang dihapus tidak dapat dikembalikan.",
                icon: 'warning',
                position: 'bottom',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: '<span class="text-gray-700">Batal</span>',
                showClass: {
                    popup: 'animate__animated animate__slideInUp animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__slideOutDown animate__faster'
                },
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
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>

    <!-- Custom Scripts Stack -->
    @stack('scripts')

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }

        let deferredPrompt;
        const installBtn = document.getElementById('pwa-install-btn');

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            if (installBtn) installBtn.style.display = 'flex';
        });

        window.addEventListener('appinstalled', () => {
            deferredPrompt = null;
            if (installBtn) installBtn.style.display = 'none';
        });

        // Hide install button if already running as PWA
        if (window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true) {
            if (installBtn) installBtn.style.display = 'none';
        }

        function installPWA() {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((r) => {
                    if (r.outcome === 'accepted') {
                        if (installBtn) {
                            installBtn.style.transform = 'scale(0)';
                            setTimeout(() => installBtn.style.display = 'none', 300);
                        }
                    }
                    deferredPrompt = null;
                });
            }
        }
    </script>

    <!-- Floating PWA Install Button -->
    <button
        id="pwa-install-btn"
        onclick="installPWA()"
        style="display: none;"
        class="fixed bottom-24 right-4 z-50 flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white rounded-full shadow-lg shadow-purple-500/40 pl-4 pr-5 py-3 transition-all duration-300 hover:scale-105 active:scale-95"
        title="Install Disiplin.in"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h4a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
        </svg>
        <span class="text-sm font-bold">Install</span>
    </button>
</body>

</html>

