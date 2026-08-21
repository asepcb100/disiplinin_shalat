<div class="space-y-8">

    <!-- Section 1 -->
    <section class="space-y-4">
        <h2 id="pemantauan-jadwal-pelajaran" class="text-lg font-bold text-gray-900 tracking-tight">1. Pemantauan Jadwal Pelajaran Realtime</h2>
        <p>
            Modul <strong>Jadwal Pelajaran</strong> memungkinkan seluruh warga sekolah untuk melihat jadwal kelas yang sedang berlangsung hari ini secara real-time. System secara otomatis menyoroti jam pelajaran aktif sesuai dengan waktu jam komputer atau server sekolah.
        </p>
        
        <ul class="list-disc list-inside space-y-2 text-[13px] text-gray-700 pl-2">
            <li><strong>Pemilihan Kelas:</strong> Pilih kelas dari daftar drop-down (misal: X RPL 1, XI TKJ 2) untuk melihat susunan mata pelajaran dari Senin hingga Sabtu.</li>
            <li><strong>Penanda Jam Aktif:</strong> Jam pelajaran yang sedang berjalan ditandai dengan kartu warna hijau tebal dan label animasi <em>"Sedang Berlangsung"</em>.</li>
            <li><strong>Informasi Guru Pengampu:</strong> Setiap sesi jam mencantumkan nama guru mata pelajaran serta ruangan kelas/lab yang digunakan.</li>
        </ul>
    </section>

    <!-- Section 2 -->
    <section class="space-y-4">
        <h2 id="kunjungan-rumah-home-visit" class="text-lg font-bold text-gray-900 tracking-tight">2. Pencatatan Kunjungan Rumah (Home Visit)</h2>
        <p>
            Ketika siswa memiliki kendala kehadiran yang parah (misal: Alpha berturut-turut) atau akumulasi poin pelanggaran yang mendesak, guru Wali Kelas atau Bimbingan Konseling (BK) akan melakukan <strong>Kunjungan Rumah (Home Visit)</strong> untuk bersilaturahmi dengan orang tua.
        </p>
        <p>
            Hasil dari setiap kunjungan dicatat secara digital ke dalam sistem agar riwayat pembinaan siswa tersimpan rapi dari tahun ke tahun:
        </p>

        <ol class="list-decimal list-inside space-y-2.5 text-[13px] text-gray-700 pl-2 my-4">
            <li>Masuk ke dasbor sebagai Guru / BK / Admin, pilih menu <strong>Kunjungan Rumah &gt; Catat Kunjungan</strong>.</li>
            <li>Cari nama siswa yang dikunjungi dan tentukan tanggal pelaksanaan kunjungan.</li>
            <li>Catat nama <strong>Guru yang Berkunjung</strong> serta siapa <strong>Orang Tua / Wali yang Menemui</strong>.</li>
            <li>Isi kolom <strong>Latar Belakang / Alasan Kunjungan</strong> (misal: <em>Sering tidak hadir tanpa keterangan selama 1 minggu</em>).</li>
            <li>Tuliskan rincian <strong>Hasil Mediasi / Kesepakatan Bersama</strong> serta langkah tindak lanjut yang akan diambil.</li>
            <li>Unggah foto bukti dokumentasi kunjungan rumah jika ada, kemudian klik <strong>Simpan Laporan</strong>.</li>
        </ol>

        <!-- Alert Important -->
        <div class="p-4 rounded-2xl bg-orange-50/80 border-l-4 border-orange-500 text-orange-900 my-6">
            <div class="flex items-center gap-2 font-bold text-xs uppercase tracking-wider mb-1">
                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Sinergi Bersama Orang Tua</span>
            </div>
            <p class="text-[13px] font-medium leading-relaxed">
                Laporan kunjungan rumah ini tidak bersifat menghukum, melainkan sebagai bentuk kepedulian sekolah dalam mengidentifikasi masalah siswa di luar lingkungan sekolah dan mencari solusinya secara bersama-sama.
            </p>
        </div>
    </section>

    <!-- Section 3 -->
    <section class="space-y-4">
        <h2 id="akses-publik-jadwal-kunjungan" class="text-lg font-bold text-gray-900 tracking-tight">3. Akses Publik Jadwal &amp; Kunjungan</h2>
        <p>
            Apakah orang tua perlu login untuk melihat jadwal anak atau ringkasan kunjungan sekolah? Tidak! Semua dapat diakses langsung pada halaman layanan publik Disiplin.in:
        </p>
        <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="{{ route('public.jadwal') }}" class="inline-flex items-center gap-1.5 bg-teal-50 text-teal-700 hover:bg-teal-100 font-extrabold text-xs px-4 py-2.5 rounded-xl border border-teal-200/60 transition-colors">
                <span>Cek Jadwal Publik &rarr;</span>
            </a>
            <a href="{{ route('public.kunjungan') }}" class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-600 hover:bg-orange-100 font-extrabold text-xs px-4 py-2.5 rounded-xl border border-orange-200/60 transition-colors">
                <span>Cek Rekap Kunjungan &rarr;</span>
            </a>
        </div>
    </section>

</div>
