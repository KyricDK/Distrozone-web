<?php
// File: views/layouts/admin_sidebar.php
// Sidebar yang akan di-include di semua halaman admin

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <img src="<?= BASE_URL ?>public/images/logo.jpeg" alt="DistroZone" class="sidebar-logo">
        <h2>ADMIN PANEL</h2>
    </div>
    
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>views/admin/dashboard.php" class="nav-item <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            <span>Dashboard</span>
        </a>
        
        <a href="<?= BASE_URL ?>views/admin/karyawan.php" class="nav-item <?= in_array($currentPage, ['karyawan.php', 'karyawan_form.php']) ? 'active' : '' ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
            </svg>
            <span>Karyawan</span>
        </a>
        
        <a href="<?= BASE_URL ?>views/admin/kaos.php" class="nav-item <?= in_array($currentPage, ['kaos.php', 'kaos_form.php']) ? 'active' : '' ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/>
                <line x1="7" y1="7" x2="7.01" y2="7"/>
            </svg>
            <span>Produk Kaos</span>
        </a>
        
        <a href="<?= BASE_URL ?>views/admin/transaksi.php" class="nav-item <?= in_array($currentPage, ['transaksi.php', 'transaksi_detail.php']) ? 'active' : '' ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5m2-5l9 0m0 0l2 5"/>
            </svg>
            <span>Transaksi</span>
        </a>
        
        <a href="<?= BASE_URL ?>views/admin/laporan.php" class="nav-item <?= $currentPage == 'laporan.php' ? 'active' : '' ?>">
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