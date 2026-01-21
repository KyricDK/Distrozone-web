<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Kaos.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

requireAdmin();

$isEdit = isset($_GET['id']);
$kaos = null;

if ($isEdit) {
    $idKaos = (int) $_GET['id'];
    $kaosModel = new Kaos();
    $kaos = $kaosModel->getKaosById($idKaos);
    
    if (!$kaos) {
        setFlashMessage('error', 'Produk tidak ditemukan!');
        header('Location: ' . BASE_URL . 'views/admin/kaos.php');
        exit;
    }
}

$pageTitle = $isEdit ? 'Edit Produk' : 'Tambah Produk';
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
    
    <?php include __DIR__ . '/../layouts/admin_sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <h1><?= $pageTitle ?></h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <div class="admin-content">
            
            <div class="breadcrumb-nav">
                <a href="<?= BASE_URL ?>views/admin/dashboard.php">Dashboard</a>
                <span>/</span>
                <a href="<?= BASE_URL ?>views/admin/kaos.php">Produk</a>
                <span>/</span>
                <span><?= $isEdit ? 'Edit' : 'Tambah' ?></span>
            </div>

            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <div class="panel">
                <div class="panel-header">
                    <h2><?= $pageTitle ?></h2>
                </div>
                <div class="panel-body">
                    <form action="<?= BASE_URL ?>controllers/KaosController.php?action=<?= $submitAction ?>" method="POST" enctype="multipart/form-data">
                        
                        <?php if ($isEdit): ?>
                        <input type="hidden" name="id_kaos" value="<?= $kaos['id_kaos'] ?>">
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="merek_kaos">Merek Kaos *</label>
                                    <input type="text" id="merek_kaos" name="merek_kaos" required 
                                           value="<?= $isEdit ? escapeHtml($kaos['merek_kaos']) : '' ?>"
                                           placeholder="Contoh: Screamous, 3Second">
                                </div>
                            </div>

                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="type_kaos">Type Kaos *</label>
                                    <select id="type_kaos" name="type_kaos" required>
                                        <option value="">Pilih Type</option>
                                        <option value="Lengan Pendek" <?= $isEdit && $kaos['type_kaos'] == 'Lengan Pendek' ? 'selected' : '' ?>>Lengan Pendek</option>
                                        <option value="Lengan Panjang" <?= $isEdit && $kaos['type_kaos'] == 'Lengan Panjang' ? 'selected' : '' ?>>Lengan Panjang</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="warna_kaos">Warna *</label>
                                    <input type="text" id="warna_kaos" name="warna_kaos" required 
                                           value="<?= $isEdit ? escapeHtml($kaos['warna_kaos']) : '' ?>"
                                           placeholder="Contoh: Hitam, Putih, Navy">
                                </div>
                            </div>

                            <div class="form-col-6">
                                <div class="form-group">
                                    <label for="size">Size *</label>
                                    <select id="size" name="size" required>
                                        <option value="">Pilih Size</option>
                                        <?php 
                                        $sizes = ['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', '5XL'];
                                        foreach ($sizes as $s): 
                                        ?>
                                        <option value="<?= $s ?>" <?= $isEdit && $kaos['size'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-col-4">
                                <div class="form-group">
                                    <label for="harga_pokok">Harga Pokok *</label>
                                    <input type="number" id="harga_pokok" name="harga_pokok" required min="0" step="1000"
                                           value="<?= $isEdit ? $kaos['harga_pokok'] : '' ?>"
                                           placeholder="0">
                                    <small class="form-helper">Harga beli/modal</small>
                                </div>
                            </div>

                            <div class="form-col-4">
                                <div class="form-group">
                                    <label for="harga_jual">Harga Jual *</label>
                                    <input type="number" id="harga_jual" name="harga_jual" required min="0" step="1000"
                                           value="<?= $isEdit ? $kaos['harga_jual'] : '' ?>"
                                           placeholder="0">
                                    <small class="form-helper">Harga untuk customer</small>
                                </div>
                            </div>

                            <div class="form-col-4">
                                <div class="form-group">
                                    <label for="stok_kaos">Stok *</label>
                                    <input type="number" id="stok_kaos" name="stok_kaos" required min="0"
                                           value="<?= $isEdit ? $kaos['stok_kaos'] : '' ?>"
                                           placeholder="0">
                                    <small class="form-helper">Jumlah stok tersedia</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="foto_kaos">Foto Produk</label>
                            <input type="file" id="foto_kaos" name="foto_kaos" accept="image/*">
                            <small class="form-helper">JPG, PNG, max 5MB. Rekomendasi: 800x1000px</small>
                            <?php if ($isEdit && $kaos['foto_kaos']): ?>
                            <div class="preview-image">
                                <img src="<?= getFileUrl($kaos['foto_kaos'], 'kaos') ?>" alt="Preview">
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-actions">
                            <a href="<?= BASE_URL ?>views/admin/kaos.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <?= $isEdit ? 'Update' : 'Simpan' ?> Produk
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