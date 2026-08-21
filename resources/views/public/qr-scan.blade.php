<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#136F7A">
    <title>Scan QR Code Absensi – Disiplin.in</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        body { background: #f0f9f8; overscroll-behavior: none; }

        @keyframes pop { 0% { transform: scale(0.8); opacity:0; } 60% { transform: scale(1.05); } 100% { transform: scale(1); opacity:1; } }
        @keyframes pulse-ring { 0% { transform:scale(0.85); opacity:.7; } 100% { transform:scale(1.5); opacity:0; } }

        .pop           { animation: pop .4s cubic-bezier(.34,1.56,.64,1) forwards; }
        .pulse-ring    { animation: pulse-ring 1.8s ease-out infinite; }
        
        #qr-reader video {
            object-fit: cover !important;
            border-radius: 1.25rem !important;
            width: 100% !important;
        }
        #qr-reader {
            border: none !important;
            background: transparent !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col select-none" x-data="publicQrScanner()">

    {{-- ===== TOP BAR ===== --}}
    <div class="bg-[#136F7A] text-white px-5 pt-4 pb-4 flex items-center justify-between shadow-lg sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <a href="{{ route('landing') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="text-[10px] font-bold opacity-60 uppercase tracking-wider">Terminal Publik</div>
                <div class="text-base font-black leading-tight">Scan QR Code Absensi</div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-[10px] font-bold opacity-60">{{ now()->locale('id')->translatedFormat('l') }}</div>
            <div class="text-sm font-mono font-black" id="clock-top">00:00</div>
        </div>
    </div>

    {{-- ===== JADWAL AKTIF ===== --}}
    @if(isset($rules) && $rules->isNotEmpty())
    <div class="bg-[#0F4C5C] text-white px-5 py-3 text-xs">
        <div class="flex items-center gap-1.5 mb-2">
            <div class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></div>
            <span class="font-bold opacity-70 uppercase tracking-wider">Jadwal Aktif Hari Ini</span>
        </div>
        <div class="space-y-3 divide-y divide-white/10">
            @foreach($rules as $rule)
            <div class="pt-2 first:pt-0">
                <div class="font-black text-teal-300 uppercase tracking-wider mb-1">Shift {{ ucfirst($rule->shift) }}</div>
                <div class="grid grid-cols-2 gap-x-4 gap-y-1">
                    <div class="flex items-center gap-2">
                        <span class="opacity-60">Mulai Masuk</span>
                        <span class="font-black">{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-red-300 opacity-80">Batas Telat</span>
                        <span class="font-black text-red-200">{{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-orange-300 opacity-80">Toleransi</span>
                        <span class="font-black text-orange-200">{{ $rule->late_tolerance_minutes }} m</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="opacity-60">Pulang</span>
                        <span class="font-black">{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col px-4 py-5 gap-4 max-w-lg mx-auto w-full">

        {{-- Camera Scanner Container --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col items-center">
            
            <div class="w-full relative bg-gray-900 rounded-2xl overflow-hidden min-h-[260px] flex items-center justify-center border-2 border-teal-500/30">
                <div id="qr-reader" class="w-full"></div>

                {{-- Target Frame Overlay --}}
                <div x-show="isScanning" class="absolute inset-0 pointer-events-none flex items-center justify-center">
                    <div class="w-48 h-48 border-2 border-teal-400/80 rounded-2xl relative shadow-2xl">
                        <div class="absolute -top-1 -left-1 w-5 h-5 border-t-4 border-l-4 border-teal-400 rounded-tl-lg"></div>
                        <div class="absolute -top-1 -right-1 w-5 h-5 border-t-4 border-r-4 border-teal-400 rounded-tr-lg"></div>
                        <div class="absolute -bottom-1 -left-1 w-5 h-5 border-b-4 border-l-4 border-teal-400 rounded-bl-lg"></div>
                        <div class="absolute -bottom-1 -right-1 w-5 h-5 border-b-4 border-r-4 border-teal-400 rounded-br-lg"></div>
                        <div class="w-full h-0.5 bg-teal-400/80 absolute top-1/2 -translate-y-1/2 animate-pulse shadow-lg shadow-teal-400"></div>
                    </div>
                </div>

                {{-- Off State --}}
                <div x-show="!isScanning" class="p-8 text-center text-gray-400 flex flex-col items-center gap-3">
                    <div class="w-16 h-16 rounded-full bg-gray-800 flex items-center justify-center text-teal-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-gray-300">Kamera Belum Aktif</p>
                    <p class="text-[11px] text-gray-500">Arahkan kamera ke QR Code NIS pada Kartu Pelajar</p>
                </div>
            </div>

            {{-- Toggle Button --}}
            <button type="button" @click="toggleCamera()"
                :class="isScanning ? 'bg-red-500 hover:bg-red-600 text-white' : 'bg-[#136F7A] hover:bg-[#0F4C5C] text-white'"
                class="w-full mt-4 py-3 px-4 rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 shadow-md">
                <template x-if="!isScanning">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        Mulai Kamera QR
                    </span>
                </template>
                <template x-if="isScanning">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Matikan Kamera
                    </span>
                </template>
            </button>

            {{-- Manual Input Fallback --}}
            <div class="w-full mt-4 pt-4 border-t border-gray-100">
                <form @submit.prevent="processManualScan()" class="flex gap-2">
                    <input type="text" x-model="manualNis" placeholder="Atau ketik NIS siswa di sini..."
                        class="flex-1 bg-gray-50 border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
                    <button type="submit" :disabled="loading"
                        class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-black transition-colors shadow-sm disabled:opacity-50">
                        Scan
                    </button>
                </form>
            </div>

        </div>

        </div>

        {{-- ===== MODAL IDENTITAS SISWA ===== --}}
        <div x-show="modal.show" class="fixed inset-0 z-50 flex items-end justify-center" x-cloak>
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" :class="modal.closing ? 'opacity-0 transition-opacity duration-300' : 'opacity-100 transition-opacity duration-300'" @click="closeModal()"></div>
            <div class="relative w-full max-w-sm bg-white rounded-t-3xl overflow-hidden shadow-2xl transition-transform duration-300" :class="modal.closing ? 'translate-y-full' : 'translate-y-0'">
                <div class="flex justify-center pt-3 pb-1"><div class="w-10 h-1 bg-gray-200 rounded-full"></div></div>
                <div class="h-1.5 w-full" :class="{'bg-emerald-400': modal.data.status==='present','bg-orange-400': modal.data.status==='late','bg-blue-400': modal.data.status==='success','bg-red-400': modal.data.status==='error'||modal.data.status==='warning'}"></div>
                
                <template x-if="!modal.data.student_name">
                    <div class="px-6 py-8 flex flex-col items-center text-center">
                        <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4" :class="{'bg-red-100': modal.data.status==='error', 'bg-orange-100': modal.data.status==='warning'}">
                            <svg class="w-10 h-10" :class="{'text-red-500': modal.data.status==='error', 'text-orange-500': modal.data.status==='warning'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="text-lg font-black text-gray-800 mb-2" x-text="modal.data.badgeText"></div>
                        <p class="text-sm text-gray-500 font-medium leading-relaxed" x-text="modal.data.message"></p>
                        <div class="mt-6 w-full h-1 bg-gray-100 rounded-full overflow-hidden"><div class="h-full rounded-full bg-red-400 transition-all" :style="'width:' + modal.progress + '%'"></div></div>
                        <p class="text-[10px] text-gray-300 mt-1">Menutup otomatis...</p>
                    </div>
                </template>

                <template x-if="modal.data.student_name">
                    <div class="px-6 py-5">
                        <div class="flex gap-4">
                            <div class="w-28 h-36 rounded-2xl overflow-hidden border-2 shadow-md shrink-0" :class="{'border-emerald-200': modal.data.status==='present','border-orange-200': modal.data.status==='late','border-blue-200': modal.data.status==='success','border-red-200': modal.data.status==='error'||modal.data.status==='warning'}">
                                <template x-if="modal.data.photo"><img :src="modal.data.photo" class="w-full h-full object-cover"></template>
                                <template x-if="!modal.data.photo">
                                    <div class="w-full h-full bg-gray-100 flex flex-col items-center justify-center text-gray-300">
                                        <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span class="text-[10px] font-bold">Tanpa Foto</span>
                                    </div>
                                </template>
                            </div>
                            <div class="flex-1 flex flex-col justify-between py-1">
                                <div>
                                    <div class="text-lg font-black text-gray-900 leading-tight" x-text="modal.data.student_name"></div>
                                    <div class="text-xs font-bold text-gray-400 mt-0.5" x-text="modal.data.class_name"></div>
                                    <div class="text-[10px] font-mono text-gray-300 mt-0.5">NIS: <span x-text="modal.data.nis || '-'"></span></div>
                                </div>
                                <div class="mt-3">
                                    <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-black" :class="{'bg-emerald-100 text-emerald-700': modal.data.status==='present','bg-orange-100 text-orange-700': modal.data.status==='late','bg-blue-100 text-blue-700': modal.data.status==='success','bg-red-100 text-red-700': modal.data.status==='error'||modal.data.status==='warning'}">
                                        <span x-text="modal.data.badgeText"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 bg-gray-50 rounded-2xl px-4 py-3 flex items-center justify-between">
                            <p class="text-xs font-medium text-gray-500 flex-1" x-text="modal.data.message"></p>
                            <div class="text-right ml-3 shrink-0" x-show="modal.data.time">
                                <div class="text-lg font-mono font-black text-[#136F7A]" x-text="modal.data.time"></div>
                                <div class="text-[10px] text-gray-400">WIB</div>
                            </div>
                        </div>
                        <div class="mt-4 h-1 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all" :class="{'bg-emerald-400': modal.data.status==='present','bg-orange-400': modal.data.status==='late','bg-blue-400': modal.data.status==='success','bg-red-400': modal.data.status==='error'||modal.data.status==='warning'}" :style="'width:' + modal.progress + '%'"></div>
                        </div>
                        <p class="text-center text-[10px] text-gray-300 mt-1">Menutup otomatis...</p>
                    </div>
                </template>
            </div>


    </div>

    @vite(['resources/js/app.js'])
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function updateClock() {
            const now = new Date();
            const hrs = String(now.getHours()).padStart(2, '0');
            const mins = String(now.getMinutes()).padStart(2, '0');
            const clockTop = document.getElementById('clock-top');
            if (clockTop) clockTop.innerText = `${hrs}:${mins}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        function publicQrScanner() {
            return {
                isScanning: false,
                html5QrCode: null,
                manualNis: '',
                loading: false,
                lastResult: null,
                modal: { show: false, closing: false, data: {}, progress: 100, timer: null, progressTimer: null },
                scanCooldown: false,

                toggleCamera() {
                    if (this.isScanning) {
                        this.stopCamera();
                    } else {
                        this.startCamera();
                    }
                },

                startCamera() {
                    this.html5QrCode = new Html5Qrcode("qr-reader");
                    const config = { fps: 10, qrbox: { width: 220, height: 220 } };

                    this.html5QrCode.start(
                        { facingMode: "environment" },
                        config,
                        (decodedText, decodedResult) => {
                            this.onQrScanned(decodedText);
                        },
                        (errorMessage) => { }
                    ).then(() => {
                        this.isScanning = true;
                    }).catch(err => {
                        alert("Gagal mengakses kamera. Mohon izinkan akses kamera pada browser Anda.");
                    });
                },

                stopCamera() {
                    if (this.html5QrCode) {
                        this.html5QrCode.stop().then(() => {
                            this.isScanning = false;
                        }).catch(err => console.error(err));
                    }
                },

                onQrScanned(qrCodeText) {
                    if (this.scanCooldown || this.loading) return;
                    this.scanCooldown = true;
                    setTimeout(() => { this.scanCooldown = false; }, 3000);

                    this.processScan(qrCodeText);
                },

                processManualScan() {
                    if (!this.manualNis.trim()) return;
                    this.processScan(this.manualNis.trim());
                    this.manualNis = '';
                },

                processScan(code) {
                    this.loading = true;
                    fetch('{{ route('gate-scan.process') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ uid: code })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.loading = false;
                        this.openModal(data);
                        this.playSound(data.status);
                        
                        if (data.success) {
                            this.speakFeedback(data.type === 'out' ? `Sampai jumpa, ${data.student_name}` : `Selamat datang, ${data.student_name}`);
                        } else {
                            this.speakFeedback(data.message || "Absensi gagal");
                        }
                    })
                    .catch(err => {
                        this.loading = false;
                        this.openModal({ status: 'error', student_name: 'Error', nis: '-', class_name: '-', photo: null, message: 'Gagal menghubungi server.', time: '' });
                        this.playSound('error');
                    });
                },

                openModal(data) {
                    this.modal.data = {
                        ...data,
                        badgeText: this.getBadge(data),
                    };
                    this.modal.progress = 100;
                    this.modal.closing = false;
                    this.modal.show = true;

                    const duration = 3000;
                    const interval = 50;
                    let elapsed = 0;

                    clearInterval(this.modal.progressTimer);
                    this.modal.progressTimer = setInterval(() => {
                        elapsed += interval;
                        this.modal.progress = Math.max(0, 100 - (elapsed / duration * 100));
                        if (elapsed >= duration) {
                            clearInterval(this.modal.progressTimer);
                        }
                    }, interval);

                    clearTimeout(this.modal.timer);
                    this.modal.timer = setTimeout(() => {
                        this.closeModal();
                    }, duration);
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
                    if (data.status === 'present') return 'CHECK IN ✓';
                    if (data.status === 'late') return 'TERLAMBAT';
                    if (data.status === 'success' && data.type === 'out') return 'CHECK OUT ✓';
                    if (data.status === 'error') return 'DITOLAK';
                    if (data.status === 'warning') return 'PERHATIAN';
                    return 'BERHASIL';
                },

                playSound(status) {
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain); gain.connect(ctx.destination);
                        if (status === 'error' || status === 'warning') {
                            osc.type = 'sawtooth'; osc.frequency.setValueAtTime(150, ctx.currentTime);
                            gain.gain.setValueAtTime(0.4, ctx.currentTime); gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
                            osc.start(); osc.stop(ctx.currentTime + 0.3);
                        } else if (status === 'late') {
                            osc.type = 'square'; osc.frequency.setValueAtTime(300, ctx.currentTime);
                            gain.gain.setValueAtTime(0.15, ctx.currentTime); gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.2);
                            osc.start(); osc.stop(ctx.currentTime + 0.2);
                        } else {
                            osc.type = 'sine'; osc.frequency.setValueAtTime(600, ctx.currentTime);
                            osc.frequency.exponentialRampToValueAtTime(1200, ctx.currentTime + 0.1);
                            gain.gain.setValueAtTime(0.4, ctx.currentTime); gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.1);
                            osc.start(); osc.stop(ctx.currentTime + 0.1);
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
            }
        }
    </script>
</body>
</html>
