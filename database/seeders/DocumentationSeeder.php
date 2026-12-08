<?php

namespace Database\Seeders;

use App\Models\DocArticle;
use App\Models\DocCategory;
use Illuminate\Database\Seeder;

class DocumentationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Categories
        $categories = [
            'prologue' => [
                'name' => 'PROLOGUE',
                'description' => 'Informasi pengantar dan arsitektur sistem Disiplin.in',
                'order' => 1,
            ],
            'getting-started' => [
                'name' => 'GETTING STARTED',
                'description' => 'Panduan awal untuk memulai menggunakan aplikasi',
                'order' => 2,
            ],
            'core-features' => [
                'name' => 'CORE FEATURES',
                'description' => 'Modul inti absensi, kedisiplinan, dan jadwal sekolah',
                'order' => 3,
            ],
            'scholarship-aid' => [
                'name' => 'BEASISWA & BANTUAN',
                'description' => 'Pencatatan program beasiswa dan register penerima bantuan siswa',
                'order' => 4,
            ],
            'public-services' => [
                'name' => 'LAYANAN PUBLIK',
                'description' => 'Layanan informasi terbuka tanpa login untuk wali murid dan publik',
                'order' => 5,
            ],
            'support-contact' => [
                'name' => 'SUPPORT & KONTAK',
                'description' => 'Bantuan teknis dan kontak pengembang IT',
                'order' => 6,
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $slug => $data) {
            $categoryModels[$slug] = DocCategory::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'order' => $data['order'],
                    'is_active' => true,
                ]
            );
        }

        // 2. Articles
        $articles = [
            // PROLOGUE
            [
                'category_slug' => 'prologue',
                'title' => 'Pengenalan Sistem',
                'slug' => 'introduction',
                'summary' => 'Gambaran umum Sistem Informasi Terpadu Disiplin.in v2.0, arsitektur, dan teknologi yang digunakan.',
                'target_role' => 'semua',
                'badge' => 'v2.0',
                'keywords' => 'pengenalan, arsitektur, laravel, rfid, tailwind, fitur, sistem, v2.0, prologue, tentang',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Gambaran Umum Sistem

**Disiplin.in v2.0** adalah Sistem Informasi Terpadu yang dirancang khusus untuk memodernisasi pemantauan kedisiplinan, rekapitulasi absensi gerbang berbasis RFID, pengelolaan jadwal pelajaran, pencatatan beasiswa siswa, serta pemantauan kunjungan rumah (*home visit*) di sekolah.

Sistem ini menghubungkan **Administrator**, **Guru & Staf**, **Siswa**, dan **Orang Tua / Wali** dalam satu ekosistem digital yang transparan, real-time, dan mudah diakses dari perangkat apa pun (desktop, tablet, maupun ponsel pintar).

> **Tujuan Utama Disiplin.in:**
> Menciptakan budaya sekolah yang tertib, disiplin, dan amanah melalui keterbukaan informasi, kecepatan deteksi kehadiran siswa, dan otomatisasi administrasi sekolah.

---

## 2. Arsitektur & Teknologi

Disiplin.in dibangun di atas fondasi teknologi web mutakhir untuk menjamin keandalan, keamanan data, serta kecepatan pemrosesan ribuan transaksi absensi setiap harinya:

- **Backend Framework:** Laravel 13 (PHP 8.4) — Menangani logika bisnis, rute API RFID, autentikasi multi-user, dan transaksi database relasional.
- **Frontend Engine:** Tailwind CSS & Alpine.js — Antarmuka super responsif, micro-interaction yang mulus, dan beban aset yang sangat ringan.
- **Hardware Integration:** RFID Gate Scanner (13.56MHz) — Pembaca chip kartu siswa otomatis terintegrasi langsung dengan websocket & REST endpoint.
- **Database Engine:** MySQL / MariaDB Relational Database — Menyimpan rekam jejak absensi, rekap poin pelanggaran, riwayat pembinaan, dan penerima beasiswa.

---

## 3. Hak Akses & Peran Pengguna

Sistem membagi hak akses ke dalam beberapa level otoritas untuk menjaga privasi data sekolah:

| Peran (Role) | Hak Akses Utama | Metode Login |
| :--- | :--- | :--- |
| **Administrator** | Kelola data master guru, siswa, kelas, chip RFID, kategori pelanggaran, program beasiswa, dan aturan jam sekolah. | Email & Password |
| **Guru / Staf / BK** | Mencatat pelanggaran, input kunjungan rumah, input catatan beasiswa, rekap absensi kelas, dan jadwal mengajar. | Email & Password |
| **Siswa** | Melihat riwayat absensi pribadi, sisa poin kedisiplinan, riwayat beasiswa yang diterima, dan jadwal pelajaran. | NISN & Tanggal Lahir |
| **Publik / Orang Tua** | Akses portal transparansi jadwal pelajaran aktif, rekap absensi umum, dan data disiplin tanpa login. | Akses Terbuka Tanpa Login |
MARKDOWN
            ],

            // GETTING STARTED
            [
                'category_slug' => 'getting-started',
                'title' => 'Panduan Memulai',
                'slug' => 'getting-started',
                'summary' => 'Cara mengakses portal, login sebagai guru/staf atau siswa, dan navigasi dashboard utama.',
                'target_role' => 'semua',
                'badge' => null,
                'keywords' => 'login, masuk, dashboard, guru, staf, siswa, profil, password, akun, panduan, mulai',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Cara Mengakses Portal

Portal Disiplin.in berbasis web cloud yang dapat diakses melalui browser standar seperti Google Chrome, Mozilla Firefox, Safari, atau Microsoft Edge.

Buka alamat URL resmi sekolah Anda (atau di lingkungan lokal pada `http://localhost:8000`). Anda akan disambut oleh **Halaman Utama (Landing Page)** yang menampilkan ringkasan fitur, jam aktif, serta tombol login.

---

## 2. Login Sebagai Guru / Staf / Admin

1. Pada Halaman Utama, klik tombol **"Login Guru / Staff"** atau langsung kunjungi menu `/login`.
2. Masukkan **Alamat Email** resmi yang terdaftar (contoh: *guru@sekolah.sch.id*).
3. Masukkan **Kata Sandi (Password)** Anda.
4. Centang opsi **"Ingat Saya"** jika Anda mengakses dari perangkat pribadi.
5. Klik tombol **"MASUK SEKARANG"**.

> **Tips Keamanan Akun:**
> Selalu pastikan Anda keluar (*Logout*) setelah selesai menggunakan sistem pada komputer publik atau komputer ruang guru untuk menghindari penginputan data oleh pihak yang tidak berwenang.

---

## 3. Login Sebagai Siswa

Siswa memiliki jalur login khusus yang sangat mudah dan praktis tanpa memerlukan email:

1. Pada Halaman Utama, klik tombol hijau **"Login Siswa"** atau langsung ke menu `/login/siswa`.
2. Masukkan **NISN (Nomor Induk Siswa Nasional)** Anda berupa angka (contoh: *0051234567*).
3. Pilih atau ketik **Tanggal Lahir** Anda (format YYYY-MM-DD atau via kalender pemilih tanggal).
4. Klik tombol **"MASUK SEKARANG"**.

---

## 4. Navigasi Dashboard Utama

Setelah berhasil masuk, Anda akan diarahkan ke **Dashboard Utama**. Navigasi portal dirancang intuitif dengan menu samping (sidebar) dan menu atas (navbar):
- **Ringkasan Kartu Metrik:** Menampilkan statistik real-time kehadiran hari ini, siswa terlambat, catatan poin, dan total beasiswa tersalurkan.
- **Tabel Aktivitas Terakhir:** Memantau log transaksi secara kronologis.
- **Menu Cepat:** Shortcut langsung untuk catat absensi, input pelanggaran, cetak kartu, dan lihat rekapitulasi.
MARKDOWN
            ],

            // CORE FEATURES: violations
            [
                'category_slug' => 'core-features',
                'title' => 'Kedisiplinan & Pelanggaran',
                'slug' => 'violations',
                'summary' => 'Pencatatan pelanggaran siswa, sistem poin tata tertib, batas maksimal poin, dan proses sanksi.',
                'target_role' => 'guru',
                'badge' => null,
                'keywords' => 'pelanggaran, disiplin, poin, sanksi, tata tertib, aturan, surat peringatan, sp, rekap, sanksi',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Filosofi Sistem Poin Kedisiplinan

Disiplin.in menerapkan sistem pencatatan poin pelanggaran yang transparan dan mendidik. Setiap siswa memiliki akun poin yang mencatat akumulasi pelanggaran tata tertib sekolah:

- **Bobot Ringan (1 - 5 Poin):** Terlambat masuk sekolah, atribut seragam tidak lengkap, atau tidak memakai dasi/sabuk.
- **Bobot Sedang (10 - 25 Poin):** Meninggalkan kelas tanpa izin, membawa gawai di jam belajar tanpa instruksi guru, atau merokok di lingkungan sekolah.
- **Bobot Berat (30 - 100 Poin):** Perkelahian, perundungan (*bullying*), tindakan vandalisme, atau membawa barang terlarang.

---

## 2. Cara Mencatat Pelanggaran Siswa

1. Masuk ke menu **Kedisiplinan & Pelanggaran** pada sidebar.
2. Klik tombol oranye **"+ Catat Pelanggaran Baru"**.
3. Pilih nama siswa yang melakukan pelanggaran (tersedia fitur pencarian cepat berdasarkan nama atau NIS).
4. Pilih kategori pelanggaran dari daftar master aturan.
5. Isi tanggal kejadian, waktu, dan keterangan kronologi singkat.
6. Unggah foto bukti (jika ada).
7. Klik **"Simpan Catatan"**. Sistem secara otomatis memperbarui saldo poin siswa dan menampilkan histori.

---

## 3. Tahapan Tindak Lanjut & Sanksi

Ketika poin akumulasi siswa mencapai ambang batas tertentu, sistem memberikan rekomendasi pembinaan:

1. **Ambang 25 Poin:** Panggilan lisan & pembinaan oleh Guru Wali Kelas.
2. **Ambang 50 Poin:** Surat Peringatan I (SP-1) dan pemanggilan orang tua ke sekolah oleh Tim BK.
3. **Ambang 75 Poin:** Surat Peringatan II (SP-2) & pelaksanaan *Home Visit* (Kunjungan Rumah).
4. **Ambang 100 Poin:** Surat Peringatan III (SP-3) & konferensi kasus bersama Kepala Sekolah dan Komite.
MARKDOWN
            ],

            // CORE FEATURES: rfid-attendance
            [
                'category_slug' => 'core-features',
                'title' => 'Modul Absensi & Scan RFID',
                'slug' => 'rfid-attendance',
                'summary' => 'Panduan lengkap 3 modul absensi: Absensi Manual, Absensi Tap Kartu (RFID Gate), dan Absensi Ekstrakurikuler.',
                'target_role' => 'semua',
                'badge' => null,
                'keywords' => 'absensi, rfid, kartu, gerbang, scan, tap, uid, chip, kehadiran, masuk, pulang, izin, sakit, alpha, gate, manual, ekstrakurikuler, eskul',
                'order' => 2,
                'content' => <<<'MARKDOWN'
## 1. Tiga Mode Absensi Disiplin.in

Disiplin.in mendukung tiga alur pencatatan kehadiran yang fleksibel:

1. **Absensi Tap Gerbang RFID (Otomatis):** Siswa menempelkan kartu siswa pintar (*Smart Card RFID*) ke scanner di pintu gerbang utama sekolah saat masuk dan pulang.
2. **Absensi Manual oleh Guru Kelas:** Guru wali kelas mencatat status Hadir, Sakit, Izin, Terlambat, atau Alpa secara langsung di aplikasi.
3. **Absensi Kegiatan Ekstrakurikuler:** Pembina ekstrakurikuler melakukan presensi kehadiran siswa per sesi latihan atau pertemuan mingguan.

---

## 2. Jam Batas Kehadiran & Status Keterlambatan

Sistem membaca konfigurasi jam sekolah secara otomatis:
- **Tepat Waktu:** Tap kartu sebelum batas jam masuk (misal pukul 07.00 WIB).
- **Terlambat:** Tap kartu setelah jam masuk dan sebelum batas toleransi. Sistem mencatat menit keterlambatan dan otomatis membuat draf poin keterlambatan.
- **Alpa Otomatis:** Jika siswa tidak melakukan tap hingga batas waktu absensi gerbang ditutup tanpa ada surat izin yang terdaftar.

---

## 3. Pemantauan Real-Time (Live RFID Monitor)

Petugas piket atau satpam dapat membuka halaman **Live Monitor RFID Gate** di layar monitor gerbang:
- Foto siswa, nama lengkap, kelas, dan jam tap langsung muncul dalam hitungan milidetik.
- Terdengar notifikasi suara (*Voice Greetings*) ramah siswa: *"Selamat pagi, kehadiran Anda berhasil dicatat."*
MARKDOWN
            ],

            // CORE FEATURES: schedules-visits
            [
                'category_slug' => 'core-features',
                'title' => 'Jadwal & Kunjungan Rumah',
                'slug' => 'schedules-visits',
                'summary' => 'Pemantauan jadwal pelajaran aktif harian dan pencatatan kunjungan rumah (home visit) bersama orang tua.',
                'target_role' => 'guru',
                'badge' => null,
                'keywords' => 'jadwal, pelajaran, jam, kelas, guru, kunjungan, rumah, home visit, orang tua, wali, jadwal harian',
                'order' => 3,
                'content' => <<<'MARKDOWN'
## 1. Pengelolaan Jadwal Pelajaran

Modul jadwal pelajaran mengorganisir jadwal mengajar guru per hari dan per slot jam:
- **Jadwal Guru:** Menampilkan beban mengajar mingguan dan slot jam mengajar hari ini.
- **Jadwal Kelas:** Jadwal lengkap per kelas yang dapat dipantau oleh siswa dan wali murid di portal publik.

---

## 2. Kunjungan Rumah (Home Visit BK)

Layanan bimbingan konseling mencakup kunjungan rumah untuk pendampingan siswa:
- **Pencatatan Rencana:** Jadwal kunjungan, guru pendamping, dan alasan pemantauan (ketidakhadiran berulang, kendala belajar, atau masalah khusus).
- **Laporan Pelaksanaan:** Ringkasan hasil pembicaraan dengan orang tua, foto dokumentasi kunjungan, serta nota kesepakatan pembinaan.
MARKDOWN
            ],

            // SCHOLARSHIP & AID: scholarships (NEW FEATURE!)
            [
                'category_slug' => 'scholarship-aid',
                'title' => 'Modul Beasiswa & Bantuan Siswa',
                'slug' => 'scholarships',
                'summary' => 'Panduan lengkap pengelolaan Master Program Beasiswa dan pencatatan register riwayat beasiswa penerima siswa.',
                'target_role' => 'semua',
                'badge' => 'Baru',
                'keywords' => 'beasiswa, pip, kip, afirmasi, prestasi, tahfidz, bantuan, spp, register, penerima, lazismu',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Konsep Dua Tabel Beasiswa

Sistem beasiswa pada Disiplin.in v2.0 dirancang terpisah antara **Master Program Beasiswa** dan **Buku Register Penerima Beasiswa Siswa**:

1. **Master Program Beasiswa (`scholarships`):** Menyimpan daftar induk program beasiswa (contoh: *PIP Kemendikbud*, *Beasiswa Prestasi*, *Beasiswa Sang Surya Lazismu*, *Beasiswa Tahfidz Qur'an*), sumber dana, dan nominal standar.
2. **Riwayat Penerima Siswa (`student_scholarships`):** Mencatat setiap transaksi bantuan yang diterima siswa, tahun pelajaran, bentuk bantuan, nominal real, nomor SK/referensi, dan lampiran berkas bukti.

> **Murni Simpan Data:**
> Alur pencatatan beasiswa bersifat langsung simpan (*direct record*) tanpa proses permohonan, setujui, atau tolak yang berbelit.

---

## 2. Mengelola Master Program Beasiswa

1. Buka menu **Data Beasiswa** pada sidebar, lalu klik tombol **"Master Beasiswa"** di pojok kanan atas.
2. Klik tombol oranye **"+ Tambah Program Beasiswa"**.
3. Lengkapi formulir:
   - **Nama Program:** Misal *Program Indonesia Pintar (PIP) Tahap 1*.
   - **Kode Program (Opsional):** Misal *PIP-2026*.
   - **Kategori:** Pilih *Prestasi*, *Afirmasi / KIP*, *Tahfidz*, *Lazismu*, *Yayasan*, atau *Lainnya*.
   - **Sumber Dana:** Nama instansi, perusahaan, atau donatur pemberi beasiswa.
   - **Nominal Acuan:** Nilai nominal standar bantuan per siswa.
   - **Status Program:** Centang opsi aktif agar program muncul di form pencatatan siswa.
4. Klik **"Simpan Program Beasiswa"**.

---

## 3. Mencatat Siswa Penerima Beasiswa Baru

1. Dari halaman **Data Beasiswa Siswa**, klik tombol oranye **"+ Catat Beasiswa Baru"**.
2. Pilih nama siswa dari daftar kelas.
3. Pilih program beasiswa yang aktif.
4. Pilih bentuk bantuan:
   - *Uang Tunai*
   - *Potongan / Pembebasan SPP*
   - *Seragam & Perlengkapan Belajar*
   - *Biaya Ujian / Kelulusan*
   - *Lainnya*
5. Masukkan nominal yang diterima dan tanggal penerimaan bantuan.
6. Masukkan nomor referensi / SK dan unggah foto/scan bukti penyaluran (format JPG, PNG, atau PDF).
7. Klik **"Simpan Catatan Beasiswa"**.

---

## 4. Tampilan Pada Profil Siswa

Data beasiswa yang telah dicatat secara otomatis muncul di tab khusus **"Beasiswa"** pada halaman [Detail Siswa](/students/{id}), sehingga riwayat bantuan siswa terdokumentasi rapi selama masa sekolah.
MARKDOWN
            ],

            // PUBLIC SERVICES: public-services
            [
                'category_slug' => 'public-services',
                'title' => 'Layanan Publik Tanpa Login',
                'slug' => 'public-services',
                'summary' => 'Akses informasi jadwal, rekap absensi, transparansi poin pelanggaran, dan kunjungan rumah secara terbuka.',
                'target_role' => 'semua',
                'badge' => null,
                'keywords' => 'publik, tanpa login, informasi, transparan, cek jadwal, cek absensi, cek pelanggaran, cek kunjungan',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Transparansi Informasi Sekolah

Disiplin.in menyediakan portal informasi terbuka yang dapat diakses oleh orang tua dan masyarakat umum tanpa harus memiliki akun login. Hal ini bertujuan untuk mendukung keterbukaan informasi dan pelibatan orang tua dalam pengawasan putra-putrinya:

- **Informasi Jadwal Pelajaran (`/info/jadwal`):** Mengetahui jadwal aktif kelas per hari dan guru yang sedang mengajar.
- **Informasi Rekap Absensi (`/info/absensi`):** Memantau statistik kehadiran kelas harian secara agregat.
- **Pengecekan Mandiri Siswa:** Siswa dapat melihat progres poin disiplin mereka secara berkala.
MARKDOWN
            ],

            // SUPPORT & CONTACT: help-support
            [
                'category_slug' => 'support-contact',
                'title' => 'Bantuan & Kontak IT',
                'slug' => 'help-support',
                'summary' => 'Pusat bantuan teknis, pelaporan kendala sistem, dan kontak langsung pengembang (Developer/IT Support).',
                'target_role' => 'semua',
                'badge' => null,
                'keywords' => 'bantuan, support, kontak, pengembang, developer, it, kendala, error, bug, whatsapp, instagram, baraka',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Pusat Bantuan & Layanan Kendala

Jika Anda mengalami kendala teknis saat menggunakan Disiplin.in:
- **Lupa Password Akun Guru/Staf:** Hubungi Administrator Sekolah untuk melakukan reset password sementara.
- **Kartu RFID Tidak Terbaca:** Pastikan kartu tidak tertekuk dan chip RFID dalam kondisi baik. Silakan hubungi bagian IT Sekolah untuk pengujian ulang kartu atau registrasi ulang UID chip.
- **Kendala Login Siswa:** Pastikan NISN dan tanggal lahir sesuai dengan data Dapodik yang terdaftar di sekolah.

---

## 2. Kontak Tim Pengembang (IT Support)

Untuk pengembangan fitur, perbaikan bug teknis, atau permintaan integrasi perangkat:
- **Aplikasi:** Disiplin.in v2.0
- **Email Dukungan:** `support@disiplin.in`
- **WhatsApp Support:** Hubungi koordinator IT sekolah Anda
MARKDOWN
            ],
        ];

        foreach ($articles as $art) {
            $cat = $categoryModels[$art['category_slug']] ?? null;
            if (! $cat) {
                continue;
            }

            DocArticle::updateOrCreate(
                ['slug' => $art['slug']],
                [
                    'category_id' => $cat->id,
                    'title' => $art['title'],
                    'summary' => $art['summary'],
                    'content' => $art['content'],
                    'target_role' => $art['target_role'],
                    'badge' => $art['badge'],
                    'keywords' => $art['keywords'],
                    'order' => $art['order'],
                    'is_published' => true,
                ]
            );
        }

        // Panggil juga Seeder Khusus Panduan Guru & Siswa
        $this->call(TeacherDocumentationSeeder::class);
        $this->call(StudentDocumentationSeeder::class);
    }
}
