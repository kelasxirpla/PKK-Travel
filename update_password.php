<?php
/**
 * NusaShuttle — Setup & Update Password
 * Jalankan sekali di browser: http://localhost/[folder]/update_password.php
 * Setelah berhasil, HAPUS file ini!
 */
require_once 'config/database.php';

$results = [];
$errors  = [];

// ── 1. Pastikan tabel admin ada ──────────────────────────────
try {
    dbQuery("CREATE TABLE IF NOT EXISTS admin (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        name        VARCHAR(100) NOT NULL,
        email       VARCHAR(150) NOT NULL UNIQUE,
        phone       VARCHAR(20)  DEFAULT NULL,
        password    VARCHAR(255) NOT NULL,
        level       ENUM('superadmin','admin','operator') DEFAULT 'admin',
        foto        VARCHAR(255) DEFAULT NULL,
        last_login  TIMESTAMP    DEFAULT NULL,
        aktif       TINYINT(1)   DEFAULT 1,
        created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
        updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    $results[] = ['ok' => true, 'msg' => 'Tabel <code>admin</code> siap'];
} catch (Exception $e) {
    $errors[] = 'Gagal buat tabel admin: ' . $e->getMessage();
}

// ── 2. Pastikan kolom role ada di tabel users ────────────────
try {
    $col = dbRow("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                  WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'users' AND COLUMN_NAME = 'role'",
                 [DB_NAME]);
    if (!$col) {
        dbQuery("ALTER TABLE users ADD COLUMN role ENUM('admin','user') DEFAULT 'user'");
        $results[] = ['ok' => true, 'msg' => 'Kolom <code>role</code> ditambahkan ke tabel users'];
    } else {
        $results[] = ['ok' => true, 'msg' => 'Kolom <code>role</code> sudah ada di tabel users'];
    }
} catch (Exception $e) {
    $errors[] = 'Cek kolom role: ' . $e->getMessage();
}

// ── 3. Insert/update akun ADMIN ──────────────────────────────
$admins = [
    ['name' => 'Super Admin',       'email' => 'superadmin@nusashuttle.id', 'phone' => '081200000001', 'password' => 'admin123',    'level' => 'superadmin'],
    ['name' => 'Admin NusaShuttle', 'email' => 'admin@nusashuttle.id',      'phone' => '081234567890', 'password' => 'admin123',    'level' => 'admin'],
    ['name' => 'Operator Jawa',     'email' => 'operator@nusashuttle.id',   'phone' => '081200000003', 'password' => 'operator123', 'level' => 'operator'],
];

foreach ($admins as $a) {
    try {
        $hash   = password_hash($a['password'], PASSWORD_BCRYPT);
        $exists = dbRow("SELECT id FROM admin WHERE email = ?", [$a['email']]);
        if ($exists) {
            dbQuery("UPDATE admin SET name=?, phone=?, password=?, level=?, aktif=1 WHERE email=?",
                    [$a['name'], $a['phone'], $hash, $a['level'], $a['email']]);
            $results[] = ['ok' => true, 'msg' => "Admin <b>{$a['email']}</b> → password diperbarui ({$a['level']})"];
        } else {
            dbQuery("INSERT INTO admin (name, email, phone, password, level) VALUES (?,?,?,?,?)",
                    [$a['name'], $a['email'], $a['phone'], $hash, $a['level']]);
            $results[] = ['ok' => true, 'msg' => "Admin <b>{$a['email']}</b> → ditambahkan ({$a['level']})"];
        }
    } catch (Exception $e) {
        $errors[] = "Admin {$a['email']}: " . $e->getMessage();
    }
}

// ── 4. Insert/update akun USER ───────────────────────────────
$users = [
    ['name' => 'Budi Santoso', 'email' => 'user@demo.com', 'phone' => '081298765432', 'password' => 'user123'],
    ['name' => 'Sari Dewi',    'email' => 'sari@demo.com', 'phone' => '081312345678', 'password' => 'user123'],
    ['name' => 'Andi Pratama', 'email' => 'andi@demo.com', 'phone' => '081387654321', 'password' => 'user123'],
];

foreach ($users as $u) {
    try {
        $hash   = password_hash($u['password'], PASSWORD_BCRYPT);
        $exists = dbRow("SELECT id FROM users WHERE email = ?", [$u['email']]);
        if ($exists) {
            dbQuery("UPDATE users SET name=?, phone=?, password=?, role='user' WHERE email=?",
                    [$u['name'], $u['phone'], $hash, $u['email']]);
            $results[] = ['ok' => true, 'msg' => "User <b>{$u['email']}</b> → password diperbarui"];
        } else {
            dbQuery("INSERT INTO users (name, email, phone, password, role) VALUES (?,?,?,?,'user')",
                    [$u['name'], $u['email'], $u['phone'], $hash]);
            $results[] = ['ok' => true, 'msg' => "User <b>{$u['email']}</b> → ditambahkan"];
        }
    } catch (Exception $e) {
        $errors[] = "User {$u['email']}: " . $e->getMessage();
    }
}

// ── 5. Verifikasi: coba password_verify ─────────────────────
$verify = [];
try {
    $chk = dbRow("SELECT password FROM admin WHERE email = 'admin@nusashuttle.id'");
    $verify[] = [
        'label' => 'admin@nusashuttle.id / admin123',
        'ok'    => $chk && password_verify('admin123', $chk['password']),
    ];
    $chk2 = dbRow("SELECT password FROM users WHERE email = 'user@demo.com'");
    $verify[] = [
        'label' => 'user@demo.com / user123',
        'ok'    => $chk2 && password_verify('user123', $chk2['password']),
    ];
} catch (Exception $e) {
    $errors[] = 'Verifikasi gagal: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database - NusaShuttle</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',sans-serif;background:#f0f2f5;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .card{background:#fff;border-radius:16px;padding:36px;max-width:600px;width:100%;box-shadow:0 8px 32px rgba(0,0,0,.12)}
        h2{color:#1A1A2E;margin-bottom:6px;font-size:1.4rem}
        .sub{color:#666;font-size:.88rem;margin-bottom:24px}
        .row{display:flex;align-items:flex-start;gap:10px;padding:10px 14px;border-radius:8px;margin-bottom:8px;font-size:.88rem;line-height:1.5}
        .row.ok{background:#f0fff4;border:1px solid #c6f6d5}
        .row.err{background:#fff0f0;border:1px solid #fed7d7}
        .ico{font-size:1.1rem;flex-shrink:0;margin-top:1px}
        h3{margin:20px 0 10px;font-size:1rem;color:#333}
        .verify-row{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-radius:8px;margin-bottom:8px;font-size:.88rem}
        .verify-row.pass{background:#f0fff4;border:1px solid #c6f6d5}
        .verify-row.fail{background:#fff0f0;border:1px solid #fed7d7}
        .badge{padding:3px 12px;border-radius:50px;font-size:.75rem;font-weight:700}
        .badge.pass{background:#c6f6d5;color:#276749}
        .badge.fail{background:#fed7d7;color:#c53030}
        .creds{background:#f8f9fa;border-radius:10px;padding:16px;margin-top:16px}
        .creds h4{margin-bottom:10px;font-size:.9rem;color:#444}
        table{width:100%;border-collapse:collapse;font-size:.85rem}
        td,th{padding:8px 10px;text-align:left;border-bottom:1px solid #eee}
        th{color:#888;font-weight:600;font-size:.78rem;text-transform:uppercase}
        .warn{background:#fffbeb;border:2px solid #f6e05e;border-radius:10px;padding:14px;margin-top:20px;font-size:.85rem;color:#744210}
        .btn{display:inline-block;margin-top:20px;padding:12px 28px;background:#FF6B35;color:#fff;border-radius:50px;font-weight:700;text-decoration:none;font-size:.9rem}
        .btn:hover{background:#e55a25}
        code{background:#f0f0f0;padding:2px 6px;border-radius:4px;font-size:.82rem}
    </style>
</head>
<body>
<div class="card">
    <h2>🔧 Setup Database NusaShuttle</h2>
    <p class="sub">Membuat tabel admin, insert akun demo, dan memperbarui hash password.</p>

    <!-- Error global -->
    <?php foreach ($errors as $e): ?>
    <div class="row err"><span class="ico">❌</span><span><?= htmlspecialchars($e) ?></span></div>
    <?php endforeach; ?>

    <!-- Hasil proses -->
    <?php foreach ($results as $r): ?>
    <div class="row ok"><span class="ico">✅</span><span><?= $r['msg'] ?></span></div>
    <?php endforeach; ?>

    <!-- Verifikasi password -->
    <h3>🔑 Verifikasi Password</h3>
    <?php foreach ($verify as $v): ?>
    <div class="verify-row <?= $v['ok'] ? 'pass' : 'fail' ?>">
        <span><?= htmlspecialchars($v['label']) ?></span>
        <span class="badge <?= $v['ok'] ? 'pass' : 'fail' ?>"><?= $v['ok'] ? 'COCOK ✓' : 'GAGAL ✗' ?></span>
    </div>
    <?php endforeach; ?>

    <!-- Tabel kredensial -->
    <div class="creds">
        <h4>📋 Akun Login yang Tersedia:</h4>
        <table>
            <tr><th>Tabel</th><th>Email</th><th>Password</th><th>Level</th></tr>
            <tr><td>admin</td><td>superadmin@nusashuttle.id</td><td>admin123</td><td>superadmin</td></tr>
            <tr><td>admin</td><td>admin@nusashuttle.id</td><td>admin123</td><td>admin</td></tr>
            <tr><td>admin</td><td>operator@nusashuttle.id</td><td>operator123</td><td>operator</td></tr>
            <tr><td>users</td><td>user@demo.com</td><td>user123</td><td>user</td></tr>
        </table>
    </div>

    <?php if (empty($errors)): ?>
    <div class="warn">
        ⚠️ <strong>Hapus file ini setelah selesai!</strong>
        File <code>update_password.php</code> mengandung akses langsung ke database.
    </div>
    <a href="login.php" class="btn">→ Coba Login Sekarang</a>
    <?php endif; ?>
</div>
</body>
</html>
