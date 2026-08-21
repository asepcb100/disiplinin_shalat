<x-app-layout>
    @push('styles')
    <style>
        .list-enter-active, .list-leave-active { transition: all 0.5s ease; }
        .list-enter-from { opacity: 0; transform: translateY(-30px); }
        .list-leave-to { opacity: 0; transform: translateY(30px); }
        .log-card { transition: all 0.3s ease; }
        /* Hide navbar/sidebar for pure dashboard feel */
        nav, aside { display: none !important; }
        main { padding: 0 !important; margin: 0 !important; }
    </style>
    @endpush

    <div x-data="liveMonitoring()" x-init="init()" class="min-h-screen bg-gray-50 flex flex-col pt-4 pb-6 px-6 relative overflow-hidden w-full h-full">
        
        <!-- Header -->
        <header class="flex justify-between items-center bg-white rounded-3xl shadow-sm px-8 py-5 mb-6 border border-gray-100 relative z-10 w-full">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center border border-emerald-100">
                    <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <div>
                    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Live Monitoring Presensi</h1>
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mt-1">Pemantauan Kehadiran Siswa Realtime</p>
                </div>
            </div>
            
            <div class="text-right">
                <div class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1" x-text="currentDate"></div>
                <div class="text-4xl font-black text-[#0F4C5C] font-mono tracking-tight" x-text="currentTime">00:00:00</div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-4 gap-6 mb-6 relative z-10 w-full">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-1">Total Siswa</div>
                    <div class="text-4xl font-black text-gray-900 leading-none" x-text="stats.total">0</div>
                </div>
            </div>
            
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-1">Hadir</div>
                    <div class="text-4xl font-black text-emerald-600 leading-none" x-text="stats.present">0</div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-1">Terlambat</div>
                    <div class="text-4xl font-black text-orange-500 leading-none" x-text="stats.late">0</div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-1">Sisa / Belum Hadir</div>
                    <div class="text-4xl font-black text-gray-600 leading-none" x-text="stats.absent">0</div>
                </div>
            </div>
        </div>

        <!-- Latest Logs -->
        <div class="flex-1 bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex flex-col relative z-10 overflow-hidden w-full">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                    <h2 class="text-lg font-black text-gray-900 uppercase tracking-wider">Aktivitas Terakhir Realtime</h2>
                </div>
                <div class="text-sm font-bold text-gray-400 flex items-center gap-2">
                    <span x-show="loading" class="animate-pulse">Memperbarui...</span>
                    <span x-show="!loading" class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span x-show="!loading">Terkoneksi</span>
                </div>
            </div>

            <div class="flex-1 overflow-hidden relative w-full">
                <div class="absolute inset-0 overflow-y-auto pr-4 space-y-4" style="scrollbar-width: none;">
                    
                    <template x-for="log in logs" :key="log.id">
                        <div class="log-card flex items-center justify-between p-5 bg-gray-50/50 border border-gray-100 rounded-2xl"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-4"
                            x-transition:enter-end="opacity-100 translate-y-0">
                            
                            <div class="flex items-center gap-5">
                                <template x-if="log.photo">
                                    <img :src="log.photo" class="w-14 h-14 rounded-full object-cover border border-gray-200 shadow-sm">
                                </template>
                                <template x-if="!log.photo">
                                    <div class="w-14 h-14 rounded-full bg-indigo-50 text-indigo-500 flex items-center justify-center font-black text-xl shrink-0" x-text="log.name.charAt(0)"></div>
                                </template>
                                
                                <div>
                                    <h3 class="text-xl font-black text-gray-900 leading-tight mb-1" x-text="log.name"></h3>
                                    <div class="flex items-center gap-3 text-sm font-bold text-gray-500">
                                        <span class="bg-gray-200 text-gray-600 px-2.5 py-0.5 rounded-lg text-xs" x-text="log.class_name"></span>
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span x-text="log.method"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-6">
                                <!-- Badge -->
                                <span :class="{
                                    'bg-emerald-100 text-emerald-700': log.color === 'emerald',
                                    'bg-orange-100 text-orange-700': log.color === 'orange',
                                    'bg-blue-100 text-blue-700': log.color === 'blue',
                                    'bg-yellow-100 text-yellow-700': log.color === 'yellow',
                                    'bg-red-100 text-red-700': log.color === 'red',
                                    'bg-gray-100 text-gray-700': log.color === 'gray'
                                }" class="px-4 py-2 rounded-xl text-sm font-black uppercase tracking-widest whitespace-nowrap" x-text="log.badge"></span>
                                
                                <!-- Time -->
                                <div class="text-3xl font-black text-gray-800 font-mono tracking-tight" x-text="log.time"></div>
                            </div>
                        </div>
                    </template>
                    
                    <template x-if="logs.length === 0 && !loading">
                        <div class="text-center py-12 text-gray-400 font-bold">
                            Belum ada aktivitas absensi hari ini.
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Pattern -->
    <div class="fixed inset-0 z-0 pointer-events-none opacity-5">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="grid-pattern" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1.5" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid-pattern)" />
        </svg>
    </div>

    @push('scripts')
    <script>
        function liveMonitoring() {
            return {
                currentTime: '00:00:00',
                currentDate: '',
                stats: {
                    total: 0,
                    present: 0,
                    late: 0,
                    absent: 0
                },
                logs: [],
                loading: true,

                init() {
                    this.updateClock();
                    setInterval(() => this.updateClock(), 1000);
                    
                    this.fetchData();
                    setInterval(() => this.fetchData(), 3000); // Polling setiap 3 detik
                },

                updateClock() {
                    const now = new Date();
                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    const seconds = String(now.getSeconds()).padStart(2, '0');
                    this.currentTime = `${hours}:${minutes}:${seconds}`;

                    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    this.currentDate = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
                },

                fetchData() {
                    fetch('{{ route('live-monitoring.data') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        this.stats = data.stats;
                        
                        // Perbandingan data baru vs lama untuk Alpine x-transition
                        if (JSON.stringify(this.logs) !== JSON.stringify(data.logs)) {
                            this.logs = data.logs;
                        }
                    })
                    .catch(error => console.error('Error fetching data:', error))
                    .finally(() => {
                        this.loading = false;
                    });
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
