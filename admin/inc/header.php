<?php
// $admin dan $page_title harus di-set sebelum include
$level_label = $level_label ?? ['superadmin'=>'Super Admin','admin'=>'Admin','operator'=>'Operator'];

// Baca & hapus flash toast dari session
$_toast = $_SESSION['toast'] ?? null;
if ($_toast) unset($_SESSION['toast']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Admin') ?> - NusaShuttle</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <?= $extra_css ?? '' ?>
    <style>
    .toast-notif{position:fixed;top:24px;right:24px;z-index:99999;display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,.18);font-family:'Poppins',sans-serif;font-size:.9rem;font-weight:500;max-width:380px;min-width:260px;animation:toastIn .4s cubic-bezier(.4,0,.2,1);transition:opacity .4s,transform .4s}
    .toast-notif.hiding{opacity:0;transform:translateX(40px)}
    @keyframes toastIn{from{opacity:0;transform:translateX(40px)}to{opacity:1;transform:translateX(0)}}
    .toast-success{background:#fff;border-left:5px solid #38a169;color:#276749}.toast-success .toast-icon{color:#38a169}
    .toast-error{background:#fff;border-left:5px solid #e53e3e;color:#c53030}.toast-error .toast-icon{color:#e53e3e}
    .toast-warning{background:#fff;border-left:5px solid #d69e2e;color:#744210}.toast-warning .toast-icon{color:#d69e2e}
    .toast-info{background:#fff;border-left:5px solid #3182ce;color:#2b6cb0}.toast-info .toast-icon{color:#3182ce}
    .toast-icon{font-size:1.3rem;flex-shrink:0}.toast-body{flex:1}.toast-msg{display:block;line-height:1.4}
    .toast-close{background:none;border:none;cursor:pointer;color:#aaa;font-size:.9rem;padding:2px 4px;border-radius:4px;transition:color .2s;flex-shrink:0}
    .toast-close:hover{color:#555}
    .toast-notif::after{content:'';position:absolute;bottom:0;left:0;height:3px;border-radius:0 0 12px 12px;background:currentColor;opacity:.3;animation:toastProg 4s linear forwards}
    @keyframes toastProg{from{width:100%}to{width:0%}}
    @media(max-width:480px){.toast-notif{top:auto;bottom:20px;right:12px;left:12px;max-width:100%}}
    </style>
</head>
<body class="dashboard-body">

<?php if ($_toast): ?>
<div id="toastNotif" class="toast-notif toast-<?= htmlspecialchars($_toast['type']) ?>">
    <div class="toast-icon"><i class="fas <?= ['success'=>'fa-check-circle','error'=>'fa-exclamation-circle','warning'=>'fa-exclamation-triangle','info'=>'fa-info-circle'][$_toast['type']] ?? 'fa-info-circle' ?>"></i></div>
    <div class="toast-body"><span class="toast-msg"><?= htmlspecialchars($_toast['msg']) ?></span></div>
    <button class="toast-close" onclick="closeToast()"><i class="fas fa-times"></i></button>
</div>
<script>
(function(){
    var t=document.getElementById('toastNotif');
    if(!t)return;
    var tm=setTimeout(closeToast,4000);
    t.addEventListener('mouseenter',function(){clearTimeout(tm);});
    t.addEventListener('mouseleave',function(){tm=setTimeout(closeToast,2000);});
})();
function closeToast(){
    var t=document.getElementById('toastNotif');
    if(!t)return;
    t.classList.add('hiding');
    setTimeout(function(){if(t.parentNode)t.parentNode.removeChild(t);},400);
}
</script>
<?php endif; ?>