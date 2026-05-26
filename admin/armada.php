<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }
$admin = $_SESSION['admin']; $page_title='Armada'; $active_menu='armada.php';
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $act = $_POST['action'] ?? 'toggle';

    // Toggle aktif/nonaktif (superadmin & admin)
    if ($act === 'toggle' && in_array($admin['level'],['superadmin','admin'])) {
        dbQuery("UPDATE armada SET aktif = NOT aktif WHERE id=?", [intval($_POST['id'])]);
        header('Location: armada.php'); exit;
    }

    // Tambah armada baru (superadmin saja)
    if ($act === 'add' && $admin['level'] === 'superadmin') {
        $kode       = trim($_POST['kode'] ?? '');
        $nama       = trim($_POST['nama'] ?? '');
        $kelas      = $_POST['kelas'] ?? 'Eksekutif';
        $kapasitas  = intval($_POST['kapasitas'] ?? 20);
        $fasilitas  = trim($_POST['fasilitas'] ?? '');
        $plat_nomor = trim($_POST['plat_nomor'] ?? '');

        if (!$kode || !$nama || !$kelas || !$kapasitas) {
            $err = 'Lengkapi semua field yang wajib diisi.';
        } elseif (dbRow("SELECT id FROM armada WHERE kode=?", [$kode])) {
            $err = 'Kode armada sudah digunakan.';
        } else {
            dbQuery(
                "INSERT INTO armada (kode, nama, kelas, kapasitas, fasilitas, plat_nomor, aktif) VALUES (?,?,?,?,?,?,1)",
                [$kode, $nama, $kelas, $kapasitas, $fasilitas, $plat_nomor]
            );
            header('Location: armada.php?msg='.urlencode('Armada berhasil ditambahkan.')); exit;
        }
    }

    // Hapus armada (superadmin saja)
    if ($act === 'delete' && $admin['level'] === 'superadmin') {
        $id = intval($_POST['id']);
        $cek = dbRow("SELECT COUNT(*) n FROM jadwal WHERE armada_id=?", [$id])['n'] ?? 0;
        if ($cek > 0) {
            $err = 'Armada tidak dapat dihapus karena memiliki jadwal terkait.';
        } else {
            dbQuery("DELETE FROM armada WHERE id=?", [$id]);
            header('Location: armada.php?msg='.urlencode('Armada berhasil dihapus.')); exit;
        }
    }
}

if (isset($_GET['msg'])) $msg = htmlspecialchars($_GET['msg']);

try { $rows = dbRows("SELECT a.*,(SELECT COUNT(*) FROM jadwal j WHERE j.armada_id=a.id AND j.aktif=1) total_jadwal FROM armada a ORDER BY kelas,kode"); }
catch (Exception $e) { $rows=[]; }
include 'inc/header.php'; include 'inc/sidebar.php'; include 'inc/topbar.php';
?>
<div class="section-heading-row" style="margin-bottom:20px"><h2 style="font-size:1.4rem;font-weight:700"><i class="fas fa-bus"></i> Armada</h2></div>

<?php if($msg): ?><div class="alert alert-success" style="margin-bottom:16px"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>
<?php if($err): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<?php if($admin['level']==='superadmin'): ?>
<div class="dashboard-section" style="margin-bottom:20px">
    <h3 class="section-heading" style="margin-bottom:14px"><i class="fas fa-plus"></i> Tambah Armada Baru</h3>
    <form method="POST" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px">
        <input type="hidden" name="action" value="add">
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Kode Armada <span style="color:red">*</span></label>
            <input type="text" name="kode" placeholder="cth: NS-EXE-07" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Nama Armada <span style="color:red">*</span></label>
            <input type="text" name="nama" placeholder="cth: Nusa Eksekutif 07" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Kelas <span style="color:red">*</span></label>
            <select name="kelas" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem">
                <option value="Reguler">Reguler</option>
                <option value="Eksekutif" selected>Eksekutif</option>
                <option value="VIP">VIP</option>
            </select>
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Kapasitas (kursi) <span style="color:red">*</span></label>
            <input type="number" name="kapasitas" value="20" min="1" max="60" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Fasilitas</label>
            <input type="text" name="fasilitas" placeholder="AC,WiFi,Reclining" style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Plat Nomor</label>
            <input type="text" name="plat_nomor" placeholder="cth: W 2007 NS" style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div style="display:flex;align-items:flex-end">
            <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-plus"></i> Tambah Armada</button>
        </div>
    </form>
</div>
<?php endif; ?>
<div class="dashboard-section">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Nama</th><th>Kelas</th><th>Kapasitas</th><th>Fasilitas</th><th>Plat</th><th>Jadwal</th><th>Status</th><?php if(in_array($admin['level'],['superadmin','admin'])): ?><th>Aksi</th><?php endif; ?></tr></thead>
            <tbody>
            <?php foreach($rows as $a): ?>
            <tr style="<?= !$a['aktif']?'opacity:.5':'' ?>">
                <td><strong><?= htmlspecialchars($a['kode']) ?></strong></td>
                <td><?= htmlspecialchars($a['nama']) ?></td>
                <td><span style="background:<?= $a['kelas']==='VIP'?'#fef3c7':($a['kelas']==='Eksekutif'?'#dbeafe':'#f0f0f0') ?>;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $a['kelas'] ?></span></td>
                <td><?= $a['kapasitas'] ?> kursi</td>
                <td style="font-size:.8rem"><?= htmlspecialchars($a['fasilitas']??'-') ?></td>
                <td style="font-size:.82rem"><?= htmlspecialchars($a['plat_nomor']??'-') ?></td>
                <td><span style="background:#dbeafe;color:#1e40af;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $a['total_jadwal'] ?></span></td>
                <td><span style="background:<?= $a['aktif']?'#c6f6d5':'#fed7d7' ?>;color:<?= $a['aktif']?'#276749':'#c53030' ?>;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $a['aktif']?'Aktif':'Nonaktif' ?></span></td>
                <?php if(in_array($admin['level'],['superadmin','admin'])): ?>
                <td style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button type="submit" style="background:<?= $a['aktif']?'#fed7d7':'#c6f6d5' ?>;color:<?= $a['aktif']?'#c53030':'#276749' ?>;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.78rem"><?= $a['aktif']?'Nonaktifkan':'Aktifkan' ?></button>
                    </form>
                    <?php if($admin['level']==='superadmin'): ?>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hapus armada ini? Pastikan tidak ada jadwal terkait.')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button type="submit" style="background:#fee2e2;color:#991b1b;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.78rem"><i class="fas fa-trash"></i></button>
                    </form>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'inc/footer.php'; ?>
