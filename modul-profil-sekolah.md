# Disiplin.in — Modul 6: Profil Sekolah

Tabel ini menyimpan data identitas sekolah (kop surat) beserta nama & tanda tangan Kepala Sekolah, untuk dipakai berulang di semua dokumen cetak (laporan piket, sanksi, kunjungan rumah) dan **kartu pelajar**.

---

## 1. Tujuan

- Menyediakan satu sumber data identitas sekolah yang konsisten untuk seluruh dokumen resmi & cetak.
- Menghindari input manual berulang (logo, alamat, nama Kepsek) tiap kali membuat laporan atau kartu pelajar.
- Menjadi dasar data untuk rancangan **Kartu Pelajar** selanjutnya.

---

## 2. Skema Tabel

```sql
CREATE TABLE `school_profiles` (
  `id` char(36) NOT NULL,
  `npsn` varchar(20) DEFAULT NULL COMMENT 'Nomor Pokok Sekolah Nasional',
  `name` varchar(150) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL COMMENT 'kelurahan/desa',
  `district` varchar(100) DEFAULT NULL COMMENT 'kecamatan',
  `city` varchar(100) DEFAULT NULL COMMENT 'kabupaten/kota',
  `province` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `website` varchar(150) DEFAULT NULL,
  `accreditation_level` enum('A','B','C','Belum Terakreditasi') DEFAULT NULL,
  `accreditation_number` varchar(50) DEFAULT NULL,
  `accreditation_valid_until` date DEFAULT NULL,
  `school_stamp_path` varchar(255) DEFAULT NULL COMMENT 'gambar stempel sekolah',
  `principal_name` varchar(150) NOT NULL COMMENT 'nama Kepala Sekolah',
  `principal_nip` varchar(30) DEFAULT NULL COMMENT 'NIP Kepala Sekolah, jika PNS',
  `principal_signature_path` varchar(255) DEFAULT NULL COMMENT 'scan tanda tangan Kepsek, PNG transparan disarankan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 3. Penjelasan Field

| Kolom | Keterangan |
|---|---|
| `npsn` | Nomor Pokok Sekolah Nasional, biasanya wajib tercantum di dokumen resmi/laporan ke dinas |
| `name` | Nama sekolah, tampil di kop surat & header kartu pelajar |
| `logo_path` | Logo sekolah, dipakai di kop surat & pojok kartu pelajar |
| `address`, `village`, `district`, `city`, `province`, `postal_code` | Alamat lengkap, dipecah per bagian agar bisa ditampilkan fleksibel (mis. hanya kota di kartu, alamat lengkap di laporan) |
| `phone`, `email`, `website` | Kontak sekolah, biasanya muncul di footer laporan cetak |
| `accreditation_level`, `accreditation_number`, `accreditation_valid_until` | Info akreditasi, sering diminta tampil di dokumen resmi/laporan ke dinas |
| `school_stamp_path` | Gambar stempel sekolah, biasa ditumpuk sebagian di atas tanda tangan Kepsek pada dokumen cetak |
| `principal_name` | Nama Kepala Sekolah aktif, tampil di blok pengesahan dokumen & kartu pelajar |
| `principal_nip` | NIP Kepsek, wajib di beberapa dokumen resmi (opsional jika bukan PNS) |
| `principal_signature_path` | Gambar scan tanda tangan Kepsek, disimpan sebagai file (bukan teks) agar bisa langsung ditempel di dokumen/kartu |

---

## 4. Sifat Tabel: Singleton

Tabel ini didesain **singleton** — hanya diisi **satu baris** untuk mewakili satu sekolah, mengikuti pola tabel `settings` yang sudah ada di database existing (`jadwal.sql`). Data cukup diisi sekali lewat halaman **Profil Sekolah**, lalu dipakai berulang di seluruh sistem.

> **Catatan pengembangan lanjut:** jika ke depan Disiplin.in dipakai lintas beberapa sekolah (multi-tenant), sifat singleton ini tinggal dilepas (boleh banyak baris, satu baris per sekolah) tanpa perlu mengubah struktur kolom yang sudah ada.

---

## 5. Kegunaan di Dokumen Lain

| Dokumen | Field yang dipakai |
|---|---|
| Laporan Piket Harian | `name`, `logo_path`, `address` (kop surat) |
| Surat Sanksi / Panggilan Orang Tua | `name`, `logo_path`, `principal_name`, `principal_signature_path`, `school_stamp_path` |
| Laporan Kunjungan Rumah | `name`, `logo_path`, `address` |
| **Kartu Pelajar** (rancangan selanjutnya) | `logo_path`, `name`, `address`, `principal_name`, `principal_signature_path`, `school_stamp_path` |

---

## 6. Halaman yang Dibutuhkan

- **Profil Sekolah** (Admin): form isi/edit identitas sekolah — logo, nama, alamat, akreditasi, nama & tanda tangan Kepsek, stempel. Cukup diisi/diperbarui sekali di awal setup atau saat ada pergantian Kepsek.

---

## 7. Posisi dalam Roadmap

Disarankan masuk **Fase 1** (fondasi), meski tidak berkaitan langsung dengan absensi/kedisiplinan — karena data ini jadi prasyarat sebelum modul manapun bisa menghasilkan dokumen cetak (laporan, surat, maupun kartu pelajar).
