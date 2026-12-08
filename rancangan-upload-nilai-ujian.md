# Rancangan Sistem Manajemen & Upload Nilai Ujian Siswa (Berbasis Mapel & Kelas)

Dokumen ini merancang fitur **Input dan Upload Nilai Ujian oleh Guru** berdasarkan Mata Pelajaran (Mapel) dan Kelas yang diajarkan, terintegrasi dengan Tahun Pelajaran aktif serta Portal Pemantauan Orang Tua (**Disiplinin**).

---

## 1. Latar Belakang & Kebutuhan Sistem

Saat ini sistem telah memiliki manajemen **Guru Pengampu Mata Pelajaran** (`teacher_subjects`), **Kelas** (`classes`), **Siswa** (`students`), dan **Tahun Pelajaran/Semester** (`academic_years` & `academic_periods`).

Guru membutuhkan fitur untuk:
1. Memilih **Tahun Pelajaran & Semester** (contoh: `2026/2027 Ganjil`).
2. Memilih **Mata Pelajaran** dan **Kelas** yang diampu secara spesifik (contoh: *Matematika* di kelas *X TKJ 1*).
3. Menentukan **Jenis Ujian** (Ujian Harian / UH, Ujian Tengah Semester / UTS, Ujian Akhir Semester / UAS, dsb).
4. Melakukan penginputan nilai melalui **2 Opsi**:
   * **Input Langsung di Web**: Tabel dinamis per siswa kelas tersebut dengan validasi instan.
   * **Upload Berkas Excel/Spreadsheet (.xlsx / .csv)**: Unduh template daftar siswa kelas, isi nilai secara offline, dan upload kembali.
5. Nilai yang telah di-*publish* otomatis dapat dipantau oleh orang tua melalui **Aplikasi Mobile Disiplinin**.

### 1.1. Pembagian Hak Akses & Peran (Role Separation)

* **Admin / Waka Kurikulum**:
  * Mengelola **Master Jenis Ujian (`exam_types`)**: Menambah jenis ujian resmi sekolah (Ujian Harian, UTS, UAS, Ujian Praktik, Tugas), menentukan bobot persentase nilai rapor, dan mengaktifkan/menonaktifkan jenis ujian.
  * Memantau rekapitulasi penilaian seluruh kelas dan seluruh guru.

* **Guru Mata Pelajaran**:
  * **Tidak perlu menginput jenis ujian baru** — guru cukup memilih dari dropdown jenis ujian resmi yang sudah disiapkan Admin.
  * Hanya dapat memilih Mata Pelajaran dan Kelas yang memang ditugaskan kepadanya (`teacher_subjects`).
  * Mengisi nilai (bisa input langsung di tabel web atau upload file Excel).
  * Menentukan status rilis: `Draft` (hanya guru yang bisa lihat) atau `Published` (siswa & orang tua dapat melihat).

---

## 2. Struktur Data & Skema Database

```
┌──────────────────┐       ┌──────────────────┐       ┌──────────────────┐
│   classes        │       │  academic_periods│       │   subjects       │
└────────┬─────────┘       └────────┬─────────┘       └────────┬─────────┘
         │                          │                          │
         └─────────────────┐        │        ┌─────────────────┘
                           ▼        ▼        ▼
                      ┌────────────────────────────┐
                      │          exams             │ (Sesi Pelaksanaan Ujian)
                      │ ────────────────────────── │
                      │ - id (UUID)                │
                      │ - academic_period_id (FK)  │
                      │ - class_id (FK)            │
                      │ - subject_id (FK)          │
                      │ - teacher_id (FK)          │
                      │ - exam_type_id (FK)        │
                      │ - title ("UH 1 - Aljabar") │
                      │ - passing_grade (KKM: 75)  │
                      │ - status (draft/published) │
                      └─────────────┬──────────────┘
                                    │
                                    ▼
                      ┌────────────────────────────┐
                      │        student_grades      │ (Nilai Per Siswa)
                      │ ────────────────────────── │
                      │ - id (UUID)                │
                      │ - exam_id (FK)             │
                      │ - student_id (FK)          │
                      │ - score (0 - 100)          │
                      │ - letter_grade (A/B/C/D)   │
                      │ - is_remedial (boolean)    │
                      │ - teacher_notes (catatan)  │
                      └────────────────────────────┘
```

---

