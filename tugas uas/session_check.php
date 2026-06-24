<?php
// Session check - validasi user sudah login
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    // Jika belum login, redirect ke login page
    header('Location: login.php');
    exit();
}

// Function untuk logout
function logout() {
    session_destroy();
    header('Location: login.php');
    exit();
}

?>
