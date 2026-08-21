# Rancangan Modul Kesiswaan (v2)
### Absensi Siswa · Aplikasi Guru Piket · Kedisiplinan & Poin Pelanggaran
### + Hak Akses Berbasis Jabatan Dinamis (Wali Kelas, BK, Waka Kesiswaan, dst.)

---

## 1. Konteks Database Existing

Berdasarkan `jadwal.sql`, sistem yang sudah berjalan adalah **sistem penjadwalan sekolah berbasis Laravel**. Tabel inti yang dipakai ulang (tidak diubah strukturnya):

| Tabel | Fungsi | Field kunci yang dipakai modul baru |
|---|---|---|
| `users` | Akun login | `id`, `role` (super_admin/admin/teacher/student/parent) |
| `teachers` | Data guru, **sudah** 1-to-1 ke `users` via `user_id` (NOT NULL, FK) | `id`, `user_id`, `employee_number` |
| `students` | Data siswa | `id`, `user_id`, `class_id`, `nis`, `full_name` |
| `classes` | Kelas, wali kelas | `id`, `academic_year_id`, `homeroom_teacher_id`, `name`, `grade` |
| `academic_years` | Tahun ajaran & semester aktif | `id`, `is_active` |
| `teacher_subjects` | Beban mengajar (guru–mapel–kelas), **bukan** penanda wali kelas | `teacher_id`, `subject_id`, `class_room_id` |
| `parent_students` | Relasi orang tua–anak | untuk notifikasi ke orang tua |
| `notifications` | Notifikasi in-app | akan ditambah `type` baru |

**Klarifikasi penting (koreksi asumsi sebelumnya):**
- `teacher_subjects` = siapa mengajar apa di kelas mana (untuk penjadwalan) — **tidak ada hubungannya** dengan status wali kelas.
- Status wali kelas ditentukan lewat `classes.homeroom_teacher_id` (FK ke `teachers.id`).
- `teachers.user_id` **sudah** relasi ke `users.id` dengan constraint FK — tidak perlu tabel penghubung baru untuk ini.

**Prinsip desain modul baru:** semua tabel baru memakai `char(36)` UUID, mereferensikan tabel existing lewat foreign key, dan **jabatan/kewenangan tambahan guru** (Wali Kelas, BK, Waka Kesiswaan, Guru Piket) dikelola lewat sistem **role dinamis**, bukan menambah nilai baru di `users.role`.

---

## 2. Peta Modul

```
┌───────────────────────────────────────────────────────────────────────┐
│                          MODUL KESISWAAN                              │
├───────────────┬───────────────┬───────────────┬───────────┬──────────┤
│  1. Absensi   │  2. Guru      │  3. Kedisi-   │  4. Notifi │ 5. Jabatan│
│     Siswa     │     Piket     │     plinan &  │    kasi &  │ & Hak Akses│
│               │               │     Poin      │    Laporan │  Dinamis  │
└───────────────┴───────────────┴───────────────┴───────────┴──────────┘
```

Modul 5 (Jabatan & Hak Akses Dinamis) adalah **fondasi lintas modul** — dipakai untuk mengatur siapa boleh mengakses halaman/aksi apa di Modul 1–4. Dibahas duluan karena semua modul lain bergantung padanya.

---

## 3. Modul 5 — Jabatan & Hak Akses Dinamis (Fondasi RBAC)

### 3.1 Kenapa Perlu Terpisah dari `users.role`

`users.role` bersifat **eksklusif** (satu user = satu nilai) dan dipakai untuk menentukan tipe akun & menu utama — ini **tidak diubah**.

Jabatan tambahan seperti Wali Kelas, BK, Waka Kesiswaan bersifat **aditif**: satu guru bisa punya lebih dari satu jabatan sekaligus, dan berbeda cakupan (ada yang per-kelas, ada yang sekolah). Karena itu dibuat tabel many-to-many terpisah, bukan enum baru.

### 3.2 Skema Tabel

