<?php
include 'crud.php';

header('Content-Type: application/json');

$transaksi = ambilSemuaTransaksi();
echo json_encode($transaksi);
?>
