# Disiplin.in — Modul 7: Ekstrakurikuler

Perluasan dari sistem kesiswaan, mencakup pendaftaran siswa ke ekstrakurikuler, jadwal latihan, kehadiran, dan pembina.

---

## 1. Tujuan

- Mencatat ekstrakurikuler apa saja yang tersedia di sekolah beserta pembinanya.
- Mencatat siswa mana saja yang mengikuti tiap ekstrakurikuler (per tahun ajaran).
- Mencatat kehadiran latihan/kegiatan ekstrakurikuler — mirip pola absensi kelas, tapi konteksnya latihan, bukan jam pelajaran.
- Menjadi dasar data untuk laporan keaktifan siswa di luar akademik (berguna untuk rapor, kartu pelajar, atau syarat kenaikan kelas jika sekolah mensyaratkan minimal 1 ekskul).

---

## 2. Hubungan dengan Struktur yang Sudah Ada

| Tabel existing/baru sebelumnya | Kaitan dengan Ekstrakurikuler |
|---|---|
| `teachers` | Satu guru bisa jadi pembina ekskul — pola relasinya sama seperti `classes.homeroom_teacher_id` (guru ditunjuk sebagai penanggung jawab), bukan lewat `teacher_subjects` (itu untuk beban mengajar mapel). |
| `students` | Satu siswa bisa ikut lebih dari satu ekskul sekaligus → perlu tabel pivot, bukan kolom langsung di `students`. |
| `academic_years` | Pendaftaran ekskul berlaku per tahun ajaran, sama seperti pola `teacher_jabatans` — supaya data lama tidak tertimpa saat tahun ajaran baru. |
| `notifications` | Bisa dipakai untuk mengingatkan siswa/ortu soal jadwal latihan atau siswa yang absen latihan berturut-turut. |

---

## 3. Skema Tabel

### 3.1 Master Ekstrakurikuler

```sql
CREATE TABLE `extracurriculars` (
  `id` char(36) NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL COMMENT 'mis. Pramuka, Futsal, PMR, Paskibra',
  `coach_teacher_id` char(36) DEFAULT NULL COMMENT 'FK ke teachers.id, pembina utama',
  `academic_year_id` char(36) NOT NULL,
  `schedule_day` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') DEFAULT NULL,
  `schedule_time` time DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `quota` smallint DEFAULT NULL COMMENT 'batas maksimal peserta, null = tanpa batas',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `extracurriculars_code_year_unique` (`code`,`academic_year_id`),
  CONSTRAINT `extracurriculars_coach_fk` FOREIGN KEY (`coach_teacher_id`) REFERENCES `teachers`(`id`) ON DELETE SET NULL,
  CONSTRAINT `extracurriculars_year_fk` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.2 Pendaftaran Siswa ke Ekstrakurikuler

```sql
CREATE TABLE `student_extracurriculars` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `extracurricular_id` char(36) NOT NULL,
  `academic_year_id` char(36) NOT NULL,
  `joined_date` date NOT NULL,
  `status` enum('aktif','nonaktif','keluar') NOT NULL DEFAULT 'aktif',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_extracurriculars_unique` (`student_id`,`extracurricular_id`,`academic_year_id`),
  CONSTRAINT `se_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `se_extracurricular_fk` FOREIGN KEY (`extracurricular_id`) REFERENCES `extracurriculars`(`id`) ON DELETE CASCADE,
  CONSTRAINT `se_year_fk` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.3 Sesi Latihan/Kegiatan

```sql
CREATE TABLE `extracurricular_sessions` (
  `id` char(36) NOT NULL,
  `extracurricular_id` char(36) NOT NULL,
  `date` date NOT NULL,
  `agenda` varchar(255) DEFAULT NULL COMMENT 'mis. Latihan rutin, Persiapan lomba, Ujian kenaikan tingkat',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_extracurricular_idx` (`extracurricular_id`,`date`),
  CONSTRAINT `sessions_extracurricular_fk` FOREIGN KEY (`extracurricular_id`) REFERENCES `extracurriculars`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.4 Kehadiran Latihan

