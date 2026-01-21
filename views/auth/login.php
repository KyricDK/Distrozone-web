<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Redirect jika sudah login
if (isCustomerLoggedIn()) {
    header('Location: ' . BASE_URL . 'views/customer/home.php');
    exit;
}

if (isUserLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . BASE_URL . 'views/admin/dashboard.php');
    } else if (isKasirWeb()) {
        header('Location: ' . BASE_URL . 'views/kasir/dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DistroZone</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/customer.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/auth.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Auth Container -->
    <div class="auth-container">
        <!-- Left Side - Background Image -->
        <div class="auth-bg">
            <!-- 
                GANTI GAMBAR BACKGROUND DI SINI:
                Simpan gambar Anda di: public/images/auth-bg.jpg
                Atau ubah path di CSS file auth.css pada bagian .auth-bg
            -->
            <div class="auth-bg-overlay"></div>
            <div class="auth-bg-content">
                <a href="<?= BASE_URL ?>views/customer/home.php" class="auth-logo">
                    <img src="<?= BASE_URL ?>public/images/logo.jpeg" alt="DistroZone">
                </a>
                <h1>DISTRO<br>ZONE</h1>
                <p>Premium Street Fashion</p>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="auth-form-container">
            <div class="auth-form-wrapper">
                <!-- Tab Switcher -->
                <div class="auth-tabs">
                    <button class="auth-tab active" data-tab="login">LOGIN</button>
                    <button class="auth-tab" data-tab="register">REGISTER</button>
                </div>

                <!-- Flash Message -->
                <?php if ($flash = getFlashMessage()): ?>
                <div class="auth-alert auth-alert-<?= $flash['type'] ?>">
                    <?= escapeHtml($flash['message']) ?>
                </div>
                <?php endif; ?>

                <!-- Login Form -->
                <div class="auth-form-content active" id="login-form">
                    <h2>Welcome Back</h2>
                    <p class="auth-subtitle">Login untuk melanjutkan</p>

                    <form action="<?= BASE_URL ?>controllers/AuthController.php?action=login" method="POST">
                        <div class="form-group">
                            <label for="login-username">Username</label>
                            <input type="text" id="login-username" name="username" required autofocus>
                        </div>

                        <div class="form-group">
                            <label for="login-password">Password</label>
                            <input type="password" id="login-password" name="password" required>
                        </div>

                        <button type="submit" class="auth-btn">LOGIN</button>
                    </form>

                    <p class="auth-footer">
                        Belum punya akun? <a href="#" class="switch-tab" data-tab="register">Daftar sekarang</a>
                    </p>
                </div>

                <!-- Register Form -->
                <div class="auth-form-content" id="register-form">
                    <h2>Create Account</h2>
                    <p class="auth-subtitle">Daftar untuk mulai belanja</p>

                    <form action="<?= BASE_URL ?>controllers/AuthController.php?action=register" method="POST">
                        <div class="form-group">
                            <label for="register-nama">Nama Lengkap</label>
                            <input type="text" id="register-nama" name="nama" required>
                        </div>

                        <div class="form-group">
                            <label for="register-email">Email</label>
                            <input type="email" id="register-email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="register-no-telepon">No. Telepon</label>
                            <input type="tel" id="register-no-telepon" name="no_telepon" placeholder="08xxxxxxxxxx" required>
                        </div>

                        <div class="form-group">
                            <label for="register-alamat">Alamat</label>
                            <textarea id="register-alamat" name="alamat" rows="3" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="register-username">Username</label>
                            <input type="text" id="register-username" name="username" required>
                        </div>

                        <div class="form-group">
                            <label for="register-password">Password</label>
                            <input type="password" id="register-password" name="password" required>
                        </div>

                        <div class="form-group">
                            <label for="register-confirm-password">Konfirmasi Password</label>
                            <input type="password" id="register-confirm-password" name="confirm_password" required>
                        </div>

                        <button type="submit" class="auth-btn">REGISTER</button>
                    </form>

                    <p class="auth-footer">
                        Sudah punya akun? <a href="#" class="switch-tab" data-tab="login">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab Switching
        document.querySelectorAll('.auth-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const targetTab = this.dataset.tab;
                switchTab(targetTab);
            });
        });

        document.querySelectorAll('.switch-tab').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetTab = this.dataset.tab;
                switchTab(targetTab);
            });
        });

        function switchTab(tab) {
            // Update tabs
            document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
            document.querySelector(`.auth-tab[data-tab="${tab}"]`).classList.add('active');

            // Update forms
            document.querySelectorAll('.auth-form-content').forEach(f => f.classList.remove('active'));
            document.getElementById(`${tab}-form`).classList.add('active');
        }
    </script>
</body>
</html>