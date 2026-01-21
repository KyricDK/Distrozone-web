<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Transaksi.php';
require_once __DIR__ . '/../../models/Laporan.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Require kasir web login
requireKasirWeb();

$transaksiModel = new Transaksi();
$laporanModel = new Laporan();

// Get pending transactions
$transaksiPending = $transaksiModel->getTransaksiPending();
$totalPending = count($transaksiPending);

// Get kasir's stats this month
$idUser = getUserId();
$startDate = date('Y-m-01');
$endDate = date('Y-m-d');
$laporanKasir = $laporanModel->getLaporanKasir($idUser, $startDate, $endDate);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kasir DistroZone</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/customer.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <!-- Sidebar -->
    <?php include __DIR__ . '/../layouts/sidebar_kasir.php'; ?>

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <h1>Dashboard Kasir</h1>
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
                    <div class="stat-icon stat-icon-orange">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Pending Verifikasi</p>
                        <h3 class="stat-value"><?= $totalPending ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-green">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Terverifikasi Bulan Ini</p>
                        <h3 class="stat-value"><?= $laporanKasir['jumlah_transaksi'] ?? 0 ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Nilai Bulan Ini</p>
                        <h3 class="stat-value">Rp <?= number_format($laporanKasir['total_penjualan'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>

            <!-- Pending Alert -->
            <?php if ($totalPending > 0): ?>
            <div class="alert alert-warning">
                <strong>⚠ Perhatian!</strong> Ada <?= $totalPending ?> transaksi online menunggu verifikasi pembayaran.
                <a href="<?= BASE_URL ?>views/kasir/verifikasi.php" class="alert-link">Verifikasi sekarang →</a>
            </div>
            <?php endif; ?>

            <!-- Pending Transactions -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Transaksi Menunggu Verifikasi</h2>
                    <a href="<?= BASE_URL ?>views/kasir/verifikasi.php" class="btn-link">Lihat Semua →</a>
                </div>
                <div class="panel-body">
                    <?php if (empty($transaksiPending)): ?>
                    <p class="text-muted">Tidak ada transaksi yang perlu diverifikasi saat ini.</p>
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
                                $recentPending = array_slice($transaksiPending, 0, 10);
                                foreach ($recentPending as $t): 
                                ?>
                                <tr>
                                    <td><strong><?= escapeHtml($t['kode_transaksi']) ?></strong></td>
                                    <td><?= escapeHtml($t['nama_customer']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                                    <td><strong>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></strong></td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>views/kasir/verifikasi_detail.php?id=<?= $t['id_transaksi'] ?>" class="btn-sm">Verifikasi</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Info Box -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Informasi</h2>
                </div>
                <div class="panel-body">
                    <h4>Tugas Kasir Web:</h4>
                    <ul style="padding-left: 20px; line-height: 1.8;">
                        <li>Verifikasi bukti transfer dari customer yang melakukan pembelian online</li>
                        <li>Pastikan nominal pembayaran sesuai dengan total transaksi</li>
                        <li>Setelah verifikasi, stok produk akan otomatis berkurang</li>
                        <li>Customer akan menerima konfirmasi melalui halaman My Orders</li>
                        <li>Lihat laporan transaksi yang telah Anda verifikasi di menu Laporan</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>