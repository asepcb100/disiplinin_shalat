# Disiplin.in — Modul 8: Kartu Pelajar (dengan QR Absensi)

Kartu identitas fisik siswa yang sekaligus berfungsi sebagai alat **scan absensi otomatis** di gerbang — menggantikan absensi manual oleh guru piket untuk siswa yang melewati gerbang.

---

## 1. Tujuan

- Menyediakan kartu identitas resmi siswa (fisik, bisa dicetak).
- Menghubungkan kartu dengan **QR code unik** yang bisa di-scan di gerbang untuk mencatat kehadiran secara otomatis.
- Menyediakan mekanisme kartu hilang/rusak/cetak ulang tanpa merusak riwayat data lama.

---

## 2. Perubahan pada Tabel `students`

Tabel `students` yang sudah ada belum memiliki kolom foto. Tambahkan:

```sql
ALTER TABLE `students`
  ADD COLUMN `photo_path` varchar(255) DEFAULT NULL COMMENT 'foto siswa untuk kartu pelajar' AFTER `full_name`;
```

---

## 3. Skema Tabel Baru

### 3.1 Kartu Pelajar

```sql
CREATE TABLE `student_cards` (
  `id` char(36) NOT NULL,
  `student_id` char(36) NOT NULL,
  `card_number` varchar(30) NOT NULL COMMENT 'nomor kartu tercetak, mis. 2026-0001',
  `rfid_uid` varchar(64) NOT NULL COMMENT 'UID unik dari chip RFID kartu — nilai yang sama juga di-encode sebagai QR pada kartu (dua metode baca, satu identitas)',
  `academic_year_id` char(36) NOT NULL COMMENT 'tahun ajaran saat kartu diterbitkan',
  `issued_date` date NOT NULL,
  `valid_until` date NOT NULL COMMENT 'mis. akhir jenjang (3 tahun untuk SMA) atau per tahun ajaran, sesuai kebijakan sekolah',
  `status` enum('aktif','hilang','rusak','tidak_berlaku') NOT NULL DEFAULT 'aktif',
  `replaced_by_card_id` char(36) DEFAULT NULL COMMENT 'jika kartu ini sudah digantikan kartu baru (hilang/rusak)',
  `printed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_cards_number_unique` (`card_number`),
  UNIQUE KEY `student_cards_rfid_uid_unique` (`rfid_uid`),
  KEY `student_cards_student_idx` (`student_id`),
  CONSTRAINT `student_cards_student_fk` FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  CONSTRAINT `student_cards_year_fk` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years`(`id`) ON DELETE CASCADE,
  CONSTRAINT `student_cards_replaced_fk` FOREIGN KEY (`replaced_by_card_id`) REFERENCES `student_cards`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.2 Log Scan Kartu (Gerbang) — Mendukung 2 Metode Baca

```sql
CREATE TABLE `card_scans` (
  `id` char(36) NOT NULL,
  `student_card_id` char(36) NOT NULL,
  `scan_method` enum('rfid','qrcode') NOT NULL DEFAULT 'rfid' COMMENT 'rfid = tap kartu ke reader, qrcode = scan QR manual (fallback jika reader tidak tersedia)',
  `scan_type` enum('masuk','keluar') NOT NULL,
  `scanned_at` datetime NOT NULL,
  `scan_location` varchar(100) DEFAULT NULL COMMENT 'mis. Gerbang Utama, Gerbang Belakang',
  `device_info` varchar(150) DEFAULT NULL COMMENT 'identitas perangkat/scanner yang dipakai',
  `resulting_attendance_id` char(36) DEFAULT NULL COMMENT 'FK ke attendances.id, jika scan ini memicu pencatatan absensi otomatis',
  `is_valid` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0 jika kartu berstatus tidak aktif saat di-scan (ditolak sistem)',
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `card_scans_card_idx` (`student_card_id`,`scanned_at`),
  CONSTRAINT `card_scans_card_fk` FOREIGN KEY (`student_card_id`) REFERENCES `student_cards`(`id`) ON DELETE CASCADE,
  CONSTRAINT `card_scans_attendance_fk` FOREIGN KEY (`resulting_attendance_id`) REFERENCES `attendances`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.3 Perluasan Tabel `attendances` (untuk jam pulang)

Tabel `attendances` yang sudah dirancang di Modul 1 baru punya `check_in_time`. Tambahkan kolom jam keluar, supaya scan pulang juga tercatat di baris yang sama:

```sql
ALTER TABLE `attendances`
  ADD COLUMN `check_out_time` time DEFAULT NULL AFTER `check_in_time`;
