# Rancangan Sistem Poin Kedisiplinan & Kategori Pembinaan Siswa
**Aplikasi**: Disiplin.in — Sistem Terpadu Presensi & Disiplin Sekolah  
**Dokumen**: Spesifikasi Teknis & Roadmap Implementasi  
**Status**: Siap Eksekusi (Menunggu Persetujuan)  

---

## 1. Ringkasan Eksekutif & Kebijakan Bisnis

1. **Modal Saldo Awal (Starting Points)**:
   - Setiap siswa yang masuk ke sistem (melalui **Import Excel/CSV** maupun **Input Manual**) secara otomatis memperoleh saldo awal **100 Poin** untuk **1 Tahun Pelajaran penuh**.
2. **Kalkulasi & Sisa Poin (Support Nilai Minus / Opsi 1)**:
   $$\text{Sisa Poin} = \text{Modal Awal (100)} - \text{Total Akumulasi Poin Pelanggaran}$$
   - Sistem **mendukung nilai minus** (tanpa batas bawah/uncapped).
   - Jika siswa memiliki pelanggaran 150 poin, maka sisa poinnya adalah **-50 poin**, dan jika mencapai 200 poin maka sisa poin menjadi **-100 poin**. Hal ini memberikan visibilitas penuh bagi sekolah dan orang tua mengenai seberapa jauh siswa melampaui batas toleransi kedisiplinan.
3. **Kategori Ambang Batas Pelanggaran & Pembinaan**:
   - **Kategori I (0 – 30 Poin Pelanggaran / Sisa Poin 70 – 100)**: Pembinaan Tingkat Dasar oleh **Wali Kelas & Guru Piket**.
   - **Kategori II (31 – 60 Poin Pelanggaran / Sisa Poin 40 – 69)**: Pembinaan Tingkat Menengah oleh **Guru BK & Wali Kelas** (Panggilan Ortu I & SP1).
   - **Kategori III (> 60 Poin Pelanggaran / Sisa Poin < 40)**: Pembinaan Tingkat Lanjut oleh **Waka Kesiswaan & BK** (SP2/SP3, Skorsing, Konferensi Kasus).
   - **Status Kritis / DO (Pelanggaran $\ge$ 100 Poin / Sisa Poin $\le 0$)**: Rekomendasi Sidang Pleno Kesiswaan & Pengembalian Siswa ke Orang Tua.
4. **Siklus Reset Tahunan (1 Tahun Pelajaran Penuh)**:
   - Berlaku per Tahun Pelajaran (*Academic Year*). Riwayat pelanggaran tahun lalu tetap terarsip sebagai rekam jejak, sementara saldo tahun baru di-reset kembali ke 100 poin.

---

## 2. Roadmap Perancangan Per Fase

```
┌────────────────────────────────────────────────────────────────────────┐
│                        ROADMAP IMPLEMENTASI                            │
├───────────────┬────────────────────────────────────────────────────────┤
│ FASE 1        │ Skema Database, Migrasi, & Seeder Master Kategori      │
├───────────────┼────────────────────────────────────────────────────────┤
│ FASE 2        │ Inisialisasi Poin Siswa (Bulk Import & Tambah Manual)   │
├───────────────┼────────────────────────────────────────────────────────┤
│ FASE 3        │ Observer Pelanggaran & Kalkulasi Realtime (Support <0) │
├───────────────┼────────────────────────────────────────────────────────┤
│ FASE 4        │ Mekanisme Reset Tahunan (Rollover Tahun Ajaran)        │
├───────────────┼────────────────────────────────────────────────────────┤
│ FASE 5        │ Antarmuka Pengguna (UI Profil, Dashboard BK & Status)  │
├───────────────┼────────────────────────────────────────────────────────┤
│ FASE 6        │ Pengujian Otomatis (PHPUnit Feature & Unit Tests)      │
└───────────────┴────────────────────────────────────────────────────────┘
```

---

### FASE 1: Skema Database, Migrasi, & Seeder Master Kategori

#### 1.1. Penyesuaian Tabel `student_points`
Memperbarui kolom tabel `student_points` agar menyimpan saldo awal, potongan, sisa poin, dan relasi ke tahun pelajaran:
```sql
- id (UUID, Primary Key)
- student_id (UUID, FK -> students.id, Cascade Delete)
- academic_year_id (UUID, FK -> academic_years.id, Cascade Delete)
- starting_point (INTEGER, Default: 100) -- Modal poin awal tahun ajaran
- points_deducted (INTEGER, Default: 0)  -- Total poin pelanggaran terakumulasi
- remaining_point (INTEGER, Default: 100) -- Signed integer, mengizinkan angka minus (< 0)
- stage_code (VARCHAR: 'kategori_1', 'kategori_2', 'kategori_3', 'kritis_do')
- last_recalculated_at (TIMESTAMP)
- timestamps
```
*Index*: Unique constraint pada `(student_id, academic_year_id)`.

