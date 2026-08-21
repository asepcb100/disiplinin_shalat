<div class="space-y-8">
    
    <!-- Section 1 -->
    <section class="space-y-4">
                <h2 id="gambaran-umum" class="text-lg font-bold text-gray-900 tracking-tight">1. Gambaran Umum Sistem</h2>
        <p>
            <strong>Disiplin.in v2.0</strong> adalah Sistem Informasi Terpadu yang dirancang khusus untuk memodernisasi pemantauan kedisiplinan, rekapitulasi absensi gerbang berbasis RFID, pengelolaan jadwal pelajaran, serta pencatatan kunjungan rumah (<em>home visit</em>) di sekolah.
        </p>
        <p>
            Sistem ini menghubungkan <strong>Administrator</strong>, <strong>Guru &amp; Staf</strong>, <strong>Siswa</strong>, dan <strong>Orang Tua / Wali</strong> dalam satu ekosistem digital yang transparan, real-time, dan mudah diakses dari perangkat apa pun (desktop, tablet, maupun ponsel pintar).
        </p>

        <!-- Alert Note -->
        <div class="p-4 rounded-2xl bg-blue-50/80 border-l-4 border-blue-500 text-blue-900 my-6">
            <div class="flex items-center gap-2 font-black text-xs uppercase tracking-wider mb-1">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Tujuan Utama Disiplin.in</span>
            </div>
                <p class="text-[13px] font-medium leading-relaxed">
                Menciptakan budaya sekolah yang tertib dan disiplin melalui keterbukaan informasi, kecepatan deteksi kehadiran siswa, dan otomatisasi administrasi bimbingan konseling (BK).
            </p>
        </div>
    </section>

    <!-- Section 2 -->
    <section class="space-y-4">
                <h2 id="arsitektur-teknologi" class="text-lg font-bold text-gray-900 tracking-tight">2. Arsitektur &amp; Teknologi</h2>
        <p>
            Disiplin.in dibangun di atas fondasi teknologi web mutakhir untuk menjamin keandalan, keamanan data, serta kecepatan pemrosesan ribuan transaksi absensi setiap harinya:
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-6">
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-black text-xs text-[#136F7A] uppercase tracking-wider">Backend Framework</div>
                <div class="font-bold text-sm text-gray-800">Laravel 13 (PHP 8.4)</div>
                <p class="text-xs text-gray-500">Menangani logika bisnis, rute API RFID, autentikasi multi-user, dan pengamanan transaksi database.</p>
            </div>
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-black text-xs text-[#136F7A] uppercase tracking-wider">Frontend Engine</div>
                <div class="font-bold text-sm text-gray-800">Tailwind CSS &amp; Alpine.js</div>
                <p class="text-xs text-gray-500">Menyajikan antarmuka super responsif, animasi mikro interaktif, dan navigasi yang sangat ringan.</p>
            </div>
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-black text-xs text-[#136F7A] uppercase tracking-wider">Hardware Integration</div>
                <div class="font-bold text-sm text-gray-800">RFID Gate Scanner (13.56MHz)</div>
                <p class="text-xs text-gray-500">Pembaca kartu chip otomatis yang terhubung langsung melalui endpoint WebSocket / REST API berkecepatan tinggi.</p>
            </div>
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-black text-xs text-[#136F7A] uppercase tracking-wider">Database Engine</div>
                <div class="font-bold text-sm text-gray-800">MySQL Relational DB</div>
                <p class="text-xs text-gray-500">Menyimpan jutaan rekam jejak absensi, poin pelanggaran, riwayat pembinaan, dan relasi data akademik.</p>
            </div>
        </div>
    </section>

    <!-- Section 3 -->
    <section class="space-y-4">
                <h2 id="peran-pengguna" class="text-lg font-bold text-gray-900 tracking-tight">3. Hak Akses &amp; Peran Pengguna</h2>
        <p>
            Sistem membagi hak akses ke dalam beberapa level otoritas untuk menjaga privasi data sekolah:
        </p>

    <div class="overflow-x-auto border border-gray-100 rounded-2xl my-4">
        <table class="w-full text-left border-collapse text-[13px]">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-400 uppercase font-black tracking-wider">
                    <th class="py-3 px-4">Peran (Role)</th>
                    <th class="py-3 px-4">Hak Akses Utama</th>
                    <th class="py-3 px-4">Metode Login</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 font-medium text-gray-600">
                <tr>
                    <td class="py-3.5 px-4 font-black text-gray-900">Administrator</td>
                    <td class="py-3.5 px-4">Kelola data master guru, siswa, kelas, chip RFID, kategori pelanggaran, dan aturan jam absensi.</td>
                    <td class="py-3.5 px-4"><span class="bg-teal-50 text-teal-700 px-2 py-0.5 rounded font-bold">Email &amp; Password</span></td>
                </tr>
                <tr>
                    <td class="py-3.5 px-4 font-black text-gray-900">Guru / Staf / BK</td>
                    <td class="py-3.5 px-4">Mencatat pelanggaran siswa, menginput kunjungan rumah (home visit), melihat rekap absensi kelas, dan jadwal mengajar.</td>
                    <td class="py-3.5 px-4"><span class="bg-teal-50 text-teal-700 px-2 py-0.5 rounded font-bold">Email &amp; Password</span></td>
                </tr>
                <tr>
                    <td class="py-3.5 px-4 font-black text-gray-900">Siswa</td>
                    <td class="py-3.5 px-4">Melihat riwayat absensi pribadi, cek sisa poin pelanggaran, surat peringatan (SP), dan jadwal kelas.</td>
                    <td class="py-3.5 px-4"><span class="bg-orange-50 text-orange-600 px-2 py-0.5 rounded font-bold">NISN &amp; Tgl Lahir</span></td>
                </tr>
                <tr>
                    <td class="py-3.5 px-4 font-black text-gray-900">Publik / Orang Tua</td>
                    <td class="py-3.5 px-4">Akses portal transparansi untuk memantau jadwal pelajaran aktif, rekap absensi umum, dan data pelanggaran sekolah.</td>
                    <td class="py-3.5 px-4"><span class="bg-gray-100 text-gray-500 px-2 py-0.5 rounded font-bold">Tanpa Login</span></td>
                </tr>
            </tbody>
        </table>
    </div>
    </section>

    <!-- Section 4 -->
    <section class="space-y-4">
                <h2 id="langkah-selanjutnya" class="text-lg font-bold text-gray-900 tracking-tight">4. Langkah Selanjutnya</h2>
        <p>
            Siap untuk menggunakan Disiplin.in? Silakan lanjutkan ke modul panduan berikutnya untuk mempelajari cara login dan menavigasi dasbor portal dengan cepat:
        </p>
        <ul class="list-disc list-inside space-y-2 text-sm font-bold text-teal-600">
            <li><a href="{{ route('public.docs', 'getting-started') }}" class="hover:underline">Panduan Memulai &amp; Cara Login Portal &rarr;</a></li>
            <li><a href="{{ route('public.docs', 'rfid-attendance') }}" class="hover:underline">Mempelajari Sistem Absensi Gate RFID &rarr;</a></li>
        </ul>
    </section>

</div>
