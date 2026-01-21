<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Karyawan.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

// Require admin login
requireAdmin();

$karyawanModel = new Karyawan();
$searchKeyword = $_GET['search'] ?? '';

if (!empty($searchKeyword)) {
    $karyawanList = $karyawanModel->cariKaryawan($searchKeyword);
} else {
    $karyawanList = $karyawanModel->getAllKaryawan();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan - Admin DistroZone</title>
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
            <h1>Data Karyawan</h1>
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
                    <input type="text" id="searchInput" placeholder="Cari karyawan (nama, NIK, telepon)..." value="<?= escapeHtml($searchKeyword) ?>">
                </div>
                <a href="<?= BASE_URL ?>views/admin/karyawan_form.php" class="btn btn-primary">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Tambah Karyawan
                </a>
            </div>

            <!-- Karyawan Table -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Daftar Karyawan (<?= count($karyawanList) ?>)</h2>
                </div>
                <div class="panel-body">
                    <?php if (empty($karyawanList)): ?>
                    <div class="empty-state">
                        <svg width="80" height="80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                        <p>
                            <?php if (!empty($searchKeyword)): ?>
                                Tidak ada karyawan yang sesuai dengan pencarian "<?= escapeHtml($searchKeyword) ?>"
                            <?php else: ?>
                                Belum ada data karyawan
                            <?php endif; ?>
                        </p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="80">Foto</th>
                                    <th>Nama</th>
                                    <th>NIK</th>
                                    <th>No. Telepon</th>
                                    <th>Alamat</th>
                                    <th>User Account</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($karyawanList as $k): ?>
                                <tr>
                                    <td>
                                        <img src="<?= getFileUrl($k['foto_karyawan'], 'karyawan') ?>" 
                                             alt="<?= escapeHtml($k['nama']) ?>" 
                                             class="avatar">
                                    </td>
                                    <td><strong><?= escapeHtml($k['nama']) ?></strong></td>
                                    <td><?= escapeHtml($k['nik']) ?></td>
                                    <td><?= escapeHtml($k['no_telepon']) ?></td>
                                    <td class="text-truncate" style="max-width: 200px;"><?= escapeHtml($k['alamat']) ?></td>
                                    <td>
                                        <?php if (isset($k['username'])): ?>
                                            <span class="badge badge-info"><?= escapeHtml($k['username']) ?></span>
                                            <br>
                                            <small><?= escapeHtml($k['role']) ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?= BASE_URL ?>views/admin/karyawan_form.php?id=<?= $k['id_karyawan'] ?>" 
                                               class="btn-sm btn-warning" title="Edit">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                            </a>
                                            <a href="<?= BASE_URL ?>controllers/KaryawanController.php?action=hapus&id=<?= $k['id_karyawan'] ?>" 
                                               class="btn-sm btn-danger" 
                                               onclick="return confirm('Yakin ingin menghapus karyawan ini?')"
                                               title="Hapus">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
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