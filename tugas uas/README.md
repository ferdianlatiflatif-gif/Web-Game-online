# Aplikasi Toko Game Online

Aplikasi toko game online dengan fitur CRUD (Create, Read, Update, Delete) untuk pengelolaan produk dan transaksi penjualan game.

## 📋 Fitur Utama

### 1. **Daftar Produk**
- Tampilan grid produk yang menarik
- Menampilkan informasi game: nama, genre, platform, developer, rating, harga, dan stok
- Filter/Cari produk berdasarkan nama, genre, atau developer
- Tombol aksi untuk Beli, Edit, dan Hapus

### 2. **CRUD Produk**
- **CREATE**: Tambah produk game baru dengan detail lengkap
- **READ**: Lihat semua produk atau detail produk tertentu
- **UPDATE**: Edit informasi produk yang sudah ada
- **DELETE**: Hapus produk dari katalog

### 3. **Sistem Pembelian**
- Form pembeli dengan validasi
- Perhitungan otomatis total harga
- Pengurangan stok otomatis saat pembelian
- Pencegahan pembelian jika stok tidak cukup

### 4. **Riwayat Transaksi**
- Melihat semua transaksi penjualan
- Informasi pembeli, jumlah, harga, dan tanggal transaksi

## 🛠️ Persyaratan Sistem

- PHP 5.6 atau lebih tinggi
- MySQL Server
- XAMPP (atau server web lokal lainnya)
- Browser web modern

## 📁 Struktur File

```
tugas uas/
├── index.php              # Halaman utama aplikasi
├── config.php             # Konfigurasi database
├── crud.php              # Fungsi-fungsi CRUD
├── style.css             # File styling
├── process_tambah.php    # Proses tambah produk
├── process_edit.php      # Proses edit produk
├── process_hapus.php     # Proses hapus produk
├── process_beli.php      # Proses pembelian
├── get_produk.php        # Ambil data produk (API)
├── search_produk.php     # Cari produk (API)
├── get_transaksi.php     # Ambil data transaksi (API)
└── README.md             # File ini
```

## 🚀 Cara Instalasi

### 1. Persiapan Database
- Buka XAMPP Control Panel
- Klik "Start" pada Apache dan MySQL
- Buka phpMyAdmin di `http://localhost/phpmyadmin`

### 2. Setup Folder Aplikasi
- Letakkan folder `tugas uas` di dalam `C:\xampp\htdocs\`
- Struktur path: `C:\xampp\htdocs\tugas uas`

### 3. Jalankan Aplikasi
- Buka browser
- Akses: `http://localhost/tugas%20uas/index.php` atau `http://localhost/tugas uas/index.php`
- Database `toko_game` akan otomatis dibuat saat pertama kali diakses

### 4. Verifikasi Database
- Buka phpMyAdmin
- Pastikan database `toko_game` sudah ada
- Pastikan tabel `products` dan `transaksi` sudah ada

## 💡 Cara Penggunaan

### Menambah Produk
1. Klik tombol "Tambah Produk"
2. Isi form dengan detail game:
   - Nama Game (required)
   - Deskripsi (required)
   - Harga dalam Rupiah (required)
   - Genre (pilih dari dropdown)
   - Platform (pilih dari dropdown)
   - Stok (required)
   - Developer (required)
   - Rating (0-10)
   - URL Gambar (opsional)
3. Klik "Tambah Produk"

### Mencari Produk
1. Di halaman "Daftar Produk", gunakan kotak pencarian
2. Ketik kata kunci (nama game, genre, atau developer)
3. Klik "Cari" atau tekan Enter

### Membeli Produk
1. Di halaman "Daftar Produk", klik tombol "Beli" pada produk yang diinginkan
2. Isi form pembelian:
   - Jumlah pembelian
   - Nama pembeli
   - Nomor telepon
   - Alamat
3. Klik "Konfirmasi Pembelian"
4. Stok akan otomatis berkurang

### Edit Produk
1. Di halaman "Daftar Produk", klik tombol "Edit" pada produk
2. Ubah informasi yang diperlukan
3. Klik "Simpan Perubahan"

### Hapus Produk
1. Di halaman "Daftar Produk", klik tombol "Hapus" pada produk
2. Konfirmasi penghapusan
3. Produk akan dihapus dari sistem

### Lihat Riwayat Transaksi
1. Klik tombol "Riwayat Transaksi"
2. Lihat tabel yang menampilkan semua transaksi penjualan

## 🎨 Genre dan Platform yang Tersedia

### Genre
- Action
- RPG (Role Playing Game)
- Strategy
- Sports
- Puzzle
- Adventure
- Simulation
- FPS (First Person Shooter)

### Platform
- PC
- PlayStation
- Xbox
- Nintendo Switch
- Mobile

## 📊 Struktur Database

### Tabel: products
| Field | Type | Keterangan |
|-------|------|-----------|
| id | INT | Primary Key |
| nama_game | VARCHAR(100) | Nama game |
| deskripsi | TEXT | Deskripsi game |
| harga | DECIMAL(10,2) | Harga dalam Rupiah |
| genre | VARCHAR(50) | Genre game |
| platform | VARCHAR(50) | Platform game |
| stok | INT | Jumlah stok |
| developer | VARCHAR(100) | Nama developer |
| rating | DECIMAL(3,1) | Rating game (0-10) |
| gambar_url | VARCHAR(255) | URL gambar game |
| tanggal_ditambahkan | TIMESTAMP | Tanggal ditambahkan |
| tanggal_diubah | TIMESTAMP | Tanggal terakhir diubah |

### Tabel: transaksi
| Field | Type | Keterangan |
|-------|------|-----------|
| id | INT | Primary Key |
| product_id | INT | Foreign Key ke products |
| jumlah | INT | Jumlah pembelian |
| total_harga | DECIMAL(10,2) | Total harga |
| nama_pembeli | VARCHAR(100) | Nama pembeli |
| no_telepon | VARCHAR(20) | Nomor telepon pembeli |
| alamat | TEXT | Alamat pembeli |
| tanggal_transaksi | TIMESTAMP | Tanggal transaksi |
| status | ENUM | Status: pending/selesai/dibatalkan |

## ⚙️ Troubleshooting

### Database tidak terbuat otomatis
- Pastikan MySQL sudah running
- Cek file `config.php` untuk konfigurasi database
- Buka phpMyAdmin dan buat database `toko_game` secara manual jika perlu

### Gambar tidak muncul
- Masukkan URL gambar yang valid dan dapat diakses
- Gunakan format: `https://example.com/path/to/image.jpg`

### Error koneksi database
- Pastikan username dan password di `config.php` sesuai dengan XAMPP Anda
- Pastikan MySQL server sudah running
- Default: username = root, password = kosong

## 📝 Catatan
- Aplikasi menggunakan Bootstrap untuk responsivitas
- Fitur keamanan dasar sudah diterapkan (input validation, prepared statements)
- Untuk production, tambahkan authentication dan security yang lebih ketat

## 👨‍💻 Teknologi yang Digunakan
- **Backend**: PHP 5.6+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (XAMPP)

## 📞 Dukungan
Jika ada masalah, periksa:
1. Console browser (F12) untuk error JavaScript
2. Error log PHP di XAMPP
3. Database connection di phpMyAdmin

---

**Versi**: 1.0
**Last Updated**: 2026
