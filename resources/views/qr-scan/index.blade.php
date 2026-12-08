<x-app-layout>
@push('styles')
<style>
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
    @keyframes fadeInRow { from { opacity:0; transform:translateX(-6px); } to { opacity:1; transform:none; } }
    @keyframes scanLine  { 0%,100% { top: 8px; } 50% { top: calc(100% - 10px); } }

    .modal-sheet   { animation: slideUp   .35s cubic-bezier(.32,1.25,.5,1) forwards; }
    .modal-overlay { animation: fadeIn    .25s ease forwards; }
    .modal-out     { animation: slideDown .3s  ease forwards; }
    .overlay-out   { animation: fadeOut   .3s  ease forwards; }
    .log-row       { animation: fadeInRow .3s ease forwards; }
    .scan-line     { animation: scanLine 2s ease-in-out infinite; }

    #qr-reader video {
        object-fit: cover !important;
        border-radius: 1rem !important;
        width: 100% !important;
    }
    #qr-reader {
        border: none !important;
        background: transparent !important;
    }
    #qr-reader__scan_region { background: transparent !important; }
    #qr-reader__dashboard   { display: none !important; }
</style>
@endpush

<div class="px-4 md:px-6 py-5 flex flex-col gap-5" x-data="qrScannerAdmin()" x-init="init()">

    {{-- ===== HEADER ===== --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-teal-500 animate-pulse"></span>
                <h1 class="text-xl font-black text-[#0F4C5C] tracking-tight">Terminal Absensi QR Code</h1>
            </div>
            <p class="text-xs text-gray-400 font-medium mt-0.5">Scan QR Code pada Kartu Digital Siswa untuk absensi masuk &amp; pulang</p>
        </div>

        {{-- Clock --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-3 flex items-center gap-5 self-start sm:self-auto">
            <div>
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">{{ now()->locale('id')->translatedFormat('l') }}</div>
                <div class="text-sm font-black text-[#0F4C5C]">{{ now()->locale('id')->translatedFormat('d M Y') }}</div>
            </div>
            <div class="border-l border-gray-100 pl-5">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Jam</div>
                <div class="text-lg font-mono font-black text-[#0F4C5C] leading-none tracking-tight" id="clock-admin">00:00:00</div>
            </div>
        </div>
    </div>

    {{-- ===== JADWAL AKTIF ===== --}}
    @if(isset($rules) && $rules->isNotEmpty())
    <div class="grid grid-cols-1 sm:grid-cols-{{ $rules->count() > 2 ? '3' : $rules->count() }} gap-4">
        @foreach($rules as $rule)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-5 py-4">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></div>
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Shift {{ ucfirst($rule->shift) }}</span>
            </div>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-400">Masuk</span>
                    <span class="font-black text-[#0F4C5C]">{{ \Carbon\Carbon::parse($rule->checkin_start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($rule->late_threshold_time)->format('H:i') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-400">Toleransi</span>
                    <span class="font-black text-orange-600">{{ $rule->late_tolerance_minutes }} menit</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-gray-400">Pulang</span>
                    <span class="font-black text-[#0F4C5C]">{{ \Carbon\Carbon::parse($rule->checkout_start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($rule->checkout_end_time)->format('H:i') }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- ===== STATS ===== --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-[#0F4C5C] leading-none" x-text="stats.masuk">–</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Masuk Hari Ini</div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-[#0F4C5C] leading-none" x-text="stats.terlambat">–</div>
                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-1">Terlambat</div>
            </div>
        </div>
    </div>

    {{-- ===== MAIN SCANNER AREA ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        {{-- LEFT: Kamera QR --}}
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5 flex flex-col items-center">

                {{-- Video Box --}}
                <div class="w-full relative bg-gray-900 rounded-2xl overflow-hidden min-h-[280px] flex items-center justify-center border-2 border-teal-500/30">
                    <div id="qr-reader" class="w-full"></div>

                    {{-- Scan Frame Overlay --}}
                    <div x-show="isScanning" class="absolute inset-0 pointer-events-none flex items-center justify-center">
                        <div class="w-52 h-52 relative">
                            <div class="absolute top-0 left-0 w-6 h-6 border-t-4 border-l-4 border-teal-400 rounded-tl-lg"></div>
                            <div class="absolute top-0 right-0 w-6 h-6 border-t-4 border-r-4 border-teal-400 rounded-tr-lg"></div>
                            <div class="absolute bottom-0 left-0 w-6 h-6 border-b-4 border-l-4 border-teal-400 rounded-bl-lg"></div>
                            <div class="absolute bottom-0 right-0 w-6 h-6 border-b-4 border-r-4 border-teal-400 rounded-br-lg"></div>
                            <div class="absolute left-0 right-0 h-0.5 bg-teal-400/90 shadow-lg shadow-teal-400 scan-line"></div>
                        </div>
                    </div>

                    {{-- Processing --}}
                    <div x-show="processing" x-cloak class="absolute inset-0 bg-black/60 flex items-center justify-center">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-10 h-10 border-4 border-teal-300/30 border-t-teal-400 rounded-full animate-spin"></div>
                            <span class="text-white text-xs font-bold">Memproses...</span>
                        </div>
                    </div>

                    {{-- Idle --}}
                    <div x-show="!isScanning" class="p-8 text-center text-gray-400 flex flex-col items-center gap-3">
                        <div class="w-16 h-16 rounded-full bg-gray-800 flex items-center justify-center text-teal-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-gray-300">Kamera Belum Aktif</p>
                        <p class="text-[11px] text-gray-500">Tekan "Mulai Kamera" lalu arahkan ke QR Code siswa</p>
                    </div>
                </div>

                {{-- Toggle Camera --}}
                <button type="button" @click="toggleCamera()"
                    :class="isScanning ? 'bg-red-500 hover:bg-red-600' : 'bg-[#0F4C5C] hover:bg-[#136F7A]'"
                    class="w-full mt-4 py-3 px-4 rounded-xl text-xs font-black text-white transition-all flex items-center justify-center gap-2 shadow-md">
                    <template x-if="!isScanning">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            Mulai Kamera QR
                        </span>
                    </template>
                    <template x-if="isScanning">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Hentikan Kamera
                        </span>
                    </template>
                </button>

                {{-- Manual NIS Input --}}
                <div class="w-full mt-4 pt-4 border-t border-gray-100">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-wider mb-2">Input NIS Manual / Barcode Scanner</label>
                    <form @submit.prevent="processManualScan()" class="flex gap-2">
                        <input type="text" x-model="manualNis" placeholder="Ketik NIS siswa atau scan barcode..."
                            class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs font-bold text-gray-800 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none">
                        <button type="submit" :disabled="processing"
                            class="px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-black transition-colors shadow-sm disabled:opacity-50">
                            Proses
                        </button>
                    </form>
                </div>

                {{-- Processing Indicator --}}
                <div x-show="processing" x-cloak class="w-full mt-4 flex items-center justify-center gap-3 bg-teal-50 rounded-xl px-4 py-3 border border-teal-200">
                    <div class="w-4 h-4 border-2 border-teal-300 border-t-teal-600 rounded-full animate-spin"></div>
                    <span class="text-xs font-bold text-teal-700">Memproses absensi...</span>
                </div>
            </div>
        </div>

        {{-- RIGHT: Log Aktivitas --}}
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-gray-900 tracking-tight flex items-center gap-2">
                        <div class="w-1.5 h-4 bg-teal-500 rounded-full"></div>
                        Riwayat Absensi QR Hari Ini
                    </h3>
                    <div class="flex items-center gap-2">
                        <div class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></div>
                        <span class="text-xs font-bold text-gray-400" x-text="logs.length + ' data'"></span>
                    </div>
                </div>

                {{-- Log Skeleton --}}
                <div x-show="logsLoading" class="divide-y divide-gray-50">
                    <template x-for="i in 5" :key="i">
                        <div class="flex items-center gap-3 py-3">
                            <div class="w-9 h-9 rounded-xl bg-gray-100 animate-pulse shrink-0"></div>
                            <div class="flex-1 space-y-1.5">
                                <div class="h-3 bg-gray-100 rounded animate-pulse w-3/4"></div>
                                <div class="h-2.5 bg-gray-50 rounded animate-pulse w-1/2"></div>
                            </div>
                            <div class="h-5 w-16 bg-gray-100 rounded-lg animate-pulse"></div>
                        </div>
                    </template>
                </div>

                {{-- Log Items --}}
                <div x-show="!logsLoading" class="divide-y divide-gray-50">
                    <template x-for="(log, i) in logs" :key="i">
                        <div class="flex items-center gap-3 py-3 log-row hover:bg-gray-50/60 transition-colors rounded-xl px-2">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-black shrink-0"
                                :class="{
                                    'bg-emerald-50 text-emerald-600': log.status === 'present',
                                    'bg-orange-50 text-orange-600':   log.status === 'late',
                                    'bg-blue-50 text-blue-600':       log.status === 'success',
                                    'bg-red-50 text-red-500':         log.status === 'error' || log.status === 'warning'
                                }">
                                <span x-text="log.name.charAt(0)"></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-bold text-gray-800 truncate" x-text="log.name"></div>
                                <div class="text-[10px] text-gray-400 font-medium" x-text="log.class_name + ' · NIS ' + log.nis"></div>
                            </div>
                            <div class="flex flex-col items-end gap-1 shrink-0">
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-lg"
                                    :class="{
                                        'bg-emerald-50 text-emerald-600': log.status === 'present',
                                        'bg-orange-50 text-orange-600':   log.status === 'late',
                                        'bg-blue-50 text-blue-600':       log.status === 'success',
                                        'bg-red-50 text-red-500':         log.status === 'error' || log.status === 'warning'
                                    }"
                                    x-text="log.badge"></span>
                                <span class="text-[10px] font-mono text-gray-300" x-text="log.check_in_time || log.check_out_time || ''"></span>
                            </div>
                        </div>
                    </template>

                    <div x-show="logs.length === 0 && !logsLoading" class="flex flex-col items-center py-12 text-gray-200">
                        <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/></svg>
                        <p class="text-sm font-bold text-gray-300">Belum ada aktivitas QR hari ini</p>
                    </div>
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
        <div class="relative w-full max-w-md bg-white rounded-t-3xl overflow-hidden shadow-2xl"
            :class="modal.closing ? 'modal-out' : 'modal-sheet'">

            <div class="flex justify-center pt-3 pb-1">
                <div class="w-10 h-1 bg-gray-200 rounded-full"></div>
            </div>

            {{-- Status strip --}}
            <div class="h-1.5 w-full"
                :class="{
                    'bg-emerald-400': modal.data.status === 'present',
                    'bg-orange-400':  modal.data.status === 'late',
                    'bg-blue-400':    modal.data.status === 'success',
                    'bg-red-400':     modal.data.status === 'error' || modal.data.status === 'warning'
                }">
            </div>

            {{-- Alert mode (NIS tidak dikenal) --}}
            <template x-if="!modal.data.student_name">
                <div class="px-6 py-8 flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mb-4"
                        :class="{
                            'bg-red-100':    modal.data.status === 'error',
                            'bg-orange-100': modal.data.status === 'warning'
                        }">
                        <svg class="w-10 h-10"
                            :class="{ 'text-red-500': modal.data.status === 'error', 'text-orange-500': modal.data.status === 'warning' }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="text-lg font-black text-gray-800 mb-2" x-text="modal.data.badgeText"></div>
                    <p class="text-sm text-gray-500 font-medium leading-relaxed" x-text="modal.data.message"></p>
                    <div class="mt-6 w-full h-1 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-red-400 transition-all" :style="'width:' + modal.progress + '%'"></div>
                    </div>
                    <p class="text-[10px] text-gray-300 mt-1">Menutup otomatis...</p>
                </div>
            </template>

            {{-- Identity mode (siswa dikenal) --}}
            <template x-if="modal.data.student_name">
                <div class="px-6 py-5">
                    <div class="flex gap-4">
                        {{-- Foto Siswa --}}
                        <div class="w-28 h-36 rounded-2xl overflow-hidden border-2 shadow-md shrink-0"
                            :class="{
                                'border-emerald-200': modal.data.status === 'present',
                                'border-orange-200':  modal.data.status === 'late',
                                'border-blue-200':    modal.data.status === 'success',
                                'border-red-200':     modal.data.status === 'error' || modal.data.status === 'warning'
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

                        {{-- Info Siswa --}}
                        <div class="flex-1 flex flex-col justify-between py-1">
                            <div>
                                <div class="text-lg font-black text-gray-900 leading-tight" x-text="modal.data.student_name"></div>
                                <div class="text-xs font-bold text-gray-400 mt-0.5" x-text="modal.data.class_name"></div>
                                <div class="text-[10px] font-mono text-gray-300 mt-0.5">NIS: <span x-text="modal.data.nis || '-'"></span></div>
                            </div>

                            {{-- Badge --}}
                            <div class="mt-3">
                                <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-black"
                                    :class="{
                                        'bg-emerald-100 text-emerald-700': modal.data.status === 'present',
                                        'bg-orange-100  text-orange-700':  modal.data.status === 'late',
                                        'bg-blue-100    text-blue-700':    modal.data.status === 'success',
                                        'bg-red-100     text-red-700':     modal.data.status === 'error' || modal.data.status === 'warning'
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

                    {{-- Pesan & Waktu --}}
                    <div class="mt-4 bg-gray-50 rounded-2xl px-4 py-3 flex items-center justify-between">
                        <p class="text-xs font-medium text-gray-500 flex-1" x-text="modal.data.message"></p>
                        <div class="text-right ml-3 shrink-0" x-show="modal.data.time">
                            <div class="text-lg font-mono font-black text-[#136F7A]" x-text="modal.data.time"></div>
                            <div class="text-[10px] text-gray-400">WIB</div>
                        </div>
                    </div>

                    {{-- Auto-close progress --}}
                    <div class="mt-4 h-1 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all"
                            :class="{
                                'bg-emerald-400': modal.data.status === 'present',
                                'bg-orange-400':  modal.data.status === 'late',
                                'bg-blue-400':    modal.data.status === 'success',
                                'bg-red-400':     modal.data.status === 'error' || modal.data.status === 'warning'
                            }"
                            :style="'width:' + modal.progress + '%'">
                        </div>
                    </div>
                    <p class="text-center text-[10px] text-gray-300 mt-1">Menutup otomatis...</p>
                </div>
            </template>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    function updateClockAdmin() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        const el = document.getElementById('clock-admin');
        if (el) el.innerText = `${h}:${m}:${s}`;
    }
    setInterval(updateClockAdmin, 1000);
    updateClockAdmin();

    function qrScannerAdmin() {
        return {
            isScanning: false,
            processing: false,
            html5QrCode: null,
            manualNis: '',
            scanCooldown: false,
            logsLoading: true,
            logs: [],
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
                this.fetchLogs();
                setInterval(() => this.fetchLogs(), 30000);
            },

            toggleCamera() {
                this.isScanning ? this.stopCamera() : this.startCamera();
            },

            startCamera() {
                this.html5QrCode = new Html5Qrcode('qr-reader');
                this.html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (text) => this.onQrScanned(text),
                    () => {}
                ).then(() => {
                    this.isScanning = true;
                }).catch(() => {
                    alert('Gagal mengakses kamera. Pastikan izin kamera telah diberikan di browser.');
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
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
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

                const duration = 4000;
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
@endpush
</x-app-layout>
