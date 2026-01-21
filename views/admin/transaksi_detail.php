<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Transaksi.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

requireAdmin();

$idTransaksi = (int) ($_GET['id'] ?? 0);
if ($idTransaksi <= 0) {
    header('Location: ' . BASE_URL . 'views/admin/transaksi.php');
    exit;
}

$transaksiModel = new Transaksi();
$transaksi = $transaksiModel->getTransaksiById($idTransaksi);

if (!$transaksi) {
    setFlashMessage('error', 'Transaksi tidak ditemukan!');
    header('Location: ' . BASE_URL . 'views/admin/transaksi.php');
    exit;
}

$details = $transaksiModel->getDetailTransaksi($idTransaksi);
$pembayaran = $transaksiModel->getPembayaran($idTransaksi);
$pengiriman = $transaksiModel->getPengiriman($idTransaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - Admin DistroZone</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/customer.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <?php include __DIR__ . '/../layouts/admin_sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <h1>Detail Transaksi</h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <div class="admin-content">
            
            <div class="breadcrumb-nav">
                <a href="<?= BASE_URL ?>views/admin/dashboard.php">Dashboard</a>
                <span>/</span>
                <a href="<?= BASE_URL ?>views/admin/transaksi.php">Transaksi</a>
                <span>/</span>
                <span><?= escapeHtml($transaksi['kode_transaksi']) ?></span>
            </div>

            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <div class="detail-grid">
                <!-- Info Transaksi -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>Informasi Transaksi</h2>
                        <?php
                        $statusClass = ['pending' => 'badge-warning', 'verified' => 'badge-info', 'completed' => 'badge-success', 'cancelled' => 'badge-danger'];
                        ?>
                        <span class="badge <?= $statusClass[$transaksi['status_transaksi']] ?>"><?= ucfirst($transaksi['status_transaksi']) ?></span>
                    </div>
                    <div class="panel-body">
                        <table class="detail-table">
                            <tr>
                                <th>Kode Transaksi:</th>
                                <td><strong><?= escapeHtml($transaksi['kode_transaksi']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Tanggal:</th>
                                <td><?= date('d F Y, H:i', strtotime($transaksi['tanggal_transaksi'])) ?> WIB</td>
                            </tr>
                            <tr>
                                <th>Jenis:</th>
                                <td><span class="badge <?= $transaksi['jenis_transaksi'] == 'online' ? 'badge-info' : 'badge-secondary' ?>"><?= ucfirst($transaksi['jenis_transaksi']) ?></span></td>
                            </tr>
                            <tr>
                                <th>Customer:</th>
                                <td><?= escapeHtml($transaksi['nama_customer'] ?? 'Walk-in Customer') ?></td>
                            </tr>
                            <?php if ($transaksi['email']): ?>
                            <tr>
                                <th>Email:</th>
                                <td><?= escapeHtml($transaksi['email']) ?></td>
                            </tr>
                            <tr>
                                <th>Telepon:</th>
                                <td><?= escapeHtml($transaksi['no_telepon']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if ($transaksi['nama_kasir']): ?>
                            <tr>
                                <th>Kasir:</th>
                                <td><?= escapeHtml($transaksi['nama_kasir']) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <!-- Detail Items -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>Detail Produk</h2>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($details as $d): ?>
                                    <tr>
                                        <td>
                                            <strong><?= escapeHtml($d['merek_kaos']) ?></strong><br>
                                            <small><?= escapeHtml($d['warna_kaos']) ?> - <?= escapeHtml($d['size']) ?></small>
                                        </td>
                                        <td>Rp <?= number_format($d['harga_jual_saat_ini'], 0, ',', '.') ?></td>
                                        <td><?= $d['jumlah'] ?></td>
                                        <td><strong>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <?php if ($pengiriman): ?>
                                    <tr>
                                        <td colspan="3" class="text-right"><strong>Ongkir (<?= escapeHtml($pengiriman['wilayah']) ?>):</strong></td>
                                        <td><strong>Rp <?= number_format($pengiriman['ongkir'], 0, ',', '.') ?></strong></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr class="total-row">
                                        <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
                                        <td><strong>Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pengiriman (if online) -->
                <?php if ($pengiriman): ?>
                <div class="panel">
                    <div class="panel-header">
                        <h2>Pengiriman</h2>
                    </div>
                    <div class="panel-body">
                        <table class="detail-table">
                            <tr>
                                <th>Alamat:</th>
                                <td><?= nl2br(escapeHtml($pengiriman['alamat_pengiriman'])) ?></td>
                            </tr>
                            <tr>
                                <th>Wilayah:</th>
                                <td><?= escapeHtml($pengiriman['wilayah']) ?></td>
                            </tr>
                            <tr>
                                <th>Berat:</th>
                                <td><?= $pengiriman['berat_kg'] ?> kg</td>
                            </tr>
                            <tr>
                                <th>Ongkir:</th>
                                <td>Rp <?= number_format($pengiriman['ongkir'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td><?= escapeHtml($pengiriman['status_pengiriman']) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Pembayaran -->
                <?php if ($pembayaran): ?>
                <div class="panel">
                    <div class="panel-header">
                        <h2>Pembayaran</h2>
                    </div>
                    <div class="panel-body">
                        <table class="detail-table">
                            <tr>
                                <th>Metode:</th>
                                <td><?= escapeHtml($pembayaran['metode_pembayaran']) ?></td>
                            </tr>
                            <tr>
                                <th>Jumlah:</th>
                                <td>Rp <?= number_format($pembayaran['jumlah_bayar'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <th>Tanggal Bayar:</th>
                                <td><?= date('d F Y, H:i', strtotime($pembayaran['tanggal_bayar'])) ?> WIB</td>
                            </tr>
                            <?php if ($pembayaran['bukti_transfer']): ?>
                            <tr>
                                <th>Bukti Transfer:</th>
                                <td>
                                    <img src="<?= getFileUrl($pembayaran['bukti_transfer'], 'bukti_transfer') ?>" 
                                         alt="Bukti Transfer" class="bukti-transfer-preview">
                                </td>
                            </tr>
                            <?php endif; ?>
                            <?php if ($pembayaran['verified_at']): ?>
                            <tr>
                                <th>Diverifikasi:</th>
                                <td>
                                    <?= date('d F Y, H:i', strtotime($pembayaran['verified_at'])) ?> WIB<br>
                                    <small>oleh: <?= escapeHtml($pembayaran['nama_kasir']) ?></small>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <a href="<?= BASE_URL ?>views/admin/transaksi.php" class="btn btn-secondary">← Kembali</a>
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>