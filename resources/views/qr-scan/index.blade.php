<x-app-layout>
@push('styles')
<style>
    @keyframes pop {
        0% { transform: scale(0.85); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-8px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-pop { animation: pop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .animate-fade-in-down { animation: fadeInDown 0.3s ease-out; }
    
    #qr-reader video {
        object-fit: cover !important;
        border-radius: 1.25rem !important;
        width: 100% !important;
    }
    #qr-reader {
        border: none !important;
        background: transparent !important;
    }
    #qr-reader__scan_region {
        background: transparent !important;
    }
    #qr-reader__dashboard {
        padding: 8px 0 !important;
    }
</style>
@endpush

<div class="px-4 md:px-6 py-5 flex flex-col gap-5" x-data="qrScanner()">

    {{-- ===== HEADER ===== --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-teal-500 animate-pulse"></span>
                <h1 class="text-xl font-black text-[#0F4C5C] tracking-tight">Terminal Absensi QR Code</h1>
            </div>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Scan QR Code pada Kartu Digital Siswa untuk absensi masuk & pulang</p>
        </div>

        {{-- Tanggal & Jam --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-3 flex items-center gap-5 self-start sm:self-auto">
            <div>
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">{{ now()->translatedFormat('l') }}</div>
                <div class="text-sm font-black text-[#0F4C5C]">{{ now()->translatedFormat('d M Y') }}</div>
            </div>
            <div class="border-l border-gray-100 pl-5">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Jam</div>
                <div class="text-lg font-mono font-black text-[#0F4C5C] leading-none tracking-tight" id="clock">00:00:00</div>
            </div>
        </div>
    </div>

    {{-- ===== JADWAL AKTIF HARI INI ===== --}}
    @if(isset($rules) && $rules->isNotEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach($rules as $rule)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></div>
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Shift {{ ucfirst($rule->shift) }}</span>
                </div>
            </div>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-400">Masuk</span>
                    <span class="font-black text-[#0F4C5C]">{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-400">Pulang</span>
                    <span class="font-black text-[#0F4C5C]">{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ===== STATS SUMMARY ===== --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-teal-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-[#0F4C5C] leading-none" x-text="stats.masuk">0</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Total Masuk</div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-[#0F4C5C] leading-none" x-text="stats.terlambat">0</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Terlambat</div>
            </div>
        </div>
    </div>

    {{-- ===== MAIN SCANNER AREA ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        {{-- LEFT COLUMN: Kamera QR Scanner --}}
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5 flex flex-col items-center">
                
                {{-- Scanner Box --}}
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
                        <p class="text-xs font-bold text-gray-300">Kamera Matikan</p>
                        <p class="text-[11px] text-gray-500">Klik "Mulai Kamera" untuk mengaktifkan pemindai QR Code</p>
                    </div>
                </div>

                {{-- Camera Controls --}}
                <div class="w-full mt-4 flex items-center justify-between gap-2">
                    <button type="button" @click="toggleCamera()"
                        :class="isScanning ? 'bg-red-500 hover:bg-red-600 text-white' : 'bg-[#0F4C5C] hover:bg-[#136F7A] text-white'"
                        class="flex-1 py-3 px-4 rounded-xl text-xs font-black transition-all flex items-center justify-center gap-2 shadow-md">
                        <template x-if="!isScanning">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                Mulai Kamera
                            </span>
                        </template>
                        <template x-if="isScanning">
                            <span class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Hentikan Kamera
                            </span>
                        </template>
                    </button>
                </div>

                {{-- Manual Input / Barcode Scanner Input Fallback --}}
                <div class="w-full mt-4 pt-4 border-t border-gray-100">
                    <label class="block text-[11px] font-black text-gray-500 uppercase tracking-wider mb-2">Input Manual NIS / Barcode Scanner</label>
                    <form @submit.prevent="processManualScan()" class="flex gap-2">
                        <input type="text" x-model="manualNis" placeholder="Ketik NIS siswa atau scan barcode..."
                            class="flex-1 bg-gray-50 border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-200">
                        <button type="submit" :disabled="loading"
                            class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-black transition-colors shadow-sm disabled:opacity-50">
                            Proses
                        </button>
                    </form>
                </div>

            </div>
        </div>

        {{-- RIGHT COLUMN: Realtime Logs Table --}}
        <div class="lg:col-span-7 space-y-4">

            {{-- Realtime Scan Logs Table --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-gray-900 tracking-tight flex items-center gap-2">
                        <div class="w-1.5 h-4 bg-teal-500 rounded-full"></div>
                        Riwayat Absensi Hari Ini
                    </h3>
                    <span class="text-xs font-bold text-gray-400" x-text="logs.length + ' data'"></span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-wider">
                                <th class="pb-3 pl-2">Siswa</th>
                                <th class="pb-3">Kelas</th>
                                <th class="pb-3 text-center">Masuk</th>
                                <th class="pb-3 text-center">Pulang</th>
                                <th class="pb-3 text-right pr-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-xs font-bold text-gray-700">
                            <template x-for="log in logs" :key="log.nis + log.check_in_time">
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="py-3 pl-2">
                                        <div class="font-black text-gray-900" x-text="log.name"></div>
                                        <div class="text-[10px] text-gray-400 font-mono" x-text="log.nis"></div>
                                    </td>
                                    <td class="py-3 text-gray-600" x-text="log.class_name"></td>
                                    <td class="py-3 text-center font-mono" x-text="log.check_in_time || '-'"></td>
                                    <td class="py-3 text-center font-mono" x-text="log.check_out_time || '-'"></td>
                                    <td class="py-3 text-right pr-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase"
                                            :class="log.status === 'present' ? 'bg-emerald-100 text-emerald-700' : (log.status === 'late' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600')"
                                            x-text="log.badge">
                                        </span>
                                    </td>
                                </tr>
                            </template>
                            <template x-if="logs.length === 0">
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400 font-bold text-xs">
                                        Belum ada data absensi hari ini.
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    function updateClock() {
        const now = new Date();
        const hrs = String(now.getHours()).padStart(2, '0');
        const mins = String(now.getMinutes()).padStart(2, '0');
        const secs = String(now.getSeconds()).padStart(2, '0');
        const clockElem = document.getElementById('clock');
        if (clockElem) clockElem.innerText = `${hrs}:${mins}:${secs}`;
    }
    setInterval(updateClock, 1000);
    updateClock();

    function qrScanner() {
        return {
            isScanning: false,
            html5QrCode: null,
            manualNis: '',
            loading: false,
            lastResult: null,
            modal: { show: false, closing: false, data: {}, progress: 100, timer: null, progressTimer: null },
            stats: { masuk: 0, terlambat: 0 },
            logs: [],
            scanCooldown: false,

            init() {
                this.fetchLogs();
                setInterval(() => { this.fetchLogs(); }, 10000);
            },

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
                    (errorMessage) => {
                        // ignore scan errors
                    }
                ).then(() => {
                    this.isScanning = true;
                }).catch(err => {
                    console.error("Camera start error: ", err);
                    alert("Gagal mengakses kamera. Pastikan izin kamera telah diberikan.");
                });
            },

            stopCamera() {
                if (this.html5QrCode) {
                    this.html5QrCode.stop().then(() => {
                        this.isScanning = false;
                    }).catch(err => console.error("Camera stop error: ", err));
                }
            },

            onQrScanned(qrCodeText) {
                if (this.scanCooldown || this.loading) return;
                this.scanCooldown = true;
                setTimeout(() => { this.scanCooldown = false; }, 3000); // 3 sec cooldown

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
                    body: JSON.stringify({ uid: code, source: 'qr' })
                })
                .then(res => res.json())
                .then(data => {
                    this.loading = false;
                    this.openModal(data);
                    this.fetchLogs();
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
            },

            fetchLogs() {
                fetch('{{ route('public.gate-scan.logs') }}')
                    .then(res => res.json())
                    .then(data => {
                        this.logs = data.logs || [];
                        this.stats.masuk = data.total || 0;
                        this.stats.terlambat = data.late || 0;
                    })
                    .catch(err => console.error(err));
            }
        }
    }
</script>
@endpush
</x-app-layout>
