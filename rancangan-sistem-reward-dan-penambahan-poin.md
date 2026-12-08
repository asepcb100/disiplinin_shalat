# Rancangan Sistem Reward & Penambahan Poin Siswa (Positive Reinforcement)

Dokumen ini merancang integrasi fitur **Reward & Penambahan Poin** ke dalam aplikasi sistem kedisiplinan sekolah. Rancangan ini melengkapi sistem kedisiplinan yang sebelumnya hanya berorientasi sanksi/*punitive* (pengurangan poin pelanggaran), bertransformasi menjadi sistem **Positive Discipline & Restorative School** (apresiasi, penghargaan, dan pemulihan karakter).

---

## 1. Konsep & Filosofi Poin (Point Engine)

### 1.1. 100 Poin Sebagai Modal Awal (Starting Capital) & Poin Bebas Di Atas 100

Sesuai arahan, **100 poin bukanlah batas maksimal (bukan ceiling/cap), melainkan MODAL AWAL (Starting Capital / Baseline Credit)** yang diberikan kepada setiap siswa pada awal tahun ajaran.

Sistem kedisiplinan ini mengadopsi model **Progresif & Akumulatif Tanpa Batas Atas (Uncapped Progressive Point)**:
* Siswa memulai dengan **100 Poin**.
* Setiap pelanggaran akan **mengurangi poin** (misal: -5, -10).
* Setiap perilaku positif, kehadiran tepat waktu, dan prestasi akan **menambah poin** (misal: +2, +10, +25).
* **Poin siswa SANGAT BISA berada di atas 100** (misal: 102, 114, 135, bahkan 180+ poin).

```
                                  ┌──────────────────────────────┐
                                  │   Modal Awal Siswa: 100 Poin │
                                  └──────────────┬───────────────┘
                                                 │
                   ┌─────────────────────────────┴─────────────────────────────┐
                   ▼                                                           ▼
       [PENGURANGAN / SANKSI]                                      [PENAMBAHAN / REWARD]
    Pelanggaran Kedisiplinan                                   Perilaku Teladan & Prestasi
                   │                                                           │
        - Terlambat (-5)                                           + Hadir Tepat Waktu (+1 s/d +2)
        - Atribut Tidak Lengkap (-5)                               + Prestasi Juara Lomba (+15 s/d +30)
        - Pelanggaran Tata Tertib                                  + Petugas Upacara / Aktif OSIS (+5)
                   │                                                           │
                   ▼                                                           ▼
         Total Poin Pengurangan                                      Total Poin Reward
           (points_deducted)                                          (points_rewarded)
                   │                                                           │
                   └─────────────────────────────┬─────────────────────────────┘
                                                 ▼
                                  ┌──────────────────────────────┐
                                  │      Total Poin Berjalan     │
                                  │     (Net Current Points)     │
                                  │   *DAPAT MELEBIHI 100 POIN*  │
                                  └──────────────────────────────┘
```

### 1.2. Rumus Saldo Poin Berjalan

$$\text{Poin Akhir} = \text{Modal Awal (100)} - \text{Total Pelanggaran} + \text{Total Reward}$$

#### Simulasi Perhitungan Riil:
1. **Siswa A (Rajin & Tepat Waktu)**:
   * Modal Awal: `100 Poin`
   * Selama 20 hari selalu hadir tepat waktu via RFID (+2 poin/hari): `+40 Poin`
   * Pernah lupa dasi 1 kali: `-5 Poin`
   * **Poin Sekarang**: $100 - 5 + 40 = \mathbf{135\text{ Poin}}$ *(Status: Siswa Teladan / Bintang)*.

2. **Siswa B (Pernah Melanggar lalu Memperbaiki Diri)**:
   * Modal Awal: `100 Poin`
   * Pernah bolos: `-20 Poin` (poin sempat turun ke 80)
   * Mengikuti pembinaan & aktif piket/kebersihan (+10) serta hadir tepat waktu 10 hari berturut-turut (+20): `+30 Poin`
   * **Poin Sekarang**: $100 - 20 + 30 = \mathbf{110\text{ Poin}}$ *(Poin kembali melampaui 100)*.

---

### 1.3. Kategori Level Karakter Siswa

Dengan poin yang bisa tembus di atas 100, level evaluasi siswa menjadi lebih memotivasi:

| Rentang Poin | Level Status | Keterangan & Badge |
| :---: | :---: | :--- |
| **> 100 Poin** | 🌟 **Siswa Teladan (Unggul)** | Poin melampaui modal awal berkat kerajinan & prestasi |
| **90 – 100 Poin** | 🟢 **Sangat Baik (Tertib)** | Terjaga di batas modal awal, disiplin normal |
| **75 – 89 Poin** | 🟡 **Cukup (Perhatian)** | Mulai terpotong pelanggaran ringan, butuh motivasi |
| **50 – 74 Poin** | 🟠 **Peringatan I / II** | Pengurangan signifikan, wajib pembinaan wali kelas |
| **< 50 Poin** | 🔴 **Pembinaan Khusus / BK** | Peringatan keras / pemanggilan orang tua |

---

## 2. Studi Kasus Spesifik: Penambahan Poin Hadir Tepat Waktu

### 2.1. Alur Otomatisasi (Trigger-based)

```
[Siswa Scan Presensi] (RFID / QR / GPS / Manual)
        │
        ▼
[AttendanceRule::checkinStatus()]
        │
        ├── Jika "terlambat" ────────► Catat Presensi Terlambat (Bisa kena penalti / 0 poin)
        │
        └── Jika "hadir" (Tepat Waktu)
                │
                ▼
        [Pengecekan Anti-Duplikasi & Jam Masuk]
        - Apakah sudah dapat reward hari ini? (Max 1 reward per hari)
        - Apakah check_in_time <= late_threshold_time (misal <= 06.45)?
                │
                ├── YA ──► [Sistem Buat Record di student_rewards]
                │          - Category: "Hadir Tepat Waktu"
                │          - Point: +2 Poin
                │          - Source: attendance_id
                │          - Status: Auto-Approved
                │
                └── Rekalkulasi Otomatis: [StudentPointService::recalculate()]
                           │
                           ▼
                Update Poin Siswa & Kirim Notifikasi ke Orang Tua
```

### 2.2. Aturan Pencegahan Manipulasi (Anti-Fraud & Idempotency)
1. **Maksimal 1 Reward Kehadiran per Hari**: Siswa tidak bisa scan RFID berulang kali dalam sehari untuk menambah poin.
2. **Keterikatan dengan Foreign Key `attendance_id`**: Setiap reward kehadiran mengacu pada satu record absensi yang valid.
3. **Audit Trail**: Menyimpan log jam scan dan metode scan (`source`: RFID, QR, GPS, atau Manual).

---

## 3. Skema Database (Database Schema)

### 3.1. Tabel Baru: `reward_categories` (Master Kategori Reward)
Menampung jenis-jenis penghargaan yang berlaku di sekolah.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `uuid` (Primary Key) | Identitas unik kategori |
| `code` | `string(50)` (Unique) | Kode unik, misal: `ON_TIME_ATTENDANCE`, `ACADEMIC_ACHIEVEMENT`, `OSIS_ACTIVE` |
| `name` | `string` | Nama reward, misal: "Hadir Tepat Waktu", "Juara 1 Lomba" |
| `description` | `text` (Nullable) | Penjelasan kriteria mendapatkan reward |
| `point_value` | `integer` | Poin reward (default: misal 2 untuk tepat waktu, 25 untuk juara) |
| `type` | `enum('attendance', 'achievement', 'behavior', 'duty')` | Klasifikasi reward |
| `is_automatic` | `boolean` (Default: false) | `true` jika di-trigger oleh sistem absensi otomatis |
| `is_active` | `boolean` (Default: true) | Status keaktifan kategori |
| `created_at` / `updated_at` | `timestamp` | Audit waktu |

### 3.2. Tabel Baru: `student_rewards` (Transaksi Reward Siswa)
Mencatat riwayat setiap poin reward yang diberikan kepada siswa.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `uuid` (Primary Key) | Identitas unik transaksi |
| `student_id` | `uuid` (Foreign Key `students.id`) | Relasi ke siswa |
| `academic_period_id` | `uuid` (Foreign Key `academic_periods.id`) | Periode akademik aktif |
| `reward_category_id`| `uuid` (Foreign Key `reward_categories.id`) | Kategori reward |
| `attendance_id` | `uuid` (Nullable, FK `attendances.id`) | Relasi jika reward berasal dari presensi |
| `point_awarded` | `integer` | Nilai poin yang ditambahkan (+1, +2, +15, dsb) |
| `date` | `date` | Tanggal perolehan |
| `notes` | `text` (Nullable) | Catatan / keterangan prestasi |
| `attachment_path`| `string` (Nullable) | Bukti sertifikat / foto piagam |
| `awarded_by` | `uuid` (Nullable, FK `users.id`) | User guru yang menginput (null jika otomatis sistem) |
| `created_at` / `updated_at` | `timestamp` | Audit waktu |

*Index Unik*: `unique(['student_id', 'date', 'reward_category_id'])` khusus untuk tipe kehadiran agar tidak ada duplikasi dalam satu hari.

### 3.3. Penyesuaian Tabel: `student_points`
Menambahkan pelacakan poin positif yang diperoleh siswa:

```sql
ALTER TABLE student_points 
ADD COLUMN points_rewarded INT DEFAULT 0 AFTER points_deducted,
ADD COLUMN total_reward_records INT DEFAULT 0 AFTER total_point;
```

---

## 4. Pembaruan Logika Bisnis (`StudentPointService`)

Rumus rekalkulasi poin di `app/Services/StudentPointService.php` disesuaikan:

```php
public function recalculate(string $studentId, ?string $academicYearId = null, ?string $academicPeriodId = null): ?StudentPoint
{
    // ... resolving academicYearId ...

    // 1. Total Poin Pengurangan (Pelanggaran)
    $totalDeducted = (int) Violation::where('student_id', $studentId)
        ->whereIn('academic_period_id', $yearPeriodIds)
        ->sum('point_deducted');

    // 2. Total Poin Penambahan (Reward & Apresiasi)
    $totalRewarded = (int) StudentReward::where('student_id', $studentId)
        ->whereIn('academic_period_id', $yearPeriodIds)
        ->sum('point_awarded');

    $startingPoint = 100;
    
    // 3. Menghitung Remaining Points (Poin Berjalan - Bisa Melebihi 100)
    // 100 adalah modal awal, reward menambah tanpa batas atas
    $remainingPoint = $startingPoint - $totalDeducted + $totalRewarded; 

    return StudentPoint::updateOrCreate(
        ['student_id' => $studentId, 'academic_year_id' => $academicYearId],
        [
            'academic_period_id' => $academicPeriodId ?: $currentPeriod?->id,
            'starting_point'     => $startingPoint,
            'points_deducted'    => $totalDeducted,
            'points_rewarded'    => $totalRewarded,
            'remaining_point'    => $remainingPoint,
            'last_recalculated_at' => now(),
        ]
    );
}
```

---

## 5. Event & Listener Presensi Otomatis

Saat siswa melakukan presensi (melalui controller RFID/QR/GPS atau model event), sistem memicu proses pemberian reward:

```php
namespace App\Listeners;

use App\Events\AttendanceRecorded;
use App\Models\RewardCategory;
use App\Models\StudentReward;
use App\Services\StudentPointService;

class AwardOnTimeAttendanceReward
{
    public function __construct(protected StudentPointService $pointService) {}

    public function handle(AttendanceRecorded $event): void
    {
        $attendance = $event->attendance;

        // Hanya berikan jika status 'hadir' (bukan terlambat/izin/sakit)
        if ($attendance->status !== 'hadir') {
            return;
        }

        // Cari master kategori 'Hadir Tepat Waktu'
        $category = RewardCategory::where('code', 'ON_TIME_ATTENDANCE')
            ->where('is_active', true)
            ->first();

        if (!$category) {
            return;
        }

        // Cek apakah hari ini sudah menerima reward kehadiran
        $alreadyRewarded = StudentReward::where('student_id', $attendance->student_id)
            ->where('date', $attendance->date)
            ->where('reward_category_id', $category->id)
            ->exists();

        if ($alreadyRewarded) {
            return;
        }

        // Tambah reward
        StudentReward::create([
            'student_id'          => $attendance->student_id,
            'academic_period_id'  => $attendance->academic_period_id,
            'reward_category_id'  => $category->id,
            'attendance_id'       => $attendance->id,
            'point_awarded'       => $category->point_value, // misal +2 poin
            'date'                => $attendance->date,
            'notes'               => 'Hadir tepat waktu (' . $attendance->check_in_time->format('H:i') . ' WIB via ' . strtoupper($attendance->source) . ')',
        ]);

        // Rekalkulasi poin
        $this->pointService->recalculate($attendance->student_id);
    }
}
```

---

## 6. Integrasi UI & REST API untuk Orang Tua (Mobile App Disiplinin)

### 6.1. Respons API `/api/v1/parent/overview`
Menambahkan data reward ke dalam payload overview:

```json
{
  "success": true,
  "data": {
    "student": { ... },
    "today_attendance": {
      "status": "hadir",
      "check_in_time": "06:42:15",
      "source": "rfid",
      "reward_awarded": "+2 Poin (Tepat Waktu)"
    },
    "discipline_summary": {
      "starting_point": 100,
      "points_deducted": 5,
      "points_rewarded": 8,
      "remaining_point": 103,
      "level": "Teladan & Unggul"
    },
    "recent_rewards": [
      {
        "id": "uuid-1",
        "date": "2026-10-29",
        "category": "Hadir Tepat Waktu",
        "point": 2,
        "notes": "Hadir tepat waktu (06:42 WIB via RFID)"
      }
    ]
  }
}
```

### 6.2. Endpoint Baru: `/api/v1/parent/rewards`
Menyediakan daftar riwayat lengkap reward & apresiasi ananda:
* Filter per bulan & tahun ajaran.
* Riwayat penambahan poin (Badge Hijau `+2 Poin`, `+10 Poin`, dsb).

### 6.3. Tampilan pada Mobile App (Dashboard)
1. **Card Poin Kedisiplinan & Karakter**:
   * Menampilkan angka skor aktual yang dinamis: misal **`103 Poin`** (bukan terkunci `100 / 100`).
   * Breakdown transparan: `Modal Awal: 100` | `Reward: +8` | `Pelanggaran: -5`.
   * Badge Status: **🌟 Teladan** (jika > 100), **🟢 Tertib** (90–100), dst.
2. **Menu "Prestasi & Reward" di Layanan Lainnya**:
   * Icon piala/bintang di grid Layanan Lainnya untuk melihat riwayat penghargaan dan sertifikat prestasi siswa.
3. **Animasi / Banner Apresiasi Hari Ini**:
   * Jika hari ini siswa scan tepat waktu, muncul banner ramah: *"Ananda hadir tepat waktu hari ini (+2 Poin Apresiasi)"*.

---

## 7. Rencana Tahapan Eksekusi (Implementation Steps)

| Tahap | Aktivitas Utama | Output |
| :---: | :--- | :--- |
| **1** | Buat Migrasi Database (`reward_categories`, `student_rewards`, alter `student_points`) | File migration Laravel & seed kategori awal |
| **2** | Buat Model Eloquent & Relasi (`RewardCategory`, `StudentReward`) | Relasi `Student -> hasMany(StudentReward)` |
| **3** | Update `StudentPointService::recalculate()` | Penghitungan poin memperhitungkan reward |
| **4** | Hubungkan Otomatisasi Absensi | Listener pemberian poin saat check-in tepat waktu |
| **5** | Update Parent API Controller & Endpoint Baru | `/overview` & `/rewards` siap dikonsumsi mobile |
| **6** | Update UI Dashboard & Riwayat Mobile App | Tampilan visual reward dan poin bertambah |
| **7** | Unit & Feature Testing | PHPUnit tests memastikan poin bertambah sesuai skenario |

---

*Dokumen rancangan ini siap dieksekusi secara bertahap saat Anda menyetujui detail mekanismenya.*

