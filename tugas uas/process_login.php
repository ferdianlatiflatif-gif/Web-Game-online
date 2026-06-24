<?php
include 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    // Query user dari database
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Password benar, buat session
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            echo json_encode(array(
                'status' => 'success',
                'message' => 'Login berhasil'
            ));
        } else {
            // Password salah
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Username atau password salah'
            ));
        }
    } else {
        // User tidak ditemukan
        echo json_encode(array(
            'status' => 'error',
            'message' => 'Username atau password salah'
        ));
    }
} else {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Method not allowed'
    ));
}
?>
