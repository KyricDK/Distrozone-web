<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Kaos.php';
require_once __DIR__ . '/../../models/Transaksi.php';
require_once __DIR__ . '/../../models/Laporan.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Require admin login
requireAdmin();

// Get dashboard data
$kaosModel = new Kaos();
$transaksiModel = new Transaksi();
$laporanModel = new Laporan();

$totalProduk = $kaosModel->getTotalProduk();
$totalStok = $kaosModel->getTotalStok();

// Get transactions this month
$startDate = date('Y-m-01');
$endDate = date('Y-m-d');
$transaksiList = $transaksiModel->getAllTransaksi($startDate, $endDate);
$totalTransaksi = count($transaksiList);

// Get pending online transactions
$transaksiPending = $transaksiModel->getTransaksiPending();
$totalPending = count($transaksiPending);

// Calculate revenue this month
$totalRevenue = 0;
foreach ($transaksiList as $t) {
    if ($t['status_transaksi'] === 'verified' || $t['status_transaksi'] === 'completed') {
        $totalRevenue += $t['total_harga'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin DistroZone</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/customer.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <img src="<?= BASE_URL ?>public/images/logo.jpeg" alt="DistroZone" class="sidebar-logo">
            <h2>ADMIN PANEL</h2>
        </div>
        
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>views/admin/dashboard.php" class="nav-item active">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
                <span>Dashboard</span>
            </a>
            
            <a href="<?= BASE_URL ?>views/admin/karyawan.php" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
                <span>Karyawan</span>
            </a>
            
            <a href="<?= BASE_URL ?>views/admin/kaos.php" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/>
                    <line x1="7" y1="7" x2="7.01" y2="7"/>
                </svg>
                <span>Produk Kaos</span>
            </a>
            
            <a href="<?= BASE_URL ?>views/admin/transaksi.php" class="nav-item">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5m2-5l9 0m0 0l2 5"/>
                </svg>
                <span>Transaksi</span>
            </a>
            
            <a href="<?= BASE_URL ?>views/admin/laporan.php" class="nav-item">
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

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <h1>Dashboard</h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <!-- Content -->
        <div class="admin-content">
            
            <!-- Flash Message -->
            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Produk</p>
                        <h3 class="stat-value"><?= $totalProduk ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-green">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Stok</p>
                        <h3 class="stat-value"><?= $totalStok ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-orange">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5m2-5l9 0m0 0l2 5"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Transaksi Bulan Ini</p>
                        <h3 class="stat-value"><?= $totalTransaksi ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Revenue Bulan Ini</p>
                        <h3 class="stat-value">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>

            <!-- Pending Transactions Alert -->
            <?php if ($totalPending > 0): ?>
            <div class="alert alert-warning">
                <strong>⚠ Perhatian!</strong> Ada <?= $totalPending ?> transaksi online menunggu verifikasi pembayaran.
                <a href="<?= BASE_URL ?>views/admin/transaksi.php?status=pending" class="alert-link">Lihat sekarang →</a>
            </div>
            <?php endif; ?>

            <!-- Recent Transactions -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Transaksi Terbaru</h2>
                    <a href="<?= BASE_URL ?>views/admin/transaksi.php" class="btn-link">Lihat Semua →</a>
                </div>
                <div class="panel-body">
                    <?php if (empty($transaksiList)): ?>
                    <p class="text-muted">Belum ada transaksi bulan ini.</p>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode Transaksi</th>
                                    <th>Customer</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $recentTransactions = array_slice($transaksiList, 0, 10);
                                foreach ($recentTransactions as $t): 
                                    $statusClass = [
                                        'pending' => 'badge-warning',
                                        'verified' => 'badge-info',
                                        'completed' => 'badge-success',
                                        'cancelled' => 'badge-danger'
                                    ];
                                    $statusText = [
                                        'pending' => 'Pending',
                                        'verified' => 'Verified',
                                        'completed' => 'Completed',
                                        'cancelled' => 'Cancelled'
                                    ];
                                ?>
                                <tr>
                                    <td><strong><?= escapeHtml($t['kode_transaksi']) ?></strong></td>
                                    <td><?= escapeHtml($t['nama_customer'] ?? 'Walk-in Customer') ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                                    <td><strong>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></strong></td>
                                    <td><span class="badge <?= $statusClass[$t['status_transaksi']] ?>"><?= $statusText[$t['status_transaksi']] ?></span></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>views/admin/transaksi_detail.php?id=<?= $t['id_transaksi'] ?>" class="btn-sm">Detail</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>