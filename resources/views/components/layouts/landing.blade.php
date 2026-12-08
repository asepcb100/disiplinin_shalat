<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f766e">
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

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $appName }}">
    <meta name="twitter:description" content="Sistem Informasi Terpadu Pemantauan Disiplin, Absensi, dan Jadwal Siswa">
    <meta name="twitter:image" content="{{ $appLogo }}">
    
    <!-- Open Graph -->
    <meta property="og:title" content="{{ $appName }}">
    <meta property="og:description" content="Sistem Informasi Terpadu Pemantauan Disiplin, Absensi, dan Jadwal Siswa">
    <meta property="og:image" content="{{ $appLogo }}">
    <meta property="og:type" content="website">

    <title>{{ $appName }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f8fafc;
            margin: 0;
        }
        .mobile-container {
            width: 100%;
            min-height: 100vh;
            background-color: #ffffff;
            position: relative;
            overflow-x: hidden;
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-900">

    <div class="mobile-container">
        {{ $slot }}
    </div>

    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Masuk',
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

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }
    </script>
    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const updateClock = () => {
                const now = new Date();
                const h = String(now.getHours()).padStart(2, '0');
                const m = String(now.getMinutes()).padStart(2, '0');
                const s = String(now.getSeconds()).padStart(2, '0');
                document.querySelectorAll('.clock-top').forEach(el => el.innerText = `${h}:${m}:${s}`);
            };
            updateClock();
            setInterval(updateClock, 1000);
        });
    </script>
</body>

</html>
