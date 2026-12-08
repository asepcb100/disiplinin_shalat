<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#136F7A">
    <title>{{ $status['title'] }} – Disiplin.in</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col select-none" style="background:#f0f9f8">

    {{-- ===== TOP BAR ===== --}}
    <div class="bg-[#136F7A] text-white px-5 pt-4 pb-4 flex items-center justify-between shadow-lg sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <a href="{{ route('landing') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="text-[10px] font-bold opacity-60 uppercase tracking-wider">Terminal Presensi</div>
                <div class="text-base font-black leading-tight">Disiplin.in</div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-[10px] font-bold opacity-60">{{ $status['dateLabel'] }}</div>
            <div class="text-sm font-mono font-black" id="clock-top">00:00</div>
        </div>
    </div>

    @include('partials.scan-closed', ['status' => $status])

    <script>
        const clock = () => {
            const el = document.getElementById('clock-top');
            if (el) el.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        };
        clock();
        setInterval(clock, 1000);
    </script>
</body>
</html>