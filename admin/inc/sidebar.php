<?php
// Pastikan $admin dan $active_menu sudah di-set sebelum include file ini
$level_label = ['superadmin'=>'Super Admin','admin'=>'Admin','operator'=>'Operator'];
$menu = [
    ['href'=>'dashboard.php',  'icon'=>'fa-tachometer-alt', 'label'=>'Dashboard'],
    ['divider'=>'Manajemen'],
    ['href'=>'pemesanan.php',  'icon'=>'fa-ticket-alt',     'label'=>'Pemesanan'],
    ['href'=>'jadwal.php',     'icon'=>'fa-calendar-alt',   'label'=>'Jadwal'],
    ['href'=>'armada.php',     'icon'=>'fa-bus',            'label'=>'Armada'],
    ['href'=>'kota.php',       'icon'=>'fa-map-marker-alt', 'label'=>'Kota'],
];
if (in_array($admin['level'], ['superadmin','admin'])) {
    $menu[] = ['divider'=>'Pengguna'];
    $menu[] = ['href'=>'users.php',      'icon'=>'fa-users',       'label'=>'Data Pelanggan'];
    $menu[] = ['href'=>'admin-list.php', 'icon'=>'fa-user-shield', 'label'=>'Kelola Admin'];
}
if ($admin['level'] === 'superadmin') {
    $menu[] = ['divider'=>'Laporan'];
    $menu[] = ['href'=>'laporan.php', 'icon'=>'fa-chart-bar', 'label'=>'Laporan'];
}
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="../foto/logo-white.png" alt="NusaShuttle" class="sidebar-logo">
        <span>Admin Panel</span>
        <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
    </div>
    <nav class="sidebar-nav">
        <?php foreach ($menu as $item): ?>
            <?php if (isset($item['divider'])): ?>
                <div class="sidebar-divider"><?= $item['divider'] ?></div>
            <?php else: ?>
                <a href="<?= $item['href'] ?>" class="sidebar-link <?= ($active_menu === $item['href']) ? 'active' : '' ?>">
                    <i class="fas <?= $item['icon'] ?>"></i> <?= $item['label'] ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <a href="../logout.php" class="sidebar-link sidebar-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>
