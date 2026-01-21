<?php
/**
 * File: controllers/TransaksiController.php
 * Controller untuk proses transaksi dan verifikasi pembayaran
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Transaksi.php';
require_once __DIR__ . '/../helpers/session_helper.php';
require_once __DIR__ . '/../helpers/validation_helper.php';

class TransaksiController {
    
    /**
     * Verifikasi pembayaran (Kasir Web)
     */
    public function verifikasi() {
        // Cek hanya kasir web yang bisa akses
        requireKasirWeb();
        
        $idTransaksi = (int) ($_GET['id'] ?? 0);
        
        if ($idTransaksi <= 0) {
            setFlashMessage('error', 'ID transaksi tidak valid!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
            exit;
        }
        
        // Cek transaksi ada dan pending
        $transaksiModel = new Transaksi();
        $transaksi = $transaksiModel->getTransaksiById($idTransaksi);
        
        if (!$transaksi) {
            setFlashMessage('error', 'Transaksi tidak ditemukan!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
            exit;
        }
        
        if ($transaksi['status_transaksi'] !== 'pending') {
            setFlashMessage('error', 'Transaksi sudah diverifikasi atau dibatalkan!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
            exit;
        }
        
        // Cek bukti transfer sudah diupload
        $pembayaran = $transaksiModel->getPembayaran($idTransaksi);
        if (empty($pembayaran['bukti_transfer'])) {
            setFlashMessage('error', 'Bukti transfer belum diupload oleh customer!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi_detail.php?id=' . $idTransaksi);
            exit;
        }
        
        // Proses verifikasi
        $idUser = getUserId();
        $result = $transaksiModel->verifikasiPembayaran($idTransaksi, $idUser);
        
        if ($result['success']) {
            setFlashMessage('success', 'Pembayaran berhasil diverifikasi!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
        } else {
            setFlashMessage('error', $result['message']);
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi_detail.php?id=' . $idTransaksi);
        }
        exit;
    }
    
    /**
     * Tolak transaksi (ubah status jadi cancelled)
     */
    public function tolak() {
        // Cek hanya kasir web atau admin yang bisa akses
        requireLogin();
        
        if (!isKasirWeb() && !isAdmin()) {
            setFlashMessage('error', 'Anda tidak memiliki akses!');
            header('Location: ' . BASE_URL);
            exit;
        }
        
        $idTransaksi = (int) ($_GET['id'] ?? 0);
        $alasan = sanitizeString($_POST['alasan'] ?? 'Pembayaran tidak valid');
        
        if ($idTransaksi <= 0) {
            setFlashMessage('error', 'ID transaksi tidak valid!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
            exit;
        }
        
        // Update status transaksi jadi cancelled
        $transaksiModel = new Transaksi();
        $db = Database::getInstance()->getConnection();
        
        try {
            $sql = "UPDATE transaksi SET status_transaksi = 'cancelled' WHERE id_transaksi = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute(['id' => $idTransaksi]);
            
            setFlashMessage('success', 'Transaksi berhasil ditolak!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi.php');
            
        } catch (PDOException $e) {
            setFlashMessage('error', 'Gagal menolak transaksi!');
            header('Location: ' . BASE_URL . 'views/kasir/verifikasi_detail.php?id=' . $idTransaksi);
        }
        exit;
    }
    
    /**
     * Cetak struk transaksi
     */
    public function cetakStruk() {
        // Login required
        requireLogin();
        
        $idTransaksi = (int) ($_GET['id'] ?? 0);
        
        if ($idTransaksi <= 0) {
            setFlashMessage('error', 'ID transaksi tidak valid!');
            header('Location: ' . BASE_URL);
            exit;
        }
        
        // Get data transaksi
        $transaksiModel = new Transaksi();
        $transaksi = $transaksiModel->getTransaksiById($idTransaksi);
        
        if (!$transaksi) {
            setFlashMessage('error', 'Transaksi tidak ditemukan!');
            header('Location: ' . BASE_URL);
            exit;
        }
        
        // Get detail transaksi
        $details = $transaksiModel->getDetailTransaksi($idTransaksi);
        $pembayaran = $transaksiModel->getPembayaran($idTransaksi);
        $pengiriman = $transaksiModel->getPengiriman($idTransaksi);
        
        // Load view cetak struk
        include __DIR__ . '/../views/transaksi/cetak_struk.php';
        exit;
    }
    
    /**
     * Get transaksi by filter (AJAX untuk datatables)
     */
    public function getTransaksi() {
        // Login required
        requireLogin();
        
        header('Content-Type: application/json');
        
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;
        $status = $_GET['status'] ?? null;
        
        $transaksiModel = new Transaksi();
        $data = $transaksiModel->getAllTransaksi($startDate, $endDate, $status);
        
        echo json_encode(['data' => $data]);
        exit;
    }
}

// Handle request
if (isset($_GET['action'])) {
    $controller = new TransaksiController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'verifikasi':
            $controller->verifikasi();
            break;
        case 'tolak':
            $controller->tolak();
            break;
        case 'cetak_struk':
            $controller->cetakStruk();
            break;
        case 'get_transaksi':
            $controller->getTransaksi();
            break;
        default:
            header('Location: ' . BASE_URL);
            break;
    }
} else {
    header('Location: ' . BASE_URL);
}
?>