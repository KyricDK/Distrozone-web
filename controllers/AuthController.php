<?php
/**
 * File: controllers/AuthController.php
 * Controller untuk proses login/logout (Karyawan & Customer)
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../helpers/session_helper.php';
require_once __DIR__ . '/../helpers/validation_helper.php';

class AuthController {
    
    /**
     * Proses login GABUNGAN (Karyawan & Customer)
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/auth/login.php');
            exit;
        }
        
        $username = sanitizeString($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validasi input
        if (isEmpty($username) || isEmpty($password)) {
            setFlashMessage('error', 'Username dan password wajib diisi!');
            header('Location: ' . BASE_URL . 'views/auth/login.php');
            exit;
        }
        
        // 1. CEK DI TABEL USERS (Admin/Kasir Web)
        $userModel = new User();
        $user = $userModel->login($username, $password);
        
        if ($user) {
            // Login sebagai Admin/Kasir
            setUserSession($user);
            
            // Redirect sesuai role
            if ($user['role'] === 'admin') {
                header('Location: ' . BASE_URL . 'views/admin/dashboard.php');
            } else if ($user['role'] === 'kasir_web') {
                header('Location: ' . BASE_URL . 'views/kasir/dashboard.php');
            } else {
                // Role lain (kasir_desktop tidak boleh login via web)
                logoutUser();
                setFlashMessage('error', 'Anda tidak memiliki akses ke aplikasi web!');
                header('Location: ' . BASE_URL . 'views/auth/login.php');
            }
            exit;
        }
        
        // 2. CEK DI TABEL CUSTOMER
        $customerModel = new Customer();
        $customer = $customerModel->login($username, $password);
        
        if ($customer && $customer !== false) {
            // Login sebagai Customer
            setCustomerSession($customer);
            header('Location: ' . BASE_URL . 'views/customer/home.php');
            exit;
        }
        
        // Username/Password salah
        setFlashMessage('error', 'Username atau password salah!');
        header('Location: ' . BASE_URL . 'views/auth/login.php');
        exit;
    }
    
    /**
     * Proses register customer
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'views/auth/register.php');
            exit;
        }
        
        // Ambil data dari form
        $data = [
            'nama' => sanitizeString($_POST['nama'] ?? ''),
            'alamat' => sanitizeString($_POST['alamat'] ?? ''),
            'no_telepon' => sanitizeString($_POST['no_telepon'] ?? ''),
            'email' => sanitizeString($_POST['email'] ?? ''),
            'username' => sanitizeString($_POST['username'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? ''
        ];
        
        // Validasi input
        $validation = validateInputs($data, [
            'nama' => ['required'],
            'alamat' => ['required'],
            'no_telepon' => ['required', 'phone'],
            'email' => ['required', 'email'],
            'username' => ['required', 'username'],
            'password' => ['required', 'password']
        ]);
        
        if (!$validation['valid']) {
            $errors = [];
            foreach ($validation['errors'] as $field => $fieldErrors) {
                $errors = array_merge($errors, $fieldErrors);
            }
            setFlashMessage('error', implode('<br>', $errors));
            header('Location: ' . BASE_URL . 'views/auth/register.php');
            exit;
        }
        
        // Validasi password confirmation
        if ($data['password'] !== $data['confirm_password']) {
            setFlashMessage('error', 'Konfirmasi password tidak cocok!');
            header('Location: ' . BASE_URL . 'views/auth/register.php');
            exit;
        }
        
        // Proses register
        $customerModel = new Customer();
        $result = $customerModel->register($data);
        
        if ($result['success']) {
            setFlashMessage('success', 'Registrasi berhasil! Silakan login.');
            header('Location: ' . BASE_URL . 'views/auth/login.php');
        } else {
            setFlashMessage('error', $result['message']);
            header('Location: ' . BASE_URL . 'views/auth/register.php');
        }
        exit;
    }
    
    /**
     * Logout
     */
    public function logout() {
        // Logout semua (user dan customer)
        logoutAll();
        
        setFlashMessage('success', 'Anda telah logout.');
        header('Location: ' . BASE_URL . 'views/auth/login.php');
        exit;
    }
}

// Handle request
if (isset($_GET['action'])) {
    $controller = new AuthController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'login':
            $controller->login();
            break;
        case 'register':
            $controller->register();
            break;
        case 'logout':
            $controller->logout();
            break;
        default:
            header('Location: ' . BASE_URL . 'views/auth/login.php');
            break;
    }
} else {
    header('Location: ' . BASE_URL . 'views/auth/login.php');
}
?>