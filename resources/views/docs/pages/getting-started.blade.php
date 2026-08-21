<div class="space-y-8">

    <!-- Section 1 -->
    <section class="space-y-4">
        <h2 id="cara-mengakses-portal" class="text-lg font-bold text-gray-900 tracking-tight">1. Cara Mengakses Portal</h2>
        <p>
            Portal Disiplin.in berbasis web cloud yang dapat diakses melalui browser standar seperti Google Chrome, Mozilla Firefox, Safari, atau Microsoft Edge.
        </p>
        <p>
            Untuk mulai menggunakan sistem, buka alamat URL resmi sekolah Anda (atau di lingkungan lokal pada <code>http://localhost:8000</code>). Anda akan disambut oleh <strong>Halaman Utama (Landing Page)</strong> yang menampilkan ringkasan fitur, jam aktif, serta tombol login.
        </p>
    </section>

    <!-- Section 2 -->
    <section class="space-y-4">
        <h2 id="panduan-login-guru-staf" class="text-lg font-bold text-gray-900 tracking-tight">2. Login Sebagai Guru / Staf / Admin</h2>
        <p>
            Guru, Staf BK, dan Administrator sekolah masuk menggunakan kredensial akun resmi yang telah didaftarkan oleh Admin Sistem:
        </p>
        
        <ol class="list-decimal list-inside space-y-2.5 text-sm text-gray-700 pl-2">
            <li>Pada Halaman Utama, klik tombol <strong>"Login Guru / Staff"</strong> atau langsung kunjungi menu <code>/login</code>.</li>
            <li>Masukkan <strong>Alamat Email</strong> resmi yang terdaftar (misal: <em>guru@sekolah.sch.id</em>).</li>
            <li>Masukkan <strong>Kata Sandi (Password)</strong> Anda.</li>
            <li>Centang opsi <strong>"Ingat Saya"</strong> jika Anda mengakses dari perangkat pribadi agar sesi tetap aktif.</li>
            <li>Klik tombol <strong>"MASUK SEKARANG"</strong>.</li>
        </ol>

        <!-- Alert Tip -->
        <div class="p-4 rounded-2xl bg-teal-50/80 border-l-4 border-teal-500 text-teal-900 my-6">
            <div class="flex items-center gap-2 font-black text-xs uppercase tracking-wider mb-1">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Tips Keamanan Akun</span>
            </div>
            <p class="text-xs font-medium leading-relaxed">
                Selalu pastikan Anda keluar (Logout) setelah selesai menggunakan sistem pada komputer publik atau komputer ruang guru untuk menghindari penginputan data oleh pihak yang tidak berwenang.
            </p>
        </div>
    </section>

    <!-- Section 3 -->
    <section class="space-y-4">
        <h2 id="panduan-login-siswa" class="text-lg font-bold text-gray-900 tracking-tight">3. Login Sebagai Siswa</h2>
        <p>
            Siswa memiliki jalur login khusus yang sangat mudah dan praktis tanpa memerlukan email:
        </p>
        
        <ol class="list-decimal list-inside space-y-2.5 text-sm text-gray-700 pl-2">
            <li>Pada Halaman Utama, klik tombol hijau <strong>"Login Siswa"</strong> atau langsung ke menu <code>/login/siswa</code>.</li>
            <li>Masukkan <strong>NISN (Nomor Induk Siswa Nasional)</strong> Anda berupa angka (misal: <em>0051234567</em>).</li>
            <li>Pilih atau ketik <strong>Tanggal Lahir</strong> Anda (format YYYY-MM-DD atau via kalender pemilih tanggal).</li>
            <li>Klik tombol <strong>"MASUK SEKARANG"</strong>.</li>
        </ol>
    </section>

    <!-- Section 4 -->
    <section class="space-y-4">
        <h2 id="navigasi-dashboard" class="text-lg font-bold text-gray-900 tracking-tight">4. Navigasi Dashboard Utama</h2>
        <p>
            Setelah berhasil masuk, Anda akan diarahkan ke <strong>Dashboard Utama</strong>. Navigasi portal dirancang intuitif dengan menu samping (sidebar) dan menu atas (navbar):
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 my-4">
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-bold text-[13px] text-gray-800">📊 Statistik Cepat</div>
                <p class="text-xs text-gray-500">Kartu ringkasan di bagian atas dashboard menunjukkan jumlah siswa, guru, kelas, poin pelanggaran hari ini, dan status pembinaan aktif.</p>
            </div>
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-bold text-[13px] text-gray-800">⚠️ Rekap Pelanggaran Terkini</div>
                <p class="text-xs text-gray-500">Menampilkan 5 aktivitas pelanggaran terbaru yang dicatat oleh guru atau staf tata tertib, lengkap dengan kategori poinnya.</p>
            </div>
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-black text-xs text-gray-800">🪪 Live Absensi RFID</div>
                <p class="text-xs text-gray-500">Memantau lalu lintas siswa yang melakukan scan kartu RFID di gerbang sekolah secara realtime (Masuk dan Pulang).</p>
            </div>
            <div class="p-4 rounded-2xl border border-gray-100 bg-gray-50/50 space-y-1">
                <div class="font-bold text-[13px] text-gray-800">⚙️ Menu Pengaturan Akun</div>
                <p class="text-xs text-gray-500">Akses menu profil di pojok kanan atas untuk memperbarui informasi data diri atau mengganti kata sandi demi keamanan.</p>
            </div>
        </div>
    </section>

</div>
