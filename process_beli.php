<?php
include 'crud.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['beliProductId'];
    $jumlah = $_POST['beliJumlah'];
    $nama_pembeli = $_POST['beliNama'];
    $no_telepon = $_POST['beliNoTelepon'];
    $alamat = $_POST['beliAlamat'];
    
    $result = beliProduk($product_id, $jumlah, $nama_pembeli, $no_telepon, $alamat);
    echo json_encode($result);
} else {
    echo json_encode(array('status' => 'error', 'message' => 'Method not allowed'));
}
?>
