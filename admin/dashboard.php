<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }

$admin       = $_SESSION['admin'];
$page_title  = 'Dashboard';
$active_menu = 'dashboard.php';
$level_label = ['superadmin'=>'Super Admin','admin'=>'Admin','operator'=>'Operator'];
$status_label= ['pending'=>'Menunggu','confirmed'=>'Terkonfirmasi','completed'=>'Selesai','cancelled'=>'Dibatalkan'];

try {
    $stats = [
        'pemesanan' => dbRow("SELECT COUNT(*) n FROM pemesanan")['n'] ?? 0,
        'pending'   => dbRow("SELECT COUNT(*) n FROM pemesanan WHERE status='pending'")['n'] ?? 0,
        'users'     => dbRow("SELECT COUNT(*) n FROM users")['n'] ?? 0,
        'jadwal'    => dbRow("SELECT COUNT(*) n FROM jadwal WHERE aktif=1")['n'] ?? 0,
        'armada'    => dbRow("SELECT COUNT(*) n FROM armada WHERE aktif=1")['n'] ?? 0,
        'admin'     => dbRow("SELECT COUNT(*) n FROM admin WHERE aktif=1")['n'] ?? 0,
        'pendapatan'=> dbRow("SELECT COALESCE(SUM(total_harga),0) n FROM pemesanan WHERE status IN ('confirmed','completed')")['n'] ?? 0,
    ];
    $recent = dbRows("SELECT p.kode_booking,p.nama_penumpang,p.tanggal,p.total_harga,p.status,ka.nama asal,kt.nama tujuan FROM pemesanan p JOIN jadwal j ON p.jadwal_id=j.id JOIN kota ka ON j.kota_asal_id=ka.id JOIN kota kt ON j.kota_tujuan_id=kt.id ORDER BY p.created_at DESC LIMIT 10");
    $admins = dbRows("SELECT id,name,email,level,last_login,aktif FROM admin ORDER BY level,name");
} catch (Exception $e) {
    $stats  = array_fill_keys(['pemesanan','pending','users','jadwal','armada','admin','pendapatan'], 0);
    $recent = []; $admins = [];
}