### 2.1. Tabel `exam_types` (Master Jenis Ujian — Diinput & Dikelola Admin)
Tabel ini merupakan **master data yang dikelola oleh Admin / Waka Kurikulum** agar jenis penilaian seragam dan terstandarisasi untuk seluruh guru di sekolah. Guru tidak perlu membuat jenis ujian sendiri, melainkan **cukup memilih dari daftar dropdown** yang telah disediakan oleh Admin:

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `uuid` (Primary Key) | Identitas unik jenis ujian |
| `code` | `string(30)` (Unique) | `UH` (Harian), `UTS` (Tengah Semester), `UAS` (Akhir Semester), `TGS` (Tugas) |
| `name` | `string` | Nama lengkap ujian, misal: "Ujian Harian", "Ujian Tengah Semester", "Ujian Akhir Semester" |
| `weight_percentage`| `integer` (Default: 20) | Bobot persentase dalam penilaian rapor (misal: UH: 30%, UTS: 30%, UAS: 40%) |
| `is_active` | `boolean` (Default: true) | Status keaktifan (hanya yang aktif yang muncul di pilihan guru) |

---

### 2.2. Tabel `exams` (Sesi Ujian yang Dibuat Guru)
Menampung pelaksanaan satu ujian tertentu untuk suatu mapel dan kelas:

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `uuid` (Primary Key) | Identitas unik sesi ujian |
| `academic_period_id` | `uuid` (FK `academic_periods`) | Periode semester (contoh: 2026/2027 Ganjil) |
| `class_id` | `uuid` (FK `classes`) | Kelas target (contoh: X TKJ 1) |
| `subject_id` | `uuid` (FK `subjects`) | Mata pelajaran (contoh: Matematika) |
| `teacher_id` | `uuid` (FK `teachers`) | Guru pengampu pembuat ujian |
| `exam_type_id` | `uuid` (FK `exam_types`) | Jenis ujian (UH, UTS, UAS, dll) |
| `title` | `string` | Judul ujian, misal: "Ujian Harian 1 - Logika Matematika" |
| `exam_date` | `date` | Tanggal pelaksanaan ujian |
| `passing_grade` | `decimal(5,2)` (Default: 75) | KKM (Kriteria Ketuntasan Minimal) |
| `max_score` | `decimal(5,2)` (Default: 100)| Nilai maksimal |
| `description` | `text` (Nullable) | Petunjuk / cakupan kompetensi dasar (KD) |
| `status` | `enum('draft', 'published')` | `draft` (belum bisa dilihat orang tua), `published` (sudah dirilis) |
| `created_at` / `updated_at` | `timestamp` | Audit waktu |

---

### 2.3. Tabel `student_grades` (Record Nilai Siswa)
Menampung nilai hasil ujian masing-masing siswa:

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `uuid` (Primary Key) | Identitas nilai siswa |
| `exam_id` | `uuid` (FK `exams`) | Relasi ke sesi ujian |
| `student_id` | `uuid` (FK `students`) | Relasi ke siswa |
| `score` | `decimal(5,2)` | Nilai angka (0.00 – 100.00) |
| `letter_grade` | `string(2)` (Nullable) | Predikat huruf: `A`, `B`, `C`, `D` (dihitung otomatis) |
| `is_passed` | `boolean` | `true` jika score $\ge$ KKM |
| `is_remedial` | `boolean` (Default: false) | Menandai apakah siswa mengikuti remedial |
| `remedial_score` | `decimal(5,2)` (Nullable) | Nilai setelah remedial jika ada |
| `final_score` | `decimal(5,2)` | Nilai akhir (nilai tertinggi / hasil remedial) |
| `teacher_notes` | `text` (Nullable) | Catatan evaluasi guru per siswa |
| `created_at` / `updated_at` | `timestamp` | Audit waktu |

*Index Unik*: `unique(['exam_id', 'student_id'])` — mencegah satu siswa memiliki nilai ganda pada ujian yang sama.

---

## 3. Alur Kerja Guru (Workflow Guru)

```
[1. Guru Login ke Portal]
         │
         ▼
[2. Buka Menu: Penilaian Siswa]
         │
         ▼
[3. Filter & Pemilihan Konteks]
  - Tahun Pelajaran : 2026/2027 (Auto-detect Periode Aktif)
  - Semester        : Ganjil
  - Mata Pelajaran  : [Pilih Mapel yang Diampu Guru]
  - Kelas           : [Pilih Kelas Binaan yang Diampu]
  - Jenis Ujian     : [Ujian Harian / UTS / UAS]
  - Judul Ujian     : "Ujian Harian 1 - Pemrograman Dasar"
  - KKM             : 75 (Default)
         │
         ├───► OPSI A: Input Langsung di Web (Tabel Interaktif)
         │      - Tampil tabel otomatis seluruh siswa di kelas terpilih
         │      - Guru mengetik nilai (0-100) dan catatan
         │      - Validasi real-time (Merah jika di bawah KKM, Hijau jika tuntas)
         │      - Klik: "Simpan Nilai"
         │
         └───► OPSI B: Upload Berkas Excel (.xlsx / .csv)
                - Step 1: Klik "Download Template Siswa"
                  (Excel sudah otomatis terisi kolom: No, NIS, NISN, Nama Siswa Kelas Tersebut)
                - Step 2: Guru mengisi kolom "NILAI" & "CATATAN" di Excel secara offline
                - Step 3: Drag & Drop upload file Excel
                - Step 4: Preview data & Validasi sistem
                - Step 5: Klik "Konfirmasi & Simpan Nilai"
```

