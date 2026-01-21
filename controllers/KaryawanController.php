<?php
/**
 * File: controllers/KaryawanController.php
 * Controller untuk CRUD Karyawan (Admin only)
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Karyawan.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/session_helper.php';
require_once __DIR__ . '/../helpers/validation_helper.php';
require_once __DIR__ . '/../helpers/upload_helper.php';

class KaryawanController {
    
    /**
     * Tambah karyawan baru
     */
    public function tambah() {
        // Cek hanya admin yang bisa akses
        requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php');
            exit;
        }
        
        // Ambil data dari form
        $data = [
            'nama' => sanitizeString($_POST['nama'] ?? ''),
            'alamat' => sanitizeString($_POST['alamat'] ?? ''),
            'no_telepon' => sanitizeString($_POST['no_telepon'] ?? ''),
            'nik' => sanitizeString($_POST['nik'] ?? ''),
            'username' => sanitizeString($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'role' => sanitizeString($_POST['role'] ?? ''),
            'foto_karyawan' => 'default.jpg'
        ];
        
        // Validasi input
        $validation = validateInputs($data, [
            'nama' => ['required'],
            'alamat' => ['required'],
            'no_telepon' => ['required', 'phone'],
            'nik' => ['required', 'nik'],
            'username' => ['required', 'username'],
            'password' => ['required', 'password']
        ]);
        
        if (!$validation['valid']) {
            $errors = [];
            foreach ($validation['errors'] as $field => $fieldErrors) {
                $errors = array_merge($errors, $fieldErrors);
            }
            setFlashMessage('error', implode('<br>', $errors));
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php');
            exit;
        }
        
        // Validasi role
        $allowedRoles = ['admin', 'kasir_web', 'kasir_desktop'];
        if (!in_array($data['role'], $allowedRoles)) {
            setFlashMessage('error', 'Role tidak valid!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php');
            exit;
        }
        
        // Cek NIK sudah ada
        $karyawanModel = new Karyawan();
        if ($karyawanModel->isNikExists($data['nik'])) {
            setFlashMessage('error', 'NIK sudah terdaftar!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php');
            exit;
        }
        
        // Cek username sudah ada
        $userModel = new User();
        if ($userModel->isUsernameExists($data['username'])) {
            setFlashMessage('error', 'Username sudah digunakan!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php');
            exit;
        }
        
        // Upload foto (jika ada)
        if (isset($_FILES['foto_karyawan']) && $_FILES['foto_karyawan']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['foto_karyawan'], UPLOAD_KARYAWAN);
            if ($uploadResult['success']) {
                $data['foto_karyawan'] = $uploadResult['filename'];
            }
        }
        
        // Proses tambah karyawan
        $result = $karyawanModel->tambahKaryawan($data);
        
        if ($result['success']) {
            setFlashMessage('success', 'Karyawan berhasil ditambahkan!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
        } else {
            setFlashMessage('error', $result['message']);
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php');
        }
        exit;
    }
    
    /**
     * Update karyawan
     */
    public function update() {
        // Cek hanya admin yang bisa akses
        requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
            exit;
        }
        
        $idKaryawan = (int) ($_POST['id_karyawan'] ?? 0);
        
        // Ambil data lama
        $karyawanModel = new Karyawan();
        $karyawanLama = $karyawanModel->getKaryawanById($idKaryawan);
        
        if (!$karyawanLama) {
            setFlashMessage('error', 'Karyawan tidak ditemukan!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
            exit;
        }
        
        // Ambil data dari form
        $data = [
            'id_karyawan' => $idKaryawan,
            'nama' => sanitizeString($_POST['nama'] ?? ''),
            'alamat' => sanitizeString($_POST['alamat'] ?? ''),
            'no_telepon' => sanitizeString($_POST['no_telepon'] ?? ''),
            'nik' => sanitizeString($_POST['nik'] ?? ''),
            'foto_karyawan' => $karyawanLama['foto_karyawan']
        ];
        
        // Validasi input
        $validation = validateInputs($data, [
            'nama' => ['required'],
            'alamat' => ['required'],
            'no_telepon' => ['required', 'phone'],
            'nik' => ['required', 'nik']
        ]);
        
        if (!$validation['valid']) {
            $errors = [];
            foreach ($validation['errors'] as $field => $fieldErrors) {
                $errors = array_merge($errors, $fieldErrors);
            }
            setFlashMessage('error', implode('<br>', $errors));
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php?id=' . $idKaryawan);
            exit;
        }
        
        // Cek NIK sudah ada (exclude ID ini)
        if ($karyawanModel->isNikExists($data['nik'], $idKaryawan)) {
            setFlashMessage('error', 'NIK sudah terdaftar!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php?id=' . $idKaryawan);
            exit;
        }
        
        // Upload foto baru (jika ada)
        if (isset($_FILES['foto_karyawan']) && $_FILES['foto_karyawan']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['foto_karyawan'], UPLOAD_KARYAWAN, $karyawanLama['foto_karyawan']);
            if ($uploadResult['success']) {
                $data['foto_karyawan'] = $uploadResult['filename'];
            }
        }
        
        // Proses update
        $result = $karyawanModel->updateKaryawan($data);
        
        if ($result['success']) {
            setFlashMessage('success', 'Karyawan berhasil diupdate!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
        } else {
            setFlashMessage('error', $result['message']);
            header('Location: ' . BASE_URL . 'views/admin/karyawan_form.php?id=' . $idKaryawan);
        }
        exit;
    }
    
    /**
     * Hapus karyawan
     */
    public function hapus() {
        // Cek hanya admin yang bisa akses
        requireAdmin();
        
        $idKaryawan = (int) ($_GET['id'] ?? 0);
        
        if ($idKaryawan <= 0) {
            setFlashMessage('error', 'ID karyawan tidak valid!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
            exit;
        }
        
        // Cek karyawan ada
        $karyawanModel = new Karyawan();
        $karyawan = $karyawanModel->getKaryawanById($idKaryawan);
        
        if (!$karyawan) {
            setFlashMessage('error', 'Karyawan tidak ditemukan!');
            header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
            exit;
        }
        
        // Hapus karyawan
        $result = $karyawanModel->hapusKaryawan($idKaryawan);
        
        if ($result['success']) {
            // Hapus foto jika bukan default
            deleteFile($karyawan['foto_karyawan'], UPLOAD_KARYAWAN);
            
            setFlashMessage('success', 'Karyawan berhasil dihapus!');
        } else {
            setFlashMessage('error', $result['message']);
        }
        
        header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
        exit;
    }
}

// Handle request
if (isset($_GET['action'])) {
    $controller = new KaryawanController();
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
            header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
            break;
    }
} else {
    header('Location: ' . BASE_URL . 'views/admin/karyawan.php');
}
?>