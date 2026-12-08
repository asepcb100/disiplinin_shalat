# Rancangan Monitoring Orang Tua: Metode Pencarian Siswa & Verifikasi No HP
**Model Akses**: Tanpa Login / Tanpa PIN (Pencarian Nama Siswa + Verifikasi Nomor HP Orang Tua)  
**Target Client**: Web & Mobile APK (React.js + Capacitor.js)

Dokumen ini berisi spesifikasi arsitektur akses orang tua berbasis **Pencarian Nama Siswa & Verifikasi Nomor HP Orang Tua**, skema integrasi database existing (tanpa penambahan kolom PIN), spesifikasi RESTful API, serta implementasi pada aplikasi mobile React + Capacitor.

---

## 1. Konsep & Alur Pengguna (User Journey)

### 1.1. Mengapa Metode Pencarian Siswa + No HP?
1. **Tanpa Registrasi & Tanpa Akun (Zero Onboarding Friction)**: Orang tua tidak perlu membuat akun, menghafal username, mengingat password, atau mengingat PIN.
2. **Nol Beban Kuota WhatsApp Gateway**: Tidak memerlukan pengiriman kode OTP sama sekali untuk membuka dashboard anak.
3. **Tanpa Perubahan Struktur Database**: Memanfaatkan langsung data yang sudah ada di tabel `students`:
   - `students.full_name`
   - `students.parent_phone`
   - `students.parent_name`
4. **Otomatis Multi-Anak (Kakak-Adik)**: Jika satu nomor HP orang tua terdaftar di lebih dari satu anak (misal: anak pertama di kelas XII, anak kedua di kelas X), sistem otomatis mendeteksi seluruh anak yang terhubung ke nomor HP tersebut.

---

### 1.2. Alur Pengguna di Aplikasi Mobile (APK)

```
[Orang Tua Buka Aplikasi Mobile APK]
               │
               ▼
   [Cek Sesi di HP (Capacitor Preferences)]
               │
        ┌──────┴──────┐
        ▼             ▼
   [Ada Sesi]     [Belum Ada / Buka Pertama Kali]
        │             │
        │             ▼
        │   [1. Form Cari Siswa & Input No HP]
        │       - Ketik Nama Siswa (Autocomplete: min. 3-4 karakter)
        │       - Masukkan Nomor HP Orang Tua / Wali
        │             │
        │             ▼
        │   [2. Validasi & Normalisasi di Server]
        │       - Cek kecocokan student_id dengan students.parent_phone
        │             │
        │       ┌─────┴─────┐
        │       ▼           ▼
        │    [Cocok]    [Tidak Cocok / Salah]
        │       │           │
        │       │           └─► Pesan: "Nomor HP tidak sesuai dengan data wali siswa."
        │       ▼
        │   [3. Terbitkan Token Akses Sesi]
        │       - Simpan token di HP via @capacitor/preferences
        │       - Deteksi apakah ada saudara kandung (nomor HP sama)
        │             │
        └───────┬─────┘
                ▼
   [Buka Dasbor Monitoring Siswa]
   - Status presensi hari ini
   - Ringkasan poin kedisiplinan & pelanggaran
   - Switcher ganti anak (jika terdeteksi multi-anak)
   - Tombol "Ganti Siswa / Keluar" untuk menghapus sesi di HP
```

---

## 2. Arsitektur Data & Keamanan

### 2.1. Tanpa Perubahan Kolom Database (Zero Schema Migration)
Sistem ini menggunakan tabel `students` yang sudah ada:
* `id` (UUID)
* `full_name` (string)
* `nis` / `nisn` (string)
* `class_id` (foreign key ke `class_rooms`)
* `parent_name` (string)
* `parent_phone` (string)

*(Tidak perlu migration kolom `pin` atau `password` untuk orang tua).*

---

