<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user'])) {
    header('Location: login-user.php');
    exit;
}

$user    = $_SESSION['user'];
$user_id = $user['id'] ?? null;

// ── Ambil data dari database ──────────────────────────────────────────────────

// Riwayat pemesanan user
$bookings = [];
$stats    = ['total' => 0, 'confirmed' => 0, 'pending' => 0, 'completed' => 0, 'total_harga' => 0];

try {
    if ($user_id) {
        $bookings = dbRows("
            SELECT p.*,
                   ka.nama AS nama_asal,
                   kt.nama AS nama_tujuan,
                   j.jam_berangkat,
                   j.jam_tiba,
                   a.kelas,
                   a.kode  AS armada_kode,
                   GROUP_CONCAT(dp.nomor_kursi ORDER BY dp.nomor_kursi SEPARATOR ', ') AS kursi
            FROM pemesanan p
            JOIN jadwal  j  ON p.jadwal_id       = j.id
            JOIN armada  a  ON j.armada_id        = a.id
            JOIN kota    ka ON j.kota_asal_id     = ka.id
            JOIN kota    kt ON j.kota_tujuan_id   = kt.id
            LEFT JOIN detail_pemesanan dp ON dp.pemesanan_id = p.id
            WHERE p.user_id = ?
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT 20
        ", [$user_id]);

        // Hitung statistik
        foreach ($bookings as $b) {
            $stats['total']++;
            $stats[$b['status']] = ($stats[$b['status']] ?? 0) + 1;
            $stats['total_harga'] += $b['total_harga'];
        }
    }

    // Perjalanan mendatang (status confirmed, tanggal >= hari ini)
    $upcoming = null;
    if ($user_id) {
        $upcoming = dbRow("
            SELECT p.*,
                   ka.nama AS nama_asal,   ka.kode AS kode_asal,
                   kt.nama AS nama_tujuan, kt.kode AS kode_tujuan,
                   j.jam_berangkat, j.jam_tiba,
                   a.kelas, a.kode AS armada_kode,
                   GROUP_CONCAT(dp.nomor_kursi ORDER BY dp.nomor_kursi SEPARATOR ', ') AS kursi
            FROM pemesanan p
            JOIN jadwal  j  ON p.jadwal_id       = j.id
            JOIN armada  a  ON j.armada_id        = a.id
            JOIN kota    ka ON j.kota_asal_id     = ka.id
            JOIN kota    kt ON j.kota_tujuan_id   = kt.id
            LEFT JOIN detail_pemesanan dp ON dp.pemesanan_id = p.id
            WHERE p.user_id = ?
              AND p.status IN ('confirmed','pending')
              AND p.tanggal >= CURDATE()
            GROUP BY p.id
            ORDER BY p.tanggal ASC, j.jam_berangkat ASC
            LIMIT 1
        ", [$user_id]);
    }

    // Sinkronisasi data profil terbaru dari DB ke session
    if ($user_id) {
        $fresh = dbRow("SELECT id, name, email, phone, role FROM users WHERE id = ?", [$user_id]);
        if ($fresh) {
            $_SESSION['user'] = array_merge($_SESSION['user'], $fresh);
            $user = $_SESSION['user'];
        }
    }

} catch (Exception $e) {
    // DB error — lanjut dengan data kosong
    $bookings = [];
    $upcoming = null;
}

// ── Handle update profil ──────────────────────────────────────────────────────
$profile_msg   = '';
$profile_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $new_name  = trim($_POST['name']  ?? '');
    $new_email = trim($_POST['email'] ?? '');
    $new_phone = trim($_POST['phone'] ?? '');
    $new_pass  = $_POST['new_password']     ?? '';
    $old_pass  = $_POST['current_password'] ?? '';

    if (!$new_name || !$new_email) {
        $profile_error = 'Nama dan email wajib diisi!';
    } else {
        try {
            if ($new_pass) {
                // Verifikasi password lama
                $dbUser = dbRow("SELECT password FROM users WHERE id = ?", [$user_id]);
                if (!password_verify($old_pass, $dbUser['password'])) {
                    $profile_error = 'Password saat ini salah!';
                } elseif (strlen($new_pass) < 6) {
                    $profile_error = 'Password baru minimal 6 karakter!';
                } else {
                    $hashed = password_hash($new_pass, PASSWORD_BCRYPT);
                    dbQuery("UPDATE users SET name=?, email=?, phone=?, password=? WHERE id=?",
                            [$new_name, $new_email, $new_phone, $hashed, $user_id]);
                    $profile_msg = 'Profil dan password berhasil diperbarui!';
                }
            } else {
                dbQuery("UPDATE users SET name=?, email=?, phone=? WHERE id=?",
                        [$new_name, $new_email, $new_phone, $user_id]);
                $profile_msg = 'Profil berhasil diperbarui!';
            }

            if (!$profile_error) {
                $_SESSION['user']['name']  = $new_name;
                $_SESSION['user']['email'] = $new_email;
                $_SESSION['user']['phone'] = $new_phone;
                $user = $_SESSION['user'];
            }
        } catch (Exception $e) {
            $profile_error = 'Gagal memperbarui profil. Coba lagi.';
        }
    }
}

$label_status = ['confirmed' => 'Terkonfirmasi', 'pending' => 'Menunggu', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NusaShuttle Pulau Jawa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">

<?php require_once 'inc/toast.php'; ?>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="foto/logo-white.png" alt="NusaShuttle" class="sidebar-logo">
        <span>NusaShuttle</span>
        <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="sidebar-link active">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="jadwal.php" class="sidebar-link">
            <i class="fas fa-calendar-alt"></i> Jadwal Keberangkatan
        </a>
        <a href="#bookings" class="sidebar-link" onclick="scrollToSection('bookings')">
            <i class="fas fa-ticket-alt"></i> Pemesanan Saya
        </a>
        <a href="#profile" class="sidebar-link" onclick="scrollToSection('profile')">
            <i class="fas fa-user"></i> Profil
        </a>
        <?php if ($user['role'] === 'admin'): ?>
        <div class="sidebar-divider">Admin</div>
        <a href="#" class="sidebar-link">
            <i class="fas fa-users"></i> Kelola Pengguna
        </a>
        <a href="#" class="sidebar-link">
            <i class="fas fa-bus"></i> Kelola Armada
        </a>
        <a href="#" class="sidebar-link">
            <i class="fas fa-chart-bar"></i> Laporan
        </a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php" class="sidebar-link sidebar-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="dashboard-main">
    <header class="dashboard-header">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="dashboard-header-right">
            <a href="jadwal.php" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Pesan Tiket
            </a>
            <div class="user-menu">
                <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                <div class="user-info">
                    <span class="user-name"><?= htmlspecialchars($user['name']) ?></span>
                    <span class="user-role"><?= ucfirst($user['role']) ?></span>
                </div>
            </div>
        </div>
    </header>

    <div class="dashboard-content">

        <!-- WELCOME -->
        <div class="welcome-banner">
            <div class="welcome-text">
                <h2>Selamat Datang, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>! 👋</h2>
                <p>Kelola perjalanan shuttle Pulau Jawa Anda dari sini.</p>
            </div>
            <a href="jadwal.php" class="btn btn-white">
                <i class="fas fa-search"></i> Cari Jadwal
            </a>
        </div>

        <!-- STATS dari DB -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-icon bg-blue"><i class="fas fa-ticket-alt"></i></div>
                <div class="stat-card-info">
                    <span class="stat-card-number"><?= $stats['total'] ?></span>
                    <span class="stat-card-label">Total Pemesanan</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon bg-green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-card-info">
                    <span class="stat-card-number"><?= $stats['completed'] ?? 0 ?></span>
                    <span class="stat-card-label">Perjalanan Selesai</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon bg-orange"><i class="fas fa-clock"></i></div>
                <div class="stat-card-info">
                    <span class="stat-card-number"><?= $stats['pending'] ?? 0 ?></span>
                    <span class="stat-card-label">Menunggu Konfirmasi</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon bg-purple"><i class="fas fa-wallet"></i></div>
                <div class="stat-card-info">
                    <span class="stat-card-number">
                        Rp <?= $stats['total_harga'] >= 1000000
                            ? number_format($stats['total_harga']/1000000, 1).'Jt'
                            : number_format($stats['total_harga']/1000, 0).'K' ?>
                    </span>
                    <span class="stat-card-label">Total Pengeluaran</span>
                </div>
            </div>
        </div>

        <!-- PERJALANAN MENDATANG dari DB -->
        <div class="dashboard-section">
            <h3 class="section-heading"><i class="fas fa-map-marked-alt"></i> Perjalanan Mendatang</h3>
            <?php if ($upcoming): ?>
            <div class="upcoming-card">
                <div class="upcoming-route">
                    <div class="route-city">
                        <span class="city-code"><?= htmlspecialchars($upcoming['kode_asal']) ?></span>
                        <span class="city-name"><?= htmlspecialchars($upcoming['nama_asal']) ?></span>
                    </div>
                    <div class="route-arrow">
                        <div class="route-line"></div>
                        <i class="fas fa-bus"></i>
                        <div class="route-line"></div>
                    </div>
                    <div class="route-city">
                        <span class="city-code"><?= htmlspecialchars($upcoming['kode_tujuan']) ?></span>
                        <span class="city-name"><?= htmlspecialchars($upcoming['nama_tujuan']) ?></span>
                    </div>
                </div>
                <div class="upcoming-details">
                    <div class="upcoming-detail">
                        <i class="fas fa-calendar"></i>
                        <span><?= date('d F Y', strtotime($upcoming['tanggal'])) ?></span>
                    </div>
                    <div class="upcoming-detail">
                        <i class="fas fa-clock"></i>
                        <span><?= substr($upcoming['jam_berangkat'],0,5) ?> WIB</span>
                    </div>
                    <div class="upcoming-detail">
                        <i class="fas fa-chair"></i>
                        <span>Kursi <?= htmlspecialchars($upcoming['kursi'] ?? '-') ?></span>
                    </div>
                    <div class="upcoming-detail">
                        <i class="fas fa-ticket-alt"></i>
                        <span><?= htmlspecialchars($upcoming['kode_booking']) ?></span>
                    </div>
                    <div class="upcoming-detail">
                        <i class="fas fa-bus"></i>
                        <span><?= htmlspecialchars($upcoming['armada_kode']) ?> · <?= $upcoming['kelas'] ?></span>
                    </div>
                </div>
                <div class="upcoming-actions">
                    <span class="badge badge-<?= $upcoming['status'] ?>">
                        <?= $label_status[$upcoming['status']] ?? $upcoming['status'] ?>
                    </span>
                    <a href="tiket.php?kode=<?= urlencode($upcoming['kode_booking']) ?>" class="btn btn-outline btn-sm">
                        <i class="fas fa-ticket-alt"></i> Lihat Tiket
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="empty-state" style="padding:30px 20px;">
                <i class="fas fa-map-marked-alt" style="font-size:2.5rem;opacity:.3;margin-bottom:10px;display:block;"></i>
                <p>Belum ada perjalanan mendatang.</p>
                <a href="jadwal.php" class="btn btn-primary btn-sm" style="margin-top:10px;">
                    <i class="fas fa-search"></i> Cari Jadwal
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- RIWAYAT PEMESANAN dari DB -->
        <div class="dashboard-section" id="bookings">
            <div class="section-heading-row">
                <h3 class="section-heading"><i class="fas fa-history"></i> Riwayat Pemesanan</h3>
                <a href="jadwal.php" class="btn btn-primary btn-sm">+ Pesan Baru</a>
            </div>
            <?php if (empty($bookings)): ?>
            <div class="empty-state" style="padding:30px 20px;">
                <i class="fas fa-ticket-alt" style="font-size:2.5rem;opacity:.3;margin-bottom:10px;display:block;"></i>
                <p>Belum ada riwayat pemesanan.</p>
            </div>
            <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Rute</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Kursi</th>
                            <th>Kelas</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($b['kode_booking']) ?></strong></td>
                            <td><?= htmlspecialchars($b['nama_asal']) ?> → <?= htmlspecialchars($b['nama_tujuan']) ?></td>
                            <td><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
                            <td><?= substr($b['jam_berangkat'],0,5) ?> WIB</td>
                            <td><?= htmlspecialchars($b['kursi'] ?? '-') ?></td>
                            <td><?= $b['kelas'] ?></td>
                            <td>Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge badge-<?= $b['status'] ?>">
                                    <?= $label_status[$b['status']] ?? $b['status'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="tiket.php?kode=<?= urlencode($b['kode_booking']) ?>"
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-ticket-alt"></i> Tiket
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- PROFIL dari DB -->
        <div class="dashboard-section" id="profile">
            <h3 class="section-heading"><i class="fas fa-user-edit"></i> Profil Saya</h3>

            <?php if ($profile_msg): ?>
            <div class="alert alert-success" style="margin-bottom:16px;">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($profile_msg) ?>
            </div>
            <?php endif; ?>
            <?php if ($profile_error): ?>
            <div class="alert alert-error" style="margin-bottom:16px;">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($profile_error) ?>
            </div>
            <?php endif; ?>

            <div class="profile-card">
                <div class="profile-avatar-wrap">
                    <div class="profile-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                    <span class="badge badge-<?= $user['role'] === 'admin' ? 'confirmed' : 'pending' ?>" style="margin-top:8px;">
                        <?= ucfirst($user['role']) ?>
                    </span>
                </div>
                <form class="profile-form" method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name"
                                   value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email"
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="tel" name="phone"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                   placeholder="08123456789">
                        </div>
                        <div class="form-group">
                            <label>Password Saat Ini <small>(isi jika ingin ganti password)</small></label>
                            <input type="password" name="current_password" placeholder="Password saat ini">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="new_password" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="form-group">
                            <label>Member Sejak</label>
                            <input type="text" value="<?= date('d F Y') ?>" disabled style="background:#f8f9fa;">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

    </div><!-- /.dashboard-content -->
</div><!-- /.dashboard-main -->

<script>
const sidebar = document.getElementById('sidebar');
document.getElementById('sidebarToggle').addEventListener('click', () => sidebar.classList.toggle('open'));
document.getElementById('sidebarClose').addEventListener('click',  () => sidebar.classList.remove('open'));

function scrollToSection(id) {
    const el = document.getElementById(id);
    if (el) el.scrollIntoView({ behavior: 'smooth' });
}
</script>
</body>
</html>
