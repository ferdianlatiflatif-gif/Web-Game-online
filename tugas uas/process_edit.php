<?php
include 'crud.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['editId'];
    $nama = $_POST['editNama'];
    $deskripsi = $_POST['editDeskripsi'];
    $harga = $_POST['editHarga'];
    $genre = $_POST['editGenre'];
    $platform = $_POST['editPlatform'];
    $stok = $_POST['editStok'];
    $developer = $_POST['editDeveloper'];
    $rating = $_POST['editRating'];
    $gambar = $_POST['editGambar'];
    
    $result = ubahProduk($id, $nama, $deskripsi, $harga, $genre, $platform, $stok, $developer, $rating, $gambar);
    echo json_encode($result);
} else {
    echo json_encode(array('status' => 'error', 'message' => 'Method not allowed'));
}
?>
