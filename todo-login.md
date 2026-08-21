# Rencana: Login dengan Username + NISN

## Ringkasan
Mengubah halaman login untuk mendukung dua metode login:
- **Siswa**: `username` + `nisn` (NISN dari tabel `students`)
- **Staff** (admin/guru/parent): `email` + `password` (metode tetap)

---

## File yang Perlu Diubah

### 1. Migration — Tambah kolom `username` ke `users`
- Buat migration baru: `add_username_to_users_table`
- Kolom: `username` (string, unique, nullable) — nullable karena data existing belum punya
- Path: `database/migrations/xxxx_add_username_to_users_table.php`

### 2. User Model (`app/Models/User.php`)
- Tambah `username` ke attribute `#[Fillable]`
- Tambah relasi `student()` → `hasOne(Student::class)`

### 3. LoginRequest (`app/Http/Requests/Auth/Auth/LoginRequest.php`)
- Ubah validasi: terima `username` + `nisn` (untuk siswa) ATAU `email` + `password` (untuk staff)
- Logika authenticate:
  1. Cek apakah login sebagai siswa (ada field `nisn`)
  2. Jika ya: cari user by `username`, lalu cek NISN via relasi `student`
  3. Jika tidak: fallback ke `email` + `password` seperti sekarang
- Gunakan `Auth::login($user)` untuk metode siswa (karena NISN bukan password hash)

### 4. Login Blade View (`resources/views/auth/login.blade.php`)
- Tambah tab/toggle "Siswa" / "Staff"
- Tab Siswa: field `username` + field `nisn`
- Tab Staff: field `email` + field `password` + checkbox "Ingat Saya"
- Gunakan Alpine.js untuk toggle (sudah ada di project)

### 5. Auth Config (`config/auth.php`)
- Tidak perlu diubah — kita handle manual di LoginRequest

### 6. UserFactory (`database/Factories/UserFactory.php`)
- Tambah `username` ke definition

### 7. Tests (`tests/Feature/Auth/AuthenticationTest.php`)
- Update test login: gunakan `username` + NISN untuk siswa
- Tambah test: login staff dengan email + password masih jalan

---

## Alur Autentikasi Siswa
```
1. User isi: username = "andi123", nisn = "0081234567"
2. LoginRequest validasi: username required, nisn required
3. Cari User where username = "andi123"
4. Cek relasi $user->student->nisn === "0081234567"
5. Jika match → Auth::login($user) → redirect ke dashboard
6. Jika tidak → return error "Username atau NISN salah"
```

## Alur Autentikasi Staff
```
1. User isi: email = "admin@sekolah.com", password = "password"
2. LoginRequest validasi: email required, password required
3. Auth::attempt(['email' => ..., 'password' => ...])
4. Jika success → redirect ke dashboard
5. Jika tidak → return error "Email atau password salah"
```
