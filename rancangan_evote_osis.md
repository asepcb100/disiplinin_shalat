# Rancangan Fitur E-Vote OSIS

Dokumen ini berisi rancangan penambahan fitur **E-Vote OSIS** pada database `disiplinin`. Rancangan mengikuti konvensi yang sudah ada di database (id UUID `char(36)`, `created_at`/`updated_at` nullable, charset `utf8mb4`, collation `utf8mb4_unicode_ci`, engine `InnoDB`, foreign key dipisah di bagian akhir).

---

## 1. Ketentuan Dasar

| Ketentuan | Keputusan |
|---|---|
| Siapa yang berhak vote | Semua siswa & guru/staff (referensi ke tabel `users`) |
| Skema periode | Satu periode aktif (sederhana), namun tabel tetap mendukung histori banyak periode |
| Data pendukung paslon | Foto paslon + dokumen PDF visi-misi |
| Pencegahan vote ganda | 1 user hanya bisa vote 1 kali per periode (unique constraint) |

---

## 2. Struktur Tabel Baru

### 2.1 `election_periods` — Periode Pemilihan

Menyimpan informasi event pemilihan: judul, jadwal (tanggal & jam), dan status berjalannya pemilihan.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | char(36) | Primary key (UUID) |
| `academic_year_id` | char(36) | FK → `academic_years.id`, opsional |
| `title` | varchar(150) | Judul pemilihan |
| `description` | text | Deskripsi/keterangan pemilihan |
| `start_datetime` | datetime | Tanggal & jam mulai pemilihan |
| `end_datetime` | datetime | Tanggal & jam selesai pemilihan |
| `status` | enum | `draft`, `scheduled`, `ongoing`, `closed` |
| `is_active` | tinyint(1) | Penanda periode yang sedang aktif |
| `created_by` | char(36) | FK → `users.id`, admin pembuat |
| `created_at`, `updated_at` | timestamp | Nullable |

### 2.2 `election_candidates` — Pasangan Calon (Paslon)

Menyimpan data ketua & wakil ketua OSIS beserta visi, misi, dan dokumen pendukung.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | char(36) | Primary key (UUID) |
| `election_period_id` | char(36) | FK → `election_periods.id` |
| `candidate_number` | smallint | Nomor urut paslon (unik per periode) |
| `chairman_name` | varchar(150) | Nama calon ketua |
| `chairman_student_id` | char(36) | FK → `students.id`, opsional |
| `chairman_photo_path` | varchar(255) | Path foto ketua |
| `vice_chairman_name` | varchar(150) | Nama calon wakil ketua |
| `vice_chairman_student_id` | char(36) | FK → `students.id`, opsional |
| `vice_chairman_photo_path` | varchar(255) | Path foto wakil ketua |
| `pair_photo_path` | varchar(255) | Path foto pasangan (ketua+wakil) |
| `vision` | text | Visi paslon |
| `mission` | text | Misi paslon |
| `document_path` | varchar(255) | Path dokumen PDF visi-misi lengkap |
| `is_active` | tinyint(1) | Status aktif paslon |
| `created_at`, `updated_at` | timestamp | Nullable |

### 2.3 `election_candidate_programs` — Program Unggulan

Menyimpan daftar program unggulan tiap paslon (relasi 1 paslon → banyak program).

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | char(36) | Primary key (UUID) |
| `candidate_id` | char(36) | FK → `election_candidates.id` |
| `title` | varchar(150) | Judul program unggulan |
| `description` | text | Penjelasan program |
| `sort_order` | smallint | Urutan tampil |
| `created_at`, `updated_at` | timestamp | Nullable |

### 2.4 `election_votes` — Rekam Suara

Mencatat siapa memilih siapa. Kombinasi `(election_period_id, voter_id)` dibuat **UNIQUE** agar satu user tidak bisa vote dua kali dalam periode yang sama.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | char(36) | Primary key (UUID) |
| `election_period_id` | char(36) | FK → `election_periods.id` |
| `candidate_id` | char(36) | FK → `election_candidates.id` |
| `voter_id` | char(36) | FK → `users.id` (mencakup siswa & guru/staff) |
| `voter_role` | varchar(50) | Snapshot peran saat memilih (student/teacher/staff) |
| `ip_address` | varchar(45) | Untuk audit |
| `user_agent` | text | Untuk audit |
| `voted_at` | timestamp | Waktu memilih |
| `created_at`, `updated_at` | timestamp | Nullable |

---

## 3. Relasi Antar Tabel

```
academic_years
      │
      ▼
election_periods ──────┬────────────────┐
      │                │                │
      ▼                ▼                ▼
election_candidates  election_votes   users (created_by)
      │                │
      ▼                ▼
election_candidate_   users (voter_id)
programs
```

