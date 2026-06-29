<?php
include 'crud.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $produk = ambilProdukById($id);
    if ($produk) {
        echo json_encode($produk);
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'Produk tidak ditemukan'));
    }
} else {
    $produk = ambilSemuaProduk();
    echo json_encode($produk);
}
?>
