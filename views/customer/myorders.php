<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Transaksi.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Require customer login
requireCustomerLogin();

$transaksiModel = new Transaksi();
$orders = $transaksiModel->getTransaksiByCustomer(getCustomerId());
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - DistroZone</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/customer.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?= BASE_URL ?>views/customer/home.php" class="logo">
                <img src="<?= BASE_URL ?>public/images/logo.jpeg" alt="DistroZone">
            </a>
            
            <ul class="nav-menu">
                <li><a href="<?= BASE_URL ?>views/customer/home.php">HOME</a></li>
                <li><a href="<?= BASE_URL ?>views/customer/home.php#products">SHOP</a></li>
                <li><a href="<?= BASE_URL ?>views/customer/my_orders.php" class="active">MY ORDERS</a></li>
            </ul>
            
            <div class="nav-icons">
                <a href="<?= BASE_URL ?>views/customer/cart.php" class="icon-btn">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5m2-5l9 0m0 0l2 5m-2-5v5m0 0H7m10 0h2"/>
                    </svg>
                    <span class="cart-badge">0</span>
                </a>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="icon-btn">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                    </svg>
                </a>
            </div>
        </div>
    </nav>

    <!-- Flash Message -->
    <?php if ($flash = getFlashMessage()): ?>
    <div class="page-alert page-alert-<?= $flash['type'] ?>">
        <div class="container">
            <?= escapeHtml($flash['message']) ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- My Orders Section -->
    <section class="orders-section">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">MY ORDERS</h1>
                <div class="breadcrumb">
                    <a href="<?= BASE_URL ?>views/customer/home.php">Home</a>
                    <span>/</span>
                    <span>My Orders</span>
                </div>
            </div>

            <?php if (empty($orders)): ?>
            <!-- Empty Orders -->
            <div class="empty-orders">
                <svg width="120" height="120" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2>No orders yet</h2>
                <p>You haven't placed any orders</p>
                <a href="<?= BASE_URL ?>views/customer/home.php#products" class="shop-now-btn">START SHOPPING</a>
            </div>

            <?php else: ?>
            <!-- Orders List -->
            <div class="orders-list">
                <?php foreach ($orders as $order): 
                    $details = $transaksiModel->getDetailTransaksi($order['id_transaksi']);
                    $pembayaran = $transaksiModel->getPembayaran($order['id_transaksi']);
                    $pengiriman = $transaksiModel->getPengiriman($order['id_transaksi']);
                    
                    // Status badge color
                    $statusClass = [
                        'pending' => 'status-pending',
                        'verified' => 'status-verified',
                        'completed' => 'status-completed',
                        'cancelled' => 'status-cancelled'
                    ];
                    $badgeClass = $statusClass[$order['status_transaksi']] ?? 'status-pending';
                    
                    // Status text
                    $statusText = [
                        'pending' => 'Menunggu Verifikasi',
                        'verified' => 'Diverifikasi',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan'
                    ];
                ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3><?= escapeHtml($order['kode_transaksi']) ?></h3>
                            <p class="order-date"><?= date('d M Y, H:i', strtotime($order['tanggal_transaksi'])) ?></p>
                        </div>
                        <div class="order-status">
                            <span class="status-badge <?= $badgeClass ?>">
                                <?= $statusText[$order['status_transaksi']] ?>
                            </span>
                        </div>
                    </div>

                    <div class="order-items">
                        <?php foreach ($details as $detail): ?>
                        <div class="order-item">
                            <img src="<?= getFileUrl($detail['foto_kaos'], 'kaos') ?>" 
                                 alt="<?= escapeHtml($detail['merek_kaos']) ?>">
                            <div class="order-item-info">
                                <h4><?= escapeHtml($detail['merek_kaos']) ?></h4>
                                <p><?= escapeHtml($detail['warna_kaos']) ?> - <?= escapeHtml($detail['size']) ?></p>
                                <p>Qty: <?= $detail['jumlah'] ?> x Rp <?= number_format($detail['harga_jual_saat_ini'], 0, ',', '.') ?></p>
                            </div>
                            <div class="order-item-total">
                                <strong>Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></strong>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($pengiriman): ?>
                    <div class="order-shipping">
                        <p><strong>Alamat Pengiriman:</strong> <?= escapeHtml($pengiriman['alamat_pengiriman']) ?></p>
                        <p><strong>Wilayah:</strong> <?= escapeHtml($pengiriman['wilayah']) ?> | <strong>Ongkir:</strong> Rp <?= number_format($pengiriman['ongkir'], 0, ',', '.') ?></p>
                    </div>
                    <?php endif; ?>

                    <div class="order-footer">
                        <div class="order-total">
                            <span>Total:</span>
                            <strong>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></strong>
                        </div>
                        <div class="order-actions">
                            <?php if ($order['status_transaksi'] === 'pending' && empty($pembayaran['bukti_transfer'])): ?>
                            <a href="<?= BASE_URL ?>views/customer/checkout.php?step=upload&id=<?= $order['id_transaksi'] ?>" 
                               class="btn-upload">
                                Upload Bukti Transfer
                            </a>
                            <?php elseif ($order['status_transaksi'] === 'pending'): ?>
                            <span class="text-waiting">Menunggu verifikasi kasir</span>
                            <?php elseif ($order['status_transaksi'] === 'verified'): ?>
                            <span class="text-success">✓ Pembayaran terverifikasi</span>
                            <?php endif; ?>
                            
                            <button class="btn-details" onclick="toggleOrderDetails(<?= $order['id_transaksi'] ?>)">
                                Detail
                            </button>
                        </div>
                    </div>

                    <!-- Hidden Details -->
                    <div id="details-<?= $order['id_transaksi'] ?>" class="order-details-hidden" style="display: none;">
                        <div class="detail-divider"></div>
                        <h4>Detail Pembayaran:</h4>
                        <p>Metode: Transfer Bank</p>
                        <p>Bank BCA - 1234567890 - Owner DistroZone</p>
                        <?php if ($pembayaran && $pembayaran['bukti_transfer']): ?>
                        <p><strong>Bukti Transfer:</strong></p>
                        <img src="<?= getFileUrl($pembayaran['bukti_transfer'], 'bukti_transfer') ?>" 
                             alt="Bukti Transfer" 
                             class="bukti-transfer-img">
                        <?php endif; ?>
                        <?php if ($pembayaran && $pembayaran['verified_at']): ?>
                        <p class="verified-info">
                            ✓ Diverifikasi pada: <?= date('d M Y, H:i', strtotime($pembayaran['verified_at'])) ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>DISTROZONE</h3>
                    <p>Premium street fashion and lifestyle brand.</p>
                </div>
                <div class="footer-section">
                    <h4>CONTACT</h4>
                    <p><?= ALAMAT_TOKO ?></p>
                    <p>Phone: 0812-3456-7890</p>
                </div>
                <div class="footer-section">
                    <h4>HOURS</h4>
                    <p>Online: <?= JAM_BUKA_ONLINE ?> - <?= JAM_TUTUP_ONLINE ?></p>
                    <p>Offline: <?= JAM_BUKA_OFFLINE ?> - <?= JAM_TUTUP_OFFLINE ?></p>
                    <p>Closed: <?= HARI_LIBUR_OFFLINE ?></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 DistroZone. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
    <script>
        function toggleOrderDetails(orderId) {
            const details = document.getElementById('details-' + orderId);
            if (details.style.display === 'none') {
                details.style.display = 'block';
            } else {
                details.style.display = 'none';
            }
        }
    </script>
</body>
</html>