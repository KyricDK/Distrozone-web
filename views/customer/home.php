<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Kaos.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

$kaosModel = new Kaos();
$products = $kaosModel->getKaosAvailable();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DistroZone - Premium Distro T-Shirts</title>
    <link rel="stylesheet" href="http://localhost/DistroZoneWeb/public/css/customer.css">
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
                <li><a href="<?= BASE_URL ?>views/customer/home.php" class="active">HOME</a></li>
                <li><a href="#products">SHOP</a></li>
                <li class="dropdown">
                    <a href="#" class="dropbtn">COLLECTIONS ▾</a>
                    <div class="dropdown-content">
                        <a href="#products">All Products</a>
                        <a href="#products">Lengan Pendek</a>
                        <a href="#products">Lengan Panjang</a>
                    </div>
                </li>
                <?php if (isCustomerLoggedIn()): ?>
                    <li><a href="<?= BASE_URL ?>views/customer/my_orders.php">MY ORDERS</a></li>
                <?php endif; ?>
            </ul>
            
            <div class="nav-icons">
                <?php if (isCustomerLoggedIn()): ?>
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
                <?php else: ?>
                    <a href="<?= BASE_URL ?>views/auth/login.php" class="login-btn">LOGIN</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">DISTRO<br>ZONE</h1>
                <p class="hero-subtitle">Premium Street Fashion</p>
            </div>
            <div class="hero-image">
                <div class="hero-overlay"></div>
            </div>
        </div>
        <a href="#products" class="scroll-down">
            <span>EXPLORE</span>
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </a>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">LATEST COLLECTION</h2>
                <p class="section-subtitle">Discover our newest arrivals</p>
            </div>

            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="<?= BASE_URL ?>views/customer/produk_detail.php?id=<?= $product['id_kaos'] ?>" class="product-link">
                        <div class="product-image">
                            <img src="<?= getFileUrl($product['foto_kaos'], 'kaos') ?>" 
                                 alt="<?= escapeHtml($product['merek_kaos']) ?>">
                            <div class="product-overlay">
                                <span class="view-details">VIEW DETAILS</span>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?= escapeHtml($product['merek_kaos']) ?></h3>
                            <p class="product-desc"><?= escapeHtml($product['warna_kaos']) ?> - <?= escapeHtml($product['size']) ?></p>
                            <div class="product-footer">
                                <span class="product-price">Rp <?= number_format($product['harga_jual'], 0, ',', '.') ?></span>
                                <span class="product-stock">Stock: <?= $product['stok_kaos'] ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Float Button -->
    <a href="https://wa.me/6281234567890?text=Halo%20DistroZone" 
       class="whatsapp-float" 
       target="_blank">
        <span class="wa-text">Chat Us Here..</span>
        <svg class="wa-icon" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
        <span class="wa-badge">1</span>
    </a>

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
</body>
</html>