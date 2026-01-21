<?php
/**
 * File: controllers/KaosController.php
 * Controller untuk CRUD Kaos (Admin only)
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Kaos.php';
require_once __DIR__ . '/../helpers/session_helper.php';
require_once __DIR__ . '/../helpers/validation_helper.php';
require_once __DIR__ . '/../helpers/upload_helper.php';

class KaosController {
    
    /**
     * Tambah kaos baru
     */
    public function tambah() {
        // Cek hanya admin yang bisa akses
        requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/admin/kaos_form.php');
            exit;
        }
        
        // Ambil data dari form
        $data = [
            'merek_kaos' => sanitizeString($_POST['merek_kaos'] ?? ''),
            'type_kaos' => sanitizeString($_POST['type_kaos'] ?? ''),
            'warna_kaos' => sanitizeString($_POST['warna_kaos'] ?? ''),
            'size' => sanitizeString($_POST['size'] ?? ''),
            'harga_jual' => sanitizeString($_POST['harga_jual'] ?? ''),
            'harga_pokok' => sanitizeString($_POST['harga_pokok'] ?? ''),
            'stok_kaos' => sanitizeString($_POST['stok_kaos'] ?? ''),
            'foto_kaos' => 'default_kaos.jpg'
        ];
        
        // Validasi input
        $validation = validateInputs($data, [
            'merek_kaos' => ['required'],
            'warna_kaos' => ['required'],
            'harga_jual' => ['required', 'price'],
            'harga_pokok' => ['required', 'price'],
            'stok_kaos' => ['required', 'stock']
        ]);
        
        if (!$validation['valid']) {
            $errors = [];
            foreach ($validation['errors'] as $field => $fieldErrors) {
                $errors = array_merge($errors, $fieldErrors);
            }
            setFlashMessage('error', implode('<br>', $errors));
            header('Location: ' . BASE_URL . 'views/admin/kaos_form.php');
            exit;
        }
        
        // Validasi type_kaos
        $allowedTypes = ['Lengan Panjang', 'Lengan Pendek'];
        if (!in_array($data['type_kaos'], $allowedTypes)) {
            setFlashMessage('error', 'Type kaos tidak valid!');
            header('Location: ' . BASE_URL . 'views/admin/kaos_form.php');
            exit;
        }
        
        // Validasi size
        $allowedSizes = ['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', '5XL'];
        if (!in_array($data['size'], $allowedSizes)) {
            setFlashMessage('error', 'Size tidak valid!');
            header('Location: ' . BASE_URL . 'views/admin/kaos_form.php');
            exit;
        }
        
        // Upload foto (jika ada)
        if (isset($_FILES['foto_kaos']) && $_FILES['foto_kaos']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['foto_kaos'], UPLOAD_KAOS);
            if ($uploadResult['success']) {
                $data['foto_kaos'] = $uploadResult['filename'];
            }
        }
        
        // Proses tambah kaos
        $kaosModel = new Kaos();
        $result = $kaosModel->tambahKaos($data);
        
        if ($result['success']) {
            setFlashMessage('success', 'Kaos berhasil ditambahkan!');
            header('Location: ' . BASE_URL . 'views/admin/kaos.php');
        } else {
            setFlashMessage('error', $result['message']);
            header('Location: ' . BASE_URL . 'views/admin/kaos_form.php');
        }
        exit;
    }
    
    /**
     * Update kaos
     */
    public function update() {
        // Cek hanya admin yang bisa akses
        requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/admin/kaos.php');
            exit;
        }
        
        $idKaos = (int) ($_POST['id_kaos'] ?? 0);
        
        // Ambil data lama
        $kaosModel = new Kaos();
        $kaosLama = $kaosModel->getKaosById($idKaos);
        
        if (!$kaosLama) {
            setFlashMessage('error', 'Kaos tidak ditemukan!');
            header('Location: ' . BASE_URL . 'views/admin/kaos.php');
            exit;
        }
        
        // Ambil data dari form
        $data = [
            'id_kaos' => $idKaos,
            'merek_kaos' => sanitizeString($_POST['merek_kaos'] ?? ''),
            'type_kaos' => sanitizeString($_POST['type_kaos'] ?? ''),
            'warna_kaos' => sanitizeString($_POST['warna_kaos'] ?? ''),
            'size' => sanitizeString($_POST['size'] ?? ''),
            'harga_jual' => sanitizeString($_POST['harga_jual'] ?? ''),
            'harga_pokok' => sanitizeString($_POST['harga_pokok'] ?? ''),
            'stok_kaos' => sanitizeString($_POST['stok_kaos'] ?? ''),
            'foto_kaos' => $kaosLama['foto_kaos']
        ];
        
        // Validasi input
        $validation = validateInputs($data, [
            'merek_kaos' => ['required'],
            'warna_kaos' => ['required'],
            'harga_jual' => ['required', 'price'],
            'harga_pokok' => ['required', 'price'],
            'stok_kaos' => ['required', 'stock']
        ]);
        
        if (!$validation['valid']) {
            $errors = [];
            foreach ($validation['errors'] as $field => $fieldErrors) {
                $errors = array_merge($errors, $fieldErrors);
            }
            setFlashMessage('error', implode('<br>', $errors));
            header('Location: ' . BASE_URL . 'views/admin/kaos_form.php?id=' . $idKaos);
            exit;
        }
        
        // Upload foto baru (jika ada)
        if (isset($_FILES['foto_kaos']) && $_FILES['foto_kaos']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['foto_kaos'], UPLOAD_KAOS, $kaosLama['foto_kaos']);
            if ($uploadResult['success']) {
                $data['foto_kaos'] = $uploadResult['filename'];
            }
        }
        
        // Proses update
        $result = $kaosModel->updateKaos($data);
        
        if ($result['success']) {
            setFlashMessage('success', 'Kaos berhasil diupdate!');
            header('Location: ' . BASE_URL . 'views/admin/kaos.php');
        } else {
            setFlashMessage('error', $result['message']);
            header('Location: ' . BASE_URL . 'views/admin/kaos_form.php?id=' . $idKaos);
        }
        exit;
    }
    
    /**
     * Hapus kaos
     */
    public function hapus() {
        // Cek hanya admin yang bisa akses
        requireAdmin();
        
        $idKaos = (int) ($_GET['id'] ?? 0);
        
        if ($idKaos <= 0) {
            setFlashMessage('error', 'ID kaos tidak valid!');
            header('Location: ' . BASE_URL . 'views/admin/kaos.php');
            exit;
        }
        
        // Cek kaos ada
        $kaosModel = new Kaos();
        $kaos = $kaosModel->getKaosById($idKaos);
        
        if (!$kaos) {
            setFlashMessage('error', 'Kaos tidak ditemukan!');
            header('Location: ' . BASE_URL . 'views/admin/kaos.php');
            exit;
        }
        
        // Hapus kaos
        $result = $kaosModel->hapusKaos($idKaos);
        
        if ($result['success']) {
            // Hapus foto jika bukan default
            deleteFile($kaos['foto_kaos'], UPLOAD_KAOS);
            
            setFlashMessage('success', 'Kaos berhasil dihapus!');
        } else {
            setFlashMessage('error', $result['message']);
        }
        
        header('Location: ' . BASE_URL . 'views/admin/kaos.php');
        exit;
    }
}

// Handle request
if (isset($_GET['action'])) {
    $controller = new KaosController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'tambah':
            $controller->tambah();
            break;
        case 'update':
            $controller->update();
            break;
        case 'hapus':
            $controller->hapus();
            break;
        default:
            header('Location: ' . BASE_URL . 'views/admin/kaos.php');
            break;
    }
} else {
    header('Location: ' . BASE_URL . 'views/admin/kaos.php');
}
?>