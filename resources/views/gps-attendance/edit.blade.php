<x-app-layout>
    @push('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #osm-map { height: 400px; width: 100%; border-radius: 1rem; }
    </style>
    @endpush

    <div class="px-4 md:px-6 py-5 flex flex-col gap-5" x-data="gpsLocationEdit()">
        <!-- Header -->
        <div class="flex items-center gap-3">
            <a href="{{ route('gps-attendance.locations.index') }}" class="w-9 h-9 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl flex items-center justify-center transition-colors shadow-sm">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-xl font-black text-[#0F4C5C] tracking-tight">Edit Titik Lokasi GPS</h1>
                <p class="text-xs text-gray-400 font-medium mt-0.5">Perbarui area koordinat dan jangkauan geo-fence</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Details (Left Column) -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-4">
                <form action="{{ route('gps-attendance.locations.update', $location->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Google Maps Link (Top) -->
                    <div class="bg-teal-50 border border-teal-100 rounded-2xl p-4 space-y-3">
                        <label class="block text-xs font-black uppercase tracking-wider text-teal-700 mb-1 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>
                            Dari Link Google Maps (Otomatis)
                        </label>
                        <div class="flex gap-2">
                            <input type="url" x-model="googleMapsLink" placeholder="Paste link Google Maps (goo.gl/...)"
                                class="flex-1 text-xs font-bold border-teal-200 focus:border-teal-500 focus:ring-teal-500 rounded-xl px-4 py-3 bg-white text-gray-800">
                            <button type="button" @click="parseGoogleMapsLink()" :disabled="searching"
                                class="flex-shrink-0 flex items-center gap-1.5 px-4 py-3 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all duration-200 disabled:opacity-50">
                                <template x-if="searching">
                                    <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                </template>
                                <template x-if="!searching">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </template>
                                <span>Cek Link</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nama Lokasi / Gerbang</label>
                        <input type="text" name="name" required value="{{ old('name', $location->name) }}" placeholder="Contoh: Gerbang Utama" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-800">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Alamat / Keterangan</label>
                        <textarea name="address" required rows="3" placeholder="Jl. Pendidikan No. 1..." class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-800" x-model="address"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Latitude</label>
                            <input type="text" id="latitude" name="latitude" x-model="latitude" @input="updateMarkerFromInputs()" required placeholder="-6.2088000" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono text-xs font-bold text-gray-800">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Longitude</label>
                            <input type="text" id="longitude" name="longitude" x-model="longitude" @input="updateMarkerFromInputs()" required placeholder="106.8456000" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 font-mono text-xs font-bold text-gray-800">
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-2">
                        <div class="flex-1">
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Radius Geo-Fence (Meter)</label>
                            <input type="number" name="radius_meters" x-model="radius" @input="updateCircle()" required min="10" max="5000" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-800">
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ $location->is_active ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-teal-600"></div>
                                <span class="ml-3 text-xs font-bold text-gray-700">Aktif</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                        <a href="{{ route('gps-attendance.locations.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold rounded-xl transition-colors text-center">Batal</a>
                        <button type="submit" class="px-5 py-2.5 bg-[#136F7A] hover:bg-[#0F4C5C] text-white text-xs font-bold rounded-xl shadow-sm transition-colors">Perbarui Lokasi</button>
                    </div>
                </form>
            </div>

            <!-- Map Picker (Right Column) -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-gray-100 shadow-sm p-6 flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tentukan Titik Koordinat</label>
                    <button type="button" @click="useCurrentLocation()" class="px-3 py-1.5 bg-teal-50 hover:bg-teal-100 text-teal-700 text-xs font-black rounded-xl transition-colors flex items-center gap-1.5 self-start sm:self-auto">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Gunakan Lokasi Saya
                    </button>
                </div>

                <!-- Geocoding Search Bar -->
                <div class="flex gap-2">
                    <input type="text" x-model="searchQuery" @keydown.enter.prevent="searchLocation()" placeholder="Cari alamat, nama gedung, atau kota..." class="flex-1 px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 text-xs font-bold text-gray-800">
                    <button type="button" @click="searchLocation()" :disabled="searching" class="px-4 py-2.5 bg-gray-800 hover:bg-gray-900 disabled:bg-gray-400 text-white text-xs font-bold rounded-xl shadow-sm transition-colors flex items-center gap-2">
                        <template x-if="searching">
                            <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </template>
                        Cari
                    </button>
                </div>

                <!-- Search Results Dropdown -->
                <div x-show="searchResults.length > 0" class="border border-gray-100 rounded-2xl bg-gray-50 p-2 max-h-40 overflow-y-auto space-y-1" x-cloak>
                    <template x-for="(res, idx) in searchResults" :key="idx">
                        <button type="button" @click="selectSearchResult(res)" class="w-full text-left px-3 py-2 text-xs hover:bg-white rounded-lg transition-colors font-medium text-gray-700 truncate block" x-text="res.display_name"></button>
                    </template>
                </div>

                <div class="relative w-full rounded-2xl overflow-hidden shadow-inner border border-gray-100">
                    <div id="osm-map"></div>
                </div>
                <p class="text-[10px] text-gray-400">Klik di mana saja pada peta atau geser marker merah untuk menentukan koordinat dan radius geo-fence presensi.</p>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        function gpsLocationEdit() {
            return {
                latitude: '{{ $location->latitude }}',
                longitude: '{{ $location->longitude }}',
                radius: {{ $location->radius_meters }},
                address: `{!! addslashes($location->address) !!}`,
                googleMapsLink: '',
                map: null,
                marker: null,
                circle: null,
                searchQuery: '',
                searchResults: [],
                searching: false,

                init() {
                    this.$nextTick(() => {
                        this.initMap();
                    });
                },

                handleParsedLocation(lat, lng) {
                    this.latitude = parseFloat(lat).toFixed(7);
                    this.longitude = parseFloat(lng).toFixed(7);
                    this.updateMarkerFromInputs();
                    this.reverseGeocode(this.latitude, this.longitude);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Lokasi Ditemukan!',
                            text: 'Silakan cek nama lokasi dan alamat di bawah.',
                            icon: 'success',
                            confirmButtonText: 'Oke',
                            confirmButtonColor: '#0F4C5C',
                            customClass: {
                                popup: 'rounded-3xl',
                                confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-sm'
                            }
                        });
                    } else {
                        alert('Lokasi Ditemukan! Silakan cek nama lokasi dan alamat.');
                    }
                },

                parseGoogleMapsLink() {
                    const url = this.googleMapsLink.trim();
                    if (!url) return;

                    // 1. Check direct coordinates format: "-6.12345, 106.12345"
                    let match = url.match(/^(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)$/);
                    if (match) {
                        this.handleParsedLocation(match[1], match[2]);
                        return;
                    }

                    // 2. Check standard @latitude,longitude format
                    match = url.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
                    if (match) {
                        this.handleParsedLocation(match[1], match[2]);
                        return;
                    }

                    // 3. Check query param q=latitude,longitude format
                    match = url.match(/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/);
                    if (match) {
                        this.handleParsedLocation(match[1], match[2]);
                        return;
                    }

                    // 4. Check ll=latitude,longitude format
                    match = url.match(/[?&]ll=(-?\d+\.\d+),(-?\d+\.\d+)/);
                    if (match) {
                        this.handleParsedLocation(match[1], match[2]);
                        return;
                    }

                    // 5. Check if it's a short URL (maps.app.goo.gl)
                    if (url.includes('maps.app.goo.gl') || url.includes('goo.gl/maps')) {
                        this.searching = true;
                        fetch(`{{ route('gps-attendance.locations.geocode') }}?shorturl=${encodeURIComponent(url)}`)
                            .then(res => res.json())
                            .then(data => {
                                const finalUrl = data.url;
                                if (finalUrl) {
                                    let shortMatch = finalUrl.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/) || finalUrl.match(/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/) || finalUrl.match(/center=(-?\d+\.\d+),(-?\d+\.\d+)/) || finalUrl.match(/ll=(-?\d+\.\d+),(-?\d+\.\d+)/);
                                    if (shortMatch) {
                                        this.handleParsedLocation(shortMatch[1], shortMatch[2]);
                                    } else {
                                        if (typeof Swal !== 'undefined') {
                                            Swal.fire('Gagal!', 'Tidak dapat menemukan koordinat dari link tersebut.', 'error');
                                        }
                                    }
                                }
                            })
                            .catch(err => {
                                console.error("Error parsing shortlink: ", err);
                            })
                            .finally(() => {
                                this.searching = false;
                            });
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Format Link Tidak Dikenal', 'Pastikan memasukkan link Google Maps yang valid atau koordinat latitude, longitude.', 'warning');
                        }
                    }
                },

                initMap() {
                    const lat = parseFloat(this.latitude);
                    const lng = parseFloat(this.longitude);

                    this.map = L.map('osm-map').setView([lat, lng], 17);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(this.map);

                    this.marker = L.marker([lat, lng], { draggable: true }).addTo(this.map);
                    this.circle = L.circle([lat, lng], {
                        radius: parseInt(this.radius) || 100,
                        color: '#136F7A',
                        fillColor: '#136F7A',
                        fillOpacity: 0.2
                    }).addTo(this.map);

                    // Marker drag event
                    this.marker.on('dragend', (e) => {
                        const pos = e.target.getLatLng();
                        this.latitude = pos.lat.toFixed(7);
                        this.longitude = pos.lng.toFixed(7);
                        this.updateCircle();
                        this.reverseGeocode(pos.lat, pos.lng);
                    });

                    // Map click event
                    this.map.on('click', (e) => {
                        this.latitude = e.latlng.lat.toFixed(7);
                        this.longitude = e.latlng.lng.toFixed(7);
                        this.marker.setLatLng(e.latlng);
                        this.updateCircle();
                        this.reverseGeocode(e.latlng.lat, e.latlng.lng);
                    });
                },

                updateCircle() {
                    if (this.marker && this.circle) {
                        const pos = this.marker.getLatLng();
                        const rad = parseInt(this.radius) || 100;
                        this.circle.setLatLng(pos);
                        this.circle.setRadius(rad);
                    }
                },

                updateMarkerFromInputs() {
                    const lat = parseFloat(this.latitude);
                    const lng = parseFloat(this.longitude);
                    if (!isNaN(lat) && !isNaN(lng) && this.marker && this.map) {
                        const newLatLng = new L.LatLng(lat, lng);
                        this.marker.setLatLng(newLatLng);
                        this.map.setView(newLatLng, this.map.getZoom());
                        this.updateCircle();
                    }
                },

                useCurrentLocation() {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition((position) => {
                            this.latitude = position.coords.latitude.toFixed(7);
                            this.longitude = position.coords.longitude.toFixed(7);
                            this.updateMarkerFromInputs();
                            this.reverseGeocode(position.coords.latitude, position.coords.longitude);
                        }, (error) => {
                            alert("Gagal mengambil lokasi saat ini. Pastikan izin lokasi aktif.");
                        });
                    } else {
                        alert("Geolocation tidak didukung oleh browser Anda.");
                    }
                },

                async searchLocation() {
                    if (!this.searchQuery.trim()) return;
                    this.searching = true;
                    this.searchResults = [];
                    try {
                        const res = await fetch(`{{ route('gps-attendance.locations.geocode') }}?q=${encodeURIComponent(this.searchQuery)}`);
                        this.searchResults = await res.json();
                    } catch (e) {
                        console.error("Geocoding error: ", e);
                    } finally {
                        this.searching = false;
                    }
                },

                selectSearchResult(res) {
                    const lat = parseFloat(res.lat);
                    const lng = parseFloat(res.lon);
                    this.latitude = lat.toFixed(7);
                    this.longitude = lng.toFixed(7);
                    this.address = res.display_name;
                    this.searchResults = [];
                    this.searchQuery = '';

                    if (this.marker && this.map) {
                        const newLatLng = new L.LatLng(lat, lng);
                        this.marker.setLatLng(newLatLng);
                        this.map.setView(newLatLng, 17);
                        this.updateCircle();
                    }
                },

                async reverseGeocode(lat, lng) {
                    try {
                        const res = await fetch(`{{ route('gps-attendance.locations.geocode') }}?lat=${lat}&lon=${lng}`);
                        const data = await res.json();
                        if (data && data.display_name) {
                            this.address = data.display_name;
                        }
                    } catch (e) {
                        console.error("Reverse geocoding error: ", e);
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
