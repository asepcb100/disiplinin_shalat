<div class="space-y-8">

    <!-- Section 1 -->
    <section class="space-y-4">
        <h2 id="filosofi-transparansi-publik" class="text-lg font-bold text-gray-900 tracking-tight">1. Filosofi Transparansi Publik</h2>
        <p>
            Salah satu keunggulan terbesar dari <strong>Disiplin.in v2.0</strong> adalah penyediaan layanan publik terbuka tanpa memerlukan proses pendaftaran atau login bagi masyarakat umum dan orang tua/wali siswa.
        </p>
        <p>
            Dengan semangat keterbukaan informasi publik dan peningkatan kedisiplinan sekolah, kami membuka 4 portal informasi interaktif yang dapat diakses dari mana saja dan kapan saja.
        </p>
    </section>

    <!-- Section 2 -->
    <section class="space-y-4">
        <h2 id="empat-portal-layanan-publik" class="text-lg font-bold text-gray-900 tracking-tight">2. Empat Portal Layanan Publik</h2>
        <p>
            Berikut adalah uraian dari keempat modul publik yang tersedia di Halaman Utama Disiplin.in:
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-6">
            
            <!-- 1. Jadwal Pelajaran -->
            <a href="{{ route('public.jadwal') }}" class="group p-5 rounded-2xl border border-gray-100 bg-gray-50/40 hover:bg-white hover:border-teal-200 hover:shadow-md transition-all space-y-2 block">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-800 font-bold flex items-center justify-center text-sm">📅</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-teal-600 bg-teal-50 px-2 py-0.5 rounded border border-teal-100">Live Schedule</span>
                </div>
                <div class="font-bold text-[15px] text-gray-800 group-hover:text-[#136F7A] transition-colors">Jadwal Pelajaran Publik</div>
                <p class="text-[13px] text-gray-600 leading-relaxed">Menampilkan jadwal mata pelajaran seluruh kelas, ruangan yang dipakai, dan status jam pelajaran yang sedang berjalan.</p>
            </a>

            <!-- 2. Absensi Siswa -->
            <a href="{{ route('public.absensi') }}" class="group p-5 rounded-2xl border border-gray-100 bg-gray-50/40 hover:bg-white hover:border-orange-200 hover:shadow-md transition-all space-y-2 block">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-orange-100 text-orange-600 font-bold flex items-center justify-center text-sm">🪪</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-orange-600 bg-orange-50 px-2 py-0.5 rounded border border-orange-100">RFID Traffic</span>
                </div>
                <div class="font-bold text-[15px] text-gray-800 group-hover:text-orange-600 transition-colors">Rekap Absensi Siswa</div>
                <p class="text-[13px] text-gray-600 leading-relaxed">Pantau aktivitas kehadiran dan kepulangan siswa yang terekam secara live oleh sensor RFID di gerbang sekolah.</p>
            </a>

            <!-- 3. Data Pelanggaran -->
            <a href="{{ route('public.pelanggaran') }}" class="group p-5 rounded-2xl border border-gray-100 bg-gray-50/40 hover:bg-white hover:border-orange-200 hover:shadow-md transition-all space-y-2 block">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-orange-100 text-orange-600 font-bold flex items-center justify-center text-sm">⚠️</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-orange-600 bg-orange-50 px-2 py-0.5 rounded border border-orange-100">Discipline Points</span>
                </div>
                <div class="font-bold text-[15px] text-gray-800 group-hover:text-orange-600 transition-colors">Transparansi Pelanggaran</div>
                <p class="text-[13px] text-gray-600 leading-relaxed">Menyajikan klasifikasi bobot poin tata tertib dan rekapitulasi penegakan disiplin sekolah demi pembinaan bersama.</p>
            </a>

            <!-- 4. Kunjungan Rumah -->
            <a href="{{ route('public.kunjungan') }}" class="group p-5 rounded-2xl border border-gray-100 bg-gray-50/40 hover:bg-white hover:border-teal-200 hover:shadow-md transition-all space-y-2 block">
                <div class="flex items-center justify-between">
                    <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-800 font-bold flex items-center justify-center text-sm">🏡</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-teal-600 bg-teal-50 px-2 py-0.5 rounded border border-teal-100">Home Visit</span>
                </div>
                <div class="font-bold text-[15px] text-gray-800 group-hover:text-[#136F7A] transition-colors">Rekap Kunjungan Rumah</div>
                <p class="text-[13px] text-gray-600 leading-relaxed">Informasi statistik kegiatan silaturahmi dan bimbingan konseling langsung oleh wali kelas ke kediaman siswa.</p>
            </a>

        </div>
    </section>

    <!-- Section 3 -->
    <section class="space-y-4">
        <h2 id="cara-menggunakan-pencarian-cepat" class="text-lg font-bold text-gray-900 tracking-tight">3. Cara Menggunakan Fitur Live Search</h2>
        <p>
            Di mana pun Anda berada di dalam halaman dokumentasi ini, Anda dapat menekan kombinasi tombol di keyboard:
        </p>

        <div class="p-5 rounded-2xl bg-gray-900 text-white my-4 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xl">
            <div class="space-y-1">
                <div class="text-[13px] font-bold text-teal-400">⚡ Shortcut Pencarian Cepat</div>
                <p class="text-xs text-gray-300">Tekan tombol di bawah ini untuk membuka layar pencarian instan dari seluruh topik:</p>
            </div>
            <div class="flex items-center gap-2 font-bold text-sm shrink-0">
                <kbd class="bg-gray-800 border border-gray-700 px-3 py-1.5 rounded-xl shadow">Ctrl</kbd>
                <span>+</span>
                <kbd class="bg-gray-800 border border-gray-700 px-3 py-1.5 rounded-xl shadow">K</kbd>
                <span class="text-xs text-gray-400 normal-case font-normal ml-1">(atau <kbd class="bg-gray-800 border border-gray-700 px-2 py-1 rounded">Cmd + K</kbd> di Mac)</span>
            </div>
        </div>

        <!-- Alert Tip -->
        <div class="p-4 rounded-2xl bg-blue-50/80 border-l-4 border-blue-500 text-blue-900 my-6">
            <div class="flex items-center gap-2 font-bold text-xs uppercase tracking-wider mb-1">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Akhir dari Panduan</span>
            </div>
            <p class="text-[13px] font-medium leading-relaxed">
                Selamat! Anda telah memahami seluruh fitur dan layanan pada Sistem Informasi Terpadu Disiplin.in v2.0. Jika Anda memiliki pertanyaan tambahan, silakan hubungi tim administrator sekolah Anda.
            </p>
        </div>
    </section>

</div>