### 2.2. Normalisasi Nomor HP (Phone Normalization Helper)
Di lapangan, data nomor telepon sering diinput bervariasi (`08123456789`, `628123456789`, `+62 812-3456-7890`).  
Backend Laravel wajib menormalisasi format sebelum mencocokkan:

```php
namespace App\Helpers;

class PhoneHelper
{
    public static function normalize(string $phone): string
    {
        // 1. Hapus semua karakter non-angka (spasi, tanda hubung, kurung, plus)
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        // 2. Ubah awalan '62' atau '0' menjadi format standar '08'
        if (str_starts_with($cleaned, '62')) {
            $cleaned = '0' . substr($cleaned, 2);
        }

        return $cleaned;
    }
}
```

---

### 2.3. Pengamanan Privasi & Anti-Brute Force
1. **Autocomplete Dibatasi**:
   - Autocomplete nama siswa hanya aktif jika pengguna telah mengetik **minimal 3 atau 4 karakter**.
   - Hasil pencarian hanya menampilkan: `id`, `full_name`, dan nama kelas (misal: `"Ahmad Dani (X TKJ 1)"`).
   - Tidak membocorkan nomor HP, NISN, atau alamat sebelum diverifikasi.
2. **Rate Limiting Ketat (Anti-Tebak Nomor HP)**:
   - Endpoint verifikasi dibatasi: **Maksimal 5 kali percobaan gagal per 5 menit per IP**.
   - Jika gagal 5x berturut-turut, kunci akses selama 10 menit untuk mencegah pihak tak bertanggung jawab menebak nomor HP.

---

## 3. Spesifikasi RESTful API

Prefix: `/api/v1/parent`  
Format Header:
```http
Accept: application/json
Content-Type: application/json
```

---

### 3.1. Autocomplete Nama Siswa
Membantu orang tua memilih nama anak yang tepat tanpa salah ketik.

- **Endpoint**: `GET /api/v1/parent/students/search?q={keyword}`
- **Rate Limit**: 60 request / menit
- **Query Params**:
  - `q` (string, required, minimal 3 karakter): Contoh: `ahmad`
- **Respons (200 OK)**:
  ```json
  {
    "success": true,
    "data": [
      {
        "id": "4b68c92b-8711-4770-9831-c4be11e5a31b",
        "full_name": "Ahmad Dani Pratama",
        "class_name": "X TKJ 1"
      },
      {
        "id": "7a19c81a-1290-4410-b912-d4fe22a1b92c",
        "full_name": "Ahmad Fauzi",
        "class_name": "XI RPL 2"
      }
    ]
  }
  ```

---

### 3.2. Verifikasi Akses Orang Tua (Matching Data)
Memvalidasi apakah nomor HP yang diinput benar-benar wali sah dari siswa yang dipilih.

- **Endpoint**: `POST /api/v1/parent/verify-access`
- **Rate Limit**: `throttle:5,5` (maksimal 5 request per 5 menit)
- **Request Body**:
  ```json
  {
    "student_id": "4b68c92b-8711-4770-9831-c4be11e5a31b",
    "parent_phone": "081234567890",
    "device_name": "Infinix Note 30 (Capacitor)"
  }
  ```
- **Logika Backend**:
  1. Cari siswa berdasarkan `student_id`.
  2. Normalisasi nomor `parent_phone` dari request dan `students.parent_phone` di database.
  3. Jika nomor HP cocok:
     * Cari apakah nomor HP ini juga terdaftar sebagai wali pada siswa lain (deteksi saudara kandung/kakak-adik).
     * Terbitkan token akses sesi (misal: Sanctum token atau Encrypted Session Token dengan masa berlaku 30 hari).
