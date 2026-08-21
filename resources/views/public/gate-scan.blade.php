<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#136F7A">
    <title>Scan Kartu RFID – Disiplin.in</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        body { background: #f0f9f8; overscroll-behavior: none; }

        /* Modal animations */
        @keyframes slideUp {
            from { transform: translateY(100%); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }
        @keyframes slideDown {
            from { transform: translateY(0);    opacity: 1; }
            to   { transform: translateY(100%); opacity: 0; }
        }
        @keyframes fadeIn  { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
        @keyframes pop { 0% { transform: scale(0.8); opacity:0; } 60% { transform: scale(1.05); } 100% { transform: scale(1); opacity:1; } }
        @keyframes pulse-ring { 0% { transform:scale(0.85); opacity:.7; } 100% { transform:scale(1.5); opacity:0; } }
        @keyframes fadeInRow  { from { opacity:0; transform:translateX(-6px); } to { opacity:1; transform:none; } }

        .modal-sheet   { animation: slideUp .35s cubic-bezier(.32,1.25,.5,1) forwards; }
        .modal-overlay { animation: fadeIn  .25s ease forwards; }
        .modal-out     { animation: slideDown .3s ease forwards; }
        .overlay-out   { animation: fadeOut  .3s ease forwards; }
        .pop           { animation: pop .4s cubic-bezier(.34,1.56,.64,1) forwards; }
        .pulse-ring    { animation: pulse-ring 1.8s ease-out infinite; }
        .log-row       { animation: fadeInRow .3s ease forwards; }
    </style>
</head>
<body class="min-h-screen flex flex-col select-none" x-data="publicScanner()">

    {{-- ===== TOP BAR ===== --}}
    <div class="bg-[#136F7A] text-white px-5 pt-4 pb-4 flex items-center justify-between shadow-lg sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <a href="{{ route('landing') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="text-[10px] font-bold opacity-60 uppercase tracking-wider">Terminal Gerbang</div>
                <div class="text-base font-black leading-tight">Scan Kartu RFID</div>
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
            <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></div>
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
    <div class="flex-1 flex flex-col px-4 py-5 gap-4">

        {{-- Scan Area --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col items-center">

            {{-- IDLE --}}
            <div x-show="state !== 'processing'" class="flex flex-col items-center w-full">
                <div class="relative mb-5 w-44 h-44">
                    <div class="absolute inset-0 rounded-full bg-teal-300/30 pulse-ring"></div>
                    <div class="absolute inset-0 rounded-full bg-teal-300/20 pulse-ring" style="animation-delay:.7s"></div>
                    <img src="{{ asset('images/tap-rfid.png') }}" alt="Tap RFID"
                        class="relative w-full h-full object-contain z-10 drop-shadow-lg">
                </div>
                <h2 class="text-xl font-black text-[#0F4C5C] text-center mb-1">Tap Kartu Anda</h2>
                <p class="text-sm text-gray-400 font-medium text-center leading-relaxed">
                    Tempelkan kartu RFID ke alat<br>pembaca di gerbang sekolah.
                </p>
                <div class="mt-5 bg-[#f0faf8] rounded-2xl w-full py-4 text-center">
                    <div class="text-3xl font-mono font-black text-[#136F7A] tracking-tight" id="clock-main">00:00:00</div>
                    <div class="text-xs font-bold text-teal-700/50 mt-1">{{ now()->locale('id')->translatedFormat('d F Y') }}</div>
                </div>
            </div>

            {{-- PROCESSING --}}
            <div x-show="state === 'processing'" class="flex flex-col items-center justify-center py-10 w-full" style="display:none;">
                <div class="w-16 h-16 border-4 border-teal-100 border-t-[#136F7A] rounded-full animate-spin mb-4"></div>
                <p class="text-base font-bold text-gray-500">Memproses...</p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <div class="text-2xl font-black text-gray-800 leading-none" x-text="stats.masuk">–</div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase mt-0.5">Masuk Hari Ini</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="text-2xl font-black text-gray-800 leading-none" x-text="stats.terlambat">–</div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase mt-0.5">Terlambat</div>
                </div>
            </div>
        </div>

        {{-- Log Aktivitas --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-50 flex items-center justify-between">
                <span class="text-sm font-black text-gray-700">Aktivitas Terakhir</span>
                <div class="flex items-center gap-1.5">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span class="text-[10px] font-bold text-gray-400">Live</span>
                </div>
            </div>

            {{-- Loading skeleton --}}
            <div x-show="logsLoading" class="divide-y divide-gray-50">
                <template x-for="i in 5" :key="i">
                    <div class="flex items-center gap-3 px-4 py-3">
                        <div class="w-9 h-9 rounded-xl bg-gray-100 animate-pulse shrink-0"></div>
                        <div class="flex-1 space-y-1.5">
                            <div class="h-3 bg-gray-100 rounded animate-pulse w-3/4"></div>
                            <div class="h-2.5 bg-gray-50 rounded animate-pulse w-1/2"></div>
                        </div>
                        <div class="h-5 w-14 bg-gray-100 rounded-lg animate-pulse"></div>
                    </div>
                </template>
            </div>

            {{-- Actual logs --}}
            <div x-show="!logsLoading" class="divide-y divide-gray-50">
                <template x-for="(log, i) in logs" :key="i">
                    <div class="flex items-center gap-3 px-4 py-3 log-row hover:bg-gray-50/60 transition-colors">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-black shrink-0"
                            :class="{
                                'bg-emerald-50 text-emerald-600': log.status === 'present',
                                'bg-orange-50 text-orange-600': log.status === 'late',
                                'bg-blue-50 text-blue-600': log.status === 'success',
                                'bg-red-50 text-red-500': log.status === 'error'||log.status==='warning'
                            }">
                            <span x-text="log.name.charAt(0)"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-gray-800 truncate" x-text="log.name"></div>
                            <div class="text-[10px] text-gray-400 font-medium" x-text="log.class_name + ' · NIS ' + log.nis"></div>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg"
                                :class="{
                                    'bg-emerald-50 text-emerald-600': log.status==='present',
                                    'bg-orange-50 text-orange-600':  log.status==='late',
                                    'bg-blue-50 text-blue-600':      log.status==='success',
                                    'bg-red-50 text-red-500':        log.status==='error'||log.status==='warning'
                                }"
                                x-text="log.badge"></span>
                            <span class="text-[10px] font-mono text-gray-300" x-text="log.check_in_time || log.check_out_time || ''"></span>
                        </div>
                    </div>
                </template>
                <div x-show="logs.length === 0 && !logsLoading" class="flex flex-col items-center py-10 text-gray-200">
                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/></svg>
                    <p class="text-sm font-bold text-gray-300">Belum ada aktivitas hari ini</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== MODAL IDENTITAS SISWA ===== --}}
    <div x-show="modal.show"
        class="fixed inset-0 z-50 flex items-end justify-center"
        x-cloak>

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
            :class="modal.closing ? 'overlay-out' : 'modal-overlay'"
            @click="closeModal()">
        </div>

        {{-- Sheet --}}
        <div class="relative w-full max-w-sm bg-white rounded-t-3xl overflow-hidden shadow-2xl"
            :class="modal.closing ? 'modal-out' : 'modal-sheet'">

            {{-- Handle bar --}}
            <div class="flex justify-center pt-3 pb-1">
                <div class="w-10 h-1 bg-gray-200 rounded-full"></div>
            </div>

            {{-- Status strip --}}
            <div class="h-1.5 w-full"
                :class="{
                    'bg-emerald-400': modal.data.status==='present',
                    'bg-orange-400':  modal.data.status==='late',
                    'bg-blue-400':    modal.data.status==='success',
                    'bg-red-400':     modal.data.status==='error'||modal.data.status==='warning'
                }">
            </div>

            {{-- ====== ALERT MODE: kartu tidak dikenal / nonaktif ====== --}}
            <template x-if="!modal.data.student_name">
                <div class="px-6 py-8 flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4"
                        :class="{
                            'bg-red-100':    modal.data.status==='error',
                            'bg-orange-100': modal.data.status==='warning'
                        }">
                        <svg class="w-10 h-10"
                            :class="{ 'text-red-500': modal.data.status==='error', 'text-orange-500': modal.data.status==='warning' }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="text-lg font-black text-gray-800 mb-2" x-text="modal.data.badgeText"></div>
                    <p class="text-sm text-gray-500 font-medium leading-relaxed" x-text="modal.data.message"></p>

                    {{-- Progress bar --}}
                    <div class="mt-6 w-full h-1 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-red-400 transition-all"
                            :style="'width:' + modal.progress + '%'"></div>
                    </div>
                    <p class="text-[10px] text-gray-300 mt-1">Menutup otomatis...</p>
                </div>
            </template>

            {{-- ====== IDENTITY MODE: siswa dikenal ====== --}}
            <template x-if="modal.data.student_name">
                <div class="px-6 py-5">
                    <div class="flex gap-4">
                        {{-- Foto --}}
                        <div class="w-28 h-36 rounded-2xl overflow-hidden border-2 shadow-md shrink-0"
                            :class="{
                                'border-emerald-200': modal.data.status==='present',
                                'border-orange-200':  modal.data.status==='late',
                                'border-blue-200':    modal.data.status==='success',
                                'border-red-200':     modal.data.status==='error'||modal.data.status==='warning'
                            }">
                            <template x-if="modal.data.photo">
                                <img :src="modal.data.photo" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!modal.data.photo">
                                <div class="w-full h-full bg-gray-100 flex flex-col items-center justify-center text-gray-300">
                                    <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="text-[10px] font-bold">Tanpa Foto</span>
                                </div>
                            </template>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 flex flex-col justify-between py-1">
                            <div>
                                <div class="text-lg font-black text-gray-900 leading-tight" x-text="modal.data.student_name"></div>
                                <div class="text-xs font-bold text-gray-400 mt-0.5" x-text="modal.data.class_name"></div>
                                <div class="text-[10px] font-mono text-gray-300 mt-0.5">NIS: <span x-text="modal.data.nis || '-'"></span></div>
                            </div>

                            {{-- Badge status --}}
                            <div class="mt-3">
                                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-black"
                                    :class="{
                                        'bg-emerald-100 text-emerald-700': modal.data.status==='present',
                                        'bg-orange-100  text-orange-700':  modal.data.status==='late',
                                        'bg-blue-100    text-blue-700':    modal.data.status==='success',
                                        'bg-red-100     text-red-700':     modal.data.status==='error'||modal.data.status==='warning'
                                    }">
                                    <template x-if="modal.data.status === 'present'">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </template>
                                    <template x-if="modal.data.status === 'late'">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </template>
                                    <template x-if="modal.data.status === 'success'">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    </template>
                                    <template x-if="modal.data.status === 'error' || modal.data.status === 'warning'">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    </template>
                                    <span x-text="modal.data.badgeText"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pesan & waktu --}}
                    <div class="mt-4 bg-gray-50 rounded-2xl px-4 py-3 flex items-center justify-between">
                        <p class="text-xs font-medium text-gray-500 flex-1" x-text="modal.data.message"></p>
                        <div class="text-right ml-3 shrink-0" x-show="modal.data.time">
                            <div class="text-lg font-mono font-black text-[#136F7A]" x-text="modal.data.time"></div>
                            <div class="text-[10px] text-gray-400">WIB</div>
                        </div>
                    </div>

                    {{-- Auto close progress bar --}}
                    <div class="mt-4 h-1 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all"
                            :class="{
                                'bg-emerald-400': modal.data.status==='present',
                                'bg-orange-400':  modal.data.status==='late',
                                'bg-blue-400':    modal.data.status==='success',
                                'bg-red-400':     modal.data.status==='error'||modal.data.status==='warning'
                            }"
                            :style="'width:' + modal.progress + '%'">
                        </div>
                    </div>
                    <p class="text-center text-[10px] text-gray-300 mt-1">Menutup otomatis...</p>
                </div>
            </template>

        </div>

    </div>

    <div class="pb-6"></div>

    <script>
    function publicScanner() {
        return {
            state: 'idle',
            modal: { show: false, closing: false, data: {}, progress: 100, timer: null, progressTimer: null },
            logs: [],
            logsLoading: true,
            stats: { masuk: '–', terlambat: '–' },
            buffer: '',
            lastKey: 0,

            init() {
                this.updateClock();
                setInterval(() => this.updateClock(), 1000);
                this.fetchLogs();
                setInterval(() => this.fetchLogs(), 30000); // refresh every 30s

                window.addEventListener('keydown', (e) => {
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
                    const now = Date.now();
                    if (now - this.lastKey > 120) this.buffer = '';
                    this.lastKey = now;
                    if (e.key === 'Enter') {
                        if (this.buffer.length > 2) {
                            this.processScan(this.buffer);
                            this.buffer = '';
                            e.preventDefault();
                        }
                    } else if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
                        this.buffer += e.key;
                    }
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

            async fetchLogs() {
                try {
                    const res = await fetch('{{ route("public.gate-scan.logs") }}');
                    const data = await res.json();
                    this.logs = data.logs;
                    this.stats.masuk = data.total;
                    this.stats.terlambat = data.late;
                } catch(e) {
                    console.warn('Gagal fetch logs:', e);
                } finally {
                    this.logsLoading = false;
                }
            },

            async processScan(uid) {
                uid = uid.trim();
                if (!uid || this.state === 'processing') return;
                this.state = 'processing';

                try {
                    const res = await fetch('{{ route("gate-scan.process") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ uid })
                    });
                    const data = await res.json();
                    this.state = 'idle';
                    this.openModal(data);
                    this.fetchLogs(); // refresh log setelah scan
                    this.playSound(data.status);
                } catch(e) {
                    this.state = 'idle';
                    this.openModal({ status: 'error', student_name: 'Error', nis: '-', class_name: '-', photo: null, message: 'Gagal menghubungi server.', time: '' });
                    this.playSound('error');
                }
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
                        this.closeModal();
                    }
                }, interval);
            },

            closeModal() {
                clearInterval(this.modal.progressTimer);
                this.modal.closing = true;
                setTimeout(() => {
                    this.modal.show = false;
                    this.modal.closing = false;
                }, 320);
            },

            getBadge(data) {
                if (data.status === 'present') return 'Check In ✓';
                if (data.status === 'late')    return 'Terlambat';
                if (data.status === 'success' && data.type === 'out') return 'Check Out ✓';
                if (data.status === 'error')   return 'Ditolak';
                if (data.status === 'warning') return 'Perhatian';
                return 'Berhasil';
            },

            playSound(status) {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain); gain.connect(ctx.destination);
                    if (status === 'error' || status === 'warning') {
                        osc.type = 'sawtooth';
                        osc.frequency.setValueAtTime(180, ctx.currentTime);
                        gain.gain.setValueAtTime(0.3, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
                        osc.start(); osc.stop(ctx.currentTime + 0.4);
                    } else if (status === 'late') {
                        osc.type = 'square';
                        osc.frequency.setValueAtTime(350, ctx.currentTime);
                        gain.gain.setValueAtTime(0.15, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.25);
                        osc.start(); osc.stop(ctx.currentTime + 0.25);
                        setTimeout(() => {
                            const o2 = ctx.createOscillator(), g2 = ctx.createGain();
                            o2.connect(g2); g2.connect(ctx.destination);
                            o2.type = 'square'; o2.frequency.setValueAtTime(280, ctx.currentTime);
                            g2.gain.setValueAtTime(0.15, ctx.currentTime);
                            g2.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.25);
                            o2.start(); o2.stop(ctx.currentTime + 0.25);
                        }, 300);
                    } else {
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(700, ctx.currentTime);
                        osc.frequency.exponentialRampToValueAtTime(1400, ctx.currentTime + 0.12);
                        gain.gain.setValueAtTime(0.4, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.12);
                        osc.start(); osc.stop(ctx.currentTime + 0.12);
                    }
                } catch(e) {}
            }
        }
    }
    </script>
</body>
</html>
