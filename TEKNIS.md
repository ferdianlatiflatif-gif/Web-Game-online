# 📖 Dokumentasi Teknis Toko Game Online

## Daftar Isi
1. [Arsitektur Aplikasi](#arsitektur-aplikasi)
2. [API Endpoints](#api-endpoints)
3. [Alur Kerja CRUD](#alur-kerja-crud)
4. [Fungsi-Fungsi CRUD](#fungsi-fungsi-crud)
5. [Flow Pembelian](#flow-pembelian)
6. [Error Handling](#error-handling)

---

## Arsitektur Aplikasi

```
┌─────────────────────────────────────────────────────┐
│          Front-End (HTML/CSS/JavaScript)            │
│                   index.php                         │
└────────────────────┬────────────────────────────────┘
                     │ AJAX Requests
                     ▼
┌─────────────────────────────────────────────────────┐
│     API Layer (Process & Get Files)                 │
├─────────────────────────────────────────────────────┤
│ • process_tambah.php  → tambahProduk()              │
│ • process_edit.php    → ubahProduk()                │
│ • process_hapus.php   → hapusProduk()               │
│ • process_beli.php    → beliProduk()                │
│ • get_produk.php      → ambilSemuaProduk()          │
│ • search_produk.php   → cariProduk()                │
│ • get_transaksi.php   → ambilSemuaTransaksi()       │
└────────────────────┬────────────────────────────────┘
                     │ Function Calls
                     ▼
┌─────────────────────────────────────────────────────┐
│     Business Logic Layer (crud.php)                 │
├─────────────────────────────────────────────────────┤
│ • tambahProduk()         (CREATE)                   │
│ • ambilSemuaProduk()     (READ ALL)                 │
│ • ambilProdukById()      (READ SINGLE)              │
│ • ubahProduk()           (UPDATE)                   │
│ • hapusProduk()          (DELETE)                   │
│ • cariProduk()           (SEARCH)                   │
│ • beliProduk()           (PURCHASE)                 │
│ • ambilSemuaTransaksi()  (READ TRANSACTIONS)        │
└────────────────────┬────────────────────────────────┘
                     │ Database Queries
                     ▼
┌─────────────────────────────────────────────────────┐
│              Database (MySQL)                       │
├─────────────────────────────────────────────────────┤
│ Database: toko_game                                 │
│  ├── Table: products                                │
│  └── Table: transaksi                               │
└─────────────────────────────────────────────────────┘
```

---

## API Endpoints

### 1. GET Produk
**Endpoint**: `get_produk.php`

#### Ambil Semua Produk
```
GET /get_produk.php
Response: JSON Array of products
```

**Response Format:**
```json
[
  {
    "id": 1,
    "nama_game": "The Witcher 3",
    "deskripsi": "RPG open-world",
    "harga": 250000,
    "genre": "RPG",
    "platform": "PC",
    "stok": 15,
    "developer": "CD Projekt Red",
    "rating": 9.5,
    "gambar_url": "https://...",
    "tanggal_ditambahkan": "2026-06-22 10:30:00",
    "tanggal_diubah": "2026-06-22 10:30:00"
  }
]
```

#### Ambil Produk by ID
```
GET /get_produk.php?id=1
Response: Single product JSON object
```

---

### 2. Cari Produk
**Endpoint**: `search_produk.php`

```
GET /search_produk.php?q=keyword
Response: JSON Array of matching products
```

**Pencarian mencakup:**
- nama_game
- genre
- developer

---

### 3. Tambah Produk
**Endpoint**: `process_tambah.php`

```
POST /process_tambah.php
Content-Type: application/x-www-form-urlencoded

Parameters:
- nama (string, required)
- deskripsi (string, required)
- harga (decimal, required)
- genre (string, required)
- platform (string, required)
- stok (integer, required)
- developer (string, required)
- rating (decimal, required)
- gambar (string, optional)

Response:
{
  "status": "success|error",
  "message": "Pesan hasil operasi"
}
```

---

### 4. Edit Produk
**Endpoint**: `process_edit.php`

```
POST /process_edit.php
Content-Type: application/x-www-form-urlencoded

Parameters:
- editId (integer, required)
- editNama (string, required)
- editDeskripsi (string, required)
- editHarga (decimal, required)
- editGenre (string, required)
- editPlatform (string, required)
- editStok (integer, required)
- editDeveloper (string, required)
- editRating (decimal, required)
- editGambar (string, optional)

Response:
{
  "status": "success|error",
  "message": "Pesan hasil operasi"
}
```

---

### 5. Hapus Produk
**Endpoint**: `process_hapus.php`

```
GET /process_hapus.php?id=1

Response:
{
  "status": "success|error",
  "message": "Pesan hasil operasi"
}
```

---

### 6. Beli Produk
**Endpoint**: `process_beli.php`

```
POST /process_beli.php
Content-Type: application/x-www-form-urlencoded

Parameters:
- beliProductId (integer, required)
- beliJumlah (integer, required)
- beliNama (string, required)
- beliNoTelepon (string, required)
- beliAlamat (string, required)

Response:
{
  "status": "success|error",
  "message": "Pesan hasil operasi"
}

Validasi:
- Stok harus cukup
- Jumlah minimal 1
- Semua field pembeli required
```

---

### 7. Ambil Riwayat Transaksi
**Endpoint**: `get_transaksi.php`

```
GET /get_transaksi.php
Response: JSON Array of transactions

Response Format:
[
  {
    "id": 1,
    "product_id": 1,
    "nama_game": "The Witcher 3",
    "jumlah": 2,
    "total_harga": 500000,
    "nama_pembeli": "John Doe",
    "no_telepon": "08123456789",
    "alamat": "Jl. Merdeka No. 1",
    "harga": 250000,
    "tanggal_transaksi": "2026-06-22 14:30:00",
    "status": "pending"
  }
]
```

---

## Alur Kerja CRUD

### CREATE (Tambah Produk)
```
1. User isi form di tab "Tambah Produk"
2. Submit form → JS: handleTambahProduk()
3. AJAX POST ke process_tambah.php
4. process_tambah.php → tambahProduk() di crud.php
5. tambahProduk() → INSERT ke tabel products
6. Return JSON response {status, message}
7. Jika success → tampilkan daftar produk
```

### READ (Lihat Produk)
```
1. User akses tab "Daftar Produk"
2. JS: tampilkanSemuaProduk()
3. AJAX GET ke get_produk.php
4. get_produk.php → ambilSemuaProduk() di crud.php
5. ambilSemuaProduk() → SELECT * FROM products
6. Return JSON array of products
7. Render grid display di frontend
```

### UPDATE (Edit Produk)
```
1. User klik tombol "Edit" pada produk
2. JS: bukaEdit(id) → fetch produk detail
3. Isi form dengan data yang ada
4. User ubah data dan submit
5. AJAX POST ke process_edit.php
6. process_edit.php → ubahProduk() di crud.php
7. ubahProduk() → UPDATE tabel products WHERE id
8. Return JSON response
9. Jika success → back to daftar produk
```

### DELETE (Hapus Produk)
```
1. User klik tombol "Hapus" pada produk
2. Show confirm dialog
3. Jika confirm → JS: fetch process_hapus.php?id
4. process_hapus.php → hapusProduk() di crud.php
5. hapusProduk() → DELETE FROM products WHERE id
6. Return JSON response
7. Jika success → refresh daftar produk
```

---

## Fungsi-Fungsi CRUD

### tambahProduk()
```php
function tambahProduk($nama, $deskripsi, $harga, $genre, 
                      $platform, $stok, $developer, $rating, $gambar)
```
- Validasi input dengan escape string
- Insert data ke tabel products
- Return array {status, message}

### ambilSemuaProduk()
```php
function ambilSemuaProduk()
```
- Query semua produk ORDER BY tanggal_ditambahkan DESC
- Return array of products

### ambilProdukById($id)
```php
function ambilProdukById($id)
```
- Query produk berdasarkan ID
- Return single product array atau null

### ubahProduk($id, $nama, $deskripsi, ...)
```php
function ubahProduk($id, $nama, $deskripsi, $harga, $genre, 
                    $platform, $stok, $developer, $rating, $gambar)
```
- Update produk dengan WHERE id = $id
- Return array {status, message}

### hapusProduk($id)
```php
function hapusProduk($id)
```
- Delete produk dengan WHERE id = $id
- Return array {status, message}

### cariProduk($kata_kunci)
```php
function cariProduk($kata_kunci)
```
- Search di nama_game, genre, developer
- Return array of matching products

### beliProduk($product_id, $jumlah, $nama_pembeli, ...)
```php
function beliProduk($product_id, $jumlah, $nama_pembeli, 
                    $no_telepon, $alamat)
```
- Validasi stok
- Insert transaksi
- Update stok produk
- Return array {status, message}

### ambilSemuaTransaksi()
```php
function ambilSemuaTransaksi()
```
- JOIN products dan transaksi tables
- Return array of transactions

---

## Flow Pembelian

```
Start
  ↓
User klik "Beli" pada produk
  ↓
bukaBeli(id, nama, harga) dipanggil
  ↓
Form beli ditampilkan dengan data produk
  ↓
User isi jumlah, nama, telepon, alamat
  ↓
handleBeliProduk() submit form
  ↓
AJAX POST ke process_beli.php
  ↓
beliProduk() dipanggil
  ↓
┌─────────────────────┐
│ Validasi:           │
│ 1. Ambil data produk│
│ 2. Cek stok ≥ qty? │
│    NO → error       │
│    YES ↓            │
└──────────┬──────────┘
           ↓
┌─────────────────────┐
│ Insert transaksi    │
│ (SUCCESS ?)         │
│    NO → error       │
│    YES ↓            │
└──────────┬──────────┘
           ↓
UPDATE stok = stok - qty
           ↓
Return {status: success}
           ↓
Show message
           ↓
Redirect ke transaksi
  ↓
End
```

---

## Error Handling

### Database Connection Error
```
Kondisi: Koneksi ke MySQL gagal
Handling: Die dengan pesan error
```

### Validation Errors
```
1. Product Not Found
   - Cek apakah product_id valid
   - Return error message

2. Insufficient Stock
   - Cek jumlah dibanding stok
   - Return: "Stok tidak cukup. Stok tersedia: X"

3. Invalid Input
   - Escape string semua input
   - Validate tipe data
```

### Query Errors
```
- Return error message dari query
- Log error untuk debugging
- Show user-friendly message
```

---

## Keamanan Implementasi

### Input Sanitization
```php
$input = $conn->real_escape_string($input);
```

### Type Casting
- Harga: DECIMAL(10,2)
- Stok: INT
- Rating: DECIMAL(3,1)

### Foreign Key Constraint
- transaksi.product_id → products.id

### Timestamps
- Otomatis catat tanggal_ditambahkan
- Otomatis update tanggal_diubah

---

## Tips Development

### Debugging
1. Set error_reporting(E_ALL)
2. Use console.log di browser
3. Check Network tab untuk request/response
4. Monitor phpMyAdmin untuk data changes

### Performance
- Indexing pada id, nama_game, genre
- Limit query results untuk large datasets
- Use pagination untuk list produk

### Expansion Ideas
- User authentication & roles
- Cart system
- Payment gateway integration
- Rating dan review sistem
- Admin dashboard
- Analytics & reporting

---

**Dokumentasi versi**: 1.0
**Last Updated**: 2026