#### 1.2. Pembuatan Tabel Master `discipline_stages`
Tabel konfigurasi agar kategori dan bentuk pembinaan dinamis dan dapat dikelola:
```sql
- id (UUID, Primary Key)
- stage_code (VARCHAR 20, Unique: 'kategori_1', 'kategori_2', 'kategori_3', 'kritis_do')
- name (VARCHAR 100) -- Cth: "Kategori I (Ringan)"
- min_points (INTEGER) -- 0 | 31 | 61 | 100
- max_points (INTEGER, Nullable) -- 30 | 60 | 99 | NULL (tak terhingga)
- min_remaining_point (INTEGER, Nullable) -- Untuk acuan sisa poin
- max_remaining_point (INTEGER, Nullable)
- handler_role (VARCHAR 100) -- Cth: "Wali Kelas & Guru Piket"
- counseling_action (TEXT) -- SOP Pembinaan baku
- sanction_recommendation (VARCHAR 100) -- Cth: "Teguran Lisan", "SP 1", "Skorsing", "DO"
- badge_color (VARCHAR 30) -- emerald, amber, rose, red-dark
- is_active (BOOLEAN, Default: true)
- timestamps
```

#### 1.3. Seeder Default `DisciplineStageSeeder`
Menyediakan data awal untuk 4 tahapan pembinaan resmi:
1. **Kategori I (0 – 30 Pts)**:
   - Handler: *Wali Kelas & Guru Piket*
   - SOP: Teguran lisan, pencatatan di kartu kendali disiplin, dan lembar refleksi mandiri.
2. **Kategori II (31 – 60 Pts)**:
   - Handler: *Guru BK & Wali Kelas*
   - SOP: Penerbitan Surat Peringatan I (SP1), Pemanggilan Orang Tua Tahap I, penandatanganan pakta integritas, dan konseling terjadwal BK.
3. **Kategori III (> 60 Pts, s.d. 99 Pts)**:
   - Handler: *Waka Kesiswaan & Tim Guru BK*
   - SOP: Penerbitan Surat Peringatan II / Terakhir (SP2/SP3), Pemanggilan Orang Tua Khusus, Konferensi Kasus, dan Skorsing Akademik Mandiri 3–7 hari.
4. **Kritis / Pengembalian Siswa ($\ge$ 100 Pts / Sisa $\le 0$)**:
   - Handler: *Kepala Sekolah & Tim Pleno Kesiswaan*
   - SOP: Sidang Pleno Kesiswaan, koordinasi komite sekolah, penerbitan SK Pengembalian Siswa kepada Orang Tua (Dikeluarkan / Pindah Sekolah).

---

### FASE 2: Inisialisasi Poin Siswa (Bulk Import & Tambah Manual)

#### 2.1. Bulk Import Siswa (`StudentController@importUpload`)
- Di dalam transaksi impor massal (Excel/CSV):
  - Setelah `Student::create()` dan `StudentCard::create()`, sistem otomatis memanggil service inisialisasi:
  ```php
  StudentPoint::firstOrCreate(
      [
          'student_id' => $student->id,
          'academic_year_id' => $activeAcademicYear->id,
      ],
      [
          'starting_point' => 100,
          'points_deducted' => 0,
          'remaining_point' => 100,
          'stage_code' => 'kategori_1',
          'last_recalculated_at' => now(),
      ]
  );
  ```

#### 2.2. Tambah Siswa Baru Manual (`StudentController@store`)
- Saat satu siswa ditambahkan secara manual melalui form, otomatis dibuatkan kuota 100 poin pada tahun pelajaran aktif.

#### 2.3. Command Artisan Pengisian Siswa Eksisting
- Perintah Artisan: `php artisan discipline:init-points`
  - Memeriksa seluruh siswa aktif yang belum memiliki record `student_points` di tahun pelajaran aktif, lalu membuatkannya saldo awal 100 poin (idempotent / aman dijalankan berulang).

---

### FASE 3: Observer Pelanggaran & Kalkulasi Realtime (Support Minus)

#### 3.1. Penyesuaian `ViolationObserver`
- Event yang di-listen: `created`, `updated`, `deleted` pada model `Violation`.
- Logika kalkulasi:
  1. Ambil seluruh pelanggaran siswa pada tahun pelajaran terkait:
     $$\text{points\_deducted} = \sum \text{point\_deducted}$$
  2. Hitung sisa poin tanpa batas bawah:
     $$\text{remaining\_point} = \text{starting\_point (100)} - \text{points\_deducted}$$
     *(Jika pelanggaran = 200, maka sisa poin = -100)*.
  3. Tentukan `stage_code` berdasarkan kecocokan di master `discipline_stages`.
  4. Perbarui record `student_points`.