- **Respons Sukses (200 OK)**:
  ```json
  {
    "success": true,
    "message": "Verifikasi berhasil.",
    "data": {
      "access_token": "parent_session_eyJpZCI6IjRiNjhjOTJi...",
      "active_student": {
        "id": "4b68c92b-8711-4770-9831-c4be11e5a31b",
        "nis": "21221001",
        "nisn": "0081234567",
        "full_name": "Ahmad Dani Pratama",
        "class_name": "X TKJ 1",
        "photo_url": "https://sekolah.sch.id/storage/students/ahmad.jpg",
        "parent_name": "Bapak Sutrisno"
      },
      "siblings": [
        {
          "id": "8c91a012-9912-4112-8821-b1de33f6b92a",
          "full_name": "Siti Nurhaliza",
          "class_name": "XII RPL 2"
        }
      ]
    }
  }
  ```
- **Respons Gagal (422 Unprocessable Content / 403 Forbidden)**:
  ```json
  {
    "success": false,
    "message": "Nomor HP tidak cocok dengan data orang tua/wali siswa yang dipilih.",
    "errors": {
      "parent_phone": ["Nomor HP tidak terdaftar untuk siswa ini."]
    }
  }
  ```

---

### 3.3. Endpoint Dasbor & Monitoring Siswa
Menggunakan header `Authorization: Bearer <access_token>`.

#### 1. Ringkasan Dasbor Harian
- **Endpoint**: `GET /api/v1/parent/overview`
- **Respons (200 OK)**:
  ```json
  {
    "success": true,
    "data": {
      "student": {
        "id": "4b68c92b-8711-4770-9831-c4be11e5a31b",
        "full_name": "Ahmad Dani Pratama",
        "class_name": "X TKJ 1"
      },
      "today_attendance": {
        "status": "Hadir",
        "check_in_time": "06:45:12",
        "check_out_time": null,
        "method": "Gate Scanner RFID"
      },
      "discipline_summary": {
        "total_penalty_points": 15,
        "current_stage": "Peringatan Lisan",
        "status_level": "Aman"
      },
      "recent_violations": [
        {
          "id": "uuid-violation",
          "date": "2026-10-24",
          "category": "Kerapian",
          "description": "Tidak memakai atribut seragam lengkap (dasi)",
          "points": 5
        }
      ]
    }
  }
  ```

#### 2. Riwayat Presensi Lengkap
- **Endpoint**: `GET /api/v1/parent/attendances?month=10&year=2026`
- **Isi Data**: Kalender presensi bulanan (Hadir, Sakit, Izin, Terlambat, Alfa), jam scan gate, surat lampiran sakit/izin.

#### 3. Riwayat Pelanggaran & Sanksi
- **Endpoint**: `GET /api/v1/parent/violations`
- **Isi Data**: Daftar lengkap pelanggaran, poin minus, sanksi/bimbingan konseling yang diterima, status penyelesaian.

#### 4. Jadwal Pelajaran
- **Endpoint**: `GET /api/v1/parent/schedules?day=Senin`
- **Isi Data**: Jam pelajaran, nama mapel, nama guru pengampu, ruang kelas.

#### 5. Beralih Anak (Untuk Multi-Anak / Kakak-Adik)
- **Endpoint**: `POST /api/v1/parent/switch-child`
- **Request Body**:
  ```json
  {
    "target_student_id": "8c91a012-9912-4112-8821-b1de33f6b92a"
  }
  ```
- **Logika**: Backend memastikan `target_student_id` memiliki nomor `parent_phone` yang sama dengan sesi aktif, lalu mengubah konteks siswa aktif dan mengembalikan data anak yang dipilih.

---

## 4. Implementasi Client: React.js + Capacitor.js

### 4.1. Manajemen Sesi Tanpa Login (Persistent Session di HP)
Di aplikasi mobile APK, orang tua hanya perlu mengisi formulir nama dan nomor HP **satu kali saja saat pertama kali buka**. Seterusnya, aplikasi langsung membuka dasbor anak secara otomatis.

