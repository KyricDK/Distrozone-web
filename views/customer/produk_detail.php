<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Kaos.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Get product ID
$idKaos = (int) ($_GET['id'] ?? 0);

if ($idKaos <= 0) {
    header('Location: ' . BASE_URL . 'views/customer/home.php');
    exit;
}

// Get product data
$kaosModel = new Kaos();
$product = $kaosModel->getKaosById($idKaos);

if (!$product) {
    header('Location: ' . BASE_URL . 'views/customer/home.php');
    exit;
}

// Get related products (same brand)
$relatedProducts = $kaosModel->cariKaos($product['merek_kaos']);
$relatedProducts = array_filter($relatedProducts, function($p) use ($idKaos) {
    return $p['id_kaos'] != $idKaos && $p['stok_kaos'] > 0;
});
$relatedProducts = array_slice($relatedProducts, 0, 4);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($product['merek_kaos']) ?> - DistroZone</title>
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

    <!-- Product Detail Section -->
    <section class="product-detail">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="<?= BASE_URL ?>views/customer/home.php">Home</a>
                <span>/</span>
                <a href="<?= BASE_URL ?>views/customer/home.php#products">Shop</a>
                <span>/</span>
                <span><?= escapeHtml($product['merek_kaos']) ?></span>
            </div>

            <!-- Product Main -->
            <div class="product-main">
                <!-- Product Image -->
                <div class="product-main-image">
                    <img src="<?= getFileUrl($product['foto_kaos'], 'kaos') ?>" 
                         alt="<?= escapeHtml($product['merek_kaos']) ?>"
                         id="mainProductImage">
                </div>

                <!-- Product Info -->
                <div class="product-main-info">
                    <h1 class="product-title"><?= escapeHtml($product['merek_kaos']) ?></h1>
                    <p class="product-meta"><?= escapeHtml($product['type_kaos']) ?> | <?= escapeHtml($product['warna_kaos']) ?></p>
                    
                    <div class="product-price-section">
                        <span class="product-price-large">Rp <?= number_format($product['harga_jual'], 0, ',', '.') ?></span>
                    </div>

                    <div class="product-divider"></div>

                    <!-- Size Selection -->
                    <div class="product-option">
                        <label>Size: <strong id="selectedSize"><?= escapeHtml($product['size']) ?></strong></label>
                        <div class="size-options">
                            <button class="size-btn active" data-size="<?= escapeHtml($product['size']) ?>">
                                <?= escapeHtml($product['size']) ?>
                            </button>
                        </div>
                    </div>

                    <!-- Stock Info -->
                    <div class="product-stock">
                        <?php if ($product['stok_kaos'] > 0): ?>
                            <span class="stock-available">✓ Stok tersedia: <?= $product['stok_kaos'] ?> pcs</span>
                        <?php else: ?>
                            <span class="stock-empty">✗ Stok habis</span>
                        <?php endif; ?>
                    </div>

                    <!-- Quantity -->
                    <div class="product-quantity">
                        <label>Quantity:</label>
                        <div class="quantity-control">
                            <button type="button" class="qty-btn" onclick="decreaseQty()">−</button>
                            <input type="number" id="quantity" value="1" min="1" max="<?= $product['stok_kaos'] ?>" readonly>
                            <button type="button" class="qty-btn" onclick="increaseQty()">+</button>
                        </div>
                    </div>

                    <!-- Add to Cart Button -->
                    <?php if ($product['stok_kaos'] > 0): ?>
                        <?php if (isCustomerLoggedIn()): ?>
                            <button class="add-to-cart-btn" onclick="addToCartFromDetail()">
                                ADD TO CART
                            </button>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>views/auth/login.php" class="add-to-cart-btn">
                                LOGIN TO BUY
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="add-to-cart-btn" disabled>
                            OUT OF STOCK
                        </button>
                    <?php endif; ?>

                    <!-- Product Description -->
                    <div class="product-divider"></div>
                    <div class="product-description">
                        <h3>Product Details</h3>
                        <ul>
                            <li>Brand: <?= escapeHtml($product['merek_kaos']) ?></li>
                            <li>Type: <?= escapeHtml($product['type_kaos']) ?></li>
                            <li>Color: <?= escapeHtml($product['warna_kaos']) ?></li>
                            <li>Size: <?= escapeHtml($product['size']) ?></li>
                            <li>Material: 100% Cotton</li>
                            <li>Premium Quality Fabric</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (count($relatedProducts) > 0): ?>
            <div class="related-products">
                <h2 class="section-title">RELATED PRODUCTS</h2>
                <div class="product-grid">
                    <?php foreach ($relatedProducts as $related): ?>
                    <div class="product-card">
                        <a href="<?= BASE_URL ?>views/customer/produk_detail.php?id=<?= $related['id_kaos'] ?>" class="product-link">
                            <div class="product-image">
                                <img src="<?= getFileUrl($related['foto_kaos'], 'kaos') ?>" 
                                     alt="<?= escapeHtml($related['merek_kaos']) ?>">
                                <div class="product-overlay">
                                    <span class="view-details">VIEW DETAILS</span>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?= escapeHtml($related['merek_kaos']) ?></h3>
                                <p class="product-desc"><?= escapeHtml($related['warna_kaos']) ?> - <?= escapeHtml($related['size']) ?></p>
                                <div class="product-footer">
                                    <span class="product-price">Rp <?= number_format($related['harga_jual'], 0, ',', '.') ?></span>
                                    <span class="product-stock">Stock: <?= $related['stok_kaos'] ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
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
        const productData = {
            id: <?= $product['id_kaos'] ?>,
            name: '<?= escapeHtml($product['merek_kaos']) ?>',
            price: <?= $product['harga_jual'] ?>,
            image: '<?= getFileUrl($product['foto_kaos'], 'kaos') ?>',
            size: '<?= escapeHtml($product['size']) ?>',
            maxStock: <?= $product['stok_kaos'] ?>
        };

        function increaseQty() {
            const qtyInput = document.getElementById('quantity');
            const currentQty = parseInt(qtyInput.value);
            if (currentQty < productData.maxStock) {
                qtyInput.value = currentQty + 1;
            }
        }

        function decreaseQty() {
            const qtyInput = document.getElementById('quantity');
            const currentQty = parseInt(qtyInput.value);
            if (currentQty > 1) {
                qtyInput.value = currentQty - 1;
            }
        }

        function addToCartFromDetail() {
            const quantity = parseInt(document.getElementById('quantity').value);
            
            for (let i = 0; i < quantity; i++) {
                window.DistroZone.addToCart(
                    productData.id,
                    productData.name,
                    productData.price,
                    productData.image,
                    productData.size
                );
            }
            
            // Redirect to cart
            window.location.href = '<?= BASE_URL ?>views/customer/cart.php';
        }
    </script>
</body>
</html>