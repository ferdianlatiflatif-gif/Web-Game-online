<?php
include 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = $conn->real_escape_string(trim($_POST['nama_lengkap']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $username = $conn->real_escape_string(trim($_POST['username']));
    $password = $_POST['password'];
    
    // Validasi input
    if (empty($nama_lengkap) || empty($email) || empty($username) || empty($password)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Semua field harus diisi'
        ));
        exit;
    }
    
    // Validasi panjang username
    if (strlen($username) < 4) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Username minimal 4 karakter'
        ));
        exit;
    }
    
    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Format email tidak valid'
        ));
        exit;
    }
    
    // Validasi panjang password
    if (strlen($password) < 6) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Password minimal 6 karakter'
        ));
        exit;
    }
    
    // Cek apakah username sudah terdaftar
    $sql_check_username = "SELECT id FROM users WHERE username = '$username'";
    $result_check_username = $conn->query($sql_check_username);
    
    if ($result_check_username->num_rows > 0) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Username sudah terdaftar, gunakan username lain'
        ));
        exit;
    }
    
    // Cek apakah email sudah terdaftar
    $sql_check_email = "SELECT id FROM users WHERE email = '$email'";
    $result_check_email = $conn->query($sql_check_email);
    
    if ($result_check_email->num_rows > 0) {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Email sudah terdaftar, gunakan email lain atau login'
        ));
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user baru
    $sql_insert = "INSERT INTO users (username, password, email, nama_lengkap, role) 
                   VALUES ('$username', '$hashed_password', '$email', '$nama_lengkap', 'user')";
    
    if ($conn->query($sql_insert) === TRUE) {
        echo json_encode(array(
            'status' => 'success',
            'message' => '✅ Pendaftaran berhasil! Silakan login dengan akun Anda.'
        ));
    } else {
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Terjadi kesalahan saat mendaftar: ' . $conn->error
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Method not allowed'
    ));
}
?>
