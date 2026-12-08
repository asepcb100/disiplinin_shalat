<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#057a55">
    <title>Scan QR Code Absensi – Disiplin.in</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { -webkit-tap-highlight-color: transparent; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc; 
            overscroll-behavior: none; 
        }

        /* Radar pulse ring */
        @keyframes pulse-ring {
            0% { transform: scale(0.9); opacity: 0.8; }
            50% { opacity: 0.4; }
            100% { transform: scale(1.6); opacity: 0; }
        }
        .pulse-ring { animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; }

        /* Row transitions */
        @keyframes fadeInRow {
            from { opacity: 0; transform: translateY(-4px); }
            to   { opacity: 1; transform: none; }
        }
        .log-row { animation: fadeInRow 0.25s ease-out forwards; }

        /* Laser Scan Line */
        @keyframes scanLine { 
            0%, 100% { top: 12px; } 
            50%      { top: calc(100% - 16px); } 
        }
        .scan-line { animation: scanLine 2.2s ease-in-out infinite; }

        /* Modal transitions */
        @keyframes fadeIn  { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
        @keyframes slideUp { from { transform: translateY(100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes slideDown { from { transform: translateY(0); opacity: 1; } to { transform: translateY(100%); opacity: 0; } }
        @keyframes modalZoomIn { from { transform: scale(0.92); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes modalZoomOut { from { transform: scale(1); opacity: 1; } to { transform: scale(0.92); opacity: 0; } }

        .modal-overlay { animation: fadeIn 0.2s ease-out forwards; }
        .overlay-out   { animation: fadeOut 0.2s ease-in forwards; }

        @media (max-width: 639px) {
            .modal-content-in  { animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
            .modal-content-out { animation: slideDown 0.25s ease-in forwards; }
        }
        @media (min-width: 640px) {
            .modal-content-in  { animation: modalZoomIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
            .modal-content-out { animation: modalZoomOut 0.2s ease-in forwards; }
        }

        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 9999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        [x-cloak] { display: none !important; }

        /* Ticker Marquee Animation */
        @keyframes marquee {
            0%   { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: inline-flex;
            white-space: nowrap;
            width: max-content;
            animation: marquee 25s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        #qr-reader video {
            object-fit: cover !important;
            border-radius: 1.25rem !important;
            width: 100% !important;
        }
        #qr-reader {
            border: none !important;
            background: transparent !important;
        }
        #qr-reader__scan_region { background: transparent !important; }
        #qr-reader__dashboard { display: none !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col select-none antialiased" x-data="publicQrScanner()" x-init="init()">

    {{-- ===== TOP NAVIGATION BAR ===== --}}
    <header class="bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            
            {{-- Brand & School Badge --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="w-9 h-9 bg-gray-50 hover:bg-gray-100 border border-gray-200/80 rounded-xl flex items-center justify-center text-gray-500 hover:text-gray-900 transition-colors" title="Kembali">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
                
                <div class="flex items-center gap-2.5">
                    <div class="text-xl font-black tracking-tight leading-none">
                        <span class="text-orange-500">Disiplin</span><span class="text-teal-500">.in</span>
                    </div>
                    @if(isset($schoolProfile) && $schoolProfile?->name)
                        <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 bg-gray-50 border border-gray-200/80 rounded-full text-xs font-bold text-gray-600">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>{{ $schoolProfile->name }}</span>
                        </span>
                    @endif
                </div>
            </div>

            {{-- Center: Terminal Status Pill --}}
            <div class="hidden sm:flex items-center gap-2">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full text-xs font-bold shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Terminal Gerbang Aktif (QR Code)</span>
                </span>
            </div>

            {{-- Right: Actions & Digital Clock --}}
            <div class="flex items-center gap-3">
                {{-- Fullscreen Toggle Button --}}
                <button type="button" 
                    @click="toggleFullscreen()" 
                    class="h-10 px-3.5 bg-gray-50 hover:bg-gray-100 border border-gray-200 hover:border-gray-300 text-gray-700 rounded-2xl flex items-center gap-2 transition-all shadow-sm active:scale-95 group" 
                    title="Layar Penuh (Fullscreen Mode)">
                    <svg class="w-4 h-4 text-gray-600 group-hover:text-teal-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!isFullscreen">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0 0l-5-5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                    </svg>
                    <svg class="w-4 h-4 text-teal-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="isFullscreen" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9L4 4m0 0h4m-4 0v4m11 5l5 5m0 0v-4m0 4h-4m-11 0l-5-5m0 0v4m0-4h4m11-11l5-5m0 0h-4m4 0v4"/>
                    </svg>
                    <span class="text-xs font-black hidden sm:inline" x-text="isFullscreen ? 'Kecilkan' : 'Layar Penuh'">Layar Penuh</span>
                </button>

                {{-- Clock Widget --}}
                <div class="pl-3 border-l border-gray-200 text-right">
                    <div class="text-[10px] font-bold text-gray-400 uppercase leading-none">{{ now()->locale('id')->isoFormat('dddd') }}</div>
                    <div class="text-sm font-mono font-black text-gray-800 leading-tight mt-0.5" id="clock-top">00:00:00</div>
                </div>
            </div>

        </div>
    </header>

    {{-- ===== ACTIVE SHIFT SCHEDULE MARQUEE STRIP ===== --}}
    @if(isset($rules) && $rules->isNotEmpty())
    <div class="bg-gradient-to-r from-[#0F4C5C] to-[#136F7A] text-white py-1.5 px-4 shadow-inner overflow-hidden relative">
        <div class="max-w-7xl mx-auto w-full flex items-center overflow-hidden relative">
            
            {{-- Pinned Badge on the Left --}}
            <div class="flex items-center gap-1.5 px-3 py-1 bg-[#0F4C5C] text-teal-200 font-extrabold uppercase text-[10px] shrink-0 z-20 shadow-md rounded-lg mr-3 border border-teal-500/30">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="whitespace-nowrap tracking-wider">JADWAL OPERASIONAL:</span>
            </div>

            {{-- Faded edge masks --}}
            <div class="pointer-events-none absolute left-[142px] top-0 bottom-0 w-6 bg-gradient-to-r from-[#0F4C5C] to-transparent z-10 hidden sm:block"></div>
            <div class="pointer-events-none absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-[#136F7A] to-transparent z-10"></div>

            {{-- Running Marquee Track (Smooth Infinite Flow Right to Left) --}}
            <div class="flex-1 overflow-hidden relative flex items-center">
                <div class="animate-marquee flex items-center gap-3">
                    {{-- Loop 1 --}}
                    @foreach($rules as $rule)
                    <div class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-lg text-[10px] font-medium shrink-0 transition-colors">
                        <span class="font-black text-teal-300 uppercase tracking-tight">Shift {{ ucfirst($rule->shift) }}</span>
                        <span class="text-white/30">&bull;</span>
                        <span>Masuk: <strong class="text-white font-bold">{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }}</strong></span>
                        <span class="text-white/30">&bull;</span>
                        <span class="text-rose-200">Telat: <strong class="text-white font-bold">{{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}</strong>@if($rule->late_tolerance_minutes > 0)<span class="text-white/70 font-normal"> (Tol: {{ $rule->late_tolerance_minutes }}m)</span>@endif</span>
                        <span class="text-white/30">&bull;</span>
                        <span>Pulang: <strong class="text-white font-bold">{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}</strong></span>
                    </div>
                    @endforeach

                    {{-- Loop 2 (Seamless Infinite Conveyor Repeat) --}}
                    @foreach($rules as $rule)
                    <div class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-sm px-2.5 py-0.5 rounded-lg text-[10px] font-medium shrink-0 transition-colors" aria-hidden="true">
                        <span class="font-black text-teal-300 uppercase tracking-tight">Shift {{ ucfirst($rule->shift) }}</span>
                        <span class="text-white/30">&bull;</span>
                        <span>Masuk: <strong class="text-white font-bold">{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }}</strong></span>
                        <span class="text-white/30">&bull;</span>
                        <span class="text-rose-200">Telat: <strong class="text-white font-bold">{{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}</strong>@if($rule->late_tolerance_minutes > 0)<span class="text-white/70 font-normal"> (Tol: {{ $rule->late_tolerance_minutes }}m)</span>@endif</span>
                        <span class="text-white/30">&bull;</span>
                        <span>Pulang: <strong class="text-white font-bold">{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}</strong></span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
    @endif

    {{-- ===== MAIN DESKTOP WORKSPACE ===== --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full flex-1">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- ════════ LEFT COLUMN: QR SCANNER KIOSK (Span 7 / 8) ════════ --}}
            <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-6">

                {{-- The QR Scanner Card --}}
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm relative overflow-hidden flex flex-col items-center justify-center text-center group">
                    
                    {{-- Decorative background glow --}}
                    <div class="absolute -top-24 -left-24 w-72 h-72 bg-emerald-100/40 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-teal-100/40 rounded-full blur-3xl pointer-events-none"></div>

                    {{-- Top badge --}}
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200/80 rounded-full text-xs font-bold mb-5 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>KAMERA PEMINDAI QR CODE SIAP DIGUNAKAN</span>
                    </div>

                    {{-- Scanner Viewport --}}
                    <div class="w-full max-w-lg mb-4">
                        <div class="w-full relative bg-slate-900 rounded-3xl overflow-hidden min-h-[280px] sm:min-h-[320px] flex items-center justify-center border-2 border-teal-500/30 shadow-inner">
                            <div id="qr-reader" class="w-full"></div>

                            {{-- Target Viewfinder Overlay --}}
                            <div x-show="isScanning" class="absolute inset-0 pointer-events-none flex items-center justify-center">
                                <div class="w-56 h-56 sm:w-64 sm:h-64 relative">
                                    {{-- Corner marks --}}
                                    <div class="absolute top-0 left-0 w-7 h-7 border-t-4 border-l-4 border-emerald-400 rounded-tl-xl"></div>
                                    <div class="absolute top-0 right-0 w-7 h-7 border-t-4 border-r-4 border-emerald-400 rounded-tr-xl"></div>
                                    <div class="absolute bottom-0 left-0 w-7 h-7 border-b-4 border-l-4 border-emerald-400 rounded-bl-xl"></div>
                                    <div class="absolute bottom-0 right-0 w-7 h-7 border-b-4 border-r-4 border-emerald-400 rounded-br-xl"></div>
                                    {{-- Laser Scan line --}}
                                    <div class="absolute left-0 right-0 h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent shadow-lg shadow-emerald-400/80 scan-line"></div>
                                </div>
                            </div>

                            {{-- Processing spinner --}}
                            <div x-show="processing" x-cloak class="absolute inset-0 bg-slate-900/70 backdrop-blur-xs flex items-center justify-center z-10">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-12 h-12 border-4 border-emerald-200/40 border-t-emerald-400 rounded-full animate-spin"></div>
                                    <span class="text-white text-xs font-black tracking-wide">Memverifikasi QR Siswa...</span>
                                </div>
                            </div>

                            {{-- Idle State (Camera not active yet) --}}
                            <div x-show="!isScanning" class="p-8 text-center text-gray-400 flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-3xl bg-slate-800/80 border border-slate-700 flex items-center justify-center text-emerald-400 shadow-md">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-black text-white">Kamera Belum Aktif</h4>
                                    <p class="text-xs text-gray-400 mt-1 max-w-xs leading-relaxed">Tekan tombol <strong>"Mulai Kamera QR"</strong> di bawah lalu arahkan ke QR Code siswa.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Camera Toggle Button --}}
                        <button type="button" @click="toggleCamera()"
                            :class="isScanning ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20' : 'bg-[#057a55] hover:bg-[#046c4e] shadow-[#057a55]/20'"
                            class="w-full mt-4 py-3.5 px-5 rounded-2xl text-xs font-black text-white transition-all flex items-center justify-center gap-2.5 shadow-md active:scale-[0.99]">
                            <template x-if="!isScanning">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <span>Mulai Kamera QR</span>
                                </span>
                            </template>
                            <template x-if="isScanning">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span>Matikan Kamera</span>
                                </span>
                            </template>
                        </button>
                    </div>

                    {{-- Manual NIS Input Form --}}
                    <div class="w-full max-w-lg mb-6 pt-4 border-t border-gray-100 text-left">
                        <label class="block text-[10px] font-black uppercase tracking-wider text-gray-400 mb-2">Input NIS Siswa Secara Manual</label>
                        <form @submit.prevent="processManualScan()" class="flex gap-2">
                            <input type="text" x-model="manualNis" placeholder="Ketik NIS siswa lalu tekan Enter..."
                                class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 placeholder-gray-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 outline-none transition-all">
                            <button type="submit" :disabled="processing"
                                class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-black transition-all shadow-sm disabled:opacity-50 shrink-0">
                                Scan NIS
                            </button>
                        </form>
                    </div>

                    {{-- Giant Live Digital Clock Display --}}
                    <div class="w-full max-w-lg bg-[#eefbf4] border border-[#a7f3d0] rounded-2xl p-5 shadow-inner">
                        <div class="text-3xl sm:text-5xl font-mono font-black text-[#064e3b] tracking-tight leading-none" id="clock-main">
                            00:00:00
                        </div>
                        <div class="text-xs font-bold text-[#047857] mt-2 flex items-center justify-center gap-2">
                            <span>{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
                            <span>&bull;</span>
                            <span class="uppercase tracking-wider">WAKTU INDONESIA BARAT</span>
                        </div>
                    </div>

                    {{-- Bottom status strip --}}
                    <div class="mt-8 pt-4 border-t border-gray-100 w-full flex items-center justify-between text-xs text-gray-400 font-semibold">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Koneksi Kamera Web / Scanner QR Siap
                        </span>
                        <span class="text-emerald-600 font-bold">Moda: QR Attendance</span>
                    </div>

                </div>

            </div>

            {{-- ════════ RIGHT COLUMN: METRICS & LIVE ATTENDANCE ACTIVITY FEED (Span 5 / 4) ════════ --}}
            <div class="lg:col-span-5 xl:col-span-4 flex flex-col gap-4">
                
                {{-- 2 Stat Metrics Cards (Masuk Hari Ini & Terlambat Hari Ini) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    
                    {{-- Card 1: Presensi Masuk Hari Ini --}}
                    <div class="bg-[#eefbf4] border border-[#a7f3d0] rounded-3xl p-4 sm:p-5 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black text-[#047857] uppercase tracking-wider block mb-1">
                                MASUK HARI INI
                            </span>
                            <div class="flex items-baseline gap-1.5">
                                <h3 class="text-2xl sm:text-3xl font-black text-[#064e3b] tracking-tight leading-none" x-text="stats.masuk">–</h3>
                                <span class="text-xs font-bold text-[#047857]">Siswa</span>
                            </div>
                            <p class="text-[10px] font-semibold text-[#059669] mt-2 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#059669]"></span>
                                <span>Tercatat hadir</span>
                            </p>
                        </div>
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-[#d1fae5] text-[#059669] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                    </div>

                    {{-- Card 2: Siswa Terlambat --}}
                    <div class="bg-[#fffbeb] border border-[#fde68a] rounded-3xl p-4 sm:p-5 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black text-[#92400e] uppercase tracking-wider block mb-1">
                                TERLAMBAT HARI INI
                            </span>
                            <div class="flex items-baseline gap-1.5">
                                <h3 class="text-2xl sm:text-3xl font-black text-[#78350f] tracking-tight leading-none" x-text="stats.terlambat">–</h3>
                                <span class="text-xs font-bold text-[#92400e]">Siswa</span>
                            </div>
                            <p class="text-[10px] font-semibold text-[#b45309] mt-2 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#d97706]"></span>
                                <span>Lewat toleransi</span>
                            </p>
                        </div>
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-[#fef3c7] text-[#d97706] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>

                </div>

                {{-- Card: Arus Log Presensi --}}
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        {{-- Feed Header --}}
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-gray-900 tracking-tight">ARUS LOG PRESENSI (QR)</h3>
                                    <p class="text-[10px] font-semibold text-gray-400">Aktivitas scan kamera terverifikasi</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-full text-[10px] font-black border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>Live Feed</span>
                            </div>
                        </div>

                        {{-- Skeleton Loader --}}
                        <div x-show="logsLoading" class="divide-y divide-gray-50">
                            <template x-for="i in 5" :key="i">
                                <div class="py-3.5 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-gray-100 animate-pulse shrink-0"></div>
                                    <div class="flex-1 space-y-1.5">
                                        <div class="h-3.5 bg-gray-100 rounded-md animate-pulse w-3/4"></div>
                                        <div class="h-2.5 bg-gray-50 rounded animate-pulse w-1/2"></div>
                                    </div>
                                    <div class="h-6 w-16 bg-gray-100 rounded-xl animate-pulse"></div>
                                </div>
                            </template>
                        </div>

                        {{-- Log Items List --}}
                        <div x-show="!logsLoading" class="divide-y divide-gray-50 max-h-[540px] overflow-y-auto pr-1 custom-scrollbar">
                            <template x-for="(log, i) in logs" :key="i">
                                <div class="py-3.5 flex items-center justify-between gap-3 log-row hover:bg-gray-50/70 rounded-2xl px-2 transition-colors">
                                    
                                    {{-- Avatar initial & Student info --}}
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-xs font-black shrink-0 border"
                                            :class="{
                                                'bg-emerald-50 text-emerald-700 border-emerald-200': log.status === 'present',
                                                'bg-amber-50 text-amber-700 border-amber-200':       log.status === 'late',
                                                'bg-blue-50 text-blue-700 border-blue-200':          log.status === 'success',
                                                'bg-rose-50 text-rose-700 border-rose-200':          log.status === 'error' || log.status === 'warning'
                                            }">
                                            <span x-text="log.name.charAt(0)"></span>
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="text-xs font-black text-gray-900 truncate" x-text="log.name"></h4>
                                            <p class="text-[10px] font-semibold text-gray-400 mt-0.5 truncate" x-text="log.class_name + ' • NIS: ' + log.nis"></p>
                                        </div>
                                    </div>

                                    {{-- Status & Time badge --}}
                                    <div class="text-right shrink-0">
                                        <span class="inline-block px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider"
                                            :class="{
                                                'bg-emerald-100 text-emerald-800': log.status === 'present',
                                                'bg-amber-100 text-amber-800':     log.status === 'late',
                                                'bg-blue-100 text-blue-800':       log.status === 'success',
                                                'bg-rose-100 text-rose-800':       log.status === 'error' || log.status === 'warning'
                                            }"
                                            x-text="log.badge"></span>
                                        <span class="text-[10px] font-mono font-bold text-gray-400 block mt-0.5" x-text="(log.check_in_time || log.check_out_time || '') + ' WIB'"></span>
                                    </div>

                                </div>
                            </template>

                            {{-- Empty state when no scans today --}}
                            <div x-show="logs.length === 0 && !logsLoading" class="py-12 flex flex-col items-center justify-center text-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300 mb-3 border border-gray-100">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                </div>
                                <h4 class="text-xs font-black text-gray-700">Belum Ada Aktivitas Presensi</h4>
                                <p class="text-[10px] text-gray-400 font-semibold mt-1">Data log scan QR code akan muncul secara otomatis di sini.</p>
                            </div>
                        </div>

                    </div>

                    {{-- Bottom Status Footer --}}
                    <div class="pt-4 mt-4 border-t border-gray-100 flex items-center justify-between text-[11px] font-bold text-gray-400">
                        <span>Pintu Gerbang & Scanner QR</span>
                        <span class="text-emerald-600 font-black flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Online Aktif
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </main>

    {{-- ===== MODAL IDENTITAS SISWA (POPUP RESULT) ===== --}}
    <div x-show="modal.show" 
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" 
        x-cloak>

        {{-- Backdrop Overlay --}}
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
            :class="modal.closing ? 'overlay-out' : 'modal-overlay'"
            @click="closeModal()">
        </div>

        {{-- Modal Dialog Card --}}
        <div class="relative w-full max-w-sm sm:max-w-md bg-white rounded-t-[2.5rem] sm:rounded-3xl overflow-hidden shadow-2xl border border-gray-100 z-10"
            :class="modal.closing ? 'modal-content-out' : 'modal-content-in'">

            {{-- Status Banner Top Strip --}}
            <div class="h-2 w-full"
                :class="{
                    'bg-emerald-500': modal.data.status === 'present',
                    'bg-amber-500':   modal.data.status === 'late',
                    'bg-blue-500':    modal.data.status === 'success',
                    'bg-rose-500':    modal.data.status === 'error' || modal.data.status === 'warning'
                }">
            </div>

            {{-- ====== ALERT MODE: Kode Belum Terdaftar / Error ====== --}}
            <template x-if="!modal.data.student_name">
                <div class="p-6 sm:p-8 flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-3xl flex items-center justify-center mb-4 shadow-sm border"
                        :class="{
                            'bg-rose-50 text-rose-500 border-rose-100':   modal.data.status === 'error',
                            'bg-amber-50 text-amber-500 border-amber-100': modal.data.status === 'warning'
                        }">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>

                    <h3 class="text-xl font-black text-gray-900 mb-1" x-text="modal.data.badgeText || 'Akses Ditolak'"></h3>
                    <p class="text-xs sm:text-sm text-gray-500 font-semibold leading-relaxed max-w-xs" x-text="modal.data.message"></p>

                    {{-- Auto-close Progress Bar --}}
                    <div class="mt-6 w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-rose-500 transition-all duration-75" :style="'width:' + modal.progress + '%'"></div>
                    </div>
                    <span class="text-[10px] font-bold text-gray-300 mt-1.5">Menutup otomatis...</span>
                </div>
            </template>

            {{-- ====== IDENTITY MODE: Siswa Dikenali ====== --}}
            <template x-if="modal.data.student_name">
                <div class="p-6 sm:p-8">
                    
                    {{-- Student Card Header --}}
                    <div class="flex items-center gap-4 mb-5">
                        {{-- Photo Frame --}}
                        <div class="w-20 h-24 sm:w-24 sm:h-28 rounded-2xl overflow-hidden border-2 shadow-sm shrink-0 bg-gray-50"
                            :class="{
                                'border-emerald-400': modal.data.status === 'present',
                                'border-amber-400':   modal.data.status === 'late',
                                'border-blue-400':    modal.data.status === 'success',
                                'border-rose-400':    modal.data.status === 'error' || modal.data.status === 'warning'
                            }">
                            <template x-if="modal.data.photo">
                                <img :src="modal.data.photo" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!modal.data.photo">
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                                    <svg class="w-8 h-8 mb-1 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="text-[9px] font-bold">Tanpa Foto</span>
                                </div>
                            </template>
                        </div>

                        {{-- Info Text --}}
                        <div class="flex-1 min-w-0">
                            <span class="text-[10px] font-bold font-mono text-gray-400 block mb-0.5">NIS: <span x-text="modal.data.nis || '-'"></span></span>
                            <h3 class="text-base sm:text-lg font-black text-gray-900 leading-tight truncate" x-text="modal.data.student_name"></h3>
                            
                            <div class="flex items-center gap-2 mt-1">
                                <span class="inline-block px-2.5 py-0.5 bg-gray-100 text-gray-700 font-black rounded-lg text-xs" x-text="modal.data.class_name"></span>
                            </div>

                            {{-- Status Pill --}}
                            <div class="mt-3">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black tracking-wide"
                                    :class="{
                                        'bg-emerald-100 text-emerald-800': modal.data.status === 'present',
                                        'bg-amber-100 text-amber-800':     modal.data.status === 'late',
                                        'bg-blue-100 text-blue-800':       modal.data.status === 'success',
                                        'bg-rose-100 text-rose-800':       modal.data.status === 'error' || modal.data.status === 'warning'
                                    }">
                                    <span x-text="modal.data.badgeText"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Message & Time Box --}}
                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 flex items-center justify-between gap-3">
                        <div class="text-xs font-semibold text-gray-600 flex-1" x-text="modal.data.message"></div>
                        <div class="text-right shrink-0 border-l border-gray-200 pl-3">
                            <div class="text-base font-mono font-black text-gray-900" x-text="modal.data.time"></div>
                            <span class="text-[9px] font-bold text-gray-400 uppercase">WIB</span>
                        </div>
                    </div>

                    {{-- Countdown Bar --}}
                    <div class="mt-5 w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-75"
                            :class="{
                                'bg-emerald-500': modal.data.status === 'present',
                                'bg-amber-500':   modal.data.status === 'late',
                                'bg-blue-500':    modal.data.status === 'success',
                                'bg-rose-500':    modal.data.status === 'error' || modal.data.status === 'warning'
                            }"
                            :style="'width:' + modal.progress + '%'">
                        </div>
                    </div>
                    <div class="text-center text-[10px] font-bold text-gray-300 mt-1.5">Menutup otomatis...</div>

                </div>
            </template>

        </div>
    </div>

    {{-- ===== LOGIKA JAVASCRIPT, HTML5-QRCODE & AUDIO ===== --}}
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
    function publicQrScanner() {
        return {
            isScanning: false,
            processing: false,
            html5QrCode: null,
            manualNis: '',
            scanCooldown: false,
            isFullscreen: false,
            logs: [],
            logsLoading: true,
            stats: { masuk: '–', terlambat: '–' },
            modal: {
                show: false,
                closing: false,
                data: {},
                progress: 100,
                timer: null,
                progressTimer: null
            },

            init() {
                this.updateClock();
                setInterval(() => this.updateClock(), 1000);
                this.fetchLogs();
                setInterval(() => this.fetchLogs(), 30000);

                document.addEventListener('fullscreenchange', () => {
                    this.isFullscreen = !!document.fullscreenElement;
                });
            },

            updateClock() {
                const now = new Date();
                const h = String(now.getHours()).padStart(2, '0');
                const m = String(now.getMinutes()).padStart(2, '0');
                const s = String(now.getSeconds()).padStart(2, '0');
                const timeStr = `${h}:${m}:${s}`;
                const el1 = document.getElementById('clock-top');
                const el2 = document.getElementById('clock-main');
                if (el1) el1.innerText = timeStr;
                if (el2) el2.innerText = timeStr;
            },

            toggleFullscreen() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().then(() => {
                        this.isFullscreen = true;
                    }).catch(() => {});
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen().then(() => {
                            this.isFullscreen = false;
                        }).catch(() => {});
                    }
                }
            },

            toggleCamera() {
                this.isScanning ? this.stopCamera() : this.startCamera();
            },

            startCamera() {
                this.html5QrCode = new Html5Qrcode('qr-reader');
                this.html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 240, height: 240 } },
                    (text) => this.onQrScanned(text),
                    () => {}
                ).then(() => {
                    this.isScanning = true;
                }).catch(() => {
                    alert('Gagal mengakses kamera. Pastikan izin kamera telah diberikan di peramban (browser) Anda.');
                });
            },

            stopCamera() {
                if (this.html5QrCode) {
                    this.html5QrCode.stop().then(() => {
                        this.isScanning = false;
                    }).catch(err => console.error(err));
                }
            },

            onQrScanned(text) {
                if (this.scanCooldown || this.processing) return;
                this.scanCooldown = true;
                setTimeout(() => { this.scanCooldown = false; }, 3000);
                this.processScan(text);
            },

            processManualScan() {
                const nis = this.manualNis.trim();
                if (!nis) return;
                this.manualNis = '';
                this.processScan(nis);
            },

            async processScan(code) {
                if (this.processing) return;
                this.processing = true;

                try {
                    const res = await fetch('{{ route("gate-scan.process") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ uid: code, source: 'qr' })
                    });

                    const data = await res.json();
                    this.processing = false;
                    this.openModal(data);
                    this.playSound(data.status);
                    this.fetchLogs();

                    if (data.success) {
                        this.speakFeedback(
                            data.type === 'out'
                                ? `Sampai jumpa, ${data.student_name}`
                                : `Selamat datang, ${data.student_name}`
                        );
                    } else {
                        this.speakFeedback(data.message || 'Absensi gagal');
                    }
                } catch (e) {
                    this.processing = false;
                    this.openModal({
                        status: 'error',
                        student_name: '',
                        message: 'Gagal menghubungi server. Periksa koneksi Anda.'
                    });
                    this.playSound('error');
                }
            },

            openModal(data) {
                this.modal.data = { ...data, badgeText: this.getBadge(data) };
                this.modal.progress = 100;
                this.modal.closing = false;
                this.modal.show = true;

                const duration = 3500;
                const interval = 50;
                let elapsed = 0;

                clearInterval(this.modal.progressTimer);
                clearTimeout(this.modal.timer);

                this.modal.progressTimer = setInterval(() => {
                    elapsed += interval;
                    this.modal.progress = Math.max(0, 100 - (elapsed / duration * 100));
                    if (elapsed >= duration) {
                        clearInterval(this.modal.progressTimer);
                        this.closeModal();
                    }
                }, interval);
            },

            closeModal() {
                if (!this.modal.show || this.modal.closing) return;
                this.modal.closing = true;
                clearTimeout(this.modal.timer);
                clearInterval(this.modal.progressTimer);
                setTimeout(() => {
                    this.modal.show = false;
                    this.modal.closing = false;
                }, 300);
            },

            getBadge(data) {
                if (data.status === 'present') return 'Check In ✓';
                if (data.status === 'late')    return 'Terlambat';
                if (data.status === 'success' && data.type === 'out') return 'Check Out ✓';
                if (data.status === 'error')   return 'Ditolak';
                if (data.status === 'warning') return 'Perhatian';
                return 'Berhasil';
            },

            async fetchLogs() {
                try {
                    const res = await fetch('{{ route("public.qr-scan.logs") }}');
                    const data = await res.json();
                    this.logs = data.logs || [];
                    this.stats.masuk = data.total ?? '–';
                    this.stats.terlambat = data.late ?? '–';
                } catch (e) {
                    console.warn('Gagal fetch logs:', e);
                } finally {
                    this.logsLoading = false;
                }
            },

            playSound(status) {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain); 
                    gain.connect(ctx.destination);
                    if (status === 'error' || status === 'warning') {
                        osc.type = 'sawtooth';
                        osc.frequency.setValueAtTime(180, ctx.currentTime);
                        gain.gain.setValueAtTime(0.3, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
                        osc.start(); 
                        osc.stop(ctx.currentTime + 0.4);
                    } else if (status === 'late') {
                        osc.type = 'square';
                        osc.frequency.setValueAtTime(350, ctx.currentTime);
                        gain.gain.setValueAtTime(0.15, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.25);
                        osc.start(); 
                        osc.stop(ctx.currentTime + 0.25);
                    } else {
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(700, ctx.currentTime);
                        osc.frequency.exponentialRampToValueAtTime(1400, ctx.currentTime + 0.12);
                        gain.gain.setValueAtTime(0.4, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.12);
                        osc.start(); 
                        osc.stop(ctx.currentTime + 0.12);
                    }
                } catch(e) {}
            },

            speakFeedback(text) {
                if ('speechSynthesis' in window) {
                    window.speechSynthesis.cancel();
                    const utter = new SpeechSynthesisUtterance(text);
                    utter.lang = 'id-ID';
                    utter.rate = 1.0;
                    window.speechSynthesis.speak(utter);
                }
            }
        };
    }
    </script>
</body>
</html>