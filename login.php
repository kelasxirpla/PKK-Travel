<?php
// ── Login ADMIN ──────────────────────────────────────────────
session_start();
require_once 'config/database.php';

if (isset($_SESSION['admin'])) {
    header('Location: admin/dashboard.php');
    exit;
}
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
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
            $admin = null;
            try {
                $admin = dbRow(
                    "SELECT id, name, email, phone, password, level
                     FROM admin WHERE email = ? AND aktif = 1 LIMIT 1",
                    [$email]
                );
            } catch (Exception $e) { $admin = null; }

            if ($admin && password_verify($password, $admin['password'])) {
                // Update last_login — abaikan jika kolom belum ada
                try {
                    dbQuery("UPDATE admin SET last_login = NOW() WHERE id = ?", [$admin['id']]);
                } catch (Exception $eUpdate) { /* kolom belum ada, skip */ }

                $_SESSION['admin'] = [
                    'id'    => $admin['id'],
                    'name'  => $admin['name'],
                    'email' => $admin['email'],
                    'phone' => $admin['phone'],
                    'level' => $admin['level'],
                    'role'  => 'admin',
                ];
                $_SESSION['toast'] = [
                    'type' => 'success',
                    'msg'  => 'Selamat datang, ' . $admin['name'] . '! Anda masuk sebagai ' . ucfirst($admin['level']) . '.',
                ];
                header('Location: admin/dashboard.php');
                exit;
            } else {
                $error = 'Email atau password admin salah!';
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
    <title>Login Admin - NusaShuttle</title>
    <link rel="icon" type="image/png" href="foto/logo-black.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .auth-card { border-top: 4px solid #1A1A2E; }
        .admin-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #1A1A2E; color: #fff;
            padding: 5px 16px; border-radius: 50px;
            font-size: 0.78rem; font-weight: 700; margin-bottom: 10px;
        }
        .btn-admin {
            background: linear-gradient(135deg, #1A1A2E, #16213E) !important;
        }
        .btn-admin:hover {
            background: linear-gradient(135deg, #16213E, #0f3460) !important;
        }
        .admin-info {
            background: #f0f2f5;
            border-left: 4px solid #1A1A2E;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 0.8rem;
            color: #555;
            margin-bottom: 20px;
            display: flex; gap: 8px; align-items: flex-start;
        }
        .admin-info i { color: #1A1A2E; margin-top: 2px; flex-shrink: 0; }
        .demo-accounts { display: flex; gap: 8px; flex-wrap: wrap; }
        .demo-btn {
            flex: 1; padding: 9px 10px;
            border: 2px solid #1A1A2E; background: transparent; color: #1A1A2E;
            border-radius: 8px; font-size: 0.78rem; font-weigpht: 600;
            cursor: pointer; font-family: 'Poppins', sans-serif;sx
            transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 5px;
        }
        .demo-btn:hover { background: #1A1A2E; color: #fff; }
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
                    <span class="admin-badge">
                        <i class="fas fa-shield-alt"></i> Panel Administrator
                    </span>
                    <h2 style="font-size:1.3rem;margin:8px 0 4px;">Login Admin</h2>
                    <p style="color:#888;font-size:0.85rem;">Akses khusus pengelola sistem NusaShuttle</p>
                </div>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <div class="admin-info">
                <i class="fas fa-info-circle"></i>
                <span>Halaman ini hanya untuk <strong>admin, operator, dan superadmin</strong>.
                Jika Anda pengguna biasa, silakan <a href="login-user.php">login di sini</a>.</span>
            </div>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Admin</label>
                    <input type="email" name="email" placeholder="Email admin Anda"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           required autofocus>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <div class="input-password">
                        <input type="password" name="password" id="passInput"
                               placeholder="Password admin" required>
                        <button type="button" class="toggle-password" onclick="togglePass()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-full btn-lg btn-admin">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke Panel Admin
                </button>
            </form>

            <p class="auth-switch" style="margin-top:20px;">
                Bukan admin? <a href="login-user.php">Login sebagai Pengguna</a>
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
        document.querySelector('input[name="email"]').value    = email;
        document.getElementById('passInput').value = pass;
    }
    </script>
</body>
</html>
