# 🚀 Quick Start Guide

Panduan cepat untuk langsung menggunakan aplikasi Toko Game Online.

## ⚡ Langkah 1: Pastikan XAMPP Running

1. Buka **XAMPP Control Panel**
2. Klik tombol **Start** pada:
   - Apache (port 80)
   - MySQL (port 3306)

Pastikan status berubah menjadi **Green** (Running)

## 🎯 Langkah 2: Akses Aplikasi

Buka browser dan kunjungi:

```
http://localhost/tugas%20uas/index.php
```

atau

```
http://localhost/tugas uas/index.php
```

Aplikasi akan:
- ✓ Otomatis membuat database `toko_game`
- ✓ Otomatis membuat tabel `products` dan `transaksi`
- ✓ Siap digunakan

## 📦 Langkah 3: (Opsional) Tambah Data Sample

Jika ingin menambah contoh produk game secara otomatis:

1. Buka browser
2. Kunjungi: `http://localhost/tugas%20uas/insert_sample.php`
3. Tunggu sampai selesai
4. Data sample akan ditambahkan otomatis

**Data Sample yang ditambahkan:**
- The Witcher 3: Wild Hunt
- Elden Ring
- Cyberpunk 2077
- Counter-Strike 2
- Mario Kart 8 Deluxe
- Hollow Knight
- Stardew Valley
- Among Us

## 🎮 Langkah 4: Mulai Gunakan Aplikasi

### Menu Utama (3 Tombol Navigasi)

#### 1️⃣ Daftar Produk (Default)
- Lihat semua produk game
- Fitur pencarian berdasarkan nama/genre/developer
- Tombol aksi: **Beli**, **Edit**, **Hapus**

```
Untuk Membeli:
1. Klik tombol "Beli" pada produk
2. Isi form: jumlah, nama, no telp, alamat
3. Klik "Konfirmasi Pembelian"
4. Stok otomatis berkurang
```

```
Untuk Edit:
1. Klik tombol "Edit" pada produk
2. Ubah informasi yang diinginkan
3. Klik "Simpan Perubahan"
```

```
Untuk Hapus:
1. Klik tombol "Hapus" pada produk
2. Konfirmasi penghapusan
3. Produk akan dihapus dari sistem
```

#### 2️⃣ Tambah Produk
Form lengkap untuk menambah game baru

```
Field yang perlu diisi:
✓ Nama Game        (text, required)
✓ Deskripsi        (textarea, required)
✓ Harga            (number, required)
✓ Genre            (dropdown, required)
✓ Platform         (dropdown, required)
✓ Stok             (number, required)
✓ Developer        (text, required)
✓ Rating           (0-10, required)
✓ URL Gambar       (text, optional)
```

**Genre Pilihan:**
Action | RPG | Strategy | Sports | Puzzle | Adventure | Simulation | FPS

**Platform Pilihan:**
PC | PlayStation | Xbox | Nintendo Switch | Mobile

#### 3️⃣ Riwayat Transaksi
- Tabel semua transaksi penjualan
- Informasi: Game, Pembeli, Jumlah, Total Harga, Tanggal

## 🔍 Fitur Pencarian

Di halaman "Daftar Produk":

1. Ketik keyword di kotak pencarian
   - Cari berdasarkan nama game
   - Cari berdasarkan genre
   - Cari berdasarkan developer

2. Klik tombol **Cari** atau tekan Enter

3. Klik **Reset** untuk melihat semua produk

## 💾 Verifikasi Database

### Cek Database sudah dibuat (PhpMyAdmin)

1. Buka: `http://localhost/phpmyadmin`
2. Cari database `toko_game`
3. Tabel yang ada:
   - `products` (20+ field)
   - `transaksi` (9 field)

### Cek Data

**Tabel products:**
- id, nama_game, deskripsi, harga, genre, platform, stok, developer, rating, gambar_url, tanggal_ditambahkan, tanggal_diubah

**Tabel transaksi:**
- id, product_id, jumlah, total_harga, nama_pembeli, no_telepon, alamat, tanggal_transaksi, status

## ⚠️ Troubleshooting

