<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Karyawan.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Require admin login
requireAdmin();

$isEdit = isset($_GET['id']);
$karyawan = null;

if ($isEdit) {
    $idKaryawan = (int) $_GET['id'];
    $karyawanModel = new Karyawan();
    $karyawan = $karyawanModel->getKaryawanById($idKaryawan);
    
    if (!$karyawan) {
        setFlashMessage('error', 'Karyawan tidak ditemukan!');
        header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
        exit;
    }
}

$pageTitle = $isEdit ? 'Edit Karyawan' : 'Tambah Karyawan';
$submitAction = $isEdit ? 'update' : 'tambah';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Admin DistroZone</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/customer.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
    
    <!-- Sidebar -->
    <?php include __DIR__ . '/../layouts/admin_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <h1><?= $pageTitle ?></h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <!-- Content -->
        <div class="admin-content">
            
            <div class="breadcrumb-nav">
                <a href="<?= BASE_URL ?>views/admin/dashboard.php">Dashboard</a>
                <span>/</span>
                <a href="<?= BASE_URL ?>views/admin/karyawan.php">Karyawan</a>
                <span>/</span>
                <span><?= $isEdit ? 'Edit' : 'Tambah' ?></span>
            </div>

            <!-- Flash Message -->
            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- Form -->
            <div class="panel">
                <div class="panel-header">
                    <h2><?= $pageTitle ?></h2>
                </div>
                <div class="panel-body">
                    <form action="<?= BASE_URL ?>controllers/KaryawanController.php?action=<?= $submitAction ?>" method="POST" enctype="multipart/form-data">
                        
                        <?php if ($isEdit): ?>
                        <input type="hidden" name="id_karyawan" value="<?= $karyawan['id_karyawan'] ?>">
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap *</label>
                                    <input type="text" id="nama" name="nama" required 
                                           value="<?= $isEdit ? escapeHtml($karyawan['nama']) : '' ?>">
                                </div>
                            </div>

                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="nik">NIK (16 digit) *</label>
                                    <input type="text" id="nik" name="nik" required 
                                           pattern="[0-9]{16}" maxlength="16"
                                           value="<?= $isEdit ? escapeHtml($karyawan['nik']) : '' ?>">
                                    <small class="form-helper">16 digit angka</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="no_telepon">No. Telepon *</label>
                                    <input type="tel" id="no_telepon" name="no_telepon" required 
                                           pattern="[0-9]{10,15}"
                                           value="<?= $isEdit ? escapeHtml($karyawan['no_telepon']) : '' ?>">
                                    <small class="form-helper">10-15 digit angka</small>
                                </div>
                            </div>

                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="foto_karyawan">Foto Karyawan</label>
                                    <input type="file" id="foto_karyawan" name="foto_karyawan" accept="image/*">
                                    <small class="form-helper">JPG, PNG, max 5MB</small>
                                    <?php if ($isEdit && $karyawan['foto_karyawan']): ?>
                                    <div class="preview-image">
                                        <img src="<?= getFileUrl($karyawan['foto_karyawan'], 'karyawan') ?>" alt="Preview">
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat *</label>
                            <textarea id="alamat" name="alamat" rows="3" required><?= $isEdit ? escapeHtml($karyawan['alamat']) : '' ?></textarea>
                        </div>

                        <?php if (!$isEdit): ?>
                        <hr class="form-divider">
                        <h3 class="form-section-title">User Account</h3>

                        <div class="form-row">
                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="username">Username *</label>
                                    <input type="text" id="username" name="username" required 
                                           pattern="[a-zA-Z0-9_]{3,20}">
                                    <small class="form-helper">3-20 karakter, alfanumerik dan underscore</small>
                                </div>
                            </div>

                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="password">Password *</label>
                                    <input type="password" id="password" name="password" required minlength="6">
                                    <small class="form-helper">Minimal 6 karakter</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="role">Role *</label>
                            <select id="role" name="role" required>
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="kasir_web">Kasir Web</option>
                                <option value="kasir_desktop">Kasir Desktop</option>
                            </select>
                            <small class="form-helper">Kasir Desktop tidak dapat login di web</small>
                        </div>
                        <?php endif; ?>

                        <div class="form-actions">
                            <a href="<?= BASE_URL ?>views/admin/karyawan.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <?= $isEdit ? 'Update' : 'Simpan' ?> Karyawan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
</body>
</html>