#### 3.2. Notifikasi & Deteksi Kenaikan Kategori
- Jika status kategori siswa berubah (misal dari Kategori I melompat ke Kategori II atau Kategori III):
  - Sistem membuat notifikasi internal untuk **Guru BK** dan **Wali Kelas**.
  - Mengirim notifikasi portal/WhatsApp ke **Orang Tua** berisi informasi bahwa kuota poin telah berkurang dan menginformasikan tahap pembinaan yang akan dilakukan.

---

### FASE 4: Mekanisme Reset Tahunan (Rollover Tahun Ajaran)

#### 4.1. Reset Tahunan Otomatis & Terkontrol
- Disediakan tombol aksi di modul Tahun Pelajaran / Pengaturan Kedisiplinan:
  `[Buka Saldo Poin Tahun Ajaran Baru]` atau berjalan otomatis saat status Tahun Pelajaran baru diaktifkan (`is_active = true`).
- Alur kerja:
  1. Catatan pelanggaran lama tetap terikat pada `academic_year_id` masing-masing sehingga rekam jejak portofolio siswa selama bersekolah tidak hilang.
  2. Dibuatkan record baru di `student_points` untuk tahun ajaran baru dengan `starting_point = 100` dan `remaining_point = 100`.

---

### FASE 5: Antarmuka Pengguna (UI & Visualisasi Dashboard)

#### 5.1. Kartu Poin di Profil Siswa (`students.show`)
- Menggantikan tampilan lama dengan widget modern yang menampilkan:
  - **Saldo Modal Awal**: `100 Pts`
  - **Total Pelanggaran**: `-X Pts`
  - **Sisa Poin**: `Y Pts`
- **Variasi Warna Berdasarkan Sisa Poin**:
  - Sisa $\ge 70$ Pts $\rightarrow$ Hijau Emerald (Status: Aman / Kategori I).
  - Sisa $40 – 69$ Pts $\rightarrow$ Kuning Amber (Status: Waspada / Kategori II).
  - Sisa $1 – 39$ Pts $\rightarrow$ Oranye / Merah Muda (Status: Bahaya / Kategori III).
  - Sisa $\le 0$ Pts (termasuk $-100$) $\rightarrow$ **Merah Gelap / Crimson Berdenyut** dengan teks:
    `KRITIS: Batas Toleransi Terlampaui (Sisa: -100 Pts) — Rekomendasi Sidang Pleno / DO`.
- **Card SOP Pembinaan**: Menampilkan ringkasan pembinaan apa yang wajib diberikan kepada siswa tersebut.

#### 5.2. Halaman Daftar Konseling & Pelanggaran (`counselings` & `violations`)
- Ditambahkan filter cepat: *Siswa Kategori II (30–60 Pts)* dan *Siswa Kategori III & Minus (>60 Pts)*.
- Guru BK dapat langsung mengklik tombol *"Proses Pembinaan"* untuk membuka form surat pemanggilan atau agenda konseling yang langsung terisi otomatis sesuai template kategori.

---

### FASE 6: Pengujian & Verifikasi (Automated Testing)

1. **Feature Test `StudentPointInitializationTest`**:
   - Memastikan saat siswa dibuat (baik via import maupun create manual), `StudentPoint` langsung tercipta dengan saldo 100 poin.
2. **Feature Test `ViolationPointCalculationTest`**:
   - Menguji akumulasi pelanggaran 20 poin $\rightarrow$ Masuk Kategori I (Sisa 80).
   - Menguji penambahan pelanggaran hingga total 45 poin $\rightarrow$ Masuk Kategori II (Sisa 55).
   - Menguji penambahan pelanggaran hingga total 75 poin $\rightarrow$ Masuk Kategori III (Sisa 25).
   - Menguji pelanggaran ekstrem 200 poin $\rightarrow$ Berhasil mencatat Sisa **-100 poin** (Kategori Kritis/DO) tanpa error database.
3. **Feature Test `AcademicYearResetTest`**:
   - Memastikan saat berganti tahun pelajaran, siswa mendapatkan saldo 100 baru tanpa merusak arsip tahun sebelumnya.

---

## 3. Hasil yang Diharapkan

Setelah seluruh fase ini diimplementasikan:
- Pihak sekolah memiliki sistem kedisiplinan yang objektif, transparan, dan terukur.
- Guru BK dan Wali Kelas tidak perlu menghitung manual apakah siswa sudah harus dipanggil orang tuanya atau belum.
- Siswa dan orang tua memiliki pemahaman yang jelas mengenai sisa kuota kedisiplinan mereka.
- Rekam jejak minus memberikan ketegasan bukti autentik jika siswa mencapai batas akhir toleransi sekolah.

