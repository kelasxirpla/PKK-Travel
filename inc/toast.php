
<?php
/**
 * inc/toast.php — Komponen notifikasi toast
 * Include di halaman manapun yang perlu menampilkan notifikasi.
 * Otomatis membaca dan menghapus $_SESSION['toast'].
 *
 * Format session:
 *   $_SESSION['toast'] = ['type' => 'success|error|info|warning', 'msg' => 'Pesan...'];
 */
if (!isset($_SESSION)) session_start();

$_toast = $_SESSION['toast'] ?? null;
if ($_toast) unset($_SESSION['toast']); // hapus setelah dibaca
?>
<?php if ($_toast): ?>
<!-- TOAST NOTIFICATION -->
<div id="toastNotif" class="toast-notif toast-<?= htmlspecialchars($_toast['type']) ?>">
    <div class="toast-icon">
        <?php
        $icons = [
            'success' => 'fa-check-circle',
            'error'   => 'fa-exclamation-circle',
            'warning' => 'fa-exclamation-triangle',
            'info'    => 'fa-info-circle',
        ];
        $icon = $icons[$_toast['type']] ?? 'fa-info-circle';
        ?>
        <i class="fas <?= $icon ?>"></i>
    </div>
    <div class="toast-body">
        <span class="toast-msg"><?= htmlspecialchars($_toast['msg']) ?></span>
    </div>
    <button class="toast-close" onclick="closeToast()">
        <i class="fas fa-times"></i>
    </button>
</div>

<style>
.toast-notif {
    position: fixed;
    top: 24px;
    right: 24px;
    z-index: 99999;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
    font-family: 'Poppins', sans-serif;
    font-size: 0.9rem;
    font-weight: 500;
    max-width: 380px;
    min-width: 260px;
    animation: toastIn 0.4s cubic-bezier(.4,0,.2,1);
    transition: opacity 0.4s, transform 0.4s;
}
.toast-notif.hiding {
    opacity: 0;
    transform: translateX(40px);
}
@keyframes toastIn {
    from { opacity: 0; transform: translateX(40px); }
    to   { opacity: 1; transform: translateX(0); }
}
/* Warna per tipe */
.toast-success { background: #fff; border-left: 5px solid #38a169; color: #276749; }
.toast-success .toast-icon { color: #38a169; }
.toast-error   { background: #fff; border-left: 5px solid #e53e3e; color: #c53030; }
.toast-error   .toast-icon { color: #e53e3e; }
.toast-warning { background: #fff; border-left: 5px solid #d69e2e; color: #744210; }
.toast-warning .toast-icon { color: #d69e2e; }
.toast-info    { background: #fff; border-left: 5px solid #3182ce; color: #2b6cb0; }
.toast-info    .toast-icon { color: #3182ce; }

.toast-icon { font-size: 1.3rem; flex-shrink: 0; }
.toast-body { flex: 1; }
.toast-msg  { display: block; line-height: 1.4; }
.toast-close {
    background: none; border: none; cursor: pointer;
    color: #aaa; font-size: 0.9rem; padding: 2px 4px;
    border-radius: 4px; transition: color 0.2s;
    flex-shrink: 0;
}
.toast-close:hover { color: #555; }

/* Progress bar */
.toast-notif::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    height: 3px;
    border-radius: 0 0 12px 12px;
    background: currentColor;
    opacity: 0.3;
    animation: toastProgress 4s linear forwards;
}
@keyframes toastProgress {
    from { width: 100%; }
    to   { width: 0%; }
}

@media (max-width: 480px) {
    .toast-notif {
        top: auto;
        bottom: 20px;
        right: 12px;
        left: 12px;
        max-width: 100%;
    }
}
</style>

<script>
(function() {
    var toast = document.getElementById('toastNotif');
    if (!toast) return;

    // Auto-close setelah 4 detik
    var timer = setTimeout(function() { closeToast(); }, 4000);

    // Pause timer saat hover
    toast.addEventListener('mouseenter', function() { clearTimeout(timer); });
    toast.addEventListener('mouseleave', function() {
        timer = setTimeout(function() { closeToast(); }, 2000);
    });
})();

function closeToast() {
    var toast = document.getElementById('toastNotif');
    if (!toast) return;
    toast.classList.add('hiding');
    setTimeout(function() {
        if (toast.parentNode) toast.parentNode.removeChild(toast);
    }, 400);
}
</script>
<?php endif; ?>
