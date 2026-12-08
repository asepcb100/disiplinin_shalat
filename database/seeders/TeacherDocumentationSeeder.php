<?php

namespace Database\Seeders;

use App\Models\DocArticle;
use App\Models\DocCategory;
use Illuminate\Database\Seeder;

class TeacherDocumentationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Kategori Khusus Guru
        $category = DocCategory::updateOrCreate(
            ['slug' => 'panduan-guru'],
            [
                'name' => 'PANDUAN GURU',
                'description' => 'Panduan operasional dan fitur harian khusus guru dan tenaga pendidik.',
                'order' => 3, // Tampil di atas Core Features umum
                'is_active' => true,
            ]
        );

        // 2. Artikel Dokumentasi Khusus Guru
        $articles = [
            [
                'title' => 'Dashboard Guru & Presensi GPS',
                'slug' => 'guru-dashboard-presensi',
                'summary' => 'Panduan membaca metrik dashboard guru, jam kerja, dan cara melakukan presensi datang/pulang via GPS.',
                'target_role' => 'guru',
                'badge' => 'Penting',
                'keywords' => 'guru, presensi, gps, kinerja, jam datang, jam pulang, dashboard, sikepo, menit kerja',
                'order' => 1,
                'content' => <<<'MARKDOWN'
## 1. Tampilan Dashboard Guru (SIKEPO Style)

Saat Anda login dengan akun Guru (`teacher`), sistem secara otomatis menampilkan antarmuka khusus Guru yang fokus pada aktivitas harian:

- **Kartu Identitas Guru:** Menampilkan nama lengkap, gelar, peran (Guru, Wali Kelas, atau Pembina Ekskul), serta NIP yang terdaftar di Dapodik.
- **Kartu Presensi & Kinerja:** 
  - Jam Datang (*Check-In*) dan Jam Pulang (*Check-Out*).
  - Target menit kerja harian (standar 300 menit).
  - Indikator persentase capaian kinerja harian secara real-time.
  - Status PSW (Pulang Sebelum Waktu).
- **Jadwal Pelajaran Hari Ini:** Menampilkan kelas dan mata pelajaran yang harus Anda ajar pada hari ini, lengkap dengan slot jam pelajaran dan tombol cepat **"Isi Jurnal"**.
- **Menu Pintas "Layanan Lainnya":** Akses sekali klik untuk Presensi GPS, Mapel Saya, Jadwal Mengajar, Riwayat Jurnal, dan menu wali kelas.

---

## 2. Cara Melakukan Presensi Guru Berbasis GPS

Untuk mencatat kehadiran datang dan pulang menggunakan ponsel pintar atau laptop:

1. Pada Dashboard Guru atau Sidebar, klik menu **"Guru GPS Location"** atau ikon **"Presensi Guru"**.
2. Pastikan izin akses lokasi (*Location Permission / GPS*) pada browser Anda telah diaktifkan (**Allow**).
3. Peta akan menampilkan posisi Anda dan lingkaran radius lokasi sekolah.
4. Pastikan Anda berada **di dalam radius area sekolah** yang telah ditentukan.
5. Klik tombol **"Catat Kehadiran Sekarang"**.
6. Jam datang Anda akan otomatis tercatat dan kalkulator menit kerja harian langsung aktif berjalan.

> **Catatan Presensi Pulang:**
> Lakukan hal yang sama saat jam kepulangan sekolah berakhir untuk mengunci jam pulang (*check-out*) dan mencatat pemenuhan jam kerja penuh.
MARKDOWN
            ],

            [
                'title' => 'Pengisian Jurnal Mengajar Harian',
                'slug' => 'guru-jurnal-mengajar',
                'summary' => 'Tata cara mencatat jurnal kegiatan belajar mengajar (KBM) dan absensi siswa per jam pelajaran.',
                'target_role' => 'guru',
                'badge' => 'Wajib',
                'keywords' => 'jurnal, mengajar, kbm, materi, absensi kelas, kompetensi, slot jam, rpp',
                'order' => 2,
                'content' => <<<'MARKDOWN'
## 1. Fungsi Jurnal Mengajar

Jurnal Mengajar berfungsi sebagai bukti fisik pelaksanaan Kegiatan Belajar Mengajar (KBM) di kelas yang transparan dan dapat dipantau oleh Kepala Sekolah serta Kurikulum.

---

## 2. Langkah Mengisi Jurnal Mengajar

Ada dua cara mudah untuk mengisi jurnal mengajar:

### Cara A: Langsung dari Dashboard (Paling Cepat)
1. Buka **Dashboard Utama Guru**.
2. Pada bagian **"Jadwal Pelajaran Saya Hari Ini"**, temukan slot jam yang sedang berlangsung.
3. Klik kartu jam tersebut atau klik tombol **"Isi Jurnal"**.
4. Kelas, mata pelajaran, dan slot jam pelajaran otomatis terisi sesuai jadwal.

### Cara B: Melalui Menu Sidebar
1. Klik menu dropdown **Jurnal Mengajar** pada sidebar.
2. Pilih submenu **"Isi Jurnal Hari Ini"**.

---

## 3. Data yang Perlu Dilengkapi pada Formulir Jurnal:

1. **Topik / Materi Pembelajaran:** Ringkasan materi yang diajarkan pada pertemuan tersebut (contoh: *Hukum Newton II dan Penerapannya*).
2. **Kompetensi / Capaian Pembelajaran:** Ringkasan target kompetensi dasar siswa.
3. **Catatan Kelas / Kejadian Khusus:** Catatan guru terkait dinamika kelas, kendala siswa, atau tugas rumah yang diberikan.
4. **Presensi Siswa Jam Pelajaran:** Tandai siswa yang tidak hadir atau izin saat jam pelajaran Anda berlangsung.
5. Klik **"Simpan Jurnal Mengajar"**.

> **Riwayat Jurnal:**
> Anda dapat melihat seluruh arsip jurnal mengajar yang pernah dibuat pada menu **"Riwayat Jurnal Saya"** untuk keperluan laporan kinerja berkala / supervisi guru.
MARKDOWN
            ],

            [
                'title' => 'Mata Pelajaran & Jadwal Mengajar Guru',
                'slug' => 'guru-jadwal-mapel',
                'summary' => 'Melihat beban jam mengajar, daftar mata pelajaran yang diampu, dan jadwal mingguan.',
                'target_role' => 'guru',
                'badge' => null,
                'keywords' => 'jadwal guru, mapel, mata pelajaran, beban mengajar, rombel, jam mengajar',
                'order' => 3,
                'content' => <<<'MARKDOWN'
## 1. Memeriksa Mata Pelajaran yang Diampu

1. Buka menu **"Mata Pelajaran Saya"** di sidebar atau klik ikon **Mapel Saya** di dashboard.
2. Anda akan melihat:
   - Kode dan nama mata pelajaran resmi.
   - Tingkat kelas dan rombel yang ditugaskan kepada Anda.
   - Total jam pelajaran per minggu sesuai Surat Keputusan (SK) Pembagian Tugas Mengajar.

---

## 2. Memantau Jadwal Mengajar Mingguan

1. Klik menu **"Jadwal Pelajaran Saya"** di sidebar.
2. Sistem menyajikan matriks jadwal mengajar interaktif dari hari Senin hingga Jumat/Sabtu:
   - Warna blok menandakan jam pelajaran aktif.
   - Tertera informasi nomor ruang kelas dan jam mulai hingga jam selesai.
   - Slot istirahat sekolah ditandai secara terpisah sehingga Anda dapat merencanakan waktu istirahat dengan nyaman.
MARKDOWN
            ],

            [
                'title' => 'Wewenang Guru: Mencatat Pelanggaran Siswa',
                'slug' => 'guru-catat-pelanggaran',
                'summary' => 'Panduan hak akses setiap guru untuk mencatat pelanggaran tata tertib siswa secara langsung.',
                'target_role' => 'guru',
                'badge' => null,
                'keywords' => 'pelanggaran, tata tertib, poin siswa, catat, foto bukti, disiplin, sanksi, bk',
                'order' => 4,
                'content' => <<<'MARKDOWN'
## 1. Hak Akses Kedisiplinan Guru

Semua guru di Disiplin.in memiliki wewenang untuk mencatat pelanggaran tata tertib siswa yang ditemukan di lingkungan sekolah (baik di dalam kelas, koridor, lapangan, maupun gerbang sekolah).

---

## 2. Cara Cepat Mencatat Pelanggaran:

1. Pada Dashboard Guru, gulir ke bagian **"Aksi Cepat Pelanggaran"**.
2. Klik tombol merah **"Input Pelanggaran"** (atau via menu sidebar *Pelanggaran*).
3. Cari nama siswa berdasarkan nama atau NIS.
4. Pilih kategori pelanggaran (misal: *Atribut Seragam Tidak Lengkap*, *Terlambat Masuk Jam Pelajaran*, *Bermain HP Saat Jam KBM*).
5. Tuliskan keterangan singkat kejadian dan unggah foto bukti bila ada.
6. Klik **"Simpan Catatan Pelanggaran"**.

> **Notifikasi Otomatis:**
> Poin kedisiplinan siswa akan otomatis berkurang sesuai bobot aturan, dan catatan ini langsung terhubung ke dashboard **Wali Kelas** dan **Guru BK** untuk ditindaklanjuti.
MARKDOWN
            ],

            [
                'title' => 'Fitur Tambahan: Wali Kelas & Pembina Ekskul',
                'slug' => 'guru-walikelas-ekskul',
                'summary' => 'Panduan fitur tambahan bagi guru yang bertugas sebagai Wali Kelas atau Pembina Ekstrakurikuler.',
                'target_role' => 'guru',
                'badge' => 'Khusus',
                'keywords' => 'wali kelas, pembina ekskul, kelas saya, absensi kelas, pelanggaran kelas, sesi latihan',
                'order' => 5,
                'content' => <<<'MARKDOWN'
## 1. Fitur Khusus Wali Kelas

Jika akun Anda terdaftar sebagai Wali Kelas pada tahun ajaran aktif, menu tambahan berikut otomatis aktif:

- **Kelas Saya (`walikelas.my-class`):** Melihat daftar seluruh siswa di rombel asuhan Anda beserta data kontak orang tua.
- **Absensi Saya (`attendances.index`):** Memantau rekap absensi harian kelas Anda (siapa yang sakit, izin, atau alpa hari ini).
- **Pelanggaran Kelas (`walikelas.my-class-violations`):** Memantau rekap siswa kelas Anda yang melakukan pelanggaran tata tertib.
- **Pembinaan Kelas (`walikelas.my-class-sanctions`):** Memantau surat peringatan (SP) dan tahapan pembinaan yang sedang dijalani anak perwalian Anda.

---

## 2. Fitur Khusus Pembina Ekstrakurikuler

Jika Anda ditugaskan sebagai Pembina Ekstrakurikuler:

- **Ekskul Saya (`pembina.ekskul.mine`):** Mengelola sesi latihan mingguan ekstrakurikuler.
- **Presensi Sesi Ekskul:** Melakukan absensi kehadiran anggota ekskul pada setiap pertemuan latihan.
- **Badge Indikator Sesi:** Dashboard Anda akan menampilkan lencana angka jika ada sesi ekstrakurikuler yang dijadwalkan pada hari ini.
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
