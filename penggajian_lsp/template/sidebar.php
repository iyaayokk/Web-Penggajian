<?php
$current_script = $_SERVER['SCRIPT_NAME'];
?>
<div class="sidebar">
    <div class="sidebar-menu-header">
        MENU UTAMA
    </div>

    <a href="<?= BASE_URL; ?>pages/dashboard.php" class="<?= (strpos($current_script, 'dashboard.php') !== false) ? 'active' : ''; ?>">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>

    <a href="<?= BASE_URL; ?>pages/pegawai/index.php" class="<?= (strpos($current_script, '/pegawai/') !== false) ? 'active' : ''; ?>">
        <i class="bi bi-people-fill"></i>
        <span>Data Pegawai</span>
    </a>

    <a href="<?= BASE_URL; ?>pages/jabatan/index.php" class="<?= (strpos($current_script, '/jabatan/') !== false) ? 'active' : ''; ?>">
        <i class="bi bi-person-badge-fill"></i>
        <span>Data Jabatan</span>
    </a>

    <a href="<?= BASE_URL; ?>pages/penggajian/index.php" class="<?= (strpos($current_script, '/penggajian/') !== false) ? 'active' : ''; ?>">
        <i class="bi bi-cash-stack"></i>
        <span>Data Penggajian</span>
    </a>

    <a href="<?= BASE_URL; ?>pages/laporan/index.php" class="<?= (strpos($current_script, '/laporan/') !== false) ? 'active' : ''; ?>">
        <i class="bi bi-file-earmark-bar-graph-fill"></i>
        <span>Laporan Gaji</span>
    </a>

    <div class="sidebar-menu-header mt-4">
        AKUN
    </div>

    <a href="<?= BASE_URL; ?>auth/logout.php" class="logout-link">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
</div>