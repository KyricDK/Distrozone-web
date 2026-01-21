<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Transaksi.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

requireKasirWeb();

$transaksiModel = new Transaksi();
$transaksiPending = $transaksiModel->getTransaksiPending();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Kasir DistroZone</title>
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
            <h1>Verifikasi Pembayaran</h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <div class="admin-content">
            
            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <div class="panel">
                <div class="panel-header">
                    <h2>Transaksi Pending Verifikasi (<?= count($transaksiPending) ?>)</h2>
                </div>
                <div class="panel-body">
                    <?php if (empty($transaksiPending)): ?>
                    <div class="empty-state">
                        <svg width="80" height="80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p>Semua transaksi sudah diverifikasi! 🎉</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Tanggal Order</th>
                                    <th>Total</th>
                                    <th>Bukti Transfer</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transaksiPending as $t): 
                                    $pembayaran = $transaksiModel->getPembayaran($t['id_transaksi']);
                                    $hasBukti = !empty($pembayaran['bukti_transfer']);
                                ?>
                                <tr>
                                    <td><strong><?= escapeHtml($t['kode_transaksi']) ?></strong></td>
                                    <td><?= escapeHtml($t['nama_customer']) ?></td>
                                    <td><?= escapeHtml($t['email']) ?></td>
                                    <td><?= escapeHtml($t['no_telepon']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                                    <td><strong>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></strong></td>
                                    <td>
                                        <?php if ($hasBukti): ?>
                                            <span class="badge badge-success">✓ Uploaded</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Belum Upload</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>views/kasir/verifikasi_detail.php?id=<?= $t['id_transaksi'] ?>" 
                                           class="btn-sm <?= $hasBukti ? 'btn-primary' : '' ?>">
                                            <?= $hasBukti ? 'Verifikasi' : 'Detail' ?>
                                        </a>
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
            <div class="alert alert-info">
                <strong>ℹ Info:</strong> Transaksi akan muncul di list ini setelah customer upload bukti transfer. 
                Pastikan untuk memverifikasi nominal dan keabsahan bukti transfer sebelum menyetujui transaksi.
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>