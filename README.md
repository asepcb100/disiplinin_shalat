<div align="center">

# DISIPLIN.IN

### Sistem Manajemen Disiplin Sekolah Terintegrasi

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)

![Version](https://img.shields.io/badge/Version-1.0.0-10b981?style=for-the-badge)
![License](https://img.shields.io/badge/License-Proprietary-f59e0b?style=for-the-badge)

---

**Disiplin.in** adalah platform manajemen disiplin sekolah berbasis web yang dirancang untuk mengotomatiskan dan mengintegrasikan seluruh proses kesiswaan — mulai dari pencatatan pelanggaran, presensi, jadwal pelajaran, hingga kunjungan rumah — dalam satu sistem terpadu.

</div>

---

## Tentang Proyek

Sistem ini dikembangkan untuk **SMKN 1 Gunung Jati** sebagai solusi komprehensif dalam pengelolaan kedisiplinan siswa. Dengan arsitektur modern berbasis Laravel, Disiplin.in menghadirkan antarmuka yang intuitif bagi seluruh pemangku kepentingan — dari administrator, guru, wali kelas, hingga orang tua siswa.

---

## Fitur Utama

| Modul | Deskripsi |
|:---|:---|
| **Pelanggaran & Sanksi** | Pencatatan pelanggaran dengan kategori otomatis (Ringan/Sedang/Berat), akumulasi poin, sanksi bertingkat, dan foto bukti |
| **Presensi Siswa** | Absensi via QR Code, GPS, atau RFID Gate Scan dengan deteksi keterlambatan otomatis |
| **Presensi Guru** | Check-in/check-out guru via GPS dengan tolerance radius dan monitoring real-time |
| **Jadwal Pelajaran** | Penyusunan jadwal per kelas, substitusi guru, dan perubahan ruang/waktu |
| **Jurnal Mengajar** | Pencatatan materi, Kompetensi Dasar, dan kehadiran siswa per jam pelajaran |
| **Ekstrakurikuler** | Manajemen ekskul, pendaftaran siswa, dan presensi per sesi dengan dokumentasi foto |
| **Kunjungan Rumah (BK)** | Pencatatan kunjungan rumah terkait pelanggaran, export PDF, dan follow-up |
| **Live Monitoring** | Dashboard real-time kehadiran siswa dan guru dengan integrasi peta lokasi |
| **Kartu Pelajar** | Cetak kartu siswa dengan QR/RFID, manajemen status kartu (aktif/hilang/rusak) |
| **Dashboard Multi-Peran** | Tampilan khusus untuk setiap peran — Admin, Guru, Walikelas, Wakasis, BK, Guru Piket, Orang Tua, Siswa |

---

## Peran Pengguna

| Peran | Akses Utama |
|:---|:---|
| **Administrator** | Kelola seluruh data, pengguna, pengaturan sistem, dan laporan |
| **Guru** | Input pelanggaran, cek jadwal, catat jurnal mengajar |
| **Walikelas** | Monitor kelas, data pelanggaran & sanksi kelas binaan |
| **Wakil Bidang Kesiswaan** | Rekap pelanggaran, monitoring sanksi tingkat sekolah |
| **Guru Piket** | Duty log, catat siswa terlambat/tamu/kejadian khusus |
| **BK (Bimbingan Konseling)** | Home visit, rekap disiplin, analisis pelanggaran |
| **Orang Tua** | Pantau pelanggaran & kehadiran anak secara real-time |
| **Siswa** | Lihat jadwal, absensi, riwayat pelanggaran, dan kartu digital |

---

## Tech Stack

```
├── Backend ............ PHP 8.4 / Laravel 13
├── Frontend ........... Tailwind CSS 3 / Alpine.js 3 / Vite 8
├── UI Components ...... Select2 / SweetAlert2 / Animate.css
├── Database ........... MySQL 8
├── Testing ............ PHPUnit 12
└── Code Quality ....... Laravel Pint / Laravel Breeze / Laravel Boost
```

---

## Persyaratan Sistem

Sebelum memulai, pastikan server Anda memenuhi persyaratan berikut:

| Komponen | Versi Minimum |
|:---|:---|
| **PHP** | 8.2+ (direkomendasikan 8.4) |
| **Composer** | 2.x |
| **Node.js** | 18+ |
| **npm** | 9+ |
| **MySQL** | 5.7+ / MariaDB 10.3+ |
| **PHP Extensions** | pdo_mysql, mbstring, openssl, tokenizer, bcmath, gd, fileinfo, xml, curl |

---

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/asepcb100/disiplin.git
cd disiplin
```

### 2. Install Dependencies PHP

```bash
composer install
```

### 3. Install Dependencies Frontend

```bash
npm install
```

### 4. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Buka file `.env` dan sesuaikan konfigurasi database:

```env
APP_NAME="Disiplin.in"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=disiplin_smkn1gunjat
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database

```sql
CREATE DATABASE disiplin_smkn1gunjat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migrasi

```bash
php artisan migrate
```

### 7. Jalankan Seeder

```bash
php artisan db:seed
```

> **Note:** Seeder akan membuat akun default:
> - **Admin:** `admin@disiplin.in` / `password`
> - **Guru:** `guru@disiplin.in` / `password`
> - **Siswa:** Gunakan NIS + tanggal lahir untuk login

### 8. Build Assets Frontend

```bash
# Untuk development (hot reload)
npm run dev

# Untuk produksi
npm run build
```

### 9. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## Struktur Database

Sistem ini menggunakan **36 tabel** yang terorganisir dalam modul-modul berikut:

### Modul Kesiswaan & Pengguna
| Tabel | Deskripsi |
|:---|:---|
| `users` | Akun pengguna sistem |
| `roles` / `role_user` | Role-Based Access Control (RBAC) multi-role |
| `students` | Data siswa (NIS, NISN, foto, data orang tua) |
| `teachers` | Data guru (NIP, nomor pegawai, keahlian) |
| `student_cards` | Kartu pelajar (QR/RFID, status kartu) |

### Modul Akademik
| Tabel | Deskripsi |
|:---|:---|
| `academic_years` | Tahun ajaran & semester |
| `classes` | Kelas (nama, jurusan, kapasitas, shift) |
| `subjects` | Mata pelajaran |
| `rooms` | Ruangan (kelas, lab, aula, perpustakaan) |
| `time_slots` | Slot waktu pelajaran |
| `schedules` | Jadwal pelajaran per kelas |
| `schedule_entries` | Detail jadwal (guru, mata pelajaran, ruang, jam) |
| `schedule_changes` | Perubahan jadwal (substitusi, penggantian, pembatalan) |

### Modul Disiplin
| Tabel | Deskripsi |
|:---|:---|
| `violation_categories` | Kategori pelanggaran (kode, nama, tingkat, poin) |
| `violations` | Pencatatan pelanggaran siswa |
| `violation_images` | Foto bukti pelanggaran |
| `sanctions` | Sanksi (teguran, panggilan ortu, skorsing, dll) |
| `student_points` | Akumulasi poin & level kedisiplinan |

### Modul Presensi
| Tabel | Deskripsi |
|:---|:---|
| `attendances` | Presensi siswa (QR, GPS, RFID, manual) |
| `teacher_attendances` | Presensi guru via GPS |
| `attendance_rules` | Aturan waktu presensi per hari/shift |
| `attendance_locations` | Lokasi presensi (koordinat, radius) |

### Modul Pendukung
| Tabel | Deskripsi |
|:---|:---|
| `teaching_journals` / `journal_attendances` | Jurnal mengajar & kehadiran siswa |
| `extracurriculars` / `extracurricular_sessions` | Ekstrakurikuler & sesi |
| `extracurricular_attendances` | Presensi ekstrakurikuler |
| `duty_schedules` / `duty_logs` | Jadwal & log guru piket |
| `home_visits` / `home_visit_attachments` | Kunjungan rumah BK |
| `school_profiles` | Profil sekolah (NPSN, akreditasi, Kepala Sekolah) |
| `settings` | Pengaturan sistem |

---

## Struktur Folder

```
jadwal/
├── app/
│   ├── Console/Commands/        # Artisan commands
│   ├── Exports/                 # Export Excel (Livewire/Openspool)
│   ├── Http/Controllers/        # Controllers
│   ├── Http/Middleware/          # Middleware (Role)
│   ├── Models/                  # Eloquent Models
│   ├── Observers/               # Model Observers
│   ├── Policies/                # Authorization Policies
│   ├── Services/                # Service Classes (LateViolation, Fonnte)
│   └── View/Components/         # Blade Components
├── database/
│   ├── factories/               # Model Factories
│   ├── migrations/              # Database Migrations
│   └── seeders/                 # Database Seeders
├── public/
│   ├── images/                  # Static images
│   └── uploads/                 # User uploaded files
├── resources/
│   ├── css/                     # Tailwind CSS
│   ├── js/                      # Alpine.js / App JS
│   └── views/                   # Blade Templates
│       ├── admin/               # Admin-specific views
│       ├── auth/                # Authentication views
│       ├── components/          # Reusable Blade components
│       ├── layouts/             # App layout & sidebar
│       ├── student/             # Student panel views
│       ├── teacher/             # Teacher panel views
│       └── walikelas/           # Homeroom teacher views
├── routes/
│   ├── web.php                  # Web routes
│   └── api.php                  # API routes
├── tests/
│   ├── Feature/                 # Feature tests
│   └── Unit/                    # Unit tests
└── resources/views/
```

---

## Testing

```bash
# Jalankan seluruh test
php artisan test --compact

# Jalankan test spesifik
php artisan test --compact --filter=LateViolationServiceTest

# Jalankan test berdasarkan file
php artisan test --compact tests/Feature/StudentBulkDeleteTest.php
```

---

## Kontributor

<div align="center">

**Asep Septian**

*IT Professional & Full-Stack Developer*

[![GitHub](https://img.shields.io/badge/GitHub-asepcb100-181717?style=for-the-badge&logo=github)](https://github.com/asepcb100)

Sebagai profesional di bidang Teknologi Informasi, saya memiliki komitmen kuat untuk terus berkembang mengikuti teknologi terkini. Keahlian saya mencakup pengembangan web, desain grafis, manajemen data, dan dukungan IT yang komprehensif.

Dengan **lebih dari 15 tahun pengalaman** di berbagai sektor — mulai dari IT Support, perbankan, pendidikan, hingga pengembangan sistem ERP — saya mampu membawa solusi teknologi yang praktis dan berdampak nyata.

Saat ini saya aktif sebagai **Programmer di Savana Rattan**, membangun sistem ERP berbasis web menggunakan Laravel & MySQL untuk mendukung proses bisnis end-to-end.

</div>

---

## License

**Proprietary** — Baraka IT Digital

Hak cipta dilindungi. Dilarang menyalin, mendistribusikan, atau menggunakan sebagian atau seluruh isi proyek ini tanpa izin tertulis dari pemilik hak cipta.

---

<div align="center">

*Dibuat dengan ❤️ menggunakan Laravel*

</div>
