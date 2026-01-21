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
    <title>Register - DistroZone</title>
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
                BACKGROUND IMAGE:
                Gunakan gambar yang sama dengan login.php
                File: public/images/auth-bg.jpg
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

        <!-- Right Side - Register Form -->
        <div class="auth-form-container">
            <div class="auth-form-wrapper">
                <!-- Header -->
                <div class="auth-single-header">
                    <h2>Create Account</h2>
                    <p class="auth-subtitle">Daftar untuk mulai belanja di DistroZone</p>
                </div>

                <!-- Flash Message -->
                <?php if ($flash = getFlashMessage()): ?>
                <div class="auth-alert auth-alert-<?= $flash['type'] ?>">
                    <?= escapeHtml($flash['message']) ?>
                </div>
                <?php endif; ?>

                <!-- Register Form -->
                <form action="<?= BASE_URL ?>controllers/AuthController.php?action=register" method="POST" id="registerForm">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" required autofocus 
                               placeholder="Masukkan nama lengkap Anda"
                               value="<?= isset($_SESSION['old_input']['nama']) ? escapeHtml($_SESSION['old_input']['nama']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required 
                               placeholder="contoh@email.com"
                               value="<?= isset($_SESSION['old_input']['email']) ? escapeHtml($_SESSION['old_input']['email']) : '' ?>">
                        <small class="form-helper">Gunakan email aktif untuk notifikasi pesanan</small>
                    </div>

                    <div class="form-group">
                        <label for="no_telepon">No. Telepon *</label>
                        <input type="tel" id="no_telepon" name="no_telepon" required 
                               placeholder="08xxxxxxxxxx"
                               pattern="[0-9]{10,15}"
                               value="<?= isset($_SESSION['old_input']['no_telepon']) ? escapeHtml($_SESSION['old_input']['no_telepon']) : '' ?>">
                        <small class="form-helper">Contoh: 081234567890 (10-15 digit)</small>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap *</label>
                        <textarea id="alamat" name="alamat" rows="3" required 
                                  placeholder="Jalan, Nomor, Kelurahan, Kecamatan, Kota"><?= isset($_SESSION['old_input']['alamat']) ? escapeHtml($_SESSION['old_input']['alamat']) : '' ?></textarea>
                        <small class="form-helper">Alamat akan digunakan untuk pengiriman</small>
                    </div>

                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required 
                               placeholder="username (3-20 karakter, alfanumerik)"
                               pattern="[a-zA-Z0-9_]{3,20}"
                               value="<?= isset($_SESSION['old_input']['username']) ? escapeHtml($_SESSION['old_input']['username']) : '' ?>">
                        <small class="form-helper">Alfanumerik dan underscore, 3-20 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="password" name="password" required 
                                   placeholder="Minimal 6 karakter"
                                   minlength="6">
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <svg id="eye-password" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <small class="form-helper">Minimal 6 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password *</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="confirm_password" name="confirm_password" required 
                                   placeholder="Ulangi password"
                                   minlength="6">
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                <svg id="eye-confirm_password" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-checkbox">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">
                            Saya setuju dengan <a href="#" class="terms-link">Syarat & Ketentuan</a> yang berlaku
                        </label>
                    </div>

                    <button type="submit" class="auth-btn">
                        REGISTER
                    </button>
                </form>

                <p class="auth-footer">
                    Sudah punya akun? <a href="<?= BASE_URL ?>views/auth/login.php" class="auth-link">Login di sini</a>
                </p>

                <div class="auth-divider">
                    <span>ATAU</span>
                </div>

                <a href="<?= BASE_URL ?>views/customer/home.php" class="auth-back-home">
                    ← Kembali ke Home
                </a>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const eye = document.getElementById('eye-' + inputId);
            
            if (input.type === 'password') {
                input.type = 'text';
                eye.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
            } else {
                input.type = 'password';
                eye.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            }
        }

        // Password match validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan Konfirmasi Password tidak sama!');
                document.getElementById('confirm_password').focus();
                return false;
            }
        });

        // Real-time password match indicator
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    this.style.borderColor = '#27ae60';
                } else {
                    this.style.borderColor = '#e74c3c';
                }
            } else {
                this.style.borderColor = '';
            }
        });

        // Clear old input session after display
        <?php unset($_SESSION['old_input']); ?>
    </script>
</body>
</html>