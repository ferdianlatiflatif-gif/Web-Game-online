<?php
include 'crud.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $genre = $_POST['genre'];
    $platform = $_POST['platform'];
    $stok = $_POST['stok'];
    $developer = $_POST['developer'];
    $rating = $_POST['rating'];
    $gambar = $_POST['gambar'];
    
    $result = tambahProduk($nama, $deskripsi, $harga, $genre, $platform, $stok, $developer, $rating, $gambar);
    echo json_encode($result);
} else {
    echo json_encode(array('status' => 'error', 'message' => 'Method not allowed'));
}
?>
