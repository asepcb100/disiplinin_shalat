# Disiplin.in — Modul 10: Jurnal Mengajar Guru

Fokus modul ini disederhanakan: **guru** mencatat proses mengajar di **kelas** tertentu — SK/KD, materi, tugas individu/kelompok, dan absensi **siswa** di kelas itu. Tidak melibatkan peran lain (Kepala Sekolah, Wali Kelas, pengurus kelas) — murni interaksi guru–kelas–siswa.

---

## 1. Kenapa Ini Beda dari Modul Absensi yang Sudah Ada

| | Absensi Gerbang (RFID/QR/Manual) | Absensi dalam Jurnal Mengajar |
|---|---|---|
| Mengukur | Siswa ada di sekolah atau tidak (hari itu) | Siswa ikut **pelajaran tertentu** atau tidak (jam itu) |
| Diisi oleh | Sistem otomatis (scan) atau guru piket | Guru mata pelajaran yang sedang mengajar |
| Granularitas | 1x per hari (masuk/pulang) | 1x per jam pelajaran |

Keduanya saling melengkapi, bukan saling menggantikan — makanya perlu tabel terpisah, bukan menumpuk ke tabel `attendances` yang sudah ada.

---

## 2. Skema Tabel

### 2.1 Jurnal Mengajar (Induk)

```sql
CREATE TABLE `teaching_journals` (
  `id` char(36) NOT NULL,
  `schedule_entry_id` char(36) DEFAULT NULL COMMENT 'FK ke schedule_entries — auto-isi kelas/mapel/jam jika mengajar sesuai jadwal',
  `teacher_id` char(36) NOT NULL,
  `class_id` char(36) NOT NULL,
  `subject_id` char(36) NOT NULL,
  `academic_year_id` char(36) NOT NULL,
  `time_slot_id` char(36) DEFAULT NULL COMMENT 'jam ke berapa',
  `date` date NOT NULL,
  `standar_kompetensi` text DEFAULT NULL,
  `kompetensi_dasar` text DEFAULT NULL,
  `materi` text NOT NULL COMMENT 'ringkasan materi/topik yang disampaikan',
  `catatan` text DEFAULT NULL COMMENT 'kendala atau hal khusus selama pelajaran',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tj_teacher_date_idx` (`teacher_id`,`date`),
  KEY `tj_class_subject_idx` (`class_id`,`subject_id`,`academic_year_id`),
  CONSTRAINT `tj_schedule_entry_fk` FOREIGN KEY (`schedule_entry_id`) REFERENCES `schedule_entries`(`id`) ON DELETE SET NULL,
  CONSTRAINT `tj_teacher_fk` FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE CASCADE,
  CONSTRAINT `tj_class_fk` FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
  CONSTRAINT `tj_subject_fk` FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE,
  CONSTRAINT `tj_year_fk` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE,
  CONSTRAINT `tj_timeslot_fk` FOREIGN KEY (`time_slot_id`) REFERENCES `time_slots`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Kenapa `schedule_entry_id` nullable, bukan wajib:** guru tidak selalu mengajar persis sesuai jadwal baku (ada kelas pengganti, jam tambahan). Saat diisi, form otomatis menarik data kelas/mapel/jam supaya guru tidak input ulang manual.

**Kenapa `teacher_id`/`class_id`/`subject_id` tetap disalin langsung** (bukan hanya mengandalkan join ke `schedule_entries`): kalau jadwal berubah di kemudian hari, riwayat jurnal pertemuan yang sudah lewat tidak ikut berubah.

### 2.2 Absensi per Sesi Mengajar

```sql
CREATE TABLE `journal_attendances` (
  `id` char(36) NOT NULL,
  `teaching_journal_id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `status` enum('hadir','izin','sakit','alpa') NOT NULL DEFAULT 'hadir',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ja_unique` (`teaching_journal_id`,`student_id`),
  CONSTRAINT `ja_journal_fk` FOREIGN KEY (`teaching_journal_id`) REFERENCES `teaching_journals`(`id`) ON DELETE CASCADE,
  CONSTRAINT `ja_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Saat jurnal dibuat, sistem otomatis mengisi baris untuk **seluruh siswa di kelas tersebut** dengan status default `hadir` — guru tinggal mengubah status siswa yang tidak hadir, mengikuti pola "catat yang tidak hadir saja" seperti buku jurnal kelas fisik yang biasa dipakai sekolah.

### 2.3 Tugas (Individu/Kelompok)

```sql
CREATE TABLE `assignments` (
  `id` char(36) NOT NULL,
  `teaching_journal_id` char(36) NOT NULL,
  `type` enum('individu','kelompok') NOT NULL DEFAULT 'individu',
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `group_notes` text DEFAULT NULL COMMENT 'catatan pembagian kelompok, jika type=kelompok',
  `due_date` date DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assignments_journal_idx` (`teaching_journal_id`),
  CONSTRAINT `assignments_journal_fk` FOREIGN KEY (`teaching_journal_id`) REFERENCES `teaching_journals`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 3. Alur Pengisian

```
Guru membuka menu Jurnal Mengajar
              │
              ▼
   Pilih dari jadwal hari ini (schedule_entry)
   ATAU buat entri manual (di luar jadwal)
              │
              ▼
   Sistem auto-isi: kelas, mapel, jam, tanggal
   Sistem auto-generate daftar siswa kelas tsb
   (semua berstatus 'hadir' secara default)
              │
              ▼
   Guru isi SK/KD dan materi
              │
              ▼
   Guru koreksi status siswa yang tidak hadir
   (izin/sakit/alpa) — journal_attendances
              │
              ▼
   (Opsional) Guru tambahkan tugas
   — pilih individu/kelompok, judul, deadline
              │
              ▼
   Jurnal tersimpan, muncul di riwayat jurnal guru ybs
```

---

## 4. Integrasi dengan Rancangan Sidebar Sebelumnya

```
── FITUR UTAMA ──
• Absensi
• Jurnal Mengajar          ← BARU
   ▸ Isi Jurnal Hari Ini
   ▸ Riwayat Jurnal Saya
• Kesiswaan
```

---

## 5. Hak Akses (Permission)

| Permission Code | Guru Mapel | Admin |
|---|:---:|:---:|
| `isi-jurnal-mengajar` | ✅ (kelas yang diajar saja) | ✅ |
| `edit-jurnal-sendiri` | ✅ (jurnal miliknya) | ✅ |
| `lihat-jurnal-sekolah` | – | ✅ |

---

## 6. Posisi dalam Roadmap

Disarankan masuk **Fase 2 lanjutan atau Fase 3 awal** (setelah fondasi RBAC & absensi gerbang stabil) — karena modul ini dipakai setiap hari oleh setiap guru.
