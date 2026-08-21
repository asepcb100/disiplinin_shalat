# Disiplin.in

Sistem manajemen disiplin sekolah berbasis web untuk SMKN 1 Gunung Jati. Mengelola pelanggaran, sanksi, presensi siswa & guru, jadwal pelajaran, ekstrakurikuler, kunjungan rumah, serta kartu RFID — dalam satu platform terintegrasi.

## Fitur Utama

- **Manajemen Pelanggaran & Sanksi** — Pencatatan pelanggaran siswa dengan kategori otomatis (ringan/sedang/berat), poin, sanksi, dan foto bukti. Guru piket dapat mencatat langsung dari halaman duty log.
- **Presensi Siswa** — Absensi via QR code, GPS, atau RFID gate scan. Deteksi keterlambatan otomatis dan pencatatan pelanggaran terlambat.
- **Presensi Guru** — Presensi guru via GPS dengan tolerance radius, check-in/check-out, dan monitoring real-time.
- **Dashboard Peran** — Dashboard khusus untuk Admin, Guru, Walikelas, Wakasis, BK, Guru Piket, Orang Tua, dan Siswa.
- **Jadwal Pelajaran** — Penyusunan jadwal per kelas, penggantian guru (substitusi), dan perubahan ruang/jam.
- **Jurnal Mengajar** — Guru mencatat materi, kompetensi dasar, dan kehadiran siswa per jam pelajaran.
- **Ekstrakurikuler** — Manajemen ekskul, pendaftaran siswa, dan presensi per sesi.
- **Kunjungan Rumah** — Pencatatan kunjungan rumah terkait pelanggaran/sanksi, export PDF.
- **Monitoring Real-time** — Live monitoring kehadiran siswa dan guru dengan peta lokasi.
- **Kartu Siswa** — Cetak kartu siswa dengan QR/RFID dan manajemen kartu aktif/hilang/rusak.

## Peran Pengguna

| Peran | Deskripsi |
|---|---|
| Administrator | Kelola seluruh data, pengguna, dan pengaturan sistem |
| Guru | Input pelanggaran, cek jadwal, catat jurnal mengajar |
| Walikelas | Monitor kelas, data pelanggaran & sanksi kelas binaan |
| Wakil Bidang Kesiswaan | Rekap pelanggaran, monitoring sanksi tingkat sekolah |
| Guru Piket | Duty log, catat siswa terlambat/tamu/kejadian |
| BK | Home visit, rekap disiplin, analisis pelanggaran |
| Orang Tua | Pantau pelanggaran & kehadiran anak |
| Siswa | Lihat jadwal, absensi, dan riwayat pelanggaran sendiri |

## Tech Stack

- **Backend:** PHP 8.4, Laravel 13
- **Frontend:** Tailwind CSS 3, Alpine.js 3, Vite 8, Select2
- **Database:** MySQL
- **Testing:** PHPUnit 12
- **Tools:** Laravel Pint, Laravel Breeze, Laravel Boost

## Instalasi

```bash
# Clone repository
git clone <repository-url>
cd jadwal

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Konfigurasi database di .env
DB_DATABASE=disiplin_smkn1gunjat
DB_USERNAME=root
DB_PASSWORD=

# Jalankan migrasi & seed
php artisan migrate
php artisan db:seed

# Build assets
npm run build

# Jalankan server
php artisan serve
```

## Struktur Database (36 tabel)

| Tabel | Fungsi |
|---|---|
| `students`, `teachers`, `users` | Data pengguna |
| `roles`, `role_user` | RBAC multi-role |
| `classes`, `academic_years` | Kelas & tahun ajaran |
| `violation_categories`, `violations`, `violation_images` | Pelanggaran |
| `sanctions` | Sanksi |
| `student_points` | Poin & level kedisiplinan |
| `attendances`, `teacher_attendances` | Presensi siswa & guru |
| `attendance_rules`, `attendance_locations` | Aturan & lokasi presensi |
| `schedules`, `schedule_entries`, `time_slots` | Jadwal pelajaran |
| `schedule_changes` | Substitusi & perubahan |
| `teaching_journals`, `journal_attendances` | Jurnal mengajar |
| `extracurriculars`, `extracurricular_sessions` | Ekstrakurikuler |
| `duty_schedules`, `duty_logs` | Guru piket |
| `home_visits`, `home_visit_attachments` | Kunjungan rumah |
| `student_cards`, `rooms`, `subjects` | Kartu, ruang, mata pelajaran |

## License

Proprietary - Baraka IT Digital