### Error: "Koneksi gagal"
**Solusi:**
- Pastikan MySQL sudah running
- Cek file `config.php` konfigurasi database
- Default: username=root, password=(kosong)

### Error: "Database tidak ada"
**Solusi:**
- Buka `http://localhost/tugas%20uas/index.php`
- Database akan otomatis dibuat
- Refresh halaman jika perlu

### Gambar tidak muncul
**Solusi:**
- Gunakan URL gambar yang valid (http/https)
- Format: `https://example.com/image.jpg`
- Atau abaikan field gambar

### Stok tidak berkurang setelah beli
**Solusi:**
- Refresh halaman (F5)
- Cek di Riwayat Transaksi apakah transaksi tercatat
- Cek MySQL di PhpMyAdmin

## 📱 Interface Overview

### Daftar Produk - Grid View
```
┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│              │ │              │ │              │
│   Gambar     │ │   Gambar     │ │   Gambar     │
│              │ │              │ │              │
├──────────────┤ ├──────────────┤ ├──────────────┤
│ Nama Game    │ │ Nama Game    │ │ Nama Game    │
│ Genre        │ │ Genre        │ │ Genre        │
│ Platform     │ │ Platform     │ │ Platform     │
│ Rating: 9.5  │ │ Rating: 8.8  │ │ Rating: 9.0  │
│ Rp 250.000   │ │ Rp 280.000   │ │ Rp 300.000   │
│ Stok: 15     │ │ Stok: 10     │ │ Stok: 20     │
├──────────────┤ ├──────────────┤ ├──────────────┤
│ [Beli][Edit] │ │ [Beli][Edit] │ │ [Beli][Edit] │
│ [Hapus]      │ │ [Hapus]      │ │ [Hapus]      │
└──────────────┘ └──────────────┘ └──────────────┘
```

### Form Beli
```
Produk: The Witcher 3
Harga per item: Rp 250.000

Jumlah: [2_____]
Total Harga: Rp 500.000

Nama Pembeli: [John Doe____________]
No Telepon:   [08123456789________]
Alamat:       [Jl. Merdeka No.1____
               Jakarta______________]

[Konfirmasi Pembelian] [Batal]
```

## 💡 Tips Penggunaan

1. **Gunakan Genre & Platform untuk kategorisasi**
   - Memudahkan pencarian produk
   - Standart industri gaming

2. **Isi Rating dengan jujur**
   - Skala 0-10
   - Membantu pembeli memilih

3. **Deskripsi yang menarik**
   - Jelaskan gameplay, fitur, mode
   - Highlight keunggulan game

4. **Update Stok secara berkala**
   - Monitoring di Riwayat Transaksi
   - Update melalui tombol Edit

5. **Gunakan URL gambar yang valid**
   - Gambar akan langsung ditampilkan
   - Format: PNG, JPG, JPEG, WEBP
   - Minimum ukuran rekomendasi: 400x300px

## 🎓 Contoh Data untuk Testing

```
Game 1:
- Nama: Valorant
- Genre: FPS
- Platform: PC
- Developer: Riot Games
- Rating: 8.5
- Harga: 120000
- Stok: 100
- Deskripsi: Tactical 5v5 FPS dengan abilitas unik

Game 2:
- Nama: Genshin Impact
- Genre: RPG
- Platform: Mobile
- Developer: miHoYo
- Rating: 8.9
- Harga: 99000
- Stok: 150
- Deskripsi: Open-world RPG dengan grafis memukau
```

## 📞 Support

Jika ada masalah:

1. **Cek Browser Console** (F12 → Console)
   - Lihat error message JavaScript

2. **Cek MySQL di PhpMyAdmin**
   - Pastikan database terbuat
   - Pastikan tabel ada

3. **Cek File config.php**
   - Pastikan konfigurasi database benar
   - Default: root user, no password

4. **Restart XAMPP**
   - Stop Apache dan MySQL
   - Start kembali
   - Akses aplikasi lagi

---

**Selamat menggunakan Aplikasi Toko Game Online!** 🎮✨

Untuk dokumentasi lebih detail, baca file `README.md` atau `TEKNIS.md`
