# 🔐 Panduan Login & User Management

Dokumentasi lengkap tentang sistem login dan manajemen user pada Aplikasi Toko Game Online.

## 📋 Daftar Isi

1. [Sistem Login](#sistem-login)
2. [Default Account](#default-account)
3. [User Management](#user-management)
4. [Security Features](#security-features)
5. [Troubleshooting](#troubleshooting)

---

## 🔑 Sistem Login

### Fitur Login

**Halaman Login:** `http://localhost/tugas%20uas/login.php`

#### Fitur:
- ✅ Form login dengan validasi input
- ✅ Password hashing (aman)
- ✅ Session management
- ✅ Error handling
- ✅ Loading indicator
- ✅ Responsive design
- ✅ Demo account credentials

### Alur Login

```
User Akses Application
    ↓
Redirect ke login.php (jika belum session)
    ↓
User Input Username & Password
    ↓
Submit Form
    ↓
process_login.php:
  1. Cari user di database
  2. Verifikasi password dengan hashing
  3. Jika valid → buat session
  4. Jika invalid → tampilkan error
    ↓
Redirect ke index.php (jika berhasil)
    ↓
Aplikasi Siap Digunakan
```

---

## 👤 Default Account

Akun default yang sudah tersedia:

```
Username: admin
Password: admin123
Role:     Admin
Email:    admin@tokogame.com
```

### Cara Login:
1. Buka aplikasi
2. Akan otomatis redirect ke login.php
3. Masukkan username: `admin`
4. Masukkan password: `admin123`
5. Klik "Masuk ke Aplikasi"

---

## 👥 User Management

### Akses User Management

**URL:** `http://localhost/tugas%20uas/manage_users.php`

**Akses:** Hanya untuk role **Admin**

### Fitur

#### 1. Tambah User Baru
- Form untuk membuat user baru
- Field: Username, Password, Email, Nama Lengkap, Role
- Validasi: Username harus unik

**Langkah:**
1. Buka manage_users.php
2. Isi form "Tambah User Baru"
3. Klik "Tambah User"
4. Konfirmasi sukses akan tampil

#### 2. Lihat Daftar User
- Tabel semua user terdaftar
- Informasi: Username, Nama, Email, Role, Tanggal Dibuat
- Tombol aksi: Hapus

**Kolom:**
| Kolom | Deskripsi |
|-------|-----------|
| No | Nomor urut |
| Username | Username user |
| Nama Lengkap | Nama lengkap |
| Email | Email address |
| Role | Admin atau User |
| Tanggal Dibuat | Tanggal registrasi |
| Aksi | Hapus user |

#### 3. Hapus User
- Klik tombol "Hapus" pada user yang ingin dihapus
- Konfirmasi penghapusan
- User akan terhapus dari sistem

**Catatan:**
- ⚠️ Admin tidak bisa menghapus akun sendiri
- Pastikan ada setidaknya 1 admin aktif

---

## 🔒 Security Features

### Password Hashing
```php
// Password disimpan dengan hash (tidak plain text)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Verifikasi password
if (password_verify($input_password, $hashed_password)) {
    // Password benar
}
```

### Session Management
```php
session_start();
$_SESSION['user_id'] = $user_id;
$_SESSION['username'] = $username;
$_SESSION['role'] = $role;
// etc.
```

### Session Protection
- Semua halaman utama memerlukan session check
- Jika session tidak valid → redirect ke login.php
- Session dihancurkan saat logout

### Input Sanitization
```php
$username = $conn->real_escape_string($_POST['username']);
// Mencegah SQL injection
```

---

## 📊 Database Structure

### Tabel: users

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    nama_lengkap VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'admin',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Field Penjelasan:**
- `id` - Primary key, auto increment
- `username` - Username unik untuk login
- `password` - Password yang di-hash
- `email` - Email address
- `nama_lengkap` - Nama lengkap user
- `role` - Role: admin atau user (untuk future expansion)
- `tanggal_dibuat` - Timestamp saat user dibuat

---

## 🚪 Logout

### Cara Logout

1. Di halaman aplikasi (index.php)
2. Klik tombol "🚪 Logout" di header (kanan atas)
3. Atau akses langsung: `http://localhost/tugas%20uas/process_logout.php`

### Alur Logout

```
User Klik Logout
    ↓
process_logout.php:
  1. Destroy session
  2. Hapus data session
    ↓
Redirect ke login.php
    ↓
User Harus Login Lagi
```

---

## 📁 File-File Terkait

| File | Fungsi |
|------|--------|
| `login.php` | Form login dengan UI menarik |
| `process_login.php` | Process login & validasi |
| `process_logout.php` | Handle logout |
| `manage_users.php` | Admin panel user management |
| `session_check.php` | Validasi session (helper) |
| `config.php` | DB setup & auto-create users table |

---

## 🔍 Login Flow Detail

### 1. Request ke Aplikasi
```
User akses http://localhost/tugas uas/index.php
    ↓
index.php check session (session_start())
    ↓
Jika $_SESSION['user_id'] tidak ada → redirect ke login.php
    ↓
Jika $_SESSION['user_id'] ada → lanjut ke aplikasi
```

### 2. Proses Login
```javascript
// Frontend - login.php
handleLogin(event) {
  1. Validasi input tidak kosong
  2. Show loading spinner
  3. AJAX POST ke process_login.php
  4. Tunggu response
}
```

```php
// Backend - process_login.php
1. Terima POST username & password
2. Query: SELECT * FROM users WHERE username = '$username'
3. Jika ditemukan:
   - Verifikasi password dengan password_verify()
   - Jika valid: buat session → return {status: success}
   - Jika invalid: return {status: error, message: '...'}
4. Jika tidak ditemukan:
   - return {status: error, message: '...'}
```

```javascript
// Frontend - handle response
Jika status === success:
  - Show success message
  - Redirect ke index.php setelah 1.5 detik
  
Jika status === error:
  - Show error message
  - Clear password field
  - Fokus ke username field
```

### 3. Session Check
```php
// Di index.php (dan halaman lain yang perlu login)
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
```

---

## 💡 Contoh Penggunaan

### Membuat User Admin Baru

```
1. Login dengan admin/admin123
2. Klik "👥 Manajemen User" di navbar
3. Isi form:
   - Username: manager1
   - Password: manager123
   - Email: manager1@tokogame.com
   - Nama Lengkap: Manager Toko
   - Role: Admin
4. Klik "Tambah User"
5. User baru berhasil ditambahkan
6. Manager dapat login dengan username: manager1, password: manager123
```

### Membuat User Regular (Non-Admin)

```
1. Login sebagai admin
2. Buka manage_users.php
3. Isi form:
   - Username: customer1
   - Password: customer123
   - Email: customer1@tokogame.com
   - Nama Lengkap: Customer User
   - Role: User
4. Klik "Tambah User"
5. User dapat login tapi tidak bisa akses manage_users.php
```

---

## ⚠️ Troubleshooting

### Error: "Session tidak valid"
**Solusi:**
- Buka login.php
- Login ulang dengan credential yang benar
- Pastikan cookies diaktifkan di browser

### Error: "Username atau password salah"
**Solusi:**
- Periksa kembali username & password
- Pastikan Caps Lock off
- Untuk demo, gunakan: admin / admin123

### Tidak bisa logout
**Solusi:**
- Cek koneksi ke process_logout.php
- Clear browser cache
- Coba logout ulang

### User tidak bisa akses manage_users.php
**Solusi:**
- Pastikan user memiliki role 'admin'
- Edit role user di database MySQL
- Query: `UPDATE users SET role = 'admin' WHERE username = 'xxx'`

### Lupa password
**Solusi:**
- Buka PhpMyAdmin
- Edit record user di tabel users
- Reset password dengan cara:
  ```php
  // Generate password baru di PHP:
  echo password_hash('password_baru', PASSWORD_DEFAULT);
  ```
- Update field `password` dengan hash baru

---

## 🔧 Konfigurasi Advanced

### Ubah Default Admin Password

**Di PhpMyAdmin:**
1. Buka database `toko_game`
2. Buka tabel `users`
3. Edit record admin
4. Update field `password` dengan hash baru:
   ```php
   password_hash('password_baru_anda', PASSWORD_DEFAULT)
   ```

### Buat User via SQL

```sql
INSERT INTO users (username, password, email, nama_lengkap, role) 
VALUES (
    'new_user',
    '$2y$10$...',  -- hash dari password_hash()
    'user@example.com',
    'Nama User',
    'user'
);
```

### Check User yang Login

```sql
SELECT username, nama_lengkap, role, email, tanggal_dibuat 
FROM users 
ORDER BY tanggal_dibuat DESC;
```

---

## 📝 Notes

- **Minimal Security**: Implementasi ini menggunakan password hashing dasar. Untuk production, tambahkan:
  - HTTPS
  - Rate limiting
  - Two-factor authentication
  - CSRF tokens
  - Audit logging

- **Session Timeout**: Saat ini tidak ada session timeout. Bisa ditambahkan dengan check waktu.

- **Password Requirements**: Saat ini tidak ada validasi password strength. Bisa ditambahkan.

- **Email Verification**: Email belum digunakan untuk verifikasi. Bisa ditambahkan di masa depan.

---

**Versi**: 1.0
**Last Updated**: 2026
