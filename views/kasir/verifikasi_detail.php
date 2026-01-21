<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Transaksi.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

requireKasirWeb();

$idTransaksi = (int) ($_GET['id'] ?? 0);
if ($idTransaksi <= 0) {
    header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
    exit;
}

$transaksiModel = new Transaksi();
$transaksi = $transaksiModel->getTransaksiById($idTransaksi);

if (!$transaksi) {
    setFlashMessage('error', 'Transaksi tidak ditemukan!');
    header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
    exit;
}

$details = $transaksiModel->getDetailTransaksi($idTransaksi);
$pembayaran = $transaksiModel->getPembayaran($idTransaksi);
$pengiriman = $transaksiModel->getPengiriman($idTransaksi);

$canVerify = $transaksi['status_transaksi'] === 'pending' && !empty($pembayaran['bukti_transfer']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Verifikasi - Kasir DistroZone</title>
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
            <h1>Detail Verifikasi</h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <div class="admin-content">
            
            <div class="breadcrumb-nav">
                <a href="<?= BASE_URL ?>views/kasir/dashboard.php">Dashboard</a>
                <span>/</span>
                <a href="<?= BASE_URL ?>views/kasir/verifikasi.php">Verifikasi</a>
                <span>/</span>
                <span><?= escapeHtml($transaksi['kode_transaksi']) ?></span>
            </div>

            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- Verification Actions -->
            <?php if ($canVerify): ?>
            <div class="alert alert-warning">
                <strong>⚠ Verifikasi Pembayaran</strong><br>
                Pastikan nominal dan bukti transfer valid sebelum menyetujui transaksi ini.
                Stok produk akan otomatis berkurang setelah verifikasi.
            </div>
            <?php endif; ?>

            <div class="detail-grid">
                <!-- Info Transaksi -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>Informasi Transaksi</h2>
                        <?php
                        $statusClass = ['pending' => 'badge-warning', 'verified' => 'badge-success', 'cancelled' => 'badge-danger'];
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
                                <th>Tanggal Order:</th>
                                <td><?= date('d F Y, H:i', strtotime($transaksi['tanggal_transaksi'])) ?> WIB</td>
                            </tr>
                            <tr>
                                <th>Customer:</th>
                                <td><strong><?= escapeHtml($transaksi['nama_customer']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><?= escapeHtml($transaksi['email']) ?></td>
                            </tr>
                            <tr>
                                <th>Telepon:</th>
                                <td><?= escapeHtml($transaksi['no_telepon']) ?></td>
                            </tr>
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

                <!-- Pengiriman -->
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
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Pembayaran & Bukti Transfer -->
                <div class="panel">
                    <div class="panel-header">
                        <h2>Pembayaran</h2>
                    </div>
                    <div class="panel-body">
                        <table class="detail-table">
                            <tr>
                                <th>Metode:</th>
                                <td>Transfer Bank</td>
                            </tr>
                            <tr>
                                <th>Total yang Harus Dibayar:</th>
                                <td><strong class="text-success">Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></strong></td>
                            </tr>
                            <tr>
                                <th>Rekening Tujuan:</th>
                                <td>
                                    <strong>Bank BCA</strong><br>
                                    1234567890<br>
                                    a.n. Owner DistroZone
                                </td>
                            </tr>
                        </table>

                        <?php if (!empty($pembayaran['bukti_transfer'])): ?>
                        <hr style="margin: 20px 0; border: none; height: 1px; background: #e0e0e0;">
                        <h4 style="margin-bottom: 15px;">Bukti Transfer:</h4>
                        <div style="text-align: center;">
                            <img src="<?= getFileUrl($pembayaran['bukti_transfer'], 'bukti_transfer') ?>" 
                                 alt="Bukti Transfer" 
                                 class="bukti-transfer-preview"
                                 style="max-width: 100%; border: 2px solid #ddd; cursor: pointer;"
                                 onclick="window.open(this.src, '_blank')">
                            <p style="margin-top: 10px; font-size: 13px; color: #666;">
                                <em>Klik gambar untuk memperbesar</em>
                            </p>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-warning" style="margin-top: 20px;">
                            <strong>⚠ Perhatian:</strong> Customer belum mengupload bukti transfer.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions">
                <a href="<?= BASE_URL ?>views/kasir/verifikasi.php" class="btn btn-secondary">← Kembali</a>
                
                <?php if ($canVerify): ?>
                <a href="<?= BASE_URL ?>controllers/TransaksiController.php?action=verifikasi&id=<?= $idTransaksi ?>" 
                   class="btn btn-primary"
                   onclick="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?\n\nSetelah verifikasi:\n- Status transaksi akan berubah menjadi VERIFIED\n- Stok produk akan otomatis berkurang\n- Customer akan menerima konfirmasi')">
                    ✓ Verifikasi Pembayaran
                </a>
                <?php elseif ($transaksi['status_transaksi'] === 'verified'): ?>
                <span class="badge badge-success" style="padding: 12px 24px; font-size: 14px;">✓ Sudah Diverifikasi</span>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>