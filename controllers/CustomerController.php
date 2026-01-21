<?php
/**
 * File: controllers/CustomerController.php
 * Controller untuk customer (belanja, checkout, upload bukti transfer)
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Kaos.php';
require_once __DIR__ . '/../models/Transaksi.php';
require_once __DIR__ . '/../helpers/session_helper.php';
require_once __DIR__ . '/../helpers/validation_helper.php';
require_once __DIR__ . '/../helpers/ongkir_helper.php';
require_once __DIR__ . '/../helpers/upload_helper.php';

class CustomerController {
    
    /**
     * Proses checkout (buat transaksi)
     */
    public function checkout() {
        // Cek login
        requireCustomerLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/customer/cart.php');
            exit;
        }
        
        $idCustomer = getCustomerId();
        $alamatPengiriman = sanitizeString($_POST['alamat_pengiriman'] ?? '');
        $wilayah = sanitizeString($_POST['wilayah'] ?? '');
        $items = json_decode($_POST['items'] ?? '[]', true);
        
        // Validasi
        if (isEmpty($alamatPengiriman) || isEmpty($wilayah)) {
            setFlashMessage('error', 'Alamat pengiriman dan wilayah wajib diisi!');
            header('Location: ' . BASE_URL . 'views/customer/checkout.php');
            exit;
        }
        
        if (empty($items)) {
            setFlashMessage('error', 'Keranjang belanja kosong!');
            header('Location: ' . BASE_URL . 'views/customer/cart.php');
            exit;
        }
        
        // Validasi wilayah
        if (!isWilayahTersedia($wilayah)) {
            setFlashMessage('error', 'Wilayah pengiriman tidak tersedia!');
            header('Location: ' . BASE_URL . 'views/customer/checkout.php');
            exit;
        }
        
        // Buat transaksi
        $transaksiModel = new Transaksi();
        $result = $transaksiModel->buatTransaksiOnline($idCustomer, $items, $alamatPengiriman, $wilayah);
        
        if ($result['success']) {
            // Simpan ID transaksi di session untuk upload bukti transfer
            $_SESSION['last_transaction_id'] = $result['id_transaksi'];
            
            setFlashMessage('success', 'Transaksi berhasil dibuat! Kode: ' . $result['kode_transaksi']);
            header('Location: ' . BASE_URL . 'views/customer/checkout.php?step=upload&id=' . $result['id_transaksi']);
        } else {
            setFlashMessage('error', $result['message']);
            header('Location: ' . BASE_URL . 'views/customer/checkout.php');
        }
        exit;
    }
    
    /**
     * Upload bukti transfer
     */
    public function uploadBuktiTransfer() {
        // Cek login
        requireCustomerLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/customer/my_orders.php');
            exit;
        }
        
        $idTransaksi = (int) ($_POST['id_transaksi'] ?? 0);
        
        // Validasi file upload
        if (!isset($_FILES['bukti_transfer']) || $_FILES['bukti_transfer']['error'] !== UPLOAD_ERR_OK) {
            setFlashMessage('error', 'File bukti transfer wajib diupload!');
            header('Location: ' . BASE_URL . 'views/customer/checkout.php?step=upload&id=' . $idTransaksi);
            exit;
        }
        
        // Upload file
        $uploadResult = uploadImage($_FILES['bukti_transfer'], UPLOAD_BUKTI_TRANSFER);
        
        if (!$uploadResult['success']) {
            setFlashMessage('error', $uploadResult['message']);
            header('Location: ' . BASE_URL . 'views/customer/checkout.php?step=upload&id=' . $idTransaksi);
            exit;
        }
        
        // Update bukti transfer di database
        $transaksiModel = new Transaksi();
        $success = $transaksiModel->uploadBuktiTransfer($idTransaksi, $uploadResult['filename']);
        
        if ($success) {
            setFlashMessage('success', 'Bukti transfer berhasil diupload! Menunggu verifikasi dari kasir.');
            header('Location: ' . BASE_URL . 'views/customer/my_orders.php');
        } else {
            setFlashMessage('error', 'Gagal upload bukti transfer!');
            header('Location: ' . BASE_URL . 'views/customer/checkout.php?step=upload&id=' . $idTransaksi);
        }
        exit;
    }
    
    /**
     * Hitung ongkir (AJAX)
     */
    public function hitungOngkir() {
        header('Content-Type: application/json');
        
        $wilayah = $_POST['wilayah'] ?? '';
        $jumlahKaos = (int) ($_POST['jumlah_kaos'] ?? 0);
        
        if (isEmpty($wilayah) || $jumlahKaos <= 0) {
            echo json_encode(['error' => true, 'message' => 'Data tidak valid']);
            exit;
        }
        
        $result = getDetailOngkir($wilayah, $jumlahKaos);
        echo json_encode($result);
        exit;
    }
}

// Handle request
if (isset($_GET['action'])) {
    $controller = new CustomerController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'checkout':
            $controller->checkout();
            break;
        case 'upload_bukti':
            $controller->uploadBuktiTransfer();
            break;
        case 'hitung_ongkir':
            $controller->hitungOngkir();
            break;
        default:
            header('Location: ' . BASE_URL . 'views/customer/home.php');
            break;
    }
} else {
    header('Location: ' . BASE_URL . 'views/customer/home.php');
}
?>