```

---

## 4. Kenapa RFID UID Jadi Sumber Kebenaran Tunggal, dan QR Cuma Representasinya

Kartu pelajar di sini pakai **RFID fisik sebagai identitas utama**. QR code yang tercetak di kartu **bukan identitas kedua yang terpisah** — isinya persis `rfid_uid` yang sama, cuma bentuk lain supaya bisa dibaca kamera HP kalau reader RFID di gerbang sedang tidak tersedia/rusak. Satu kartu = satu identitas, dua cara membacanya.

**Kenapa tidak dipisah jadi dua token berbeda (RFID sendiri, QR sendiri):**
- Kalau dipisah, ada risiko dua identitas itu **tidak sinkron** — misalnya kartu diganti tapi cuma salah satu (RFID atau QR) yang ter-update.
- Dengan satu nilai (`rfid_uid`) dipakai untuk keduanya, validasi status kartu (`aktif`/`hilang`/`rusak`) otomatis berlaku sama untuk metode manapun yang dipakai siswa saat scan.

**Catatan keamanan (perlu diketahui, bukan penghalang):**
UID pada chip RFID tipe umum/murah (MIFARE Classic, paling sering dipakai untuk kartu absensi sekolah) tertanam permanen dari pabrik kartu dan **secara teknis bisa diklon** dengan alat pembaca RFID yang dijual bebas — beda dengan token acak murni buatan aplikasi yang bisa "dicabut" kapan saja tanpa mengubah fisik kartu. Untuk kebutuhan sekolah, ini umumnya risiko yang **bisa diterima** (butuh niat & alat khusus, bukan kejadian yang mudah terjadi tanpa sengaja), dan validasi tetap dilakukan di level aplikasi lewat `student_cards.status` — begitu status diubah jadi `hilang`, sistem otomatis menolak scan meski secara fisik UID kartu lama masih terbaca oleh alat lain. Jika sekolah menginginkan keamanan lebih tinggi, bisa dipertimbangkan kartu tipe MIFARE DESFire yang mendukung enkripsi — ini murni soal pemilihan hardware, tidak mengubah desain tabel di atas.

---

## 5. Alur Bisnis

### 5.1 Penerbitan Kartu

```
Admin siapkan data siswa (foto, kelas, dll — sudah ada di students)
         │
         ▼
Kartu RFID fisik kosong ditempelkan ke reader pendaftaran
         │
         ▼
Sistem baca rfid_uid dari chip → simpan ke student_cards (status: aktif)
         │
         ▼
Sistem generate QR code berisi rfid_uid yang sama
         │
         ▼
Cetak kartu fisik (desain di bagian 7): depan foto+data, belakang QR+ttd Kepsek
```

### 5.2 Scan Absensi di Gerbang (2 Metode)

```
Siswa tiba di gerbang
         │
   ┌─────┴─────┐
   ▼           ▼
Tap kartu ke        Scan QR pakai kamera HP
RFID reader         (fallback, reader RFID
(metode utama,      tidak tersedia/rusak)
paling cepat)
   │                │
   └───────┬────────┘
           ▼
   Sistem baca rfid_uid (sama untuk kedua metode)
   → cari student_card yang cocok
           │
   ┌───────┴───────┐
   ▼               ▼
status='aktif'    status≠'aktif'
   │               │
   ▼               ▼
card_scans        card_scans
(is_valid=1,      (is_valid=0, ditolak,
scan_method        scan_method dicatat
dicatat rfid/qr)   tetap untuk audit)
   │               │
   ▼               ▼
Buat/update       Tampilkan peringatan
attendances       ke guru piket
(check_in_time,   ("kartu hilang/
status=hadir      tidak berlaku")
atau terlambat)
```

Saat siswa pulang, scan ulang dengan `scan_type = 'keluar'` (metode RFID atau QR, keduanya tetap didukung) → mengisi `attendances.check_out_time` pada baris yang sama (tidak membuat baris baru).

### 5.3 Kartu Hilang/Rusak

```
Siswa/ortu lapor kartu hilang atau rusak
         │
         ▼
Admin ubah status kartu lama → 'hilang'/'rusak'
(qr_token lama otomatis tidak diterima sistem saat di-scan)
         │
         ▼
Admin terbitkan kartu baru (student_cards baris baru)
         │
         ▼
Kartu lama diisi kolom replaced_by_card_id → menunjuk kartu baru
(riwayat scan kartu lama tetap tersimpan untuk audit)
```

---

## 6. Integrasi dengan Modul yang Sudah Ada

| Modul | Kaitan |
|---|---|
| **Absensi (Modul 1)** | Scan masuk otomatis mengisi `attendances`, menggantikan input manual wali kelas untuk siswa yang melewati gerbang. Wali kelas tetap bisa koreksi manual jika ada kendala teknis (scanner error, kartu ketinggalan). |
| **Guru Piket (Modul 2)** | Guru piket memegang alat scan di gerbang; jika ada `card_scans.is_valid = 0` (kartu bermasalah), otomatis muncul di dashboard piket untuk ditindaklanjuti manual (dicatat di `duty_logs` seperti biasa). |
| **Izin Siswa (`student_permits`)** | Saat siswa dengan izin yang sudah disetujui scan keluar, sistem bisa otomatis mencocokkan `card_scans` dengan `student_permits` yang aktif, mengurangi kebutuhan verifikasi manual guru piket. |
| **Profil Sekolah (Modul 6)** | Logo, nama sekolah, alamat, nama & tanda tangan Kepsek dipakai langsung untuk desain cetak kartu (lihat bagian 7). |

---

## 7. Rancangan Tampilan Kartu (Layout)

**Ukuran standar:** 8.6 cm × 5.4 cm (ukuran kartu ID/ATM), portrait atau landscape — landscape lebih umum dipakai untuk kartu pelajar.

### Sisi Depan
```
┌─────────────────────────────────────────┐
│  [Logo]   NAMA SEKOLAH                   │
│           KARTU PELAJAR                  │
│  ┌───────┐                               │
│  │ Foto  │   Nama: ....................  │
│  │ Siswa │   NIS/NISN: ................  │
│  │       │   Kelas: ...................  │
│  └───────┘   Berlaku s.d: ..............  │
└─────────────────────────────────────────┘
```

### Sisi Belakang
```
┌─────────────────────────────────────────┐
│  Alamat Sekolah: ........................│
│  Telp/Email: ............................│
│                                           │
│         [QR Code]                        │
│                                           │
│  Kartu ini adalah milik sekolah,          │
│  wajib dikembalikan jika siswa pindah/    │
│  lulus. Jika ditemukan, harap kembalikan  │
│  ke alamat di atas.                       │
│                                           │
│  ......................                  │
│  (ttd Kepsek — dari school_profiles)      │
│  Nama Kepsek                              │
└─────────────────────────────────────────┘
```

Semua elemen di atas (`logo_path`, `name`, `address`, `principal_name`, `principal_signature_path`) sudah tersedia dari tabel `school_profiles` (Modul 6) — jadi desain kartu tinggal mengambil data itu secara otomatis saat proses cetak/generate PDF.

---

## 8. Halaman yang Dibutuhkan

- **Kelola Kartu Pelajar** (Admin): daftar semua kartu siswa, filter per kelas/status, tombol terbitkan kartu baru.
- **Cetak Kartu (batch)** (Admin): pilih satu kelas/beberapa siswa sekaligus → generate PDF layout kartu siap cetak (depan+belakang).
- **Lapor Kartu Hilang/Rusak** (Admin, atau via pengajuan siswa/ortu): ubah status kartu, otomatis picu penerbitan kartu pengganti.
- **Dashboard Scan Gerbang** (Guru Piket): tampilan real-time siswa yang baru scan masuk, serta notifikasi jika ada scan gagal/kartu bermasalah.
- **Riwayat Scan per Siswa** (di kartu siswa, sejajar riwayat absensi lain): histori jam masuk/keluar dari data `card_scans`.

---

## 9. Catatan Teknis

- **Perangkat scan**: metode utama pakai **RFID reader USB/serial** yang terhubung ke perangkat guru piket (laptop/mini-PC di pos gerbang) — cepat, tinggal tap, tidak perlu buka aplikasi kamera. Metode QR jadi **cadangan**, cukup pakai kamera HP/tablet dengan aplikasi web scan sederhana (kamera browser + library QR reader), dipakai kalau reader RFID sedang rusak/tidak tersedia (mis. saat kunjungan ke lokasi lain, kegiatan luar sekolah).
- **Mode offline**: jika koneksi internet di gerbang tidak stabil, pertimbangkan mekanisme antrian lokal (simpan scan sementara di perangkat, sinkron ke server saat online kembali) — masuk pertimbangan fase lanjut, bukan wajib di versi awal.
- **Duplikasi scan**: siswa yang scan berkali-kali di jam yang sama (mis. keluar-masuk UKS) tidak boleh menimpa `check_in_time` pertama — gunakan aturan "ambil scan `masuk` paling awal untuk `check_in_time`, `keluar` paling akhir untuk `check_out_time`" per hari, berlaku sama untuk kedua `scan_method`.
- **Validasi status kartu** dilakukan di sisi server tiap kali scan masuk (baik lewat RFID maupun QR), bukan hanya membaca chip/QR secara lokal — supaya kartu yang baru saja dilaporkan hilang **langsung** tertolak meski fisik kartunya masih terbaca oleh reader/kamera manapun.
- **Pemilihan tipe kartu RFID**: MIFARE Classic (paling umum & murah) cukup untuk kebutuhan absensi sekolah biasa; MIFARE DESFire (mendukung enkripsi) jadi opsi jika sekolah menginginkan keamanan lebih tinggi — pilihan ini murni soal procurement hardware, tidak memengaruhi struktur tabel yang sudah dirancang.

---

## 10. Posisi dalam Roadmap

Disarankan masuk **Fase 2 lanjutan atau Fase 3 awal** — setelah Modul Absensi (Fase 1) dan Modul Guru Piket (Fase 2) berjalan stabil, karena kartu pelajar ini pada dasarnya adalah **otomatisasi** dari proses yang sudah ada (absensi manual di gerbang), bukan modul yang berdiri sendiri dari nol.
