<?php
include 'config.php';

// CREATE - Tambah produk baru
function tambahProduk($nama, $deskripsi, $harga, $genre, $platform, $stok, $developer, $rating, $gambar) {
    global $conn;
    
    $nama = $conn->real_escape_string($nama);
    $deskripsi = $conn->real_escape_string($deskripsi);
    $genre = $conn->real_escape_string($genre);
    $platform = $conn->real_escape_string($platform);
    $developer = $conn->real_escape_string($developer);
    $gambar = $conn->real_escape_string($gambar);
    
    $sql = "INSERT INTO products (nama_game, deskripsi, harga, genre, platform, stok, developer, rating, gambar_url) 
            VALUES ('$nama', '$deskripsi', $harga, '$genre', '$platform', $stok, '$developer', $rating, '$gambar')";
    
    if ($conn->query($sql) === TRUE) {
        return array('status' => 'success', 'message' => 'Produk berhasil ditambahkan');
    } else {
        return array('status' => 'error', 'message' => 'Error: ' . $conn->error);
    }
}

// READ - Ambil semua produk
function ambilSemuaProduk() {
    global $conn;
    $sql = "SELECT * FROM products ORDER BY tanggal_ditambahkan DESC";
    $result = $conn->query($sql);
    
    $produk = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $produk[] = $row;
        }
    }
    return $produk;
}

// READ - Ambil produk berdasarkan ID
function ambilProdukById($id) {
    global $conn;
    $id = $conn->real_escape_string($id);
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// UPDATE - Ubah produk
function ubahProduk($id, $nama, $deskripsi, $harga, $genre, $platform, $stok, $developer, $rating, $gambar) {
    global $conn;
    
    $id = $conn->real_escape_string($id);
    $nama = $conn->real_escape_string($nama);
    $deskripsi = $conn->real_escape_string($deskripsi);
    $genre = $conn->real_escape_string($genre);
    $platform = $conn->real_escape_string($platform);
    $developer = $conn->real_escape_string($developer);
    $gambar = $conn->real_escape_string($gambar);
    
    $sql = "UPDATE products SET 
            nama_game='$nama', 
            deskripsi='$deskripsi', 
            harga=$harga, 
            genre='$genre', 
            platform='$platform', 
            stok=$stok, 
            developer='$developer', 
            rating=$rating, 
            gambar_url='$gambar' 
            WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        return array('status' => 'success', 'message' => 'Produk berhasil diubah');
    } else {
        return array('status' => 'error', 'message' => 'Error: ' . $conn->error);
    }
}

// DELETE - Hapus produk
function hapusProduk($id) {
    global $conn;
    $id = $conn->real_escape_string($id);
    
    $sql = "DELETE FROM products WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        return array('status' => 'success', 'message' => 'Produk berhasil dihapus');
    } else {
        return array('status' => 'error', 'message' => 'Error: ' . $conn->error);
    }
}

// SEARCH - Cari produk
function cariProduk($kata_kunci) {
    global $conn;
    $kata_kunci = $conn->real_escape_string($kata_kunci);
    
    $sql = "SELECT * FROM products WHERE nama_game LIKE '%$kata_kunci%' 
            OR genre LIKE '%$kata_kunci%' 
            OR developer LIKE '%$kata_kunci%'
            ORDER BY tanggal_ditambahkan DESC";
    
    $result = $conn->query($sql);
    $produk = array();
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $produk[] = $row;
        }
    }
    return $produk;
}

// PEMBELIAN - Beli produk
function beliProduk($product_id, $jumlah, $nama_pembeli, $no_telepon, $alamat) {
    global $conn;
    
    $product_id = $conn->real_escape_string($product_id);
    $jumlah = $conn->real_escape_string($jumlah);
    $nama_pembeli = $conn->real_escape_string($nama_pembeli);
    $no_telepon = $conn->real_escape_string($no_telepon);
    $alamat = $conn->real_escape_string($alamat);
    
    // Ambil harga produk
    $produk = ambilProdukById($product_id);
    if (!$produk) {
        return array('status' => 'error', 'message' => 'Produk tidak ditemukan');
    }
    
    // Cek stok
    if ($produk['stok'] < $jumlah) {
        return array('status' => 'error', 'message' => 'Stok tidak cukup. Stok tersedia: ' . $produk['stok']);
    }
    
    // Hitung total harga
    $total_harga = $produk['harga'] * $jumlah;
    
    // Insert transaksi
    $sql = "INSERT INTO transaksi (product_id, jumlah, total_harga, nama_pembeli, no_telepon, alamat) 
            VALUES ($product_id, $jumlah, $total_harga, '$nama_pembeli', '$no_telepon', '$alamat')";
    
    if ($conn->query($sql) === TRUE) {
        // Update stok
        $stok_baru = $produk['stok'] - $jumlah;
        $sql_update = "UPDATE products SET stok=$stok_baru WHERE id=$product_id";
        $conn->query($sql_update);
        
        return array('status' => 'success', 'message' => 'Pembelian berhasil. Total: Rp ' . number_format($total_harga, 0, ',', '.'));
    } else {
        return array('status' => 'error', 'message' => 'Error: ' . $conn->error);
    }
}

// Ambil semua transaksi
function ambilSemuaTransaksi() {
    global $conn;
    $sql = "SELECT t.*, p.nama_game, p.harga FROM transaksi t 
            JOIN products p ON t.product_id = p.id 
            ORDER BY t.tanggal_transaksi DESC";
    $result = $conn->query($sql);
    
    $transaksi = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $transaksi[] = $row;
        }
    }
    return $transaksi;
}

?>
