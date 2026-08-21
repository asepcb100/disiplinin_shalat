# Disiplin.in — Modul 3B: Kunjungan Rumah (Home Visit) BK

Perluasan dari **Modul 3: Kedisiplinan Siswa & Poin Ketidakdisiplinan**. Modul ini mencatat proses BK/Waka Kesiswaan berkunjung ke rumah siswa sebagai bagian dari pembinaan, lengkap dengan laporan hasil kunjungan.

---

## 1. Tujuan

Menyediakan alur digital untuk:
- Menjadwalkan rencana kunjungan rumah siswa.
- Mencatat hasil kunjungan secara terstruktur (temuan, respons orang tua, rencana tindak lanjut).
- Menghubungkan kunjungan dengan riwayat pelanggaran/sanksi siswa (jika relevan) tanpa memaksakan urutan kaku.
- Menyediakan arsip & laporan resmi (berita acara) yang bisa dicetak.

---

## 2. Kenapa Perlu Tabel Terpisah (bukan digabung ke `sanctions`)

| | `sanctions` (sudah ada) | `home_visits` (baru) |
|---|---|---|
| Isi | Jenis tindak lanjut (teguran, skorsing, dll) | Proses kunjungan fisik: rencana → pelaksanaan → laporan |
| Struktur data | Ringkas: tipe, tanggal, catatan | Kaya: siapa ditemui, temuan, komitmen ortu, rencana lanjut |
| Wajib terkait pelanggaran? | Ya, biasanya | Tidak selalu — bisa juga permintaan ortu atau kasus khusus |
| Urutan | Biasanya setelah pelanggaran diverifikasi | Fleksibel — bisa sebelum atau sesudah keputusan sanksi |

Kunjungan rumah punya siklus hidupnya sendiri (direncanakan → dilaksanakan → dilaporkan), sehingga butuh tabel dengan status dan field laporan sendiri.

---

## 3. Skema Tabel

