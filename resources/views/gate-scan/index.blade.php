<x-app-layout>
@push('styles')
<style>
    #scan-input { opacity: 0; position: absolute; z-index: -1; }
    @keyframes pop {
        0% { transform: scale(0.85); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-8px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-pop { animation: pop 0.3s ease-out; }
    .animate-fade-in-down { animation: fadeInDown 0.3s ease-out; }
</style>
@endpush

<div class="px-4 md:px-6 py-5 flex flex-col gap-5" x-data="gateScanner()">

    {{-- ===== HEADER ===== --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0F4C5C] tracking-tight">Terminal Absensi RFID</h1>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Scan kartu RFID untuk melakukan absensi masuk / pulang</p>
        </div>

        {{-- Tombol Manual Input & Tanggal & Jam --}}
        <div class="flex items-center gap-3 self-start sm:self-auto">
            <button type="button" @click="showManualModal = true" class="bg-white hover:bg-gray-50 text-[#0F4C5C] border border-gray-200 shadow-sm rounded-xl px-4 py-3 flex items-center gap-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span class="text-xs font-bold uppercase tracking-wider">Input Manual</span>
            </button>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-3 flex items-center gap-5">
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
    </div>

    {{-- ===== JADWAL AKTIF HARI INI ===== --}}
    @if($rules->isNotEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach($rules as $rule)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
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
    @else
    <div class="bg-orange-50 border border-orange-200 rounded-2xl px-5 py-3 flex items-center gap-3">
        <i class="fas fa-exclamation-triangle text-orange-400"></i>
        <span class="text-xs font-bold text-orange-700">Pengaturan jadwal untuk hari ini belum dibuat.</span>
        <a href="{{ route('attendance-rules.index') }}" class="ml-auto text-xs font-bold text-orange-600 hover:underline">Buat Sekarang &rarr;</a>
    </div>
    @endif

    {{-- ===== STATS SUMMARY ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-[#0F4C5C] leading-none" x-text="stats.masuk">0</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Total Masuk</div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-[#0F4C5C] leading-none" x-text="stats.terlambat">0</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Terlambat</div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-[#0F4C5C] leading-none" x-text="stats.keluar">0</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Sudah Pulang</div>
            </div>
        </div>
    </div>

    {{-- ===== MAIN AREA ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        {{-- Kolom Kiri: Area Scan --}}
        <div class="lg:col-span-5 bg-white rounded-3xl border border-gray-100 shadow-sm p-6 flex flex-col items-center justify-between min-h-[460px]">

            <div class="flex-1 flex flex-col items-center justify-center w-full">

                {{-- Idle --}}
                <div x-show="state === 'idle'" class="text-center w-full flex flex-col items-center">
                    <div class="w-52 h-52 flex items-center justify-center mb-6">
                        <img src="{{ asset('images/tap-rfid.png') }}" alt="Tap RFID"
                            class="w-full h-full object-contain drop-shadow-lg hover:scale-105 transition-transform duration-300">
                    </div>
                    <h2 class="text-xl font-black text-[#0F4C5C] mb-2">Silakan Tap Kartu</h2>
                    <p class="text-gray-400 font-medium text-sm leading-relaxed max-w-xs">Tempelkan kartu pelajar Anda ke alat pembaca (reader).</p>
                </div>

                {{-- Processing --}}
                <div x-show="state === 'processing'" class="text-center w-full flex flex-col items-center justify-center" style="display:none;">
                    <div class="w-20 h-20 border-4 border-teal-100 border-t-[#136F7A] rounded-full animate-spin mb-5"></div>
                    <h2 class="text-lg font-bold text-gray-600">Memproses...</h2>
                </div>

                {{-- Result --}}
                <div x-show="state === 'result'" class="text-center w-full flex flex-col items-center justify-center gap-4 animate-pop" style="display:none;">
                    <div class="w-40 h-52 bg-gray-50 border border-gray-100 rounded-2xl overflow-hidden shadow-lg relative">
                        <template x-if="result.photo">
                            <img :src="result.photo" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!result.photo">
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                                <i class="fas fa-user text-5xl mb-2"></i>
                                <span class="text-xs font-bold">Tanpa Foto</span>
                            </div>
                        </template>
                        <div class="absolute bottom-0 inset-x-0 h-1/2 bg-gradient-to-t from-black/80 to-transparent"></div>
                        <div class="absolute bottom-3 inset-x-0 px-3 text-white text-left">
                            <div class="font-black text-base truncate" x-text="result.student_name"></div>
                            <div class="text-xs font-medium opacity-80" x-text="result.class_name"></div>
                        </div>
                    </div>

                    <div class="px-6 py-2 rounded-full font-black text-base uppercase shadow-sm"
                        :class="{
                            'bg-emerald-100 text-emerald-700': result.status === 'present' || result.status === 'success',
                            'bg-orange-100 text-orange-700': result.status === 'late',
                            'bg-red-100 text-red-700': result.status === 'error' || result.status === 'warning'
                        }"
                        x-text="result.badgeText">
                    </div>
                </div>
            </div>

            {{-- Tips --}}
            <div x-show="state === 'idle'" class="w-full bg-teal-50/60 rounded-2xl p-4 mt-5">
                <div class="flex items-center gap-2 mb-2 text-[#0F4C5C] font-bold text-xs">
                    <i class="fas fa-info-circle text-teal-500"></i>
                    Tips Penggunaan
                </div>
                <ul class="space-y-1.5 text-xs text-teal-900/50 font-semibold">
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Tempelkan kartu pada area pembaca
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Jangan lepaskan kartu sebelum ada respon
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-3.5 h-3.5 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Pastikan kartu dalam kondisi baik
                    </li>
                </ul>
            </div>
        </div>

        {{-- Kolom Kanan: Log Aktivitas --}}
        <div class="lg:col-span-7 bg-white rounded-3xl border border-gray-100 shadow-sm p-6 flex flex-col min-h-[460px]">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-black text-[#0F4C5C]">Log Aktivitas Terakhir</h3>
                <a href="{{ route('attendances.index') }}" class="text-xs font-bold text-[#136F7A] bg-teal-50 hover:bg-teal-100 px-3 py-1.5 rounded-xl transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="flex-1 overflow-y-auto space-y-2 pr-1" style="max-height: 380px;">
                <template x-for="(log, index) in logs" :key="index">
                    <div class="flex items-center gap-3 p-3 rounded-2xl border border-gray-100 hover:border-gray-200 hover:bg-gray-50/50 transition-all animate-fade-in-down">

                        {{-- Avatar --}}
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-base font-black shrink-0"
                            :class="{
                                'bg-emerald-50 text-emerald-600': log.status==='present' || log.status==='success',
                                'bg-orange-50 text-orange-600': log.status==='late',
                                'bg-red-50 text-red-600': log.status==='error' || log.status==='warning',
                                'bg-gray-100 text-gray-500': log.status==='out'
                            }">
                            <span x-text="log.name.charAt(0)"></span>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="font-black text-sm text-[#0F4C5C] truncate" x-text="log.name"></div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wide" x-text="log.class_name"></div>
                        </div>

                        {{-- Badge & Time --}}
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="px-2.5 py-1 rounded-lg text-xs font-bold"
                                :class="{
                                    'bg-emerald-50 text-emerald-600': log.status==='present' || log.status==='success',
                                    'bg-orange-50 text-orange-600': log.status==='late',
                                    'bg-red-50 text-red-600': log.status==='error' || log.status==='warning',
                                    'bg-gray-100 text-gray-500': log.status==='out'
                                }"
                                x-text="log.badgeText">
                            </div>
                            <div class="text-xs font-mono font-bold text-gray-400 w-14 text-right" x-text="log.time"></div>
                        </div>
                    </div>
                </template>

                <div x-show="logs.length === 0" class="flex flex-col items-center justify-center h-48 text-gray-300">
                    <i class="fas fa-inbox text-4xl mb-3"></i>
                    <p class="text-sm font-bold">Belum ada aktivitas scan</p>
                </div>
            </div>
    </div>

    {{-- MODAL INPUT MANUAL --}}
    <div x-show="showManualModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-3xl shadow-xl w-full max-w-md overflow-hidden"
             @click.away="showManualModal = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-black text-[#0F4C5C]">Input RFID Manual</h3>
                <button @click="showManualModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                <form @submit.prevent="submitManual">
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">UID / NIS / No. Kartu</label>
                        <input type="text" x-model="manualUid" x-ref="manualInput"
                               class="w-full text-base font-medium rounded-xl border-gray-200 focus:border-[#136F7A] focus:ring-1 focus:ring-[#136F7A]/30 py-3 px-4"
                               placeholder="Masukkan ID atau ketik di sini..." autocomplete="off">
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" @click="showManualModal = false" class="px-5 py-2.5 rounded-xl font-bold text-gray-500 hover:bg-gray-100 transition-colors">Batal</button>
                        <button type="submit" class="bg-[#136F7A] hover:bg-teal-800 text-white font-bold px-6 py-2.5 rounded-xl shadow-sm transition-colors">Proses Scan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function gateScanner() {
        return {
            state: 'idle',
            result: {},
            logs: [],
            stats: { masuk: 0, terlambat: 0, keluar: 0 },
            resetTimeout: null,
            buffer: '',
            lastTime: 0,
            showManualModal: false,
            manualUid: '',

            submitManual() {
                if (this.manualUid.trim() !== '') {
                    this.processScan(this.manualUid);
                    this.manualUid = '';
                    this.showManualModal = false;
                }
            },

            init() {
                this.updateClock();
                this.fetchInitialData();
                setInterval(() => this.updateClock(), 1000);
                window.addEventListener('keydown', (e) => {
                    if (this.showManualModal) return; // Ignore global keydown if modal is open
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
                    const now = Date.now();
                    if (now - this.lastTime > 100) this.buffer = '';
                    this.lastTime = now;
                    if (e.key === 'Enter') {
                        if (this.buffer.length > 0) { this.processScan(this.buffer); this.buffer = ''; e.preventDefault(); }
                    } else if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
                        this.buffer += e.key;
                    }
                });
                
                this.$watch('showManualModal', value => {
                    if (value) {
                        setTimeout(() => this.$refs.manualInput.focus(), 100);
                    }
                });
            },

            async fetchInitialData() {
                try {
                    const res = await fetch('{{ route("public.gate-scan.logs") }}');
                    const data = await res.json();
                    this.stats.masuk = data.total || 0;
                    this.stats.terlambat = data.late || 0;
                    this.stats.keluar = data.checkout || 0;
                    
                    if (data.logs && data.logs.length > 0) {
                        this.logs = data.logs.map(log => ({
                            name: log.name,
                            class_name: log.class_name,
                            status: log.status,
                            time: log.check_out_time || log.check_in_time,
                            badgeText: log.badge
                        }));
                    }
                } catch (e) {
                    console.error('Failed to load initial data');
                }
            },

            updateClock() {
                const el = document.getElementById('clock');
                if (el) el.innerText = new Date().toLocaleTimeString('id-ID', { hour12: false });
            },

            async processScan(uid) {
                uid = uid.trim();
                if (!uid) return;
                if (this.resetTimeout) clearTimeout(this.resetTimeout);
                this.state = 'processing';
                try {
                    const res = await fetch('{{ route("gate-scan.process") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: JSON.stringify({ uid })
                    });
                    const data = await res.json();
                    this.result = {
                        student_name: data.student_name || 'Tidak Dikenali',
                        class_name: data.class_name || '-',
                        photo: data.photo,
                        status: data.status,
                        badgeText: this.getBadgeText(data)
                    };
                    this.addLog({
                        name: data.student_name || 'Tidak Dikenali',
                        class_name: data.class_name || '-',
                        status: data.type === 'out' ? 'out' : data.status,
                        time: new Date().toLocaleTimeString('id-ID', { hour12: false }),
                        badgeText: this.getShortBadge(data)
                    });
                    if (data.status === 'present' || (data.status === 'success' && data.type !== 'out')) this.stats.masuk++;
                    else if (data.status === 'late') { this.stats.masuk++; this.stats.terlambat++; }
                    else if (data.status === 'success' && data.type === 'out') { this.stats.keluar++; }
                    this.playSound(data.status);
                } catch (e) {
                    this.result = { student_name: 'System Error', class_name: '-', photo: null, status: 'error', badgeText: 'ERROR' };
                    this.playSound('error');
                }
                this.state = 'result';
                this.resetTimeout = setTimeout(() => { this.state = 'idle'; }, 4000);
            },

            getBadgeText(data) {
                if (data.status === 'present') return 'CHECK IN ✓';
                if (data.status === 'late') return 'TERLAMBAT';
                if (data.status === 'success' && data.type === 'out') return 'CHECK OUT ✓';
                if (data.status === 'error') return 'DITOLAK';
                if (data.status === 'warning') return 'PERHATIAN';
                return 'BERHASIL';
            },

            getShortBadge(data) {
                if (data.status === 'present') return 'Masuk';
                if (data.status === 'late') return 'Terlambat';
                if (data.status === 'success' && data.type === 'out') return 'Keluar';
                if (data.status === 'error') return 'Ditolak';
                return 'Berhasil';
            },

            addLog(item) {
                this.logs.unshift(item);
                if (this.logs.length > 20) this.logs.pop();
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
            }
        }
    }
</script>
@endpush
</x-app-layout>
