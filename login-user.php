<?php
// ── Login PENGGUNA ───────────────────────────────────────────
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
if (isset($_SESSION['admin'])) {
    header('Location: admin/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (!$email || !$password) {
        $error = 'Email dan password wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } else {
        try {
            $user = dbRow(
                "SELECT id, name, email, phone, password, role
                 FROM users WHERE email = ? LIMIT 1",
                [$email]
            );

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id'    => $user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'phone' => $user['phone'],
                    'role'  => $user['role'],
                ];
                $_SESSION['toast'] = [
                    'type' => 'success',
                    'msg'  => 'Selamat datang kembali, ' . $user['name'] . '! 👋',
                ];
                $redirect = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
                unset($_SESSION['redirect_after_login']);
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = 'Email atau password salah!';
            }
        } catch (Exception $e) {
            $error = 'Gagal terhubung ke database. Pastikan MySQL sudah berjalan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna - NusaShuttle</title>
    <link rel="icon" type="image/png" href="foto/logo-black.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .auth-card { border-top: 4px solid #FF6B35; }
        .user-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #FF6B35; color: #fff;
            padding: 5px 16px; border-radius: 50px;
            font-size: 0.78rem; font-weight: 700; margin-bottom: 10px;
        }
        .demo-accounts { display: flex; gap: 8px; flex-wrap: wrap; }
        .demo-btn {
            flex: 1; padding: 9px 10px;
            border: 2px solid #FF6B35; background: transparent; color: #FF6B35;
            border-radius: 8px; font-size: 0.78rem; font-weight: 600;
            cursor: pointer; font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 5px;
        }
        .demo-btn:hover { background: #FF6B35; color: #fff; }
    </style>
</head>
<body class="auth-body">
    <div class="auth-bg">
        <img src="foto/background-bromo.jpg" alt="bg" class="auth-bg-img">
        <div class="auth-bg-overlay"></div>
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="index.php" class="auth-logo">
                    <img src="foto/logo-black.png" alt="NusaShuttle">
                    <span>NusaShuttle</span>
                </a>
                <div style="text-align:center;margin-top:10px;">
                    <span class="user-badge">
                        <i class="fas fa-user"></i> Login Pengguna
                    </span>
                    <h2 style="font-size:1.3rem;margin:8px 0 4px;">Selamat Datang!</h2>
                    <p style="color:#888;font-size:0.85rem;">Masuk untuk pesan shuttle antar kota Pulau Jawa</p>
                </div>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['toast'])): ?>
            <div class="alert alert-<?= $_SESSION['toast']['type'] === 'warning' ? 'warning' : 'error' ?>"
                 style="background:#fff8e1;border-left:4px solid #f59e0b;color:#92400e;">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($_SESSION['toast']['msg']) ?>
            </div>
            <?php unset($_SESSION['toast']); endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="Masukkan email Anda"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required autofocus>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <div class="input-password">
                        <input type="password" name="password" id="passInput"
                               placeholder="Masukkan password" required>
                        <button type="button" class="toggle-password" onclick="togglePass()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <a href="#" class="forgot-link">Lupa password?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-full btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>

            <p class="auth-switch" style="margin-top:20px;">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </p>
            <p style="text-align:center;font-size:0.8rem;color:#aaa;margin-top:8px;">
                Admin? <a href="login.php" style="color:#1A1A2E;font-weight:600;">Login Admin</a>
            </p>
        </div>
    </div>

    <script>
    function togglePass() {
        const input = document.getElementById('passInput');
        const icon  = document.getElementById('eyeIcon');
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
    }
    function fill(email, pass) {
        document.querySelector('input[name="email"]').value = email;
        document.getElementById('passInput').value = pass;
    }
    </script>
</body>
</html>