---

## 4. Format Template Excel untuk Upload

Template Excel di-*generate* secara dinamis oleh sistem sesuai siswa yang aktif di kelas tersebut:

| No | NIS | NISN | Nama Siswa | Nilai (0-100) * | Remedial | Catatan Guru |
| :-: | :-: | :-: | :--- | :-: | :-: | :--- |
| 1 | 1001 | 0098765401 | ABIZAR DWI NUGRAHA | 88.5 | - | Sangat menguasai materi |
| 2 | 1002 | 0098765402 | AHMAD DANI PRATAMA | 92.0 | - | Aktif dan teliti |
| 3 | 1003 | 0098765403 | BUDI SANTOSO | 70.0 | 78.0 | Perlu perbanyak latihan soal |

### Aturan Validasi Upload Excel:
1. Kolom **NIS / NISN** dicocokkan dengan database siswa kelas tersebut. Jika ada NIS yang tidak terdaftar di kelas itu, sistem memberikan peringatan baris error.
2. Kolom **Nilai** harus berupa angka antara `0` sampai `100`. Nilai di luar rentang akan ditolak.
3. Otomatisasi Status Ketuntasan:
   * Score $\ge 75$ (KKM) $\rightarrow$ **Tuntas (Lulus)**.
   * Score $< 75$ $\rightarrow$ **Belum Tuntas (Perlu Remedial)**.

---

## 5. Integrasi ke Aplikasi Mobile Orang Tua (Disiplinin)

### 5.1. Tampilan Layanan di Aplikasi Orang Tua
Pada menu **"Layanan Lainnya"** di aplikasi mobile orang tua, ditambahkan menu:
* **"Nilai & Rapor"** (Ikon Buku / Rapor Biru Toska).

### 5.2. Informasi yang Dilihat Orang Tua:
1. **Ringkasan Nilai per Mapel**:
   * Nama Mata Pelajaran (misal: *Matematika*).
   * Guru Pengampu (misal: *Bapak Drs. Heru Purnomo*).
   * Nilai Ujian Harian (UH 1: **85**, UH 2: **90**).
   * Nilai Ujian Tengah Semester (UTS: **88**).
   * KKM: **75** (Status: **Tuntas**).
2. **Catatan Guru untuk Orang Tua**:
   * Guru dapat menyampaikan evaluasi belajar langsung ke orang tua (misal: *"Ananda Budi sangat baik dalam logika pemrograman, mohon didukung belajar di rumah"*).
3. **Notifikasi Real-time**:
   * Saat guru mengubah status ujian menjadi `published`, aplikasi orang tua dapat menampilkan notifikasi bahwa nilai ujian terbaru telah dirilis.

---

## 6. Rencana Tahapan Implementasi

| Tahap | Modul / Komponen | Detail Pekerjaan |
| :---: | :--- | :--- |
| **1** | **Database Migration** | Membuat tabel `exam_types`, `exams`, dan `student_grades`. |
| **2** | **Model & Relasi Eloquent** | Relasi antar `Exam`, `ExamType`, `StudentGrade`, `TeacherSubject`, `ClassRoom`. |
| **3** | **Export Template & Import Excel** | Menggunakan Laravel Excel (`maatwebsite/excel` atau native OpenSpout) untuk ekspor template dan import nilai. |
| **4** | **Controller Guru (Web Portal)** | Form pilihan Tahun Ajaran $\rightarrow$ Mapel $\rightarrow$ Kelas $\rightarrow$ Ujian $\rightarrow$ Input Grid/Upload. |
| **5** | **API Nilai untuk Orang Tua** | Endpoint `/api/v1/parent/grades` untuk melihat nilai ujian anak secara realtime. |
| **6** | **Tampilan Mobile Parent App** | Menambahkan kartu nilai & riwayat ujian di mobile app Disiplinin. |

---

*File rancangan ini siap digunakan sebagai acuan pengembangan teknis modul penilaian guru.*