```javascript
// src/services/parentSession.js
import { Preferences } from '@capacitor/preferences';
import axios from 'axios';

const API_BASE = 'https://sekolah.sch.id/api/v1/parent';

export const parentSession = {
  // 1. Simpan Sesi setelah Verifikasi Berhasil
  async saveSession(token, studentData, siblings) {
    await Preferences.set({ key: 'parent_access_token', value: token });
    await Preferences.set({ key: 'active_student', value: JSON.stringify(studentData) });
    await Preferences.set({ key: 'student_siblings', value: JSON.stringify(siblings) });
  },

  // 2. Cek Sesi saat Aplikasi Dibuka
  async getStoredSession() {
    const { value: token } = await Preferences.get({ key: 'parent_access_token' });
    const { value: studentJson } = await Preferences.get({ key: 'active_student' });
    const { value: siblingsJson } = await Preferences.get({ key: 'student_siblings' });

    if (token && studentJson) {
      return {
        token,
        student: JSON.parse(studentJson),
        siblings: siblingsJson ? JSON.parse(siblingsJson) : [],
      };
    }
    return null;
  },

  // 3. Keluar / Ganti Siswa (Hapus Sesi)
  async clearSession() {
    await Preferences.remove({ key: 'parent_access_token' });
    await Preferences.remove({ key: 'active_student' });
    await Preferences.remove({ key: 'student_siblings' });
  }
};
```

---

### 4.2. Komponen Pencarian Siswa (Autocomplete di React)

```jsx
// src/components/StudentSearchForm.jsx
import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { parentSession } from '../services/parentSession';

export default function StudentSearchForm({ onVerified }) {
  const [query, setQuery] = useState('');
  const [suggestions, setSuggestions] = useState([]);
  const [selectedStudent, setSelectedStudent] = useState(null);
  const [phone, setPhone] = useState('');
  const [loading, setLoading] = useState(false);
  const [errorMsg, setErrorMsg] = useState('');

  // Autocomplete fetch saat query >= 3 karakter
  useEffect(() => {
    if (query.trim().length >= 3 && !selectedStudent) {
      axios.get(`/api/v1/parent/students/search?q=${encodeURIComponent(query)}`)
        .then(res => setSuggestions(res.data.data))
        .catch(() => setSuggestions([]));
    } else {
      setSuggestions([]);
    }
  }, [query, selectedStudent]);

  const handleVerify = async (e) => {
    e.preventDefault();
    if (!selectedStudent) {
      setErrorMsg('Silakan pilih nama siswa dari daftar terlebih dahulu.');
      return;
    }

    setLoading(true);
    setErrorMsg('');

    try {
      const res = await axios.post('/api/v1/parent/verify-access', {
        student_id: selectedStudent.id,
        parent_phone: phone,
      });

      if (res.data.success) {
        const { access_token, active_student, siblings } = res.data.data;
        // Simpan sesi di HP via Capacitor
        await parentSession.saveSession(access_token, active_student, siblings);
        onVerified(active_student);
      }
    } catch (err) {
      setErrorMsg(err.response?.data?.message || 'Nomor HP tidak cocok.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="max-w-md mx-auto p-6 bg-white rounded-2xl shadow-lg">
      <h2 className="text-xl font-bold text-gray-800 text-center mb-1">Cek Data Siswa</h2>
      <p className="text-sm text-gray-500 text-center mb-6">
        Pantau kehadiran dan kedisiplinan anak dengan mudah tanpa ribet login.
      </p>

      {errorMsg && (
        <div className="p-3 mb-4 text-sm text-red-700 bg-red-100 rounded-xl">
          {errorMsg}
        </div>
      )}

      <form onSubmit={handleVerify} className="space-y-4">
        {/* Input Nama Siswa */}
        <div className="relative">
          <label className="block text-xs font-semibold text-gray-600 uppercase mb-1">
            Nama Siswa
          </label>
          <input
            type="text"
            className="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
            placeholder="Ketik minimal 3 huruf nama anak..."
            value={query}
            onChange={(e) => {
              setQuery(e.target.value);
              setSelectedStudent(null);
            }}
          />

          {/* Hasil Autocomplete Dropdown */}
          {suggestions.length > 0 && (
            <ul className="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg max-h-48 overflow-y-auto">
              {suggestions.map((item) => (
                <li
                  key={item.id}
                  onClick={() => {
                    setSelectedStudent(item);
                    setQuery(`${item.full_name} (${item.class_name})`);
                    setSuggestions([]);
                  }}
                  className="px-4 py-2 hover:bg-blue-50 cursor-pointer text-sm text-gray-700 border-b last:border-0"
                >
                  <span className="font-medium text-gray-900">{item.full_name}</span>
                  <span className="text-xs text-blue-600 block">{item.class_name}</span>
                </li>
              ))}
            </ul>
          )}
        </div>

        {/* Input Nomor HP Orang Tua */}
        <div>
          <label className="block text-xs font-semibold text-gray-600 uppercase mb-1">
            Nomor HP Orang Tua / Wali
          </label>
          <input
            type="tel"
            className="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
            placeholder="Contoh: 081234567890"
            value={phone}
            onChange={(e) => setPhone(e.target.value)}
            required
          />
          <p className="text-[11px] text-gray-400 mt-1">
            Gunakan nomor HP yang terdaftar pada pihak sekolah/wali kelas.
          </p>
        </div>

        {/* Tombol Periksa */}
        <button
          type="submit"
          disabled={loading}
          className="w-full py-3.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-md transition disabled:opacity-50"
        >
          {loading ? 'Memeriksa Data...' : 'Lihat Data Siswa'}
        </button>
      </form>
    </div>
  );
}
```

