<x-app-layout>
    <div class="p-5 pt-4" x-data="cardSearch()">

        <!-- Header Utama -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Kartu Digital Siswa</h2>
                <p class="text-xs font-bold text-gray-500 mt-0.5">
                    QR Code terintegrasi dengan RFID dan Sistem Kehadiran <span class="text-teal-600 font-black">Disiplin<span class="text-orange-500">.in</span></span>
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('student-cards.create') }}"
                    class="px-5 py-2.5 bg-[#0F4C5C] hover:bg-[#136F7A] text-white rounded-full text-xs font-black transition-all flex items-center gap-2 shadow-md shadow-[#0F4C5C]/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Kartu
                </a>
                <a href="{{ route('students.upload') }}"
                    class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 rounded-full text-xs font-black transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Import Excel
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-2xl mb-6 shadow-sm text-sm font-bold flex items-center gap-3">
                <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl mb-6 shadow-sm text-sm font-bold flex items-center gap-3">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- 4 Summary Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Total Kartu -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Total Kartu</span>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ number_format($totalCards ?? 0, 0, ',', '.') }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight truncate">Semua kartu siswa</span>
                </div>
            </div>

            <!-- Kartu Aktif -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">Kartu Aktif</span>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ number_format($activeCards ?? 0, 0, ',', '.') }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight truncate">Kartu sedang aktif</span>
                </div>
            </div>

            <!-- QR Code Aktif -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">QR Code Aktif</span>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ number_format($activeQrCodes ?? 0, 0, ',', '.') }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight truncate">QR Code terverifikasi</span>
                </div>
            </div>

            <!-- RFID Terhubung -->
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] font-bold text-gray-400 block leading-tight">RFID Terhubung</span>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight leading-snug my-0.5">{{ number_format($connectedRfid ?? 0, 0, ',', '.') }}</h3>
                    <span class="text-[10px] font-medium text-gray-400 block leading-tight truncate">Kartu RFID aktif</span>
                </div>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="flex flex-col md:flex-row gap-3 mb-6">
            <!-- Search Box -->
            <div class="relative flex-1">
                <input type="text" x-model.debounce.500ms="search" placeholder="Cari nama siswa, NIS atau kelas..."
                    class="w-full pl-4 pr-10 py-3 bg-white border border-gray-100 rounded-full text-xs font-bold text-gray-700 shadow-sm placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition-all">
                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Dropdown Filter Kelas -->
            <div class="relative w-full md:w-56 shrink-0">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                </div>
                <select x-model="class_id"
                    class="w-full pl-10 pr-8 py-3 bg-white border border-gray-100 rounded-full text-xs font-bold text-gray-700 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-200 appearance-none cursor-pointer transition-all">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>

            <!-- Dropdown Filter Status -->
            <div class="relative w-full md:w-52 shrink-0">
                <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
                <select x-model="status"
                    class="w-full pl-8 pr-8 py-3 bg-white border border-gray-100 rounded-full text-xs font-bold text-gray-700 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-200 appearance-none cursor-pointer transition-all">
                    <option value="aktif">Status Aktif</option>
                    <option value="">Semua Status</option>
                    <option value="hilang">Hilang</option>
                    <option value="rusak">Rusak</option>
                    <option value="tidak_berlaku">Tidak Berlaku</option>
                </select>
                <div class="absolute inset-y-0 right-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>

        <!-- List Container (Kartu Digital 3 Kartu per Baris) -->
        <div id="card-list-container">
            @include('student-cards.partials.list')
        </div>

    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        function cardSearch() {
            return {
                search: '',
                class_id: '',
                status: 'aktif',
                academic_year_id: '',
                
                init() {
                    this.$watch('search', () => { this.fetchData(); });
                    this.$watch('class_id', () => { this.fetchData(); });
                    this.$watch('status', () => { this.fetchData(); });
                    this.$watch('academic_year_id', () => { this.fetchData(); });
                },
                
                fetchData() {
                    let url = new URL('{{ route('student-cards.index') }}');
                    if (this.search) url.searchParams.append('search', this.search);
                    if (this.class_id) url.searchParams.append('class_id', this.class_id);
                    if (this.status) url.searchParams.append('status', this.status);
                    if (this.academic_year_id) url.searchParams.append('academic_year_id', this.academic_year_id);

                    fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.text())
                        .then(html => {
                            document.getElementById('card-list-container').innerHTML = html;
                        });
                }
            }
        }

        function downloadCardAsImage(cardId, studentName) {
            const cardNode = document.getElementById('digital-card-' + cardId);
            if (!cardNode) return;

            // Render high-res PNG image using html2canvas
            html2canvas(cardNode, {
                scale: 3,
                useCORS: true,
                backgroundColor: null,
                logging: false
            }).then(canvas => {
                const link = document.createElement('a');
                const cleanName = (studentName || 'Kartu_Digital').replace(/[^a-zA-Z0-9]/g, '_');
                link.download = `Kartu_Digital_${cleanName}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            }).catch(err => {
                console.error('Error generating image:', err);
                alert('Gagal mengunduh gambar kartu.');
            });
        }
    </script>
    @endpush
</x-app-layout>
