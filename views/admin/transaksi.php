<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Transaksi.php';
require_once __DIR__ . '/../../helpers/session_helper.php';

requireAdmin();

$transaksiModel = new Transaksi();

// Filters
$status = $_GET['status'] ?? '';
$startDate = $_GET['start_date'] ?? date('Y-m-01');
$endDate = $_GET['end_date'] ?? date('Y-m-d');

$transaksiList = $transaksiModel->getAllTransaksi($startDate, $endDate, $status ?: null);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Admin DistroZone</title>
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
            <h1>Transaksi</h1>
            <div class="topbar-user">
                <span>Hello, <strong><?= escapeHtml(getUserName()) ?></strong></span>
                <a href="<?= BASE_URL ?>controllers/AuthController.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </header>

        <div class="admin-content">
            
            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= escapeHtml($flash['message']) ?>
            </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="panel">
                <div class="panel-body">
                    <form method="GET" class="filter-form">
                        <div class="filter-row">
                            <div class="filter-col">
                                <label>Tanggal Mulai:</label>
                                <input type="date" name="start_date" value="<?= $startDate ?>">
                            </div>
                            <div class="filter-col">
                                <label>Tanggal Akhir:</label>
                                <input type="date" name="end_date" value="<?= $endDate ?>">
                            </div>
                            <div class="filter-col">
                                <label>Status:</label>
                                <select name="status">
                                    <option value="">Semua Status</option>
                                    <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="verified" <?= $status == 'verified' ? 'selected' : '' ?>>Verified</option>
                                    <option value="completed" <?= $status == 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= $status == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="filter-col">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Transaksi Table -->
            <div class="panel">
                <div class="panel-header">
                    <h2>Daftar Transaksi (<?= count($transaksiList) ?>)</h2>
                </div>
                <div class="panel-body">
                    <?php if (empty($transaksiList)): ?>
                    <div class="empty-state">
                        <svg width="80" height="80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5"/>
                        </svg>
                        <p>Tidak ada transaksi pada periode ini</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Customer</th>
                                    <th>Jenis</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Kasir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transaksiList as $t): 
                                    $statusClass = [
                                        'pending' => 'badge-warning',
                                        'verified' => 'badge-info',
                                        'completed' => 'badge-success',
                                        'cancelled' => 'badge-danger'
                                    ];
                                ?>
                                <tr>
                                    <td><strong><?= escapeHtml($t['kode_transaksi']) ?></strong></td>
                                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                                    <td><?= escapeHtml($t['nama_customer'] ?? 'Walk-in') ?></td>
                                    <td><span class="badge <?= $t['jenis_transaksi'] == 'online' ? 'badge-info' : 'badge-secondary' ?>"><?= ucfirst($t['jenis_transaksi']) ?></span></td>
                                    <td><strong>Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></strong></td>
                                    <td><span class="badge <?= $statusClass[$t['status_transaksi']] ?>"><?= ucfirst($t['status_transaksi']) ?></span></td>
                                    <td><?= escapeHtml($t['nama_kasir'] ?? '-') ?></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>views/admin/transaksi_detail.php?id=<?= $t['id_transaksi'] ?>" class="btn-sm">Detail</a>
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
</body>
</html>