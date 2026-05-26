<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }

$admin = $_SESSION['admin']; $page_title = 'Jadwal'; $active_menu = 'jadwal.php';
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $act = $_POST['action'] ?? 'toggle';

    // Toggle aktif/nonaktif (superadmin & admin)
    if ($act === 'toggle' && in_array($admin['level'],['superadmin','admin'])) {
        dbQuery("UPDATE jadwal SET aktif = NOT aktif WHERE id=?", [intval($_POST['id'])]);
        header('Location: jadwal.php'); exit;
    }

    // Tambah jadwal baru (superadmin saja)
    if ($act === 'add' && $admin['level'] === 'superadmin') {
        $armada_id      = intval($_POST['armada_id'] ?? 0);
        $kota_asal_id   = intval($_POST['kota_asal_id'] ?? 0);
        $kota_tujuan_id = intval($_POST['kota_tujuan_id'] ?? 0);
        $jam_berangkat  = trim($_POST['jam_berangkat'] ?? '');
        $jam_tiba       = trim($_POST['jam_tiba'] ?? '');
        $harga          = intval(str_replace(['.', ','], '', $_POST['harga'] ?? 0));
        $hari_operasi   = trim($_POST['hari_operasi'] ?? 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu');

        if (!$armada_id || !$kota_asal_id || !$kota_tujuan_id || !$jam_berangkat || !$jam_tiba || !$harga) {
            $err = 'Lengkapi semua field yang wajib diisi.';
        } elseif ($kota_asal_id === $kota_tujuan_id) {
            $err = 'Kota asal dan tujuan tidak boleh sama.';
        } else {
            dbQuery(
                "INSERT INTO jadwal (armada_id, kota_asal_id, kota_tujuan_id, jam_berangkat, jam_tiba, harga, hari_operasi, aktif) VALUES (?,?,?,?,?,?,?,1)",
                [$armada_id, $kota_asal_id, $kota_tujuan_id, $jam_berangkat, $jam_tiba, $harga, $hari_operasi]
            );
            header('Location: jadwal.php?msg='.urlencode('Jadwal berhasil ditambahkan.')); exit;
        }
    }

    // Hapus jadwal (superadmin saja)
    if ($act === 'delete' && $admin['level'] === 'superadmin') {
        $id = intval($_POST['id']);
        // Cek apakah ada pemesanan terkait
        $cek = dbRow("SELECT COUNT(*) n FROM pemesanan WHERE jadwal_id=?", [$id])['n'] ?? 0;
        if ($cek > 0) {
            $err = 'Jadwal tidak dapat dihapus karena memiliki data pemesanan.';
        } else {
            dbQuery("DELETE FROM jadwal WHERE id=?", [$id]);
            header('Location: jadwal.php?msg='.urlencode('Jadwal berhasil dihapus.')); exit;
        }
    }
}

if (isset($_GET['msg'])) $msg = htmlspecialchars($_GET['msg']);

$search = trim($_GET['search'] ?? ''); $kelas = $_GET['kelas'] ?? '';
$page = max(1,intval($_GET['page']??1)); $limit=25; $offset=($page-1)*$limit;
$w="WHERE 1=1"; $p=[];
if ($search) { $w.=" AND (ka.nama LIKE ? OR kt.nama LIKE ? OR a.kode LIKE ?)"; $p=array_merge($p,["%$search%","%$search%","%$search%"]); }
if ($kelas)  { $w.=" AND a.kelas=?"; $p[]=$kelas; }

try {
    $total = dbRow("SELECT COUNT(*) n FROM jadwal j JOIN armada a ON j.armada_id=a.id JOIN kota ka ON j.kota_asal_id=ka.id JOIN kota kt ON j.kota_tujuan_id=kt.id $w",$p)['n']??0;
    $rows  = dbRows("SELECT j.*,a.kode armada_kode,a.kelas,ka.nama nama_asal,kt.nama nama_tujuan FROM jadwal j JOIN armada a ON j.armada_id=a.id JOIN kota ka ON j.kota_asal_id=ka.id JOIN kota kt ON j.kota_tujuan_id=kt.id $w ORDER BY ka.nama,kt.nama,j.jam_berangkat LIMIT $limit OFFSET $offset",$p);
    $armada_list = dbRows("SELECT id, kode, nama, kelas FROM armada WHERE aktif=1 ORDER BY kelas, kode");
    $kota_list   = dbRows("SELECT id, nama, provinsi FROM kota WHERE aktif=1 ORDER BY provinsi, nama");
} catch (Exception $e) { $rows=[]; $total=0; $armada_list=[]; $kota_list=[]; }
$pages=ceil($total/$limit);
include 'inc/header.php'; include 'inc/sidebar.php'; include 'inc/topbar.php';
?>
<div class="section-heading-row" style="margin-bottom:20px">
    <h2 style="font-size:1.4rem;font-weight:700"><i class="fas fa-calendar-alt"></i> Jadwal</h2>
</div>

