<?php
// Konfigurasi Database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "toko_game";

// Buat koneksi
$conn = new mysqli($servername, $username, $password);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    // Pilih database
    $conn->select_db($dbname);
} else {
    die("Error creating database: " . $conn->error);
}

// Buat tabel jika belum ada
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_game VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10, 2) NOT NULL,
    genre VARCHAR(50),
    platform VARCHAR(50),
    stok INT NOT NULL,
    developer VARCHAR(100),
    rating DECIMAL(3, 1),
    gambar_url VARCHAR(255),
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diubah TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) !== TRUE) {
    die("Error creating table: " . $conn->error);
}

// Buat tabel transaksi/penjualan
$sql = "CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    jumlah INT NOT NULL,
    total_harga DECIMAL(10, 2) NOT NULL,
    nama_pembeli VARCHAR(100),
    no_telepon VARCHAR(20),
    alamat TEXT,
    tanggal_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'selesai', 'dibatalkan') DEFAULT 'pending',
    FOREIGN KEY (product_id) REFERENCES products(id)
)";

if ($conn->query($sql) !== TRUE) {
    die("Error creating transaksi table: " . $conn->error);
}

// Buat tabel users untuk login
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    nama_lengkap VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'admin',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) !== TRUE) {
    die("Error creating users table: " . $conn->error);
}

// Cek apakah ada user default, jika tidak ada buat
$sql_check = "SELECT COUNT(*) as count FROM users";
$result = $conn->query($sql_check);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    // Buat user default: admin/admin123
    $default_username = "admin";
    $default_password = password_hash("admin123", PASSWORD_DEFAULT);
    $default_email = "admin@tokogame.com";
    $default_nama = "Administrator";
    
    $sql_insert = "INSERT INTO users (username, password, email, nama_lengkap, role) 
                   VALUES ('$default_username', '$default_password', '$default_email', '$default_nama', 'admin')";
    
    $conn->query($sql_insert);
}

?>
