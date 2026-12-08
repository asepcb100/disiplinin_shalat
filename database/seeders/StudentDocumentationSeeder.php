<?php

namespace Database\Seeders;

use App\Models\DocArticle;
use App\Models\DocCategory;
use Illuminate\Database\Seeder;

class StudentDocumentationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Kategori Khusus Siswa
        $category = DocCategory::updateOrCreate(
            ['slug' => 'panduan-siswa'],
            [
                'name' => 'PANDUAN SISWA',
                'description' => 'Panduan lengkap portal siswa: login mandiri, presensi GPS, jadwal pelajaran, kartu digital, dan status poin.',
                'order' => 4, // Tampil teratur setelah Panduan Guru
                'is_active' => true,
            ]
        );

        // 2. Artikel Dokumentasi Khusus Siswa
        $articles = [
            [
                'title' => 'Cara Login & Mengenal Dashboard Siswa',
                'slug' => 'siswa-login-dashboard',
                'summary' => 'Panduan cara login praktis menggunakan NISN dan tanggal lahir, serta membaca informasi dashboard siswa.',
                'target_role' => 'siswa',
                'badge' => 'Pemula',
                'keywords' => 'siswa, login siswa, nisn, tanggal lahir, dashboard siswa, profil siswa, rombel, jam sekolah',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Cara Login Sebagai Siswa

Siswa dapat masuk ke portal Disiplin.in tanpa memerlukan alamat email atau kata sandi rumit:

1. Buka halaman utama Disiplin.in (atau langsung ke `/login/siswa`).
2. Masukkan **NISN (Nomor Induk Siswa Nasional)** Anda yang terdiri dari 10 digit angka (contoh: `0061234567`).
3. Masukkan **Tanggal Lahir** Anda dengan format `YYYY-MM-DD` atau gunakan kalender pemilih tanggal.
4. Klik tombol hijau **"MASUK SEKARANG"**.

> **Kendala Login?**
> Jika muncul pesan data tidak ditemukan, pastikan nomor NISN dan tanggal lahir Anda sesuai dengan data yang tercantum pada Dapodik sekolah. Silakan hubungi operator sekolah atau wali kelas Anda untuk pengecekan data.

---

## 2. Memahami Dashboard Utama Siswa

Setelah berhasil login, dashboard Anda menampilkan informasi penting secara ringkas:

- **Banner Profil Siswa:** Menampilkan foto Anda, NIS, NISN, nama rombel/kelas, dan tombol cepat presensi.
- **Kartu Presensi Hari Ini (Gaya SIKEPO):**
  - **Jam Datang:** Waktu saat Anda melakukan presensi masuk di sekolah.
  - **Jam Pulang:** Waktu saat Anda melakukan presensi pulang.
  - **Gauge Menit Sekolah:** Mengukur lama durasi Anda berada di lingkungan sekolah (target harian 420 menit atau 7 jam kegiatan belajar).
- **Layanan Lainnya:** Tombol shortcut menuju Presensi GPS, Jadwal Pelajaran, Riwayat Absensi, Pelanggaran, Pembinaan, dan Kartu Pelajar Digital.
MARKDOWN
            ],

            [
                'title' => 'Cara Melakukan Presensi GPS Masuk & Pulang',
                'slug' => 'siswa-presensi-gps',
                'summary' => 'Langkah-langkah mencatat kehadiran mandiri berbasis titik lokasi GPS sekolah melalui smartphone.',
                'target_role' => 'siswa',
                'badge' => 'Penting',
                'keywords' => 'presensi gps, absen siswa, radius sekolah, jam masuk, jam pulang, lokasi hp, izin lokasi',
                'order' => 2,
                'content' => <<<'MARKDOWN'
## 1. Persyaratan Presensi GPS Siswa

Untuk melakukan presensi berbasis GPS:
1. Gunakan ponsel pintar (*smartphone*) dengan GPS aktif.
2. Anda harus berada di **dalam radius area sekolah** yang telah ditetapkan.
3. Izinkan browser (Chrome/Safari) untuk mengakses lokasi Anda (**Allow Location Permission**).

---

## 2. Langkah Melakukan Presensi Datang (Pagi Hari)

1. Saat Anda tiba di gerbang atau area sekolah, buka Disiplin.in dan login ke akun siswa.
2. Pada banner dashboard, klik tombol hijau **"Presensi GPS Hari Ini"** (atau menu *Presensi GPS*).
3. Halaman akan memuat peta dan koordinat posisi Anda saat ini.
4. Tunggu hingga akurasi GPS terkunci (titik biru berada di dalam lingkaran radius sekolah).
5. Klik tombol **"Catat Presensi Datang"**.
6. Status presensi Anda akan berubah menjadi **Hadir** dan jam datang Anda otomatis tercatat.

---

## 3. Langkah Melakukan Presensi Pulang (Sore Hari)

1. Setelah jam pelajaran sekolah berakhir dan bel kepulangan berbunyi, buka kembali halaman **Presensi GPS**.
2. Klik tombol **"Catat Presensi Pulang"**.
3. Sistem akan mengunci jam kepulangan Anda dan menghitung total menit kegiatan sekolah hari ini.

> **Waktu Toleransi:**
> Pastikan Anda melakukan presensi sebelum batas jam masuk sekolah ditutup agar tidak tercatat sebagai siswa **Terlambat**.
MARKDOWN
            ],

            [
                'title' => 'Jadwal Pelajaran & Kalender KBM Siswa',
                'slug' => 'siswa-jadwal-pelajaran',
                'summary' => 'Panduan melihat jadwal pelajaran kelas hari ini, nama guru pengampu, serta jadwal mingguan lengkap.',
                'target_role' => 'siswa',
                'badge' => null,
                'keywords' => 'jadwal siswa, jam pelajaran, kbm, mata pelajaran, guru pengampu, jadwal kelas',
                'order' => 3,
                'content' => <<<'MARKDOWN'
## 1. Melihat Jadwal KBM Hari Ini

Pada dashboard siswa, terdapat bagian **"Jadwal Pelajaran Hari Ini"**:
- Tertera urutan slot jam pelajaran dari pagi hingga sore.
- Menampilkan nama mata pelajaran, guru yang mengajar, dan jam mulai hingga jam selesai.
- Slot waktu istirahat ditandai secara khusus sehingga Anda dapat mengatur waktu dengan baik.

---

## 2. Melihat Jadwal Lengkap Mingguan

1. Klik tombol **"Lihat Semua Hari &rarr;"** pada header jadwal dashboard atau buka menu **Jadwal Pelajaran** di sidebar.
2. Anda dapat melihat tab jadwal dari hari Senin hingga Jumat/Sabtu:
   - Mengetahui buku dan perlengkapan pelajaran apa yang perlu dipersiapkan untuk hari esok.
   - Mengetahui ruang kelas atau laboratorium tempat KBM berlangsung.
MARKDOWN
            ],

            [
                'title' => 'Kartu Pelajar Digital & Identitas Siswa',
                'slug' => 'siswa-kartu-digital',
                'summary' => 'Cara mengakses dan menggunakan Kartu Pelajar Digital interaktif lengkap dengan barcode/QR Code.',
                'target_role' => 'siswa',
                'badge' => null,
                'keywords' => 'kartu pelajar, kartu digital, qr code, barcode, smart card, identitas siswa, scan',
                'order' => 4,
                'content' => <<<'MARKDOWN'
## 1. Apa Itu Kartu Pelajar Digital?

Disiplin.in menyediakan kartu pelajar berbasis digital yang selalu tersimpan di ponsel Anda tanpa risiko tertinggal atau hilang:

- Memuat foto resmi siswa, nama lengkap, NIS, NISN, dan kelas.
- Dilengkapi **QR Code / Barcode Identitas** unik untuk keperluan presensi scan gerbang, peminjaman buku perpustakaan, atau verifikasi identitas ujian sekolah.
- Dilengkapi logo sekolah dan stempel resmi digital.

---

## 2. Cara Membuka Kartu Pelajar Digital

1. Klik tombol **"Kartu Digital"** di dashboard atau buka menu **Kartu Pelajar Digital** pada sidebar.
2. Kartu pelajar akan tampil dalam orientasi modern dengan desain elegan khas sekolah Anda.
3. Anda dapat menunjukkan kartu ini kepada petugas perpustakaan atau pengawas ujian kapan pun dibutuhkan.
MARKDOWN
            ],

            [
                'title' => 'Sistem Poin Kedisiplinan & Bimbingan Konseling (BK)',
                'slug' => 'siswa-poin-kedisiplinan',
                'summary' => 'Memahami modal awal 100 poin kedisiplinan, sistem pengurangan poin pelanggaran, dan tahapan pembinaan.',
                'target_role' => 'siswa',
                'badge' => 'Penting',
                'keywords' => 'poin disiplin, sisa poin, modal 100 poin, pelanggaran, pembinaan, sp, bimbingan konseling, bk',
                'order' => 5,
                'content' => <<<'MARKDOWN'
## 1. Aturan Modal Awal 100 Poin

Setiap siswa dibekali **modal awal 100 Poin Kedisiplinan** pada awal tahun pelajaran:

- Selama Anda mematuhi seluruh tata tertib sekolah, poin Anda akan tetap utuh **100 Poin (Kategori Aman / Sangat Baik)**.
- Setiap pelanggaran yang dilakukan (misalnya terlambat, seragam tidak lengkap, atau pelanggaran tata tertib lainnya) akan **mengurangi modal poin** Anda sesuai bobot pelanggaran.

---

## 2. Memantau Sisa Poin Anda

Pada dashboard siswa terdapat kartu **"Status Poin Kedisiplinan Siswa"**:
- **Modal Awal:** 100 Poin.
- **Poin Pelanggaran:** Total akumulasi poin yang telah dipotong.
- **Sisa Poin:** Saldo poin kedisiplinan aktif Anda saat ini.
- **Tingkat Pembinaan:** Status kategori pembinaan Anda (Aman, Pembinaan Ringan, atau Pembinaan Intensif).

---

## 3. Tahapan Pembinaan Sanksi

| Sisa Poin | Status Kategori | Tindak Lanjut Sekolah |
| :--- | :--- | :--- |
| **75 - 100 Pts** | Kategori I (Ringan / Aman) | Peringatan lisan & pendampingan oleh Guru Wali Kelas. |
| **50 - 74 Pts** | Kategori II (Sedang) | Peringatan tertulis (SP-1) & konseling bersama Guru BK. |
| **25 - 49 Pts** | Kategori III (Berat) | Panggilan orang tua ke sekolah & Surat Peringatan II (SP-2). |
| **0 - 24 Pts** | Kategori Kritis | Konferensi kasus bersama Kepala Sekolah, Komite, dan SP-3. |

> **Bagaimana Cara Memulihkan Poin?**
> Siswa yang menunjukkan perubahan sikap positif, berprestasi, atau aktif menjalankan tugas bakti sekolah dapat memperoleh penambahan poin apresiasi (*restorasi poin*) melalui rekomendasi Wali Kelas dan Tim BK.
MARKDOWN
            ],
        ];

        foreach ($articles as $art) {
            DocArticle::updateOrCreate(
                ['slug' => $art['slug']],
                [
                    'category_id' => $category->id,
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
    }
}
