<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Toko Game Online</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .register-header h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .register-header p {
            color: #666;
            font-size: 14px;
        }

        .register-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .register-button {
            width: 100%;
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .register-button:active {
            transform: translateY(0);
        }

        .register-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: none;
            text-align: center;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        }

        .strength-indicator {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s;
        }

        .strength-bar.weak {
            width: 33%;
            background: #ff6b6b;
        }

        .strength-bar.medium {
            width: 66%;
            background: #ffd43b;
        }

        .strength-bar.strong {
            width: 100%;
            background: #51cf66;
        }

        .loading {
            display: none;
            text-align: center;
            margin-top: 20px;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="register-icon">👤</div>
            <h1>Daftar Akun</h1>
            <p>Buat akun baru untuk mulai berbelanja</p>
        </div>

        <div id="message" class="message"></div>

        <form id="registerForm" onsubmit="daftarUser(event)">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap *</label>
                <input 
                    type="text" 
                    id="nama_lengkap" 
                    name="nama_lengkap" 
                    placeholder="Masukkan nama lengkap Anda"
                    required
                    minlength="3"
                >
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Masukkan email Anda"
                    required
                >
            </div>

            <div class="form-group">
                <label for="username">Username *</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="Masukkan username (min 4 karakter)"
                    required
                    minlength="4"
                    pattern="[a-zA-Z0-9_]+"
                    title="Username hanya boleh berisi huruf, angka, dan underscore"
                >
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Masukkan password (min 6 karakter)"
                    required
                    minlength="6"
                    onchange="checkPasswordStrength()"
                >
                <div class="password-strength">
                    <div class="strength-indicator">
                        <div id="strengthBar" class="strength-bar"></div>
                    </div>
                    <span id="strengthText">Gunakan kombinasi huruf besar, kecil, dan angka untuk password yang lebih kuat</span>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirm">Konfirmasi Password *</label>
                <input 
                    type="password" 
                    id="password_confirm" 
                    name="password_confirm" 
                    placeholder="Masukkan ulang password Anda"
                    required
                >
            </div>

            <button type="submit" class="register-button">
                📝 Daftar Sekarang
            </button>

            <div class="loading" id="loading">
                <div class="spinner"></div>
                <p style="margin-top: 10px; color: #667eea;">Memproses pendaftaran...</p>
            </div>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>

    <script>
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            
            // Check length
            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            
            // Check uppercase
            if (/[A-Z]/.test(password)) strength++;
            
            // Check lowercase
            if (/[a-z]/.test(password)) strength++;
            
            // Check numbers
            if (/[0-9]/.test(password)) strength++;
            
            // Check special characters
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            // Update strength indicator
            strengthBar.className = 'strength-bar';
            if (strength < 2) {
                strengthBar.classList.add('weak');
                strengthText.textContent = '❌ Lemah - Tambahkan karakter yang berbeda';
            } else if (strength < 4) {
                strengthBar.classList.add('medium');
                strengthText.textContent = '⚠️ Sedang - Cukup baik, tapi bisa lebih kuat';
            } else {
                strengthBar.classList.add('strong');
                strengthText.textContent = '✅ Kuat - Password yang baik!';
            }
        }

        function daftarUser(event) {
            event.preventDefault();
            
            const nama_lengkap = document.getElementById('nama_lengkap').value.trim();
            const email = document.getElementById('email').value.trim();
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const password_confirm = document.getElementById('password_confirm').value;
            const messageDiv = document.getElementById('message');
            const loading = document.getElementById('loading');
            
            // Validasi
            if (!nama_lengkap) {
                tampilkanPesan('Nama lengkap tidak boleh kosong', 'error');
                return;
            }
            
            if (!email) {
                tampilkanPesan('Email tidak boleh kosong', 'error');
                return;
            }
            
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                tampilkanPesan('Format email tidak valid', 'error');
                return;
            }
            
            if (!username) {
                tampilkanPesan('Username tidak boleh kosong', 'error');
                return;
            }
            
            if (username.length < 4) {
                tampilkanPesan('Username minimal 4 karakter', 'error');
                return;
            }
            
            if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                tampilkanPesan('Username hanya boleh berisi huruf, angka, dan underscore', 'error');
                return;
            }
            
            if (!password) {
                tampilkanPesan('Password tidak boleh kosong', 'error');
                return;
            }
            
            if (password.length < 6) {
                tampilkanPesan('Password minimal 6 karakter', 'error');
                return;
            }
            
            if (password !== password_confirm) {
                tampilkanPesan('Password dan konfirmasi password tidak sesuai', 'error');
                return;
            }
            
            // Tampilkan loading
            loading.style.display = 'block';
            
            // Kirim data ke server
            const formData = new FormData();
            formData.append('nama_lengkap', nama_lengkap);
            formData.append('email', email);
            formData.append('username', username);
            formData.append('password', password);
            
            fetch('process_register.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                loading.style.display = 'none';
                
                if (data.status === 'success') {
                    tampilkanPesan(data.message, 'success');
                    document.getElementById('registerForm').reset();
                    document.getElementById('strengthBar').className = 'strength-bar';
                    
                    // Redirect ke login setelah 2 detik
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                } else {
                    tampilkanPesan(data.message, 'error');
                }
            })
            .catch(error => {
                loading.style.display = 'none';
                tampilkanPesan('Terjadi kesalahan: ' + error, 'error');
            });
        }
        
        function tampilkanPesan(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.className = 'message ' + type;
            
            if (type === 'success') {
                messageDiv.style.display = 'block';
            } else {
                messageDiv.style.display = 'block';
            }
        }
        
        // Event listener untuk validasi password saat typing
        document.getElementById('password').addEventListener('input', checkPasswordStrength);
    </script>
</body>
</html>
