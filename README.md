<div align="center">

# Disiplin.in v4

**Platform Terpadu Presensi, Kedisiplinan, dan Operasional Sekolah**

Sistem informasi sekolah modern untuk memantau kehadiran siswa & guru, menegakkan tata tertib, mengelola jadwal, serta menyajikan laporan real-time dalam satu aplikasi.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)](https://vitejs.dev)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

</div>

---

## Tentang Proyek

**Disiplin.in** adalah aplikasi manajemen kedisiplinan dan presensi sekolah berbasis Laravel. Aplikasi ini dirancang untuk membantu sekolah memantau kehadiran, menangani pembinaan siswa, dan mengelola aktivitas akademik harian secara terintegrasi — dari gerbang sekolah hingga dashboard pimpinan.

> Repository: [`asepcb100/disiplin_v4`](https://github.com/asepcb100/disiplin_v4)

## Fitur Utama

### Presensi Multi-Metode
- **Scan RFID Gate** — presensi masuk/pulang melalui kartu RFID di gerbang.
- **Scan QR Code** — presensi cepat menggunakan QR dinamis berbasis kamera.
- **Presensi GPS/Geofence** — validasi kehadiran siswa/guru berdasarkan lokasi.
- **Presensi Manual** — input kehadiran oleh petugas/admin saat dibutuhkan.
- **Aturan Presensi** — pengaturan jam masuk/pulang, keterlambatan, dan hari aktif.

### Monitoring & Laporan
- **Live Monitoring** — pantau arus kehadiran siswa secara real-time.
- **Peta Presensi GPS** — visualisasi titik presensi pada peta.
- **Rekap & Export** — laporan absensi (RFID/QR/GPS/manual), pelanggaran, sanksi, dan ekstrakurikuler ke Excel/PDF.
- **Riwayat Aktivitas** — log aktivitas pengguna untuk audit internal.

### Kedisiplinan & Pembinaan Siswa
- **Pencatatan Pelanggaran** — kategori pelanggaran, poin, dan riwayat per siswa.
- **Sistem Poin Disiplin** — perhitungan poin tersisa, tahap pembinaan, dan status risiko.
- **Sanksi & Tindak Lanjut** — pengelolaan sanksi pembinaan siswa.
- **Kunjungan Rumah (Home Visit)** — dokumentasi kunjungan BK/wali kelas ke orang tua.
- **Reward & Apresiasi** — poin positif, kategori reward, dan leaderboard siswa.

### Akademik & Operasional
- **Master Data** — guru, siswa, kelas, mapel, tahun ajaran/periode, jam pelajaran, hari libur.
- **Jadwal Pelajaran** — penyusunan jadwal per kelas/guru dengan deteksi konflik.
- **Jurnal Mengajar** — pencatatan jurnal guru dan export PDF.
- **Nilai Ujian** — pengelolaan UH/UTS/UAS/tugas/praktik oleh guru.
- **Ekstrakurikuler** — data ekskul, pendaftaran anggota, sesi, dan presensi ekskul.
- **Piket Guru** — jadwal piket dan pencatatan log piket harian.
- **Beasiswa** — program dan penerima beasiswa siswa.
- **E-Vote OSIS** — periode pemilihan, kandidat, voting, dan rekap hasil.
- **Kartu Pelajar** — preview/cetak kartu siswa (termasuk batch).

### Portal & Akses
- **Portal Publik** — halaman informasi jadwal, absensi, pelanggaran, kunjungan, dan scan gate tanpa login.
- **Panel Siswa** — jadwal, absensi, pelanggaran, sanksi, reward, beasiswa, kartu digital, dan GPS absen.
- **Panel Guru/Wali Kelas/BK/Piket** — menu kerja sesuai peran.
- **Manajemen Pengguna & Role** — kontrol akses berbasis peran.
- **PWA Ready** — manifest dan service worker untuk pengalaman seperti aplikasi.

## Peran Pengguna

| Peran | Akses Utama |
|---|---|
| **Admin/Administrator** | Seluruh master data, pengaturan sistem, laporan, dan manajemen pengguna |
| **Guru** | Jadwal, jurnal mengajar, presensi guru GPS, nilai ujian, reward siswa |
| **Wali Kelas** | Monitoring kelas binaan, pelanggaran/sanksi siswa kelas |
| **Guru Piket** | Jadwal piket, log piket, input absensi/pelanggaran sesuai kewenangan |
| **BK** | Pelanggaran, sanksi, kunjungan rumah, pembinaan siswa |
| **Siswa** | Portal siswa (jadwal, absensi, poin, reward, beasiswa, kartu digital) |
| **Orang Tua** | Ringkasan data anak (kehadiran/pelanggaran/sanksi) |
| **Pembina Ekstrakurikuler** | Pengelolaan anggota, sesi, dan presensi ekskul binaan |

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3+
- **Auth:** Laravel Breeze, Sanctum
- **Frontend:** Blade, Alpine.js, Tailwind CSS, Vite
- **Database:** MySQL
- **Export/Utility:** DomPDF, Maatwebsite Excel, Simple QrCode, Intervention Image
- **Testing:** PHPUnit 12
- **Developer Tooling:** Laravel Boost, Pint, Pail

## Instalasi Cepat

### Prasyarat
- PHP 8.3+ (disarankan 8.5)
- Composer
- Node.js & npm
- MySQL

### Langkah Setup

```bash
git clone https://github.com/asepcb100/disiplin_v4.git
cd disiplin_v4

composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`:

```env
APP_NAME="Disiplin.in"
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=disiplin_v4
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan migrasi dan build aset:

```bash
php artisan migrate
npm install
npm run build
```

Jalankan aplikasi:

```bash
php artisan serve
```

Untuk pengembangan (server + queue + vite):

```bash
composer run dev
```

## Perintah Berguna

```bash
# Menjalankan test
php artisan test --compact

# Format kode PHP (Pint)
vendor/bin/pint --dirty --format agent

# Menampilkan daftar route
php artisan route:list
```

## Struktur Modul (Ringkas)

```text
app/
  Http/Controllers/   # Controller fitur (presensi, disiplin, akademik, laporan, portal)
  Models/             # Model domain (siswa, guru, jadwal, absensi, poin, dll.)
  Services/           # Logika bisnis (poin siswa, status hari, WhatsApp, dll.)
resources/views/      # UI Blade (dashboard, portal publik, panel per peran)
routes/web.php        # Definisi route aplikasi
database/             # Migration, factory, seeder
```

## Catatan Deployment

- Pastikan `APP_URL` sesuai domain produksi.
- Jalankan `php artisan migrate --force` saat rilis.
- Jalankan `npm run build` agar aset frontend terbaru termuat.
- Konfigurasikan storage/link jika menggunakan upload file publik:

```bash
php artisan storage:link
```

## Kontribusi

Kontribusi sangat terbuka. Silakan buat issue atau pull request dengan deskripsi perubahan yang jelas, sertakan langkah uji, dan pastikan test/formatting relevan lolos.

## Lisensi

Proyek ini dirilis di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