```sql
-- Master jenis jabatan (dinamis, bisa tambah tanpa ubah kode)
CREATE TABLE `jabatans` (
  `id` char(36) NOT NULL,
  `code` varchar(30) NOT NULL COMMENT 'wali_kelas, bk, waka_kesiswaan, guru_piket, dst',
  `name` varchar(100) NOT NULL,
  `is_scoped_to_class` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = jabatan berlaku per-kelas (mis. wali kelas)',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jabatans_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Penugasan jabatan ke guru (many-to-many, per tahun ajaran)
CREATE TABLE `teacher_jabatans` (
  `id` char(36) NOT NULL,
  `teacher_id` char(36) NOT NULL,
  `jabatan_id` char(36) NOT NULL,
  `class_id` char(36) DEFAULT NULL COMMENT 'wajib diisi jika jabatans.is_scoped_to_class = 1',
  `academic_year_id` char(36) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tj_unique` (`teacher_id`,`jabatan_id`,`class_id`,`academic_year_id`),
  KEY `tj_teacher_idx` (`teacher_id`),
  CONSTRAINT `tj_teacher_fk` FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE CASCADE,
  CONSTRAINT `tj_jabatan_fk` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatans`(`id`) ON DELETE CASCADE,
  CONSTRAINT `tj_class_fk` FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
  CONSTRAINT `tj_year_fk` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hak akses per jabatan (dinamis: tambah izin tanpa ubah kode aplikasi)
CREATE TABLE `jabatan_permissions` (
  `id` char(36) NOT NULL,
  `jabatan_id` char(36) NOT NULL,
  `permission_code` varchar(100) NOT NULL COMMENT 'mis. kelola-master-pelanggaran, catat-pelanggaran',
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jp_unique` (`jabatan_id`,`permission_code`),
  CONSTRAINT `jp_jabatan_fk` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.3 Contoh Data (bukan struktur, ilustrasi)

**`jabatans`**
| code | name | is_scoped_to_class |
|---|---|:---:|
| wali_kelas | Wali Kelas | 1 |
| guru_piket | Guru Piket | 0 |
| bk | Guru BK | 0 |
| waka_kesiswaan | Waka Kesiswaan | 0 |

**`jabatan_permissions`**
| jabatan | permission_code |
|---|---|
| wali_kelas | `lihat-rekap-kelas-sendiri`, `input-absensi-kelas-sendiri`, `approve-izin-kelas-sendiri` |
| guru_piket | `input-log-piket`, `input-absensi-terlambat` |
| bk | `catat-pelanggaran`, `lihat-riwayat-poin-semua-siswa`, `kelola-sanksi` |
| waka_kesiswaan | semua milik `bk` **+** `kelola-master-pelanggaran`, `lihat-rekap-sekolah`, `export-laporan` |

### 3.4 Cara Kerja Pengecekan Akses (2 Lapis)

**Lapis 1 — Apakah user punya izin ini (di jabatan manapun yang dia pegang)?**
Kumpulkan semua jabatan aktif milik guru, gabungkan (union) semua permission-nya — **jangan** ambil satu jabatan saja, karena satu guru bisa rangkap jabatan.

```php
$permissions = $teacher->activeJabatans()   // where is_active=1, academic_year=aktif
    ->with('permissions')
    ->get()
    ->pluck('permissions')
    ->flatten()
    ->pluck('permission_code')
    ->unique();

Gate::define('catat-pelanggaran', fn($user) =>
    $permissions->contains('catat-pelanggaran')
);
```

**Lapis 2 — Untuk jabatan yang scoped ke kelas (Wali Kelas), cek juga apakah kelas yang diakses = kelas jabatannya:**

```php
$isHomeroomOfThisClass = $teacher->activeJabatans()
    ->where('jabatan.code', 'wali_kelas')
    ->where('class_id', $requestedClassId)
    ->exists();
```

**Routing halaman cukup bergantung pada permission, bukan nama jabatan** — supaya kalau ada jabatan baru (misal "Kepala Sekolah") butuh akses yang sama, tinggal tambah baris di `jabatan_permissions`, tanpa ubah route:

```php
Route::middleware('permission:kelola-master-pelanggaran')
    ->get('/kesiswaan/master-pelanggaran', ...);
```

### 3.5 Halaman yang Dibutuhkan
- **Master Jabatan** (admin): CRUD jenis jabatan.
- **Master Hak Akses per Jabatan** (admin): centang permission mana yang dimiliki tiap jabatan (matriks checkbox).
- **Penugasan Jabatan ke Guru** (admin): pilih guru → pilih jabatan → (jika perlu) pilih kelas → tahun ajaran.
- Halaman ini **satu kali setup per tahun ajaran**, jadi tidak butuh entri ulang tiap hari.

