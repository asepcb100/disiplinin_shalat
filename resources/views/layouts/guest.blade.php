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

    <title>{{ $appName }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #0d4f58 0%, #136F7A 50%, #14b8a6 100%) !important; /* Green/Teal RFID Gradient background outside card */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .mobile-container {
            width: 100%;
            max-width: 480px; /* Mobile width constraint */
            min-height: 100vh;
            background-color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
        }
        @media (min-width: 480px) {
            .mobile-container {
                min-height: 90vh;
                border-radius: 40px;
                margin: 2rem 0;
            }
        }
        @media (min-width: 1024px) {
            body {
                overflow: hidden !important;
                height: 100vh !important;
            }
            .mobile-container {
                max-width: 1180px;
                width: 92%;
                height: 88vh !important;
                max-height: 88vh !important;
                border-radius: 36px;
                margin: auto;
                overflow: hidden !important;
                box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.15) !important;
            }
            .desktop-split-wrapper {
                display: flex !important;
                flex-direction: row !important;
                height: 88vh !important;
                max-height: 88vh !important;
                align-items: stretch !important;
                overflow: hidden !important;
            }
            .desktop-left-col {
                display: flex !important;
                width: 54% !important;
                flex-direction: column !important;
                justify-content: center !important;
                gap: 0.75rem !important;
                padding: 1.25rem 2.5rem !important;
                border-right: 1px solid rgba(229, 231, 235, 0.7) !important;
                overflow: hidden !important;
            }
            .desktop-left-col > div:last-child {
                margin-top: 0.5rem !important;
            }
            .desktop-right-col {
                width: 46% !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 0.75rem !important;
                padding: 1.25rem 2rem !important;
                background-color: #ffffff !important;
                overflow: hidden !important;
            }
            .desktop-right-col .mt-auto {
                margin-top: 0.5rem !important;
            }
            .desktop-right-col > * {
                max-width: 350px !important;
                width: 100% !important;
            }
            .desktop-right-col .mb-8 {
                margin-bottom: 0.5rem !important;
            }
        }
        @media (max-width: 1023px) {
            .desktop-left-col {
                display: none !important;
            }
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-900">

    <div class="mobile-container">
        <div class="desktop-split-wrapper relative w-full h-full min-h-[100vh] lg:min-h-[86vh] flex flex-col lg:flex-row justify-between overflow-x-hidden">
            <!-- Background Blobs - Dashboard theme (orange + teal) -->
            <!-- Top Teal Blob -->
            <div class="absolute top-[-5%] right-[-30%] w-[450px] h-[450px] bg-teal-600 rounded-full z-0 pointer-events-none opacity-90" style="border-radius: 50% 50% 50% 50% / 50% 50% 50% 50%;"></div>
            <!-- Top Beige/Orange Blob -->
            <div class="absolute top-[-10%] left-[-20%] w-[400px] h-[400px] bg-orange-50 rounded-full z-0 pointer-events-none" style="border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;"></div>
            
            <!-- Bottom Blobs -->
            <div class="absolute bottom-[5%] left-[-15%] w-[250px] h-[250px] bg-orange-100 rounded-full z-0 opacity-70 pointer-events-none lg:hidden" style="border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;"></div>
            <div class="absolute bottom-[-15%] right-[-10%] w-[350px] h-[350px] bg-teal-100 rounded-full z-0 opacity-60 pointer-events-none lg:hidden" style="border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;"></div>

            <!-- Left Column (Desktop Only Showcase) -->
            <div class="desktop-left-col hidden lg:flex lg:w-[55%] lg:flex-col lg:justify-between lg:py-12 lg:px-12 lg:border-r lg:border-gray-100/80 relative z-10 bg-gradient-to-br from-teal-900/[0.02] to-orange-900/[0.02]">
                <!-- School Brand & Tagline -->
                <div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-teal-50 border border-teal-100 text-[#136F7A] text-xs font-black mb-2.5 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                        Sistem Informasi Terpadu v2.0
                    </div>
                    <h1 class="text-4xl lg:text-2xl xl:text-3xl font-black tracking-tight text-gray-900 leading-[1.15] mb-2">
                        Pantau <span class="text-[#136F7A]">Disiplin</span>, <span class="text-orange-500">Absensi</span> &amp; Jadwal Realtime
                    </h1>
                    @php
                        $hasLogo = $schoolProfile && $schoolProfile->logo_path && file_exists(public_path($schoolProfile->logo_path));
                    @endphp
                    <div class="mt-3 mb-4 inline-flex items-center gap-3 px-4 py-3 lg:px-3.5 lg:py-2.5 rounded-2xl bg-white/90 border border-gray-200/80 shadow-sm hover:border-teal-300 transition-all backdrop-blur-sm">
                        @if($hasLogo)
                            <img src="{{ asset($schoolProfile->logo_path) }}" class="w-10 h-10 lg:w-9 lg:h-9 object-contain shrink-0" alt="Logo">
                        @else
                            <div class="w-10 h-10 lg:w-9 lg:h-9 rounded-xl bg-gradient-to-br from-[#136F7A] to-teal-700 text-white flex items-center justify-center font-black shrink-0 shadow-sm">
                                <svg class="w-5 h-5 lg:w-4.5 lg:h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                        @endif
                        <div>
                            <span class="block text-[10px] font-extrabold text-teal-700 uppercase tracking-widest leading-none">Portal Resmi Sekolah</span>
                            <span class="text-base lg:text-sm font-black text-gray-900 tracking-tight mt-1 block">{{ strtoupper($schoolProfile?->name ?? 'NAMA SEKOLAH') }}</span>
                        </div>
                    </div>
                    <div class="mb-6 lg:mb-4">
                        <a href="{{ route('public.docs') }}" class="inline-flex items-center gap-1.5 text-xs lg:text-[11px] font-black text-teal-600 hover:text-teal-700 underline">
                            <span>Baca Dokumentasi Resmi v2.0 &rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Public Features 2x2 Grid -->
                <div class="grid grid-cols-2 gap-4 lg:gap-2 mb-2">
                    <a href="{{ route('public.jadwal') }}" class="group bg-white rounded-2xl p-5 lg:p-2.5 border border-gray-100 shadow-sm hover:shadow-md hover:border-teal-200 transition-all transform hover:-translate-y-1">
                        <div class="w-10 h-10 lg:w-7 lg:h-7 rounded-xl bg-[#8de4d3]/30 text-teal-800 flex items-center justify-center mb-3 lg:mb-1.5 font-black group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="text-sm lg:text-xs font-black text-gray-800 group-hover:text-[#136F7A] transition-colors">Jadwal Pelajaran</div>
                        <div class="text-[11px] lg:text-[10px] font-bold text-gray-400 mt-1 lg:mt-0.5">Cek jadwal pelajaran aktif hari ini</div>
                    </a>

                    <a href="{{ route('public.absensi') }}" class="group bg-white rounded-2xl p-5 lg:p-2.5 border border-gray-100 shadow-sm hover:shadow-md hover:border-orange-200 transition-all transform hover:-translate-y-1">
                        <div class="w-10 h-10 lg:w-7 lg:h-7 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center mb-3 lg:mb-1.5 font-black group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="text-sm lg:text-xs font-black text-gray-800 group-hover:text-orange-600 transition-colors">Absensi Siswa</div>
                        <div class="text-[11px] lg:text-[10px] font-bold text-gray-400 mt-1 lg:mt-0.5">Rekap kehadiran siswa realtime</div>
                    </a>

                    <a href="{{ route('public.pelanggaran') }}" class="group bg-white rounded-2xl p-5 lg:p-2.5 border border-gray-100 shadow-sm hover:shadow-md hover:border-orange-200 transition-all transform hover:-translate-y-1">
                        <div class="w-10 h-10 lg:w-7 lg:h-7 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center mb-3 lg:mb-1.5 font-black group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div class="text-sm lg:text-xs font-black text-gray-800 group-hover:text-orange-500 transition-colors">Data Pelanggaran</div>
                        <div class="text-[11px] lg:text-[10px] font-bold text-gray-400 mt-1 lg:mt-0.5">Transparansi poin &amp; aturan tata tertib</div>
                    </a>

                    <a href="{{ route('public.kunjungan') }}" class="group bg-white rounded-2xl p-5 lg:p-2.5 border border-gray-100 shadow-sm hover:shadow-md hover:border-teal-200 transition-all transform hover:-translate-y-1">
                        <div class="w-10 h-10 lg:w-7 lg:h-7 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center mb-3 lg:mb-1.5 font-black group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <div class="text-sm lg:text-xs font-black text-gray-800 group-hover:text-teal-700 transition-colors">Kunjungan Rumah</div>
                        <div class="text-[11px] lg:text-[10px] font-bold text-gray-400 mt-1 lg:mt-0.5">Sinergi sekolah bersama orang tua</div>
                    </a>
                </div>
            </div>

            <!-- Content Area (Right Column on Desktop) -->
            <div class="desktop-right-col relative z-10 flex-1 flex flex-col p-8 pt-12 lg:px-8 lg:py-6">
                
                <!-- Logo Top Left -->
                <div class="flex items-center gap-2 mb-8 lg:mb-3">
                    <h1 class="text-2xl font-black tracking-tighter">
                        <span class="text-orange-500">Disiplin</span><span class="text-teal-500">.in</span>
                    </h1>
                </div>

                <!-- Main Slot (Form) -->
                <div class="flex-1 flex flex-col justify-center w-full">
                    {{ $slot }}
                </div>
                
                <!-- Bottom Link -->
                <div class="mt-8 lg:mt-3 text-center pb-4 lg:pb-0">
                    <p class="text-xs lg:text-[10px] font-bold text-gray-500 mb-2 lg:mb-1">Belum punya akun? Hubungi Admin</p>
                    <a href="{{ route('landing') }}" class="text-xs lg:text-[11px] font-bold text-gray-400 hover:text-gray-600 transition-colors">
                        &larr; Kembali ke Halaman Utama
                    </a>
                </div>

            </div>
        </div>
    </div>

    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: '{{ $errors->first() }}',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                    background: '#fff',
                    color: '#1f2937',
                    iconColor: '#dc2626'
                });
            });
        </script>
    @endif
</body>
</html>
