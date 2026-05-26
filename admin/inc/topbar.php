<?php $level_label = $level_label ?? ['superadmin'=>'Super Admin','admin'=>'Admin','operator'=>'Operator']; ?>
<div class="dashboard-main">
    <header class="dashboard-header">
        <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <div class="dashboard-header-right">
            <div class="user-menu">
                <div class="user-avatar"><?= strtoupper(substr($admin['name'],0,1)) ?></div>
                <div class="user-info">
                    <span class="user-name"><?= htmlspecialchars($admin['name']) ?></span>
                    <span class="user-role"><?= $level_label[$admin['level']] ?? 'Admin' ?></span>
                </div>
            </div>
            <a href="../index.php" class="btn btn-outline-dark btn-sm" target="_blank">
                <i class="fas fa-external-link-alt"></i> Lihat Website
            </a>
        </div>
    </header>
    <div class="dashboard-content">
