<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }
$admin = $_SESSION['admin'];
if ($admin['level']!=='superadmin') { header('Location: dashboard.php'); exit; }
$page_title='Laporan'; $active_menu='laporan.php';

$bulan = $_GET['bulan'] ?? date('Y-m');
$awal  = $bulan.'-01';
$akhir = date('Y-m-t', strtotime($awal));

try {
    $s = [
        'total'     => dbRow("SELECT COUNT(*) n FROM pemesanan WHERE tanggal BETWEEN ? AND ?",[$awal,$akhir])['n']??0,
        'confirmed' => dbRow("SELECT COUNT(*) n FROM pemesanan WHERE status='confirmed' AND tanggal BETWEEN ? AND ?",[$awal,$akhir])['n']??0,
        'cancelled' => dbRow("SELECT COUNT(*) n FROM pemesanan WHERE status='cancelled' AND tanggal BETWEEN ? AND ?",[$awal,$akhir])['n']??0,
        'pendapatan'=> dbRow("SELECT COALESCE(SUM(total_harga),0) n FROM pemesanan WHERE status IN ('confirmed','completed') AND tanggal BETWEEN ? AND ?",[$awal,$akhir])['n']??0,
    ];
    $top_rute = dbRows("SELECT ka.nama asal,kt.nama tujuan,COUNT(*) total FROM pemesanan p JOIN jadwal j ON p.jadwal_id=j.id JOIN kota ka ON j.kota_asal_id=ka.id JOIN kota kt ON j.kota_tujuan_id=kt.id WHERE p.tanggal BETWEEN ? AND ? GROUP BY ka.nama,kt.nama ORDER BY total DESC LIMIT 10",[$awal,$akhir]);
    $per_hari = dbRows("SELECT tanggal,COUNT(*) total_booking,SUM(total_harga) pendapatan FROM pemesanan WHERE status IN ('confirmed','completed') AND tanggal BETWEEN ? AND ? GROUP BY tanggal ORDER BY tanggal",[$awal,$akhir]);
} catch(Exception $e){ $s=['total'=>0,'confirmed'=>0,'cancelled'=>0,'pendapatan'=>0]; $top_rute=[]; $per_hari=[]; }

include 'inc/header.php'; include 'inc/sidebar.php'; include 'inc/topbar.php';
?>
<div class="section-heading-row" style="margin-bottom:20px">
    <h2 style="font-size:1.4rem;font-weight:700"><i class="fas fa-chart-bar"></i> Laporan</h2>
    <form method="GET" style="display:flex;gap:8px;align-items:center">
        <input type="month" name="bulan" value="<?= $bulan ?>" style="padding:7px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
        <button class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
    </form>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px">
    <?php foreach([
        ['fa-ticket-alt','bg-blue',$s['total'],'Total Pemesanan'],
        ['fa-check-circle','bg-green',$s['confirmed'],'Terkonfirmasi'],
        ['fa-times-circle','bg-orange',$s['cancelled'],'Dibatalkan'],
        ['fa-wallet','bg-purple','Rp '.($s['pendapatan']>=1000000?number_format($s['pendapatan']/1000000,1).'Jt':number_format($s['pendapatan']/1000,0).'K'),'Pendapatan'],
    ] as [$ico,$bg,$val,$lbl]): ?>
    <div class="stat-card"><div class="stat-card-icon <?= $bg ?>"><i class="fas <?= $ico ?>"></i></div><div class="stat-card-info"><span class="stat-card-number"><?= $val ?></span><span class="stat-card-label"><?= $lbl ?></span></div></div>
    <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="dashboard-section">
        <h3 class="section-heading"><i class="fas fa-fire"></i> Rute Terpopuler</h3>
        <?php if(empty($top_rute)): ?><p style="color:#aaa;padding:20px;text-align:center">Belum ada data</p>
        <?php else: ?>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>#</th><th>Rute</th><th>Total</th></tr></thead><tbody>
        <?php foreach($top_rute as $i=>$r): ?>
        <tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($r['asal']) ?> → <?= htmlspecialchars($r['tujuan']) ?></td><td><span style="background:#dbeafe;color:#1e40af;padding:3px 10px;border-radius:50px;font-size:.78rem;font-weight:700"><?= $r['total'] ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php endif; ?>
    </div>
    <div class="dashboard-section">
        <h3 class="section-heading"><i class="fas fa-calendar-alt"></i> Pendapatan Harian</h3>
        <?php if(empty($per_hari)): ?><p style="color:#aaa;padding:20px;text-align:center">Belum ada data</p>
        <?php else: ?>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Tanggal</th><th>Booking</th><th>Pendapatan</th></tr></thead><tbody>
        <?php foreach($per_hari as $h): ?>
        <tr><td><?= date('d M Y',strtotime($h['tanggal'])) ?></td><td><?= $h['total_booking'] ?></td><td>Rp <?= number_format($h['pendapatan'],0,',','.') ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php endif; ?>
    </div>
</div>
<?php include 'inc/footer.php'; ?>
