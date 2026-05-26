<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']             ?? '');
    $email    = trim($_POST['email']            ?? '');
    $phone    = trim($_POST['phone']            ?? '');
    $password = $_POST['password']              ?? '';
    $confirm  = $_POST['confirm_password']      ?? '';

    // Validasi
    if (!$name || !$email || !$phone || !$password) {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } else {
        try {
            // Cek email sudah terdaftar
            $existing = dbRow("SELECT id FROM users WHERE email = ?", [$email]);
            if ($existing) {
                $error = 'Email sudah terdaftar. Silakan gunakan email lain.';
            } else {
                // Hash password
                $hashed = password_hash($password, PASSWORD_BCRYPT);

                // Simpan ke database
                dbQuery(
                    "INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')",
                    [$name, $email, $phone, $hashed]
                );

                $new_id = getDB()->lastInsertId();

                // Auto login setelah daftar
                $_SESSION['user'] = [
                    'id'    => $new_id,
                    'name'  => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'role'  => 'user',
                ];
                $_SESSION['toast'] = [
                    'type' => 'success',
                    'msg'  => 'Akun berhasil dibuat! Selamat datang, ' . $name . '! 🎉',
                ];

                header('Location: dashboard.php');
                exit;
            }
        } catch (Exception $e) {
            $error = 'Gagal mendaftar. Coba lagi nanti.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - NusaShuttle Pulau Jawa</title>
    <link rel="icon" type="image/png" href="foto/logo-black.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-bg">
        <img src="foto/foto7.jpg" alt="bg" class="auth-bg-img">
        <div class="auth-bg-overlay"></div>
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="index.php" class="auth-logo">
                    <img src="foto/logo-black.png" alt="NusaShuttle">
                    <span>NusaShuttle</span>
                </a>
                <h2>Buat Akun Baru</h2>
                <p>Daftar gratis dan nikmati kemudahan booking shuttle Pulau Jawa</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Masukkan nama lengkap"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="Masukkan email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> No. Telepon</label>
                    <input type="tel" name="phone" placeholder="Contoh: 08123456789"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <div class="input-password">
                        <input type="password" name="password" id="passInput"
                               placeholder="Minimal 6 karakter" required>
                        <button type="button" class="toggle-password" onclick="togglePass('passInput','eyePass')">
                            <i class="fas fa-eye" id="eyePass"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Konfirmasi Password</label>
                    <div class="input-password">
                        <input type="password" name="confirm_password" id="confirmInput"
                               placeholder="Ulangi password" required>
                        <button type="button" class="toggle-password" onclick="togglePass('confirmInput','eyeConfirm')">
                            <i class="fas fa-eye" id="eyeConfirm"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" required>
                        Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-full btn-lg">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href='login-user.php'>Masuk di sini</a></p>
        </div>
    </div>

    <script>
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }
    </script>
</body>
</html>
