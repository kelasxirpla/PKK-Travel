<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['admin'])) { header('Location: ../login.php'); exit; }
$admin = $_SESSION['admin'];
if (!in_array($admin['level'],['superadmin','admin'])) { header('Location: dashboard.php'); exit; }
$page_title='Kelola Admin'; $active_menu='admin-list.php';
$level_label=['superadmin'=>'Super Admin','admin'=>'Admin','operator'=>'Operator'];
$msg=''; $err='';

if ($_SERVER['REQUEST_METHOD']==='POST' && $admin['level']==='superadmin') {
    $act = $_POST['action']??'';
    if ($act==='toggle') {
        $id=intval($_POST['id']);
        if ($id!==$admin['id']) dbQuery("UPDATE admin SET aktif=NOT aktif WHERE id=?",[$id]);
        $msg='Status diperbarui.';
    } elseif ($act==='add') {
        $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
        $phone=trim($_POST['phone']??''); $pass=$_POST['password']??''; $level=$_POST['level']??'operator';
        if ($name&&$email&&$pass&&filter_var($email,FILTER_VALIDATE_EMAIL)) {
            if (dbRow("SELECT id FROM admin WHERE email=?",[$email])) { $err='Email sudah terdaftar.'; }
            else { dbQuery("INSERT INTO admin (name,email,phone,password,level,aktif) VALUES (?,?,?,?,?,1)",[$name,$email,$phone,password_hash($pass,PASSWORD_BCRYPT),$level]); $msg="Admin $name ditambahkan."; }
        } else { $err='Lengkapi semua field.'; }
    }
    if (!$err) { header('Location: admin-list.php?msg='.urlencode($msg)); exit; }
}
if (isset($_GET['msg'])) $msg=htmlspecialchars($_GET['msg']);
try { $rows=dbRows("SELECT * FROM admin ORDER BY level,name"); } catch(Exception $e){$rows=[];}
include 'inc/header.php'; include 'inc/sidebar.php'; include 'inc/topbar.php';
?>
<div class="section-heading-row" style="margin-bottom:20px"><h2 style="font-size:1.4rem;font-weight:700"><i class="fas fa-user-shield"></i> Kelola Admin</h2></div>
<?php if($msg): ?><div class="alert alert-success" style="margin-bottom:16px"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>
<?php if($err): ?><div class="alert alert-error" style="margin-bottom:16px"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?></div><?php endif; ?>

<?php if($admin['level']==='superadmin'): ?>
<div class="dashboard-section" style="margin-bottom:20px">
    <h3 class="section-heading" style="margin-bottom:14px"><i class="fas fa-plus"></i> Tambah Admin</h3>
    <form method="POST" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px">
        <input type="hidden" name="action" value="add">
        <input type="text"     name="name"     placeholder="Nama Lengkap" required style="padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
        <input type="email"    name="email"    placeholder="Email"        required style="padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
        <input type="text"     name="phone"    placeholder="Telepon"              style="padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
        <input type="password" name="password" placeholder="Password"    required style="padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
        <select name="level" style="padding:8px 12px;border:1px solid #e0e0e0;border-radius:8px;font-family:inherit">
            <option value="operator">Operator</option>
            <option value="admin">Admin</option>
            <option value="superadmin">Super Admin</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
    </form>
</div>
<?php endif; ?>

<div class="dashboard-section">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Level</th><th>Login Terakhir</th><th>Status</th><?php if($admin['level']==='superadmin'): ?><th>Aksi</th><?php endif; ?></tr></thead>
            <tbody>
            <?php foreach($rows as $a): ?>
            <tr>
                <td><div style="display:flex;align-items:center;gap:10px"><div class="user-avatar" style="width:34px;height:34px;font-size:.85rem"><?= strtoupper(substr($a['name'],0,1)) ?></div><strong><?= htmlspecialchars($a['name']) ?></strong><?php if($a['id']==$admin['id']): ?><span style="font-size:.72rem;color:#888">(Anda)</span><?php endif; ?></div></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><span style="background:<?= $a['level']==='superadmin'?'#fef3c7':($a['level']==='admin'?'#dbeafe':'#d1fae5') ?>;color:<?= $a['level']==='superadmin'?'#92400e':($a['level']==='admin'?'#1e40af':'#065f46') ?>;padding:3px 12px;border-radius:50px;font-size:.75rem;font-weight:700"><?= $level_label[$a['level']]??$a['level'] ?></span></td>
                <td style="font-size:.82rem;color:#888"><?= $a['last_login']?date('d M Y H:i',strtotime($a['last_login'])):'<em>Belum pernah</em>' ?></td>
                <td><span style="background:<?= $a['aktif']?'#c6f6d5':'#fed7d7' ?>;color:<?= $a['aktif']?'#276749':'#c53030' ?>;padding:3px 10px;border-radius:50px;font-size:.75rem"><?= $a['aktif']?'Aktif':'Nonaktif' ?></span></td>
                <?php if($admin['level']==='superadmin'): ?>
                <td><?php if($a['id']!=$admin['id']): ?><form method="POST" style="display:inline"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $a['id'] ?>"><button type="submit" style="background:<?= $a['aktif']?'#fed7d7':'#c6f6d5' ?>;color:<?= $a['aktif']?'#c53030':'#276749' ?>;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:.78rem"><?= $a['aktif']?'Nonaktifkan':'Aktifkan' ?></button></form><?php else: ?>—<?php endif; ?></td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'inc/footer.php'; ?>
