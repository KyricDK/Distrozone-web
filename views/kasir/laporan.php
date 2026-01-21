<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Laporan.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

requireKasirWeb();

$laporanModel = new Laporan();
$idUser = getUserId();

$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-d');

$laporan = $laporanModel->getLaporanKasir($idUser, $startDate, $endDate);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Kasir DistroZone</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/customer.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <?php include __DIR__ . '/../layouts/sidebar_kasir.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <h1>Laporan Kasir</h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <div class="admin-content">
            
            <!-- Period Selector -->
            <div class="panel">
                <div class="panel-body">
                    <form method="GET" class="filter-form">
                        <div class="filter-row">
                            <div class="filter-col">
                                <label>Tanggal Mulai:</label>
                                <input type="date" name="start_date" value="<?= $startDate ?>" required>
                            </div>
                            <div class="filter-col">
                                <label>Tanggal Akhir:</label>
                                <input type="date" name="end_date" value="<?= $endDate ?>" required>
                            </div>
                            <div class="filter-col">
                                <button type="submit" class="btn btn-primary">Tampilkan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <h3 class="period-title">Periode: <?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?></h3>

            <!-- Summary Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-content">
                        <p class="stat-label">Transaksi Diverifikasi</p>
                        <h3 class="stat-value"><?= $laporan['jumlah_transaksi'] ?? 0 ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <p class="stat-label">Total Penjualan</p>
                        <h3 class="stat-value">Rp <?= number_format($laporan['total_penjualan'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <p class="stat-label">Total HPP</p>
                        <h3 class="stat-value">Rp <?= number_format($laporan['total_hpp'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <p class="stat-label">Laba Kotor</p>
                        <h3 class="stat-value text-success">Rp <?= number_format($laporan['laba_kotor'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>

            <!-- Detail Laporan -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Ringkasan Laporan</h2>
                </div>
                <div class="panel-body">
                    <table class="detail-table">
                        <tr>
                            <th width="50%">Keterangan</th>
                            <th class="text-right">Jumlah (Rp)</th>
                        </tr>
                        <tr>
                            <td><strong>Jumlah Transaksi yang Diverifikasi</strong></td>
                            <td class="text-right"><?= $laporan['jumlah_transaksi'] ?? 0 ?> transaksi</td>
                        </tr>
                        <tr><td colspan="2" class="divider"></td></tr>
                        
                        <tr>
                            <td><strong>Total Pendapatan</strong></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="pl-3">Penjualan Online</td>
                            <td class="text-right">Rp <?= number_format($laporan['total_penjualan'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                        <tr class="subtotal-row">
                            <td><strong>Total Pendapatan</strong></td>
                            <td class="text-right"><strong>Rp <?= number_format($laporan['total_penjualan'] ?? 0, 0, ',', '.') ?></strong></td>
                        </tr>
                        <tr><td colspan="2" class="divider"></td></tr>
                        
                        <tr>
                            <td><strong>Harga Pokok Penjualan (HPP)</strong></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="pl-3">HPP</td>
                            <td class="text-right">Rp <?= number_format($laporan['total_hpp'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                        <tr class="subtotal-row">
                            <td><strong>Total HPP</strong></td>
                            <td class="text-right"><strong>Rp <?= number_format($laporan['total_hpp'] ?? 0, 0, ',', '.') ?></strong></td>
                        </tr>
                        <tr><td colspan="2" class="divider"></td></tr>

                        <tr class="total-row success">
                            <td><strong>LABA KOTOR</strong></td>
                            <td class="text-right"><strong>Rp <?= number_format($laporan['laba_kotor'] ?? 0, 0, ',', '.') ?></strong></td>
                        </tr>
                    </table>

                    <div class="margin-info">
                        <p><strong>Margin Keuntungan:</strong> 
                        <?php 
                        $totalPenjualan = $laporan['total_penjualan'] ?? 0;
                        $labaKotor = $laporan['laba_kotor'] ?? 0;
                        $margin = $totalPenjualan > 0 ? ($labaKotor / $totalPenjualan) * 100 : 0;
                        echo number_format($margin, 2);
                        ?>%</p>
                    </div>
                </div>
            </div>

            <!-- Info -->
            <div class="alert alert-info">
                <strong>ℹ Catatan:</strong> Laporan ini hanya menampilkan transaksi online yang telah Anda verifikasi pada periode yang dipilih. 
                Untuk melihat laporan keseluruhan toko, hubungi Admin.
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>