$extra_css = '<style>
.badge-superadmin{background:#fef3c7;color:#92400e}
.badge-admin{background:#dbeafe;color:#1e40af}
.badge-operator{background:#d1fae5;color:#065f46}
.badge-aktif{background:#d1fae5;color:#065f46}
.badge-nonaktif{background:#fee2e2;color:#991b1b}
</style>';

include 'inc/header.php';
include 'inc/sidebar.php';
include 'inc/topbar.php';
?>

<div class="welcome-banner">
    <div class="welcome-text">
        <h2>Halo, <?= htmlspecialchars(explode(' ',$admin['name'])[0]) ?>! 👋</h2>
        <p>Panel Admin NusaShuttle — <?= $level_label[$admin['level']] ?></p>
    </div>
    <span class="badge badge-<?= $admin['level'] ?>" style="padding:6px 16px;border-radius:50px;font-size:0.8rem;font-weight:700;">
        <i class="fas fa-shield-alt"></i> <?= $level_label[$admin['level']] ?>
    </span>
</div>

<!-- STATS -->
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
    <?php
    $cards = [
        ['icon'=>'fa-ticket-alt','bg'=>'bg-blue',  'val'=>$stats['pemesanan'], 'label'=>'Total Pemesanan'],
        ['icon'=>'fa-clock',     'bg'=>'bg-orange', 'val'=>$stats['pending'],   'label'=>'Menunggu Konfirmasi'],
        ['icon'=>'fa-users',     'bg'=>'bg-green',  'val'=>$stats['users'],     'label'=>'Total Pelanggan'],
        ['icon'=>'fa-wallet',    'bg'=>'bg-purple',
         'val'=>'Rp '.($stats['pendapatan']>=1000000?number_format($stats['pendapatan']/1000000,1).'Jt':number_format($stats['pendapatan']/1000,0).'K'),
         'label'=>'Total Pendapatan'],
    ];
    foreach ($cards as $c): ?>
    <div class="stat-card">
        <div class="stat-card-icon <?= $c['bg'] ?>"><i class="fas <?= $c['icon'] ?>"></i></div>
        <div class="stat-card-info">
            <span class="stat-card-number"><?= $c['val'] ?></span>
            <span class="stat-card-label"><?= $c['label'] ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-top:0">
    <?php foreach ([
        ['fa-calendar-alt','bg-blue',$stats['jadwal'],'Jadwal Aktif'],
        ['fa-bus','bg-orange',$stats['armada'],'Armada Aktif'],
        ['fa-user-shield','bg-green',$stats['admin'],'Admin Aktif'],
    ] as [$ico,$bg,$val,$lbl]): ?>
    <div class="stat-card">
        <div class="stat-card-icon <?= $bg ?>"><i class="fas <?= $ico ?>"></i></div>
        <div class="stat-card-info"><span class="stat-card-number"><?= $val ?></span><span class="stat-card-label"><?= $lbl ?></span></div>
    </div>
    <?php endforeach; ?>
</div>

<!-- PEMESANAN TERBARU -->
<div class="dashboard-section">
    <div class="section-heading-row">
        <h3 class="section-heading"><i class="fas fa-history"></i> Pemesanan Terbaru</h3>
        <a href="pemesanan.php" class="btn btn-outline-dark btn-sm">Lihat Semua</a>
    </div>
    <?php if (empty($recent)): ?>
    <p style="padding:20px;color:#aaa;text-align:center;">Belum ada pemesanan.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Penumpang</th><th>Rute</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $b): ?>
            <tr>
                <td><strong><?= htmlspecialchars($b['kode_booking']) ?></strong></td>
                <td><?= htmlspecialchars($b['nama_penumpang']) ?></td>
                <td><?= htmlspecialchars($b['asal']) ?> → <?= htmlspecialchars($b['tujuan']) ?></td>
                <td><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
                <td>Rp <?= number_format($b['total_harga'],0,',','.') ?></td>
                <td><span class="badge badge-<?= $b['status'] ?>"><?= $status_label[$b['status']] ?? $b['status'] ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- DAFTAR ADMIN -->
<?php if (in_array($admin['level'], ['superadmin','admin'])): ?>
<div class="dashboard-section">
    <div class="section-heading-row">
        <h3 class="section-heading"><i class="fas fa-user-shield"></i> Daftar Admin</h3>
        <?php if ($admin['level']==='superadmin'): ?>
        <a href="admin-list.php" class="btn btn-primary btn-sm">+ Tambah Admin</a>
        <?php endif; ?>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Level</th><th>Login Terakhir</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($admins as $a): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="user-avatar" style="width:34px;height:34px;font-size:.85rem;"><?= strtoupper(substr($a['name'],0,1)) ?></div>
                        <strong><?= htmlspecialchars($a['name']) ?></strong>
                        <?php if ($a['id']==$admin['id']): ?><span style="font-size:.72rem;color:#888">(Anda)</span><?php endif; ?>
                    </div>
                </td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><span class="badge badge-<?= $a['level'] ?>" style="padding:3px 12px;border-radius:50px;font-size:.75rem;"><?= $level_label[$a['level']] ?? $a['level'] ?></span></td>
                <td style="font-size:.78rem;color:#888"><?= $a['last_login'] ? date('d M Y H:i',strtotime($a['last_login'])) : '<em>Belum pernah</em>' ?></td>
                <td><span class="badge <?= $a['aktif']?'badge-aktif':'badge-nonaktif' ?>" style="padding:3px 10px;border-radius:50px;font-size:.75rem;"><?= $a['aktif']?'Aktif':'Nonaktif' ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php include 'inc/footer.php'; ?>