```sql
CREATE TABLE `extracurricular_attendances` (
  `id` char(36) NOT NULL,
  `session_id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') NOT NULL DEFAULT 'hadir',
  `recorded_by` char(36) NOT NULL COMMENT 'FK ke users.id, biasanya pembina ekskul',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ea_unique` (`session_id`,`student_id`),
  CONSTRAINT `ea_session_fk` FOREIGN KEY (`session_id`) REFERENCES `extracurricular_sessions`(`id`) ON DELETE CASCADE,
  CONSTRAINT `ea_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `ea_recorder_fk` FOREIGN KEY (`recorded_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 4. Penjelasan Desain

| Keputusan Desain | Alasan |
|---|---|
| `coach_teacher_id` langsung di `extracurriculars`, bukan lewat `teacher_jabatans` | Satu ekskul cukup satu pembina utama, jadi FK langsung lebih simpel — mirip pola `classes.homeroom_teacher_id`. Jika ke depan perlu multi-pembina per ekskul, baru dipertimbangkan tabel pivot tambahan. |
| `student_extracurriculars` per `academic_year_id` | Siswa bisa berhenti/pindah ekskul tiap tahun ajaran — riwayat tahun lalu tidak boleh hilang/tertimpa. |
| Dipisah `extracurricular_sessions` dari `extracurricular_attendances` | Satu ekskul latihan berkali-kali (mingguan), jadi butuh identitas per sesi latihan dulu (tanggal & agenda), baru kehadiran dicatat per sesi — sama seperti pola `time_slots` vs kehadiran per jam pelajaran. |
| `status = 'nonaktif'/'keluar'` di pendaftaran | Membedakan siswa yang sedang cuti sementara (nonaktif) dari yang benar-benar keluar dari ekskul (keluar) — berguna untuk laporan keaktifan. |

---

## 5. Alur Bisnis

```
Admin/Waka Kesiswaan buat master ekskul
       │  (nama, pembina, jadwal, kuota)
       ▼
Siswa mendaftar ekskul (atau didaftarkan admin)
       │
       ▼
student_extracurriculars (status: aktif)
       │
Pembina buat sesi latihan tiap pertemuan
       ▼
extracurricular_sessions (tanggal + agenda)
       │
Pembina input kehadiran peserta
       ▼
extracurricular_attendances (hadir/izin/sakit/alpa)
       │
       ▼
Rekap keaktifan siswa per ekskul per semester/tahun
```

---

## 6. Hak Akses (Permission Baru)

Ditambahkan ke sistem jabatan dinamis yang sudah ada (`jabatan_permissions`):

| Permission Code | Wali Kelas | Pembina Ekskul | Waka Kesiswaan | Admin |
|---|:---:|:---:|:---:|:---:|
| `kelola-master-ekskul` | – | – | ✅ | ✅ |
| `input-kehadiran-ekskul` | – | ✅ | – | ✅ |
| `lihat-rekap-ekskul-sendiri` | – | ✅ | – | ✅ |
| `lihat-rekap-ekskul-sekolah` | – | – | ✅ | ✅ |

> **Catatan:** "Pembina Ekskul" bisa didaftarkan sebagai jabatan baru di `jabatans` (sama pola dengan Wali Kelas/BK), dengan `is_scoped_to_class = 0` karena cakupannya bukan per-kelas, melainkan per-ekstrakurikuler. Jika ingin dibuatkan scope otomatis (bukan sekadar `coach_teacher_id` di `extracurriculars`), bisa diperluas dengan menambah kolom `extracurricular_id` di `teacher_jabatans` — opsional, tergantung seberapa ketat kontrol akses yang diinginkan.

---

## 7. Halaman yang Dibutuhkan

- **Master Ekstrakurikuler** (Admin/Waka Kesiswaan): CRUD ekskul, tentukan pembina, jadwal, kuota.
- **Pendaftaran Ekskul** (Siswa): pilih ekskul yang diminati, lihat status pendaftaran (aktif/nonaktif/keluar).
- **Daftar Peserta per Ekskul** (Pembina): lihat siapa saja anggota ekskulnya.
- **Input Sesi & Kehadiran Latihan** (Pembina): buat sesi latihan baru, tandai kehadiran peserta.
- **Rekap Keaktifan Ekskul** (Waka Kesiswaan/Admin): persentase kehadiran per siswa per ekskul, dipakai untuk evaluasi atau syarat kenaikan kelas jika sekolah menerapkannya.
- **Riwayat Ekskul Siswa** (di kartu siswa, sejajar riwayat absensi/pelanggaran): ekskul apa saja yang pernah/sedang diikuti.

---

## 8. Posisi dalam Roadmap

Disarankan masuk **Fase 4** (setelah fondasi RBAC, absensi, kedisiplinan, dan piket berjalan stabil) — karena ekstrakurikuler bukan kebutuhan harian mendesak seperti absensi/piket, dan lebih optimal dibangun setelah pola tabel pivot per-tahun-ajaran (`student_extracurriculars`) bisa mencontoh langsung dari `teacher_jabatans` yang sudah teruji di Fase 1.
