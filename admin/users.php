<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }
$admin = $_SESSION['admin'];
if (!in_array($admin['level'],['superadmin','admin'])) { header('Location: dashboard.php'); exit; }
$page_title='Data Pelanggan'; $active_menu='users.php';
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && $admin['level']==='superadmin') {
    $act = $_POST['action'] ?? '';
    $id  = intval($_POST['id'] ?? 0);

    if ($act === 'delete' && $id) {
        // Cek apakah ada pemesanan
        $cek = dbRow("SELECT COUNT(*) n FROM pemesanan WHERE user_id=?", [$id])['n'] ?? 0;
        if ($cek > 0) {
            $err = 'Pelanggan tidak dapat dihapus karena memiliki data pemesanan.';
        } else {
            dbQuery("DELETE FROM users WHERE id=?", [$id]);
            header('Location: users.php?msg='.urlencode('Pelanggan berhasil dihapus.')); exit;
        }
    }

    if ($act === 'reset_pass' && $id) {
        $new_pass = password_hash('user123', PASSWORD_BCRYPT);
        dbQuery("UPDATE users SET password=? WHERE id=?", [$new_pass, $id]);
        header('Location: users.php?msg='.urlencode('Password pelanggan direset ke: user123')); exit;
    }
}

if (isset($_GET['msg'])) $msg = htmlspecialchars($_GET['msg']);

$search = trim($_GET['search']??'');
$page=max(1,intval($_GET['page']??1)); $limit=20; $offset=($page-1)*$limit;
$w="WHERE 1=1"; $p=[];
if ($search) { $w.=" AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)"; $p=["%$search%","%$search%","%$search%"]; }
try {
    $total = dbRow("SELECT COUNT(*) n FROM users $w",$p)['n']??0;
    $rows  = dbRows("SELECT u.*,(SELECT COUNT(*) FROM pemesanan p WHERE p.user_id=u.id) total_booking FROM users u $w ORDER BY u.created_at DESC LIMIT $limit OFFSET $offset",$p);
} catch (Exception $e) { $rows=[]; $total=0; }
$pages=ceil($total/$limit);
include 'inc/header.php'; include 'inc/sidebar.php'; include 'inc/topbar.php';
?>
<div class="section-heading-row" style="margin-bottom:20px"><h2 style="font-size:1.4rem;font-weight:700"><i class="fas fa-users"></i> Data Pelanggan</h2></div>

<?php if($msg): ?><div class="alert alert-success" style="margin-bottom:16px"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>
<?php if($err): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>
<form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Nama / email / telepon..." style="padding:8px 14px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit;flex:1;min-width:180px">
    <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
    <a href="users.php" class="btn btn-outline-dark btn-sm">Reset</a>
</form>
<div class="dashboard-section">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Total Booking</th><th>Daftar</th><?php if($admin['level']==='superadmin'): ?><th>Aksi</th><?php endif; ?></tr></thead>
            <tbody>
            <?php if(empty($rows)): ?>
            <tr><td colspan="<?= $admin['level']==='superadmin'?6:5 ?>" style="text-align:center;padding:30px;color:#aaa">Tidak ada data</td></tr>
            <?php else: foreach($rows as $u): ?>
            <tr>
                <td><div style="display:flex;align-items:center;gap:10px"><div class="user-avatar" style="width:34px;height:34px;font-size:.85rem"><?= strtoupper(substr($u['name'],0,1)) ?></div><strong><?= htmlspecialchars($u['name']) ?></strong></div></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['phone']??'-') ?></td>
                <td><span style="background:#dbeafe;color:#1e40af;padding:3px 10px;border-radius:50px;font-size:.78rem;font-weight:700"><?= $u['total_booking'] ?></span></td>
                <td style="font-size:.82rem;color:#888"><?= $u['created_at']?date('d M Y',strtotime($u['created_at'])):'-' ?></td>
                <?php if($admin['level']==='superadmin'): ?>
                <td style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
                    <form method="POST" style="display:inline" onsubmit="return confirm('Reset password pelanggan ini ke: user123?')">
                        <input type="hidden" name="action" value="reset_pass">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <button type="submit" style="background:#dbeafe;color:#1e40af;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.78rem" title="Reset Password"><i class="fas fa-key"></i> Reset</button>
                    </form>
                    <?php if($u['total_booking'] == 0): ?>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hapus pelanggan ini secara permanen?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <button type="submit" style="background:#fee2e2;color:#991b1b;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.78rem" title="Hapus"><i class="fas fa-trash"></i></button>
                    </form>
                    <?php else: ?>
                    <span style="font-size:.75rem;color:#aaa" title="Tidak bisa dihapus karena ada pemesanan"><i class="fas fa-lock"></i></span>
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
        <?php for($i=1;$i<=$pages;$i++): ?><a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" style="padding:5px 12px;border-radius:8px;border:1px solid <?= $i===$page?'#FF6B35':'#e0e0e0' ?>;background:<?= $i===$page?'#FF6B35':'#fff' ?>;color:<?= $i===$page?'#fff':'#333' ?>;text-decoration:none;font-size:.85rem"><?= $i ?></a><?php endfor; ?>
    </div>
    <?php endif; ?>
    <p style="text-align:center;color:#888;font-size:.8rem;margin-top:8px">Total: <?= $total ?> pelanggan</p>
</div>
<?php include 'inc/footer.php'; ?>
