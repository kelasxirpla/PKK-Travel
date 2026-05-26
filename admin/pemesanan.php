<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }

$admin = $_SESSION['admin'];
$page_title = 'Pemesanan'; $active_menu = 'pemesanan.php';
$status_label = ['pending'=>'Menunggu','confirmed'=>'Terkonfirmasi','completed'=>'Selesai','cancelled'=>'Dibatalkan'];

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['id'],$_POST['status'])) {
    $new_status = $_POST['status'];
    $booking_id = intval($_POST['id']);

    if (in_array($new_status, array_keys($status_label))) {
        // Ambil data pemesanan untuk keperluan kursi
        $booking = dbRow("SELECT * FROM pemesanan WHERE id=?", [$booking_id]);

        if ($booking) {
            dbQuery("UPDATE pemesanan SET status=? WHERE id=?", [$new_status, $booking_id]);

            // Jika dikonfirmasi → kunci kursi di kursi_terpesan
            if ($new_status === 'confirmed' && $booking['status'] !== 'confirmed') {
                $seats = dbRows("SELECT nomor_kursi FROM detail_pemesanan WHERE pemesanan_id=?", [$booking_id]);
                foreach ($seats as $s) {
                    try {
                        dbQuery("INSERT IGNORE INTO kursi_terpesan (jadwal_id, tanggal, nomor_kursi, booking_id) VALUES (?,?,?,?)",
                            [$booking['jadwal_id'], $booking['tanggal'], $s['nomor_kursi'], $booking_id]);
                    } catch (Exception $e) {}
                }
            }

            // Jika dibatalkan → lepas kursi dari kursi_terpesan
            if ($new_status === 'cancelled') {
                dbQuery("DELETE FROM kursi_terpesan WHERE booking_id=?", [$booking_id]);
            }
        }
    }
    header('Location: pemesanan.php'); exit;
}

$search = trim($_GET['search'] ?? '');
$sf     = $_GET['status'] ?? '';
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 20; $offset = ($page-1)*$limit;

$w = "WHERE 1=1"; $p = [];
if ($sf)     { $w .= " AND p.status=?"; $p[] = $sf; }
if ($search) { $w .= " AND (p.kode_booking LIKE ? OR p.nama_penumpang LIKE ? OR p.telepon LIKE ?)"; $p = array_merge($p, ["%$search%","%$search%","%$search%"]); }

try {
    $total = dbRow("SELECT COUNT(*) n FROM pemesanan p $w", $p)['n'] ?? 0;
    $rows  = dbRows("SELECT p.*,ka.nama asal,kt.nama tujuan,j.jam_berangkat,a.kelas FROM pemesanan p JOIN jadwal j ON p.jadwal_id=j.id JOIN armada a ON j.armada_id=a.id JOIN kota ka ON j.kota_asal_id=ka.id JOIN kota kt ON j.kota_tujuan_id=kt.id $w ORDER BY p.created_at DESC LIMIT $limit OFFSET $offset", $p);
} catch (Exception $e) { $rows = []; $total = 0; }

$pages = ceil($total/$limit);
include 'inc/header.php'; include 'inc/sidebar.php'; include 'inc/topbar.php';
?>
<div class="section-heading-row" style="margin-bottom:20px">
    <h2 style="font-size:1.4rem;font-weight:700"><i class="fas fa-ticket-alt"></i> Pemesanan</h2>
</div>
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Kode / nama / telepon..." style="padding:8px 14px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;flex:1;min-width:180px">
    <select name="status" style="padding:8px 14px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
        <option value="">Semua Status</option>
        <?php foreach($status_label as $k=>$v): ?><option value="<?= $k ?>" <?= $sf===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
    <a href="pemesanan.php" class="btn btn-outline-dark btn-sm">Reset</a>
</form>
<div class="dashboard-section">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Penumpang</th><th>Rute</th><th>Tanggal</th><th>Kelas</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(empty($rows)): ?>
            <tr><td colspan="8" style="text-align:center;padding:30px;color:#aaa">Tidak ada data</td></tr>
            <?php else: foreach($rows as $b): ?>
            <tr>
                <td><strong><?= htmlspecialchars($b['kode_booking']) ?></strong></td>
                <td><?= htmlspecialchars($b['nama_penumpang']) ?><br><small style="color:#888"><?= htmlspecialchars($b['telepon']) ?></small></td>
                <td><?= htmlspecialchars($b['asal']) ?> → <?= htmlspecialchars($b['tujuan']) ?></td>
                <td><?= date('d M Y',strtotime($b['tanggal'])) ?></td>
                <td><?= $b['kelas'] ?></td>
                <td>Rp <?= number_format($b['total_harga'],0,',','.') ?></td>
                <td><span class="badge badge-<?= $b['status'] ?>"><?= $status_label[$b['status']] ?? $b['status'] ?></span></td>
                <td style="display:flex;gap:6px;align-items:center">
                    <a href="../tiket.php?kode=<?= urlencode($b['kode_booking']) ?>" target="_blank" class="btn btn-sm btn-outline-dark" title="Tiket"><i class="fas fa-ticket-alt"></i></a>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <select name="status" onchange="this.form.submit()" style="padding:4px 8px;border:1px solid #e0e0e0;border-radius:6px;font-size:.78rem;font-family:inherit">
                            <?php foreach($status_label as $k=>$v): ?><option value="<?= $k ?>" <?= $b['status']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
                        </select>
                    </form>
                </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($pages>1): ?>
    <div style="display:flex;gap:8px;justify-content:center;margin-top:16px;flex-wrap:wrap">
        <?php for($i=1;$i<=$pages;$i++): ?>
        <a href="?page=<?= $i ?>&status=<?= urlencode($sf) ?>&search=<?= urlencode($search) ?>" style="padding:5px 12px;border-radius:8px;border:1px solid <?= $i===$page?'#FF6B35':'#e0e0e0' ?>;background:<?= $i===$page?'#FF6B35':'#fff' ?>;color:<?= $i===$page?'#fff':'#333' ?>;text-decoration:none;font-size:.85rem"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
    <p style="text-align:center;color:#888;font-size:.8rem;margin-top:8px">Total: <?= $total ?> pemesanan</p>
</div>
<?php include 'inc/footer.php'; ?>
