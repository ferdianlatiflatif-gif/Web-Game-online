<?php
include 'crud.php';

header('Content-Type: application/json');

if (isset($_GET['q'])) {
    $keyword = $_GET['q'];
    $produk = cariProduk($keyword);
    echo json_encode($produk);
} else {
    echo json_encode(array());
}
?>
