<?php
// File: views/layouts/sidebar_kasir.php
// Sidebar untuk kasir web

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <img src="<?= BASE_URL ?>public/images/logo.jpeg" alt="DistroZone" class="sidebar-logo">
        <h2>KASIR PANEL</h2>
    </div>
    
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>views/kasir/dashboard.php" class="nav-item <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            <span>Dashboard</span>
        </a>
        
        <a href="<?= BASE_URL ?>views/kasir/verifikasi.php" class="nav-item <?= in_array($currentPage, ['verifikasi.php', 'verifikasi_detail.php']) ? 'active' : '' ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Verifikasi Pembayaran</span>
        </a>
        
        <a href="<?= BASE_URL ?>views/kasir/laporan.php" class="nav-item <?= $currentPage == 'laporan.php' ? 'active' : '' ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Laporan</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>views/customer/home.php" class="nav-item">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Ke Website</span>
        </a>
    </div>
</aside>