<?php if($msg): ?><div class="alert alert-success" style="margin-bottom:16px"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>
<?php if($err): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<?php if($admin['level']==='superadmin'): ?>
<div class="dashboard-section" style="margin-bottom:20px">
    <h3 class="section-heading" style="margin-bottom:14px"><i class="fas fa-plus"></i> Tambah Jadwal Baru</h3>
    <form method="POST" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px">
        <input type="hidden" name="action" value="add">
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Armada <span style="color:red">*</span></label>
            <select name="armada_id" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem">
                <option value="">-- Pilih Armada --</option>
                <?php foreach($armada_list as $a): ?>
                <option value="<?= $a['id'] ?>">[<?= htmlspecialchars($a['kelas']) ?>] <?= htmlspecialchars($a['kode']) ?> - <?= htmlspecialchars($a['nama']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Kota Asal <span style="color:red">*</span></label>
            <select name="kota_asal_id" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem">
                <option value="">-- Pilih Kota Asal --</option>
                <?php $prov_cur=''; foreach($kota_list as $k): if($k['provinsi']!==$prov_cur){echo '<optgroup label="'.htmlspecialchars($k['provinsi']).'">'; $prov_cur=$k['provinsi'];} ?>
                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Kota Tujuan <span style="color:red">*</span></label>
            <select name="kota_tujuan_id" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem">
                <option value="">-- Pilih Kota Tujuan --</option>
                <?php $prov_cur=''; foreach($kota_list as $k): if($k['provinsi']!==$prov_cur){echo '<optgroup label="'.htmlspecialchars($k['provinsi']).'">'; $prov_cur=$k['provinsi'];} ?>
                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Jam Berangkat <span style="color:red">*</span></label>
            <input type="time" name="jam_berangkat" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Jam Tiba <span style="color:red">*</span></label>
            <input type="time" name="jam_tiba" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Harga (Rp) <span style="color:red">*</span></label>
            <input type="number" name="harga" min="1000" placeholder="cth: 120000" required style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div>
            <label style="font-size:.78rem;color:#666;display:block;margin-bottom:4px">Hari Operasi</label>
            <input type="text" name="hari_operasi" value="Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu" style="width:100%;padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;font-size:.85rem;box-sizing:border-box">
        </div>
        <div style="display:flex;align-items:flex-end">
            <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-plus"></i> Tambah Jadwal</button>
        </div>
    </form>
</div>
<?php endif; ?>
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari kota / armada..." style="padding:8px 14px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;flex:1;min-width:180px">
    <select name="kelas" style="padding:8px 14px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
        <option value="">Semua Kelas</option>
        <?php foreach(['Reguler','Eksekutif','VIP'] as $k): ?><option value="<?= $k ?>" <?= $kelas===$k?'selected':'' ?>><?= $k ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
    <a href="jadwal.php" class="btn btn-outline-dark btn-sm">Reset</a>
</form>
<div class="dashboard-section">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Rute</th><th>Armada</th><th>Kelas</th><th>Berangkat</th><th>Tiba</th><th>Harga</th><th>Status</th><?php if(in_array($admin['level'],['superadmin','admin'])): ?><th>Aksi</th><?php endif; ?></tr></thead>
            <tbody>
            <?php if(empty($rows)): ?>
            <tr><td colspan="8" style="text-align:center;padding:30px;color:#aaa">Tidak ada jadwal</td></tr>
            <?php else: foreach($rows as $j): ?>
            <tr style="<?= !$j['aktif']?'opacity:.5':'' ?>">
                <td><strong><?= htmlspecialchars($j['nama_asal']) ?></strong> → <strong><?= htmlspecialchars($j['nama_tujuan']) ?></strong></td>
                <td><?= htmlspecialchars($j['armada_kode']) ?></td>
                <td><span style="background:<?= $j['kelas']==='VIP'?'#fef3c7':($j['kelas']==='Eksekutif'?'#dbeafe':'#f0f0f0') ?>;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $j['kelas'] ?></span></td>
                <td><?= substr($j['jam_berangkat'],0,5) ?></td>
                <td><?= substr($j['jam_tiba'],0,5) ?></td>
                <td>Rp <?= number_format($j['harga'],0,',','.') ?></td>
                <td><span style="background:<?= $j['aktif']?'#c6f6d5':'#fed7d7' ?>;color:<?= $j['aktif']?'#276749':'#c53030' ?>;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $j['aktif']?'Aktif':'Nonaktif' ?></span></td>
                <?php if(in_array($admin['level'],['superadmin','admin'])): ?>
                <td style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?= $j['id'] ?>">
                        <button type="submit" style="background:<?= $j['aktif']?'#fed7d7':'#c6f6d5' ?>;color:<?= $j['aktif']?'#c53030':'#276749' ?>;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.78rem"><?= $j['aktif']?'Nonaktifkan':'Aktifkan' ?></button>
                    </form>
                    <?php if($admin['level']==='superadmin'): ?>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hapus jadwal ini? Pastikan tidak ada pemesanan terkait.')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $j['id'] ?>">
                        <button type="submit" style="background:#fee2e2;color:#991b1b;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.78rem"><i class="fas fa-trash"></i></button>
                    </form>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($pages>1): ?>
    <div style="display:flex;gap:8px;justify-content:center;margin-top:16px;flex-wrap:wrap">
        <?php for($i=1;$i<=$pages;$i++): ?><a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&kelas=<?= urlencode($kelas) ?>" style="padding:5px 12px;border-radius:8px;border:1px solid <?= $i===$page?'#FF6B35':'#e0e0e0' ?>;background:<?= $i===$page?'#FF6B35':'#fff' ?>;color:<?= $i===$page?'#fff':'#333' ?>;text-decoration:none;font-size:.85rem"><?= $i ?></a><?php endfor; ?>
    </div>
    <?php endif; ?>
    <p style="text-align:center;color:#888;font-size:.8rem;margin-top:8px">Total: <?= $total ?> jadwal</p>
</div>
<?php include 'inc/footer.php'; ?>