---

## 5. Ringkasan Perbedaan: Model Login Akun vs Model Pencarian

| Aspek | Model Login / PIN Tradisional | Model Pencarian Siswa + No HP |
|---|---|---|
| **Perubahan Database** | Butuh field PIN / akun user baru di `users` | **Nol perubahan database** (memakai `students` langsung) |
| **Beban Orang Tua** | Harus ingat username, password, atau PIN | **Sangat mudah** (cukup tahu nama anak dan no HP sendiri) |
| **Beban Guru / Sekolah** | Sering diminta bantuan reset password | **Nol bantuan reset** |
| **Beban WhatsApp Gateway** | Butuh kuota token WA setiap kirim OTP | **0% kuota WA (Gratis)** |
| **Pengalaman di APK** | Login ulang jika lupa token | **Otomatis tersimpan di HP** (`@capacitor/preferences`) |
| **Multi-Anak** | Tergantung relasi tabel `users` | **Otomatis terdeteksi via nomor HP yang sama** |

---

## 6. Rencana Langkah Implementasi

1. **Backend Laravel**:
   - Buat helper `App\Helpers\PhoneHelper` untuk normalisasi nomor telepon.
   - Buat `App\Http\Controllers\Api\ParentAccessController` dengan method:
     - `searchStudents(Request $request)` (Autocomplete query)
     - `verifyAccess(Request $request)` (Pencocokan nama siswa & nomor HP)
     - `getOverview(Request $request)` (Ringkasan hari ini)
     - `getAttendances(Request $request)` (Riwayat presensi)
     - `getViolations(Request $request)` (Riwayat pelanggaran)
     - `switchChild(Request $request)` (Ganti anak untuk multi-anak)
   - Daftarkan rute di `routes/api.php`.
2. **Automated Feature Test**:
   - Tes verifikasi berhasil dengan berbagai variasi format nomor HP (`0812...`, `62812...`, `+62 812-3456-7890`).
   - Tes rate limit jika nomor HP salah 5 kali berturut-turut.
   - Tes isolasi data (tidak bisa melihat siswa orang lain jika nomor HP tidak cocok).
3. **Frontend React + Capacitor**:
   - Buat layar Pencarian + Autocomplete dengan Tailwind CSS.
   - Implementasikan `@capacitor/preferences` untuk auto-login saat buka aplikasi.
   - Tambahkan pemilih saudara kandung (Sibling Switcher) di bagian atas dashboard.