- `election_periods` → `election_candidates` : **1 ke banyak**
- `election_candidates` → `election_candidate_programs` : **1 ke banyak**
- `election_candidates` → `election_votes` : **1 ke banyak**
- `users` → `election_votes` : **1 ke banyak** (via `voter_id`), dibatasi UNIQUE per periode
- `students` → `election_candidates` : opsional, untuk menautkan calon dengan data siswa yang sudah ada

---

## 4. Contoh Data

### 4.1 `election_periods`

| Judul | Mulai | Selesai | Status |
|---|---|---|---|
| Pemilihan Ketua & Wakil Ketua OSIS Periode 2026/2027 | 2026-09-10 08:00 | 2026-09-10 14:00 | scheduled |

### 4.2 `election_candidates`

| No. Urut | Ketua | Wakil Ketua | Visi | Misi |
|---|---|---|---|---|
| 1 | Akhmad Jody Joandra Saputra | Fiona Agustin | Mewujudkan OSIS yang aktif, kreatif, dan inklusif bagi seluruh siswa. | Meningkatkan partisipasi siswa, memperkuat komunikasi antar warga sekolah, mendukung minat bakat. |
| 2 | Alvin Ramadhani | Dwi Nur Hanifa | OSIS sebagai wadah aspirasi siswa yang transparan dan solutif. | Membuka kanal aspirasi digital, evaluasi rutin, kolaborasi dengan ekstrakurikuler. |

> Masing-masing paslon juga menyimpan file: foto ketua, foto wakil, foto pasangan, dan dokumen PDF visi-misi.

### 4.3 `election_candidate_programs`

| Paslon | Program Unggulan | Deskripsi |
|---|---|---|
| No. 1 | OSIS Peduli | Bakti sosial & kunjungan panti asuhan tiap semester |
| No. 1 | Kotak Aspirasi Digital | Formulir aspirasi online yang bisa diisi siswa kapan saja |
| No. 2 | Sekolah Ramah Ekskul | Sinkronisasi jadwal ekskul agar tidak bentrok |
| No. 2 | Evaluasi Program Kerja Rutin | Laporan transparan program kerja tiap bulan |

### 4.4 `election_votes`

| Pemilih | Peran | Pilih Paslon | Waktu Vote |
|---|---|---|---|
| Even Yulia Ningsih, S.S | teacher | No. 1 | 2026-09-10 08:15 |
| Alvin Ramadhani (sebagai user) | student | No. 2 | 2026-09-10 08:20 |

### 4.5 Contoh Hasil Rekap Suara

| No. Urut | Ketua & Wakil | Total Suara |
|---|---|---|
| 1 | Akhmad Jody Joandra Saputra & Fiona Agustin | 1 |
| 2 | Alvin Ramadhani & Dwi Nur Hanifa | 1 |

---

## 5. Contoh Query yang Berguna

**a) Rekap hasil suara per paslon dalam satu periode**
```sql
SELECT c.candidate_number, c.chairman_name, c.vice_chairman_name, COUNT(v.id) AS total_suara
FROM election_candidates c
LEFT JOIN election_votes v ON v.candidate_id = c.id
WHERE c.election_period_id = :election_period_id
GROUP BY c.id
ORDER BY total_suara DESC;
```

**b) Cek apakah user tertentu sudah memilih pada periode aktif**
```sql
SELECT COUNT(*) AS sudah_vote
FROM election_votes
WHERE election_period_id = :election_period_id
  AND voter_id = :user_id;
```

**c) Ambil detail paslon lengkap dengan program unggulan (halaman detail paslon)**
```sql
SELECT c.*, p.title AS program_title, p.description AS program_description
FROM election_candidates c
LEFT JOIN election_candidate_programs p ON p.candidate_id = c.id
WHERE c.election_period_id = :election_period_id
ORDER BY c.candidate_number, p.sort_order;
```

---

## 6. Catatan Implementasi

- Karena voter mencakup siswa **dan** guru/staff, `voter_id` diarahkan ke `users.id` (bukan `students.id`), karena semua role sudah punya baris di `users`.
- Enum `status` pada `election_periods` mendukung alur: `draft` → `scheduled` → `ongoing` (sesuai `start_datetime`–`end_datetime`) → `closed`.
- `chairman_student_id` / `vice_chairman_student_id` bersifat opsional — bila calon adalah siswa aktif di sistem, bisa ditautkan ke `students.id`; jika tidak, cukup isi nama secara manual.
- Semua foreign key menggunakan `ON DELETE CASCADE` / `ON DELETE SET NULL` mengikuti pola tabel lain pada dump ini.
- File pendukung (`chairman_photo_path`, `vice_chairman_photo_path`, `pair_photo_path`, `document_path`) hanya menyimpan **path**, bukan file — mengikuti pola `photo_path` pada tabel `students`.