---

## 4. Modul 1 — Absensi Siswa

### 4.1 Alur Bisnis
1. Wali kelas (dicek via `teacher_jabatans` scoped ke kelasnya) membuka absensi kelas tiap hari.
2. Tandai status per siswa: **Hadir, Sakit, Izin, Alpa, Terlambat**.
3. Guru piket bisa menambah entri "Terlambat" langsung dari gerbang (terhubung ke Modul 2).
4. Alpa beruntun memicu notifikasi otomatis ke wali kelas & orang tua.

### 4.2 Skema Tabel

```sql
CREATE TABLE `attendances` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `class_id` char(36) NOT NULL,
  `academic_year_id` char(36) NOT NULL,
  `date` date NOT NULL,
  `status` enum('hadir','sakit','izin','alpa','terlambat') NOT NULL DEFAULT 'hadir',
  `check_in_time` time DEFAULT NULL,
  `time_slot_id` char(36) DEFAULT NULL COMMENT 'diisi jika absensi per jam pelajaran',
  `recorded_by` char(36) NOT NULL COMMENT 'FK ke users.id',
  `notes` text DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL COMMENT 'surat izin/sakit',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_unique` (`student_id`,`date`,`time_slot_id`),
  KEY `attendances_class_date_idx` (`class_id`,`date`),
  CONSTRAINT `attendances_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_class_fk` FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_year_fk` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_recorder_fk` FOREIGN KEY (`recorded_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.3 Halaman
- **Wali kelas:** Form absensi kelas per hari (checklist cepat, permission `input-absensi-kelas-sendiri`, scoped ke `class_id` miliknya).
- **Guru piket:** Input cepat siswa terlambat di gerbang (permission `input-absensi-terlambat`).
- **Siswa/Ortu:** Rekap kehadiran anak (read-only).
- **Waka Kesiswaan/Admin:** Dashboard rekap kehadiran seluruh sekolah (permission `lihat-rekap-sekolah`).

---

## 5. Modul 2 — Aplikasi Guru Piket

### 5.1 Alur Bisnis
1. Admin menyusun jadwal piket per hari/shift.
2. Guru piket yang bertugas (dicek via `teacher_jabatans` jabatan `guru_piket`) login → dashboard piket hari itu.
3. Sepanjang hari mencatat kejadian: siswa terlambat, izin keluar, tamu, kejadian lain.
4. Laporan piket harian ter-generate otomatis dari log.

### 5.2 Skema Tabel

```sql
CREATE TABLE `duty_schedules` (
  `id` char(36) NOT NULL,
  `teacher_id` char(36) NOT NULL,
  `date` date NOT NULL,
  `shift` enum('pagi','siang') NOT NULL DEFAULT 'pagi',
  `post` varchar(50) DEFAULT NULL COMMENT 'mis. Gerbang Utama, Lobby',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `duty_unique` (`teacher_id`,`date`,`shift`),
  CONSTRAINT `duty_teacher_fk` FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `duty_logs` (
  `id` char(36) NOT NULL,
  `duty_schedule_id` char(36) NOT NULL,
  `student_id` char(36) DEFAULT NULL COMMENT 'nullable, bisa kejadian umum tanpa siswa spesifik',
  `activity_type` enum('terlambat','izin_keluar','tamu','kejadian_lain') NOT NULL,
  `time` time NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `duty_logs_schedule_idx` (`duty_schedule_id`),
  CONSTRAINT `duty_logs_schedule_fk` FOREIGN KEY (`duty_schedule_id`) REFERENCES `duty_schedules`(`id`) ON DELETE CASCADE,
  CONSTRAINT `duty_logs_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 5.3 Halaman
- **Dashboard Piket Hari Ini:** siapa bertugas, di pos mana, shortcut catat kejadian.
- **Form Catat Cepat:** cari siswa (NIS/nama) → pilih jenis kejadian → simpan (didesain mobile-friendly, dipakai berdiri di gerbang).
- **Laporan Piket Harian:** ringkasan otomatis, bisa export PDF.

---

## 6. Modul 3 — Kedisiplinan Siswa & Poin Ketidakdisiplinan

### 6.1 Alur Bisnis
1. Waka Kesiswaan (permission `kelola-master-pelanggaran`) menyusun **master jenis pelanggaran** + bobot poin.
2. Guru/wali kelas/guru piket/BK (permission `catat-pelanggaran`) mencatat pelanggaran siswa.
3. Poin diakumulasi otomatis per siswa per tahun ajaran → level otomatis (Aman/Peringatan/SP1/SP2/Terancam Dikeluarkan).
4. BK/Waka Kesiswaan (permission `kelola-sanksi`) mencatat tindak lanjut manual (tetap keputusan manusia, tidak otomatis).
5. Orang tua & siswa bisa lihat riwayat sendiri (transparansi).

### 6.2 Skema Tabel

```sql
CREATE TABLE `violation_categories` (
  `id` char(36) NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(150) NOT NULL,
  `severity` enum('ringan','sedang','berat') NOT NULL DEFAULT 'ringan',
  `point_value` smallint NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `violation_categories_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `violations` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `violation_category_id` char(36) NOT NULL,
  `reported_by` char(36) NOT NULL COMMENT 'FK ke users.id',
  `date` date NOT NULL,
  `point_deducted` smallint NOT NULL COMMENT 'salinan point_value saat kejadian, agar histori tidak berubah jika master diedit',
  `description` text DEFAULT NULL,
  `evidence_path` varchar(255) DEFAULT NULL,
  `status` enum('tercatat','diverifikasi','ditindaklanjuti') NOT NULL DEFAULT 'tercatat',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `violations_student_idx` (`student_id`,`date`),
  CONSTRAINT `violations_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `violations_category_fk` FOREIGN KEY (`violation_category_id`) REFERENCES `violation_categories`(`id`) ON DELETE CASCADE,
  CONSTRAINT `violations_reporter_fk` FOREIGN KEY (`reported_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `student_points` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `academic_year_id` char(36) NOT NULL,
  `total_point` int NOT NULL DEFAULT '0',
  `level` enum('aman','peringatan','sp1','sp2','terancam_dikeluarkan') NOT NULL DEFAULT 'aman',
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_points_unique` (`student_id`,`academic_year_id`),
  CONSTRAINT `student_points_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `student_points_year_fk` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sanctions` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `violation_id` char(36) DEFAULT NULL,
  `sanction_type` enum('teguran_lisan','teguran_tertulis','panggilan_ortu','skorsing','dikeluarkan') NOT NULL,
  `sanction_date` date NOT NULL,
  `handled_by` char(36) NOT NULL COMMENT 'FK ke users.id (BK/Waka Kesiswaan)',
  `notes` text DEFAULT NULL,
  `status` enum('diproses','selesai') NOT NULL DEFAULT 'diproses',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sanctions_student_idx` (`student_id`),
  CONSTRAINT `sanctions_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `sanctions_violation_fk` FOREIGN KEY (`violation_id`) REFERENCES `violations`(`id`) ON DELETE SET NULL,
  CONSTRAINT `sanctions_handler_fk` FOREIGN KEY (`handled_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 6.3 Halaman
- **Master Jenis Pelanggaran** (`kelola-master-pelanggaran` → Waka Kesiswaan): CRUD kategori & bobot poin.
- **Form Catat Pelanggaran** (`catat-pelanggaran` → guru, wali kelas, guru piket, BK): pilih siswa → pilih kategori dari dropdown → simpan.
- **Riwayat & Akumulasi Poin per Siswa**: kartu siswa, grafik poin, level saat ini.
- **Dashboard Tindak Lanjut** (`kelola-sanksi` → BK, Waka Kesiswaan): daftar siswa mendekati/melewati ambang batas.
- **Riwayat Sanksi**: histori tindak lanjut per siswa.
- **Portal Ortu/Siswa**: riwayat pelanggaran & poin anak sendiri (read-only).

---

## 7. Modul 4 — Notifikasi & Laporan

Perluasan tabel `notifications` yang sudah ada:

```sql
ALTER TABLE `notifications`
  MODIFY `type` enum(
    'schedule_published','schedule_changed','substitution',
    'attendance_alert','violation_recorded','point_warning','sanction_issued'
  ) NOT NULL;
```

**Pemicu notifikasi otomatis:**
| Kejadian | Penerima | Jenis |
|---|---|---|
| Alpa 3 hari berturut-turut | Wali kelas + Orang tua | `attendance_alert` |
| Pelanggaran baru dicatat | Orang tua siswa | `violation_recorded` |
| Poin capai ambang Peringatan/SP1/SP2 | Wali kelas, BK, Waka Kesiswaan, Orang tua | `point_warning` |
| Sanksi diterbitkan | Orang tua, wali kelas | `sanction_issued` |

**Laporan (export PDF/Excel):**
- Rekap absensi per kelas/siswa/periode.
- Laporan piket harian.
- Rekap pelanggaran & poin per kelas/siswa/periode.
- Daftar siswa yang perlu tindak lanjut BK.

---

## 8. Matriks Hak Akses Berbasis Permission

Bukan lagi matriks per "role tetap", tapi **matriks jabatan × permission** — setiap baris di bawah adalah isi tabel `jabatan_permissions`, dan satu guru bisa memegang lebih dari satu baris jabatan sekaligus.

| Permission Code | Wali Kelas | Guru Piket | BK | Waka Kesiswaan | Admin |
|---|:---:|:---:|:---:|:---:|:---:|
| `input-absensi-kelas-sendiri` | ✅ | – | – | – | ✅ |
| `input-absensi-terlambat` | – | ✅ | – | – | ✅ |
| `input-log-piket` | – | ✅ | – | – | ✅ |
| `catat-pelanggaran` | ✅ | ✅ | ✅ | ✅ | ✅ |
| `kelola-master-pelanggaran` | – | – | – | ✅ | ✅ |
| `kelola-sanksi` | – | – | ✅ | ✅ | ✅ |
| `lihat-rekap-kelas-sendiri` | ✅ | – | – | – | ✅ |
| `lihat-rekap-sekolah` | – | – | ✅ | ✅ | ✅ |
| `export-laporan` | – | – | – | ✅ | ✅ |
| `approve-izin-kelas-sendiri` | ✅ | – | – | – | ✅ |

> Siswa & Orang tua tidak masuk matriks ini — akses mereka cukup diatur lewat `users.role` biasa (read-only ke data anak/diri sendiri), karena tidak butuh fleksibilitas jabatan ganda.

---

## 9. Rencana Pengembangan Bertahap

**Fase 1 — Fondasi RBAC + Absensi + Pelanggaran (MVP)**
- Tabel `jabatans`, `teacher_jabatans`, `jabatan_permissions`.
- Tabel `attendances`, `violation_categories`, `violations`, `student_points`.
- Halaman Master Jabatan, Penugasan Jabatan, Master Hak Akses.
- Form absensi harian (wali kelas) + form catat pelanggaran + akumulasi poin otomatis.

**Fase 2 — Guru Piket**
- Tabel `duty_schedules`, `duty_logs`.
- Dashboard piket harian + catat cepat.
- Integrasi: siswa terlambat dari piket otomatis masuk `attendances`.

**Fase 3 — Sanksi, Notifikasi & Portal Ortu**
- Tabel `sanctions`.
- Notifikasi otomatis (alpa beruntun, poin capai ambang, sanksi terbit).
- Portal read-only siswa & orang tua.

**Fase 4 — Laporan & Analitik**
- Export PDF/Excel semua rekap.
- Dashboard analitik (tren pelanggaran per kelas/bulan, siswa berisiko tinggi).
- Opsional: absensi per jam pelajaran (terhubung `schedule_entries`).

---

## 10. Catatan Teknis

- Ikuti pola project existing: Laravel migration per tabel, PK **UUID char(36)**, `created_at`/`updated_at` nullable timestamp.
- Gunakan **Laravel Policy/Gate** dengan sumber data dari `teacher_jabatans` + `jabatan_permissions` — bukan hardcode `if role === '...'`.
- Cache daftar permission per user per request (jangan query berulang di setiap pengecekan Gate) — bisa pakai `Cache::remember` per `teacher_id` + `academic_year_id` aktif.
- Poin pelanggaran di-recalculate via **Observer/Event** setiap `violations` baru disimpan, agar `student_points` selalu konsisten.
- Saat pindah tahun ajaran, `teacher_jabatans` **tidak otomatis lanjut** — sengaja dibuat per `academic_year_id` supaya penugasan wali kelas/BK bisa berubah tiap tahun tanpa mengotori histori tahun sebelumnya.
