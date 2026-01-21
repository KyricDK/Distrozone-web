<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Require customer login
requireCustomerLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - DistroZone</title>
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
                <li><a href="<?= BASE_URL ?>views/customer/my_orders.php">MY ORDERS</a></li>
            </ul>
            
            <div class="nav-icons">
                <a href="<?= BASE_URL ?>views/customer/cart.php" class="icon-btn active">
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

    <!-- Cart Section -->
    <section class="cart-section">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">SHOPPING CART</h1>
                <div class="breadcrumb">
                    <a href="<?= BASE_URL ?>views/customer/home.php">Home</a>
                    <span>/</span>
                    <span>Cart</span>
                </div>
            </div>

            <!-- Empty Cart Message -->
            <div id="emptyCart" class="empty-cart" style="display: none;">
                <svg width="120" height="120" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5m2-5l9 0m0 0l2 5m-2-5v5m0 0H7m10 0h2"/>
                </svg>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added anything to your cart yet</p>
                <a href="<?= BASE_URL ?>views/customer/home.php#products" class="shop-now-btn">SHOP NOW</a>
            </div>

            <!-- Cart Content -->
            <div id="cartContent" class="cart-content">
                <div class="cart-items" id="cartItemsContainer">
                    <!-- Cart items will be loaded here by JavaScript -->
                </div>

                <div class="cart-summary">
                    <h2>ORDER SUMMARY</h2>
                    
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp 0</span>
                    </div>
                    
                    <div class="summary-divider"></div>
                    
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="total">Rp 0</span>
                    </div>

                    <button class="checkout-btn" onclick="proceedToCheckout()">
                        PROCEED TO CHECKOUT
                    </button>

                    <a href="<?= BASE_URL ?>views/customer/home.php#products" class="continue-shopping">
                        ← Continue Shopping
                    </a>
                </div>
            </div>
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
        function loadCart() {
            const cart = window.DistroZone.cart();
            const cartItemsContainer = document.getElementById('cartItemsContainer');
            const emptyCart = document.getElementById('emptyCart');
            const cartContent = document.getElementById('cartContent');

            if (cart.length === 0) {
                emptyCart.style.display = 'flex';
                cartContent.style.display = 'none';
                return;
            }

            emptyCart.style.display = 'none';
            cartContent.style.display = 'grid';

            let html = '';
            let subtotal = 0;

            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;

                html += `
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="${item.image}" alt="${item.name}">
                        </div>
                        <div class="cart-item-details">
                            <h3>${item.name}</h3>
                            <p class="cart-item-meta">Size: ${item.size}</p>
                            <p class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</p>
                        </div>
                        <div class="cart-item-quantity">
                            <button class="qty-btn" onclick="updateQuantity(${item.id}, '${item.size}', ${item.quantity - 1})">−</button>
                            <span>${item.quantity}</span>
                            <button class="qty-btn" onclick="updateQuantity(${item.id}, '${item.size}', ${item.quantity + 1})">+</button>
                        </div>
                        <div class="cart-item-total">
                            <p>Rp ${itemTotal.toLocaleString('id-ID')}</p>
                        </div>
                        <button class="cart-item-remove" onclick="removeItem(${item.id}, '${item.size}')">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                `;
            });

            cartItemsContainer.innerHTML = html;
            document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('total').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        }

        function updateQuantity(id, size, newQty) {
            if (newQty <= 0) {
                removeItem(id, size);
                return;
            }
            window.DistroZone.updateCartQuantity(id, size, newQty);
            loadCart();
        }

        function removeItem(id, size) {
            if (confirm('Remove this item from cart?')) {
                window.DistroZone.removeFromCart(id, size);
                loadCart();
            }
        }

        function proceedToCheckout() {
            const cart = window.DistroZone.cart();
            if (cart.length === 0) {
                window.DistroZone.showNotification('Your cart is empty!', 'error');
                return;
            }
            window.location.href = '<?= BASE_URL ?>views/customer/checkout.php';
        }

        // Load cart on page load
        document.addEventListener('DOMContentLoaded', loadCart);
    </script>
</body>
</html>