<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#136F7A">
    <title>GPS Presensi – Disiplin.in</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { -webkit-tap-highlight-color: transparent; }
        body { background: #f0f9f8; overscroll-behavior: none; }

        @keyframes pop { 0% { transform: scale(0.8); opacity:0; } 60% { transform: scale(1.05); } 100% { transform: scale(1); opacity:1; } }
        .pop { animation: pop .4s cubic-bezier(.34,1.56,.64,1) forwards; }
    </style>
</head>
<body class="min-h-screen flex flex-col select-none" x-data="publicGpsScanner()">

    {{-- ===== TOP BAR ===== --}}
    <div class="bg-[#136F7A] text-white px-5 pt-4 pb-4 flex items-center justify-between shadow-lg sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <a href="{{ route('landing') }}" class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-xl flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="text-[10px] font-bold opacity-60 uppercase tracking-wider">Terminal Publik</div>
                <div class="text-base font-black leading-tight">Presensi via GPS</div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-[10px] font-bold opacity-60">{{ now()->locale('id')->translatedFormat('l') }}</div>
            <div class="text-sm font-mono font-black" id="clock-top">00:00</div>
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col px-4 py-5 gap-4 max-w-lg mx-auto w-full">
        
        {{-- Map Container --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-3 flex flex-col items-center">
            <div id="gps-map" class="w-full h-[260px] rounded-2xl z-10 border-2 border-teal-500/30"></div>
            
            <div class="w-full flex items-center justify-between mt-3 px-2">
                <div class="flex items-center gap-2 text-xs font-bold" :class="gettingLocation ? 'text-orange-500' : (locationFound ? 'text-teal-600' : 'text-gray-400')">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path x-show="gettingLocation" class="animate-spin" d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
                        <path x-show="!gettingLocation" d="M12 2a7 7 0 00-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 00-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/>
                    </svg>
                    <span x-text="gettingLocation ? 'Mencari Lokasi...' : (locationFound ? 'Lokasi Ditemukan' : 'Menunggu Lokasi')"></span>
                </div>
                <button type="button" @click="requestLocation()" class="text-[10px] bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg font-bold">
                    Refresh Lokasi
                </button>
            </div>
        </div>

        {{-- NIS Input & Submit --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5">
            <form @submit.prevent="processGpsScan()" class="flex flex-col gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nomor Induk Siswa</label>
                    <input type="text" x-model="manualNis" placeholder="Ketik NIS / NISN Anda..."
                        class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm font-bold text-gray-800 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-200" required>
                </div>
                
                <button type="submit" :disabled="loading || !locationFound"
                    class="w-full mt-2 py-3 px-4 bg-[#136F7A] hover:bg-[#0F4C5C] text-white rounded-xl text-sm font-black transition-all shadow-md disabled:opacity-50 flex items-center justify-center gap-2">
                    <svg x-show="loading" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Kirim & Presensi
                </button>
            </form>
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

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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

        function publicGpsScanner() {
            return {
                manualNis: '',
                loading: false,
                latitude: null,
                longitude: null,
                locationFound: false,
                gettingLocation: true,
                map: null,
                marker: null,
                modal: { show: false, closing: false, data: {}, progress: 100, timer: null, progressTimer: null },

                init() {
                    this.$nextTick(() => {
                        this.initMap();
                        this.requestLocation();
                    });
                },

                initMap() {
                    // Default view (Indonesia)
                    this.map = L.map('gps-map').setView([-2.5489, 118.0149], 5);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(this.map);
                },

                requestLocation() {
                    this.gettingLocation = true;
                    this.locationFound = false;

                    if (!navigator.geolocation) {
                        alert("Geolocation tidak didukung di browser ini.");
                        this.gettingLocation = false;
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.latitude = position.coords.latitude;
                            this.longitude = position.coords.longitude;
                            this.locationFound = true;
                            this.gettingLocation = false;
                            
                            this.updateMapMarker();
                        },
                        (error) => {
                            console.error(error);
                            this.gettingLocation = false;
                            alert("Gagal mendapatkan lokasi. Pastikan izin lokasi (GPS) diaktifkan.");
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                },

                updateMapMarker() {
                    if (this.map && this.latitude && this.longitude) {
                        const latLng = [this.latitude, this.longitude];
                        this.map.setView(latLng, 18);
                        
                        if (this.marker) {
                            this.marker.setLatLng(latLng);
                        } else {
                            this.marker = L.marker(latLng).addTo(this.map);
                        }
                    }
                },

                processGpsScan() {
                    if (!this.manualNis) return;
                    if (!this.locationFound) {
                        alert("Lokasi belum ditemukan, mohon tunggu sebentar.");
                        return;
                    }

                    this.loading = true;

                    fetch(`{{ route('gps-attendance.process') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ 
                            uid: this.manualNis,
                            latitude: this.latitude,
                            longitude: this.longitude
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.loading = false;
                        
                        // Map status for UI
                        if (data.status === 'present') data.badgeText = 'Berhasil Masuk';
                        else if (data.status === 'late') data.badgeText = 'Masuk (Terlambat)';
                        else if (data.status === 'success') data.badgeText = 'Berhasil Pulang';
                        else if (data.status === 'error') data.badgeText = 'Gagal';
                        else if (data.status === 'warning') data.badgeText = 'Perhatian';

                        this.showModal(data);
                        this.manualNis = ''; // Reset
                    })
                    .catch(err => {
                        console.error(err);
                        this.loading = false;
                        this.showModal({
                            status: 'error',
                            badgeText: 'Koneksi Error',
                            message: 'Terjadi kesalahan saat memproses data. Coba lagi.'
                        });
                    });
                },

                showModal(data) {
                    if (this.modal.timer) clearTimeout(this.modal.timer);
                    if (this.modal.progressTimer) clearInterval(this.modal.progressTimer);
                    
                    this.modal.data = data;
                    this.modal.show = true;
                    this.modal.closing = false;
                    this.modal.progress = 100;
                    
                    const duration = 4000;
                    const interval = 20;
                    const step = 100 / (duration / interval);
                    
                    this.modal.progressTimer = setInterval(() => {
                        this.modal.progress = Math.max(0, this.modal.progress - step);
                    }, interval);

                    this.modal.timer = setTimeout(() => {
                        this.closeModal();
                    }, duration);
                },

                closeModal() {
                    this.modal.closing = true;
                    if (this.modal.progressTimer) clearInterval(this.modal.progressTimer);
                    setTimeout(() => {
                        this.modal.show = false;
                        this.modal.data = {};
                    }, 300);
                }
            }
        }
    </script>
</body>
</html>
