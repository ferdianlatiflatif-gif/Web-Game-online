<?php
include 'crud.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = hapusProduk($id);
    echo json_encode($result);
} else {
    echo json_encode(array('status' => 'error', 'message' => 'ID tidak ditemukan'));
}
?>
