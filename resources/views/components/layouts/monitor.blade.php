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
    <link rel="icon" type="image/png" href="{{ $appLogo }}">
    <link rel="shortcut icon" href="{{ $appLogo }}">

    <title>Live Monitoring — {{ $appName }}</title>

    <link href="https://fonts.bunny.net/css?family=nunito:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #ebf2f6;
        }

        .sidebar-scrollbar::-webkit-scrollbar {
            width: 3px;
        }
        .sidebar-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scrollbar::-webkit-scrollbar-thumb {
            background-image: linear-gradient(to bottom, #10b981, #0d9488);
            background-clip: padding-box;
            border-radius: 100px;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('styles')
</head>

<body class="font-sans antialiased text-gray-900 bg-[#ebf2f6] min-h-screen">

    <div class="w-full max-w-7xl mx-auto">
        {{ $slot }}
    </div>

    @stack('scripts')
</body>

</html>