```sql
CREATE TABLE `home_visits` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `related_violation_id` char(36) DEFAULT NULL COMMENT 'jika kunjungan dipicu pelanggaran tertentu',
  `related_sanction_id` char(36) DEFAULT NULL COMMENT 'jika kunjungan bagian dari tindak lanjut sanksi',
  `trigger_reason` enum('poin_ambang','permintaan_ortu','kasus_khusus','tindak_lanjut_sanksi','rutin') NOT NULL,
  `conducted_by` char(36) NOT NULL COMMENT 'FK ke users.id, BK/Waka Kesiswaan yang berkunjung',
  `companion_names` varchar(255) DEFAULT NULL COMMENT 'nama pendamping lain, jika ada (wali kelas/guru lain)',
  `planned_date` date NOT NULL,
  `visit_date` date DEFAULT NULL COMMENT 'tanggal kunjungan benar-benar terjadi',
  `address_visited` text DEFAULT NULL,
  `family_met` varchar(150) DEFAULT NULL COMMENT 'nama & hubungan keluarga yang ditemui, mis. Ibu kandung',
  `findings` text DEFAULT NULL COMMENT 'hasil temuan/observasi di lapangan',
  `parent_response` text DEFAULT NULL COMMENT 'tanggapan/komitmen dari orang tua',
  `follow_up_plan` text DEFAULT NULL COMMENT 'rencana tindak lanjut hasil kunjungan',
  `attachment_path` varchar(255) DEFAULT NULL COMMENT 'foto dokumentasi/berita acara',
  `status` enum('direncanakan','dilaksanakan','dibatalkan') NOT NULL DEFAULT 'direncanakan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `home_visits_student_idx` (`student_id`),
  CONSTRAINT `home_visits_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `home_visits_violation_fk` FOREIGN KEY (`related_violation_id`) REFERENCES `violations`(`id`) ON DELETE SET NULL,
  CONSTRAINT `home_visits_sanction_fk` FOREIGN KEY (`related_sanction_id`) REFERENCES `sanctions`(`id`) ON DELETE SET NULL,
  CONSTRAINT `home_visits_conductor_fk` FOREIGN KEY (`conducted_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Penjelasan Field Kunci

| Kolom | Kenapa dibuat begini |
|---|---|
| `trigger_reason` | Kunjungan rumah tidak selalu karena pelanggaran — bisa karena poin mendekati ambang batas, permintaan orang tua sendiri, kasus khusus (masalah keluarga), tindak lanjut sanksi, atau kunjungan rutin pembinaan. |
| `related_violation_id` / `related_sanction_id` | Keduanya **nullable**, dan tidak wajib diisi bersamaan. Kadang kunjungan dulu baru diputuskan sanksinya, kadang sanksi dulu baru kunjungan sebagai tindak lanjutnya. |
| `planned_date` vs `visit_date` | Dipisah karena rencana kunjungan bisa mundur/gagal (`status = dibatalkan`) — penting untuk mengukur berapa persen rencana kunjungan yang benar-benar terlaksana. |
| `findings`, `parent_response`, `follow_up_plan` | Dipisah jadi 3 kolom (bukan satu catatan besar) supaya format laporan cetak otomatis rapi per bagian — sesuai format berita acara yang biasa diminta sekolah/dinas. |
| `companion_names` | Kunjungan rumah sering tidak dilakukan sendirian — wali kelas atau guru lain kadang ikut serta. |

---

## 4. Alur Proses

```
Pemicu kunjungan:
  - Poin siswa capai ambang batas (dari student_points)
  - Permintaan orang tua
  - Kasus khusus / rutin pembinaan
  - Tindak lanjut dari sanctions
              │
              ▼
   home_visits dibuat (status: direncanakan)
   BK/Waka Kesiswaan tentukan planned_date
              │
              ▼
   Kunjungan dilaksanakan di lapangan
              │
              ▼
   home_visits diperbarui (status: dilaksanakan)
   → isi visit_date, family_met, findings,
     parent_response, follow_up_plan, attachment_path
              │
        ┌─────┴─────┐
        ▼           ▼
  sanctions baru   notifications
  (jika perlu      (ke wali kelas/
  tindak lanjut     Waka Kesiswaan,
  lebih lanjut)     laporan selesai)
```

---

## 5. Halaman yang Dibutuhkan

| Halaman | Pengguna | Permission |
|---|---|---|
| **Jadwal Kunjungan Rumah** — daftar rencana kunjungan, siapa yang harus dikunjungi & kapan | BK, Waka Kesiswaan | `kelola-sanksi` (atau permission baru `kelola-kunjungan-rumah`, lihat catatan di bagian 7) |
| **Form Buat Rencana Kunjungan** — pilih siswa, alasan, tanggal rencana | BK, Waka Kesiswaan | sama seperti di atas |
| **Form Laporan Hasil Kunjungan** — diisi setelah kunjungan selesai | BK yang melakukan kunjungan | sama seperti di atas |
| **Riwayat Kunjungan per Siswa** — muncul di kartu siswa, sejajar dengan riwayat pelanggaran & sanksi | BK, Waka Kesiswaan, Wali Kelas (read-only untuk kelasnya) | `lihat-rekap-kelas-sendiri` / `lihat-rekap-sekolah` |
| **Export Laporan Kunjungan (PDF)** — format berita acara resmi untuk arsip sekolah | BK, Waka Kesiswaan | `export-laporan` |

---

## 6. Notifikasi Terkait

Menambah jenis baru pada `notifications.type` (melanjutkan penambahan yang sudah direncanakan sebelumnya):

```sql
ALTER TABLE `notifications`
  MODIFY `type` enum(
    'schedule_published','schedule_changed','substitution',
    'attendance_alert','violation_recorded','point_warning','sanction_issued',
    'home_visit_scheduled','home_visit_completed'
  ) NOT NULL;
```

| Kejadian | Penerima | Jenis |
|---|---|---|
| Kunjungan rumah dijadwalkan | Wali kelas siswa terkait | `home_visit_scheduled` |
| Laporan kunjungan selesai diisi | Waka Kesiswaan, Wali Kelas | `home_visit_completed` |

---

## 7. Catatan Teknis & Keputusan yang Perlu Diambil

- **Permission**: saat ini kunjungan rumah memakai permission `kelola-sanksi` yang sudah ada (karena satu rumpun BK/Waka Kesiswaan). Jika sekolah ingin memisahkan hak akses lebih detail (misal BK biasa boleh *lihat* tapi cuma Waka Kesiswaan boleh *hapus* jadwal kunjungan), tinggal tambah baris baru di `jabatan_permissions` — tidak perlu ubah struktur tabel.
- **`companion_names`** sengaja disimpan sebagai teks bebas (bukan relasi ke `teachers`), karena pendamping kadang bukan guru (misal petugas keamanan atau pihak lain) — jika ke depan perlu pelaporan siapa guru yang paling sering ikut kunjungan, bisa dipertimbangkan pivot table tambahan di fase lanjut.
- **`attachment_path`** disarankan menyimpan path folder per kunjungan (bisa lebih dari satu foto/dokumen) — jika butuh multi-file, pertimbangkan tabel terpisah `home_visit_attachments` di fase lanjut, bukan menumpuk banyak path di satu kolom.
- Data kunjungan rumah bersifat sensitif (menyentuh kondisi keluarga siswa) — pastikan akses `findings` dan `parent_response` **tidak** ditampilkan di portal siswa/orang tua secara mentah; cukup notifikasi bahwa kunjungan telah dilaksanakan, tanpa membocorkan isi laporan internal BK.

---

## 8. Posisi dalam Roadmap Pengembangan

Disarankan masuk **Fase 3** (bersamaan dengan `sanctions` dan notifikasi), karena modul ini bergantung pada:
- `student_points` & `violations` (Fase 1) — sebagai salah satu pemicu kunjungan.
- `sanctions` (Fase 3) — sebagai kemungkinan hasil tindak lanjut.
- Sistem notifikasi (Fase 3) — untuk memberi tahu pihak terkait.
