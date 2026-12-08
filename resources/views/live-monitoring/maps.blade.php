<x-layouts.monitor>
    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        @keyframes lm-marker-pop {
            0% { opacity: 0; transform: translateY(-8px) scale(.6); }
            100% { opacity: 1; transform: none; }
        }
        .lm-marker-pop { animation: lm-marker-pop .45s cubic-bezier(.22,1,.36,1) both; }
        .lm-pulse-ring { animation: lm-pulse 1.8s ease-out infinite; }
        @keyframes lm-pulse {
            0% { transform: scale(.6); opacity: .8; }
            100% { transform: scale(1.8); opacity: 0; }
        }
        .leaflet-container { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @endpush

    <div class="p-2.5 sm:px-6 sm:py-5 w-full max-w-7xl mx-auto" x-data="liveMaps({{ Js::from($initial) }})">

        {{-- ════ HEADER ════ --}}
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <a href="{{ route('live-monitoring.index') }}" class="w-9 h-9 bg-white rounded-xl flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-teal-600 hover:border-teal-200 transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h2 class="text-xl font-black text-gray-900 tracking-tight leading-tight">Monitoring Maps</h2>
                    <p class="text-[11px] font-bold text-gray-400">Presensi GPS Siswa · Hari Ini</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button @click="toggleFullscreen" class="w-9 h-9 bg-white rounded-xl flex items-center justify-center shadow-sm border border-gray-100 text-gray-500 hover:text-teal-600 hover:border-teal-200 transition-colors" :title="isFullscreen ? 'Keluar layar penuh' : 'Layar penuh'">
                    <svg x-show="!isFullscreen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                    <svg x-show="isFullscreen" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9V4.5M9 9H4.5M9 9L4 4m11 5V4.5M15 9h4.5M15 9l5-5M9 15v4.5M9 15H4.5M9 15l-5 5m11-5v4.5m0-4.5h4.5M15 15l5 5"/></svg>
                </button>
                <div class="flex items-center gap-1.5 px-3 py-2 bg-white rounded-xl shadow-sm border border-gray-100 shrink-0">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75 lm-pulse-ring"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-[11px] font-black text-gray-600 tabular-nums" x-text="total + ' titik'"></span>
                </div>
            </div>
        </div>

        {{-- ════ CLOCK ════ --}}
        <div class="bg-gradient-to-br from-[#0F4C5C] to-[#136F7A] rounded-3xl px-5 py-4 text-white shadow-lg shadow-teal-900/20 mb-5 flex items-center justify-between">
            <div>
                <div class="text-[10px] font-black uppercase tracking-widest text-teal-100/70 mb-0.5">Waktu Server</div>
                <div class="text-2xl font-black font-mono tabular-nums leading-none" x-text="clock"></div>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-black uppercase tracking-widest text-teal-100/70 mb-0.5">Tanggal</div>
                <div class="text-sm font-black" x-text="dateStr"></div>
            </div>
        </div>

        {{-- ════ PETA ════ --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-3 mb-4">
            <div id="lm-map" class="w-full h-[340px] md:h-[420px] rounded-2xl z-0"></div>
            <div class="flex flex-wrap items-center gap-3 mt-3 px-2">
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-gray-500">
                    <span class="w-3 h-3 rounded-full border-2 border-teal-500/40 bg-teal-100/60 inline-block"></span>
                    Area Presensi
                </div>
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-gray-500">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                    Hadir
                </div>
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-gray-500">
                    <span class="w-2.5 h-2.5 rounded-full bg-orange-500 inline-block"></span>
                    Terlambat
                </div>
                <div class="ml-auto text-[10px] font-bold text-gray-400" x-text="isLive ? 'Live' : 'Menghubungkan...'"></div>
            </div>
        </div>

        {{-- ════ DAFTAR TITIK GPS ════ --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-4 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-50 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-4 bg-blue-500 rounded-full"></div>
                    <h3 class="text-sm font-black text-gray-900 tracking-tight">Siswa Presensi GPS</h3>
                </div>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider tabular-nums" x-text="markers.length + ' siswa'"></span>
            </div>

            <div class="divide-y divide-gray-50 max-h-[380px] overflow-y-auto sidebar-scrollbar">
                <template x-for="m in markers" :key="m.id">
                    <div class="flex items-center gap-3 px-4 py-3 lm-marker-pop hover:bg-gray-50/60 transition-colors">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-black shrink-0"
                            :class="m.status === 'late' ? 'bg-orange-50 text-orange-600' : 'bg-emerald-50 text-emerald-600'">
                            <span x-text="m.name.charAt(0)"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-gray-800 truncate" x-text="m.name"></div>
                            <div class="text-[10px] text-gray-400 font-medium" x-text="m.class_name + ' · NIS ' + m.nis"></div>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg"
                                :class="m.status === 'late' ? 'bg-orange-50 text-orange-600' : 'bg-emerald-50 text-emerald-600'"
                                x-text="m.badge"></span>
                            <span class="text-[10px] font-mono text-gray-300" x-text="m.time"></span>
                        </div>
                    </div>
                </template>
                <div x-show="markers.length === 0" class="flex flex-col items-center py-10 text-gray-200">
                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="text-sm font-bold text-gray-300">Belum ada presensi GPS hari ini</p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        function liveMaps(initial) {
            return {
                locations: [],
                markers: [],
                total: 0,
                clock: '--:--:--',
                dateStr: '',
                isLive: false,
                isFullscreen: false,
                map: null,
                _layerGroup: null,
                _poll: null,
                _timer: null,

                init() {
                    this.applyData(initial);
                    this.updateClock();
                    this._timer = setInterval(() => this.updateClock(), 1000);
                    this._poll = setInterval(() => this.refresh(), 2000);
                    this.initMap();
                    document.addEventListener('fullscreenchange', () => {
                        this.isFullscreen = !!document.fullscreenElement;
                    });
                },

                destroy() {
                    clearInterval(this._timer);
                    clearInterval(this._poll);
                },

                toggleFullscreen() {
                    if (document.fullscreenElement) {
                        document.exitFullscreen();
                    } else {
                        document.documentElement.requestFullscreen();
                    }
                },

                initMap() {
                    const first = this.locations[0];
                    this.map = L.map('lm-map').setView(
                        first ? [first.latitude, first.longitude] : [-6.7006, 108.5340],
                        first ? 16 : 12
                    );
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(this.map);
                    this._layerGroup = L.layerGroup().addTo(this.map);
                    this.renderLayers();
                },

                renderLayers() {
                    if (!this._layerGroup) return;
                    this._layerGroup.clearLayers();

                    this.locations.forEach(loc => {
                        L.circle([loc.latitude, loc.longitude], {
                            radius: loc.radius_meters || 100,
                            color: '#14b8a6',
                            weight: 2,
                            fillColor: '#14b8a6',
                            fillOpacity: 0.12
                        }).addTo(this._layerGroup).bindPopup(
                            `<b>${loc.name}</b><br><span style="font-size:11px">${loc.address || ''}</span>`
                        );
                    });

                    this.markers.forEach(m => {
                        const color = m.status === 'late' ? '#f97316' : '#10b981';
                        const icon = L.divIcon({
                            className: '',
                            html: `<div style="position:relative;width:26px;height:26px">
                                       <div style="position:absolute;inset:0;border-radius:9999px;background:${color}55;animation:lm-pulse 1.8s ease-out infinite;"></div>
                                       <div style="position:absolute;inset:4px;border-radius:9999px;background:${color};border:2px solid #fff;box-shadow:0 1px 4px rgba(0,0,0,.3);"></div>
                                   </div>`,
                            iconSize: [26, 26],
                            iconAnchor: [13, 13]
                        });
                        L.marker([m.latitude, m.longitude], { icon })
                            .addTo(this._layerGroup)
                            .bindPopup(
                                `<b>${m.name}</b><br><span style="font-size:11px">${m.class_name} · NIS ${m.nis}</span><br><span style="font-size:11px;color:#10b981">${m.badge} ${m.time}</span>`
                            );
                    });
                },

                applyData(data) {
                    if (!data) return;
                    this.locations = data.locations || [];
                    this.markers = data.markers || [];
                    this.total = data.total ?? this.markers.length;
                    if (this.map) this.renderLayers();
                },

                async refresh() {
                    try {
                        const res = await fetch('{{ route("live-monitoring.maps-data") }}');
                        const data = await res.json();
                        this.applyData(data);
                        this.isLive = true;
                    } catch (e) {
                        this.isLive = false;
                        console.warn('Live maps fetch gagal:', e);
                    }
                },

                updateClock() {
                    const now = new Date();
                    const p = n => String(n).padStart(2, '0');
                    this.clock = `${p(now.getHours())}:${p(now.getMinutes())}:${p(now.getSeconds())}`;
                    this.dateStr = now.toLocaleDateString('id-ID', {
                        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
                    });
                }
            };
        }
    </script>
    @endpush
</x-layouts.monitor>
