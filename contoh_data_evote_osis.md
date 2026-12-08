# Contoh Data Fitur E-Vote OSIS

## 1. Tabel `election_periods` — Periode Pemilihan

| Judul | Mulai | Selesai | Status |
|---|---|---|---|
| Pemilihan Ketua & Wakil Ketua OSIS Periode 2026/2027 | 2026-09-10 08:00 | 2026-09-10 14:00 | scheduled |

## 2. Tabel `election_candidates` — Pasangan Calon

| No. Urut | Ketua | Wakil Ketua | Visi | Misi |
|---|---|---|---|---|
| 1 | Akhmad Jody Joandra Saputra | Fiona Agustin | Mewujudkan OSIS yang aktif, kreatif, dan inklusif bagi seluruh siswa. | Meningkatkan partisipasi siswa, memperkuat komunikasi antar warga sekolah, mendukung minat bakat. |
| 2 | Alvin Ramadhani | Dwi Nur Hanifa | OSIS sebagai wadah aspirasi siswa yang transparan dan solutif. | Membuka kanal aspirasi digital, evaluasi rutin, kolaborasi dengan ekstrakurikuler. |

> Masing-masing paslon juga menyimpan file: foto ketua, foto wakil, foto pasangan, dan dokumen PDF visi-misi.

## 3. Tabel `election_candidate_programs` — Program Unggulan

| Paslon | Program Unggulan | Deskripsi |
|---|---|---|
| No. 1 | OSIS Peduli | Bakti sosial & kunjungan panti asuhan tiap semester |
| No. 1 | Kotak Aspirasi Digital | Formulir aspirasi online yang bisa diisi siswa kapan saja |
| No. 2 | Sekolah Ramah Ekskul | Sinkronisasi jadwal ekskul agar tidak bentrok |
| No. 2 | Evaluasi Program Kerja Rutin | Laporan transparan program kerja tiap bulan |

## 4. Tabel `election_votes` — Rekam Suara

| Pemilih | Peran | Pilih Paslon | Waktu Vote |
|---|---|---|---|
| Even Yulia Ningsih, S.S | teacher | No. 1 | 2026-09-10 08:15 |
| Alvin Ramadhani (sebagai user) | student | No. 2 | 2026-09-10 08:20 |

## 5. Contoh Hasil Rekap Suara

| No. Urut | Ketua & Wakil | Total Suara |
|---|---|---|
| 1 | Akhmad Jody Joandra Saputra & Fiona Agustin | 1 |
| 2 | Alvin Ramadhani & Dwi Nur Hanifa | 1 |
