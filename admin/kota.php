<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }
$admin = $_SESSION['admin']; $page_title='Kota'; $active_menu='kota.php';
try { $rows = dbRows("SELECT k.*,(SELECT COUNT(*) FROM jadwal j WHERE j.kota_asal_id=k.id OR j.kota_tujuan_id=k.id) total_jadwal FROM kota k ORDER BY k.provinsi,k.nama"); }
catch (Exception $e) { $rows=[]; }
include 'inc/header.php'; include 'inc/sidebar.php'; include 'inc/topbar.php';
?>
<div class="section-heading-row" style="margin-bottom:20px">
    <h2 style="font-size:1.4rem;font-weight:700"><i class="fas fa-map-marker-alt"></i> Kota</h2>
    <span style="color:#888;font-size:.85rem"><?= count($rows) ?> kota</span>
</div>
<div class="dashboard-section">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Nama</th><th>Provinsi</th><th>Terminal</th><th>Jadwal</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach($rows as $k): ?>
            <tr>
                <td><strong><?= htmlspecialchars($k['kode']) ?></strong></td>
                <td><?= htmlspecialchars($k['nama']) ?></td>
                <td><?= htmlspecialchars($k['provinsi']) ?></td>
                <td style="font-size:.82rem"><?= htmlspecialchars($k['terminal']??'-') ?></td>
                <td><span style="background:#dbeafe;color:#1e40af;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $k['total_jadwal'] ?></span></td>
                <td><span style="background:<?= $k['aktif']?'#c6f6d5':'#fed7d7' ?>;color:<?= $k['aktif']?'#276749':'#c53030' ?>;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $k['aktif']?'Aktif':'Nonaktif' ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'inc/footer.php'; ?>
