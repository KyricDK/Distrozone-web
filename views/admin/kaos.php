<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Kaos.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Require admin login
requireAdmin();

$kaosModel = new Kaos();
$searchKeyword = $_GET['search'] ?? '';

if (!empty($searchKeyword)) {
    $kaosList = $kaosModel->cariKaos($searchKeyword);
} else {
    $kaosList = $kaosModel->getAllKaos();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk Kaos - Admin DistroZone</title>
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
            <h1>Data Produk Kaos</h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <!-- Content -->
        <div class="admin-content">
            
            <!-- Flash Message -->
            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- Actions Bar -->
            <div class="actions-bar">
                <div class="search-box">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Cari produk (merek, warna, size)..." value="<?= escapeHtml($searchKeyword) ?>">
                </div>
                <a href="<?= BASE_URL ?>views/admin/kaos_form.php" class="btn btn-primary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Tambah Produk
                </a>
            </div>

            <!-- Kaos Grid -->
            <div class="product-admin-grid">
                <?php if (empty($kaosList)): ?>
                <div class="empty-state" style="grid-column: 1/-1;">
                    <svg width="80" height="80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/>
                    </svg>
                    <p>
                        <?php if (!empty($searchKeyword)): ?>
                            Tidak ada produk yang sesuai dengan pencarian "<?= escapeHtml($searchKeyword) ?>"
                        <?php else: ?>
                            Belum ada data produk
                        <?php endif; ?>
                    </p>
                </div>
                <?php else: ?>
                    <?php foreach ($kaosList as $kaos): ?>
                    <div class="product-admin-card">
                        <div class="product-admin-image">
                            <img src="<?= getFileUrl($kaos['foto_kaos'], 'kaos') ?>" alt="<?= escapeHtml($kaos['merek_kaos']) ?>">
                            <?php if ($kaos['stok_kaos'] <= 0): ?>
                            <span class="badge-overlay badge-danger">Out of Stock</span>
                            <?php elseif ($kaos['stok_kaos'] < 10): ?>
                            <span class="badge-overlay badge-warning">Low Stock</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-admin-info">
                            <h3><?= escapeHtml($kaos['merek_kaos']) ?></h3>
                            <p class="product-meta">
                                <?= escapeHtml($kaos['type_kaos']) ?> | 
                                <?= escapeHtml($kaos['warna_kaos']) ?> | 
                                Size <?= escapeHtml($kaos['size']) ?>
                            </p>
                            <div class="product-prices">
                                <div>
                                    <small>Harga Jual:</small>
                                    <strong>Rp <?= number_format($kaos['harga_jual'], 0, ',', '.') ?></strong>
                                </div>
                                <div>
                                    <small>Harga Pokok:</small>
                                    <span>Rp <?= number_format($kaos['harga_pokok'], 0, ',', '.') ?></span>
                                </div>
                            </div>
                            <div class="product-stock">
                                <strong>Stok:</strong> 
                                <span class="<?= $kaos['stok_kaos'] <= 0 ? 'text-danger' : ($kaos['stok_kaos'] < 10 ? 'text-warning' : 'text-success') ?>">
                                    <?= $kaos['stok_kaos'] ?> pcs
                                </span>
                            </div>
                        </div>
                        <div class="product-admin-actions">
                            <a href="<?= BASE_URL ?>views/admin/kaos_form.php?id=<?= $kaos['id_kaos'] ?>" 
                               class="btn-sm btn-warning">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                                Edit
                            </a>
                            <a href="<?= BASE_URL ?>controllers/KaosController.php?action=hapus&id=<?= $kaos['id_kaos'] ?>" 
                               class="btn-sm btn-danger" 
                               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                </svg>
                                Hapus
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <script src="<?= BASE_URL ?>public/js/main.js"></script>
    <script>
        // Live Search
        const searchInput = document.getElementById('searchInput');
        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const keyword = this.value.trim();
                const url = new URL(window.location.href);
                
                if (keyword) {
                    url.searchParams.set('search', keyword);
                } else {
                    url.searchParams.delete('search');
                }
                
                window.location.href = url.toString();
            }, 500);
        });
    </script>
</body>
</html>