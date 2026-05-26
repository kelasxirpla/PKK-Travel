<?php
session_start();

// Tentukan redirect berdasarkan siapa yang logout
$redirect = 'index.php';
if (isset($_SESSION['admin'])) {
    $redirect = 'login.php';
}

// Hapus semua session
session_unset();
session_destroy();

header('Location: ' . $redirect);
exit;
?>
