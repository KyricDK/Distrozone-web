<?php
/**
 * File: index.php
 * Entry Point Aplikasi DistroZone
 * 
 * Fungsi:
 * - Redirect ke halaman yang sesuai berdasarkan status login
 * - Jika belum login -> redirect ke login
 * - Jika sudah login -> redirect ke dashboard sesuai role
 */

// Load config dan helpers
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/helpers/session_helper.php';

// Cek status login
if (isUserLoggedIn()) {
    // User (Admin/Kasir) sudah login
    // Redirect ke dashboard sesuai role
    
    if (isAdmin()) {
        // Admin -> redirect ke dashboard admin
        header('Location: ' . BASE_URL . 'views/admin/dashboard.php');
    } elseif (isKasirWeb()) {
        // Kasir Web -> redirect ke dashboard kasir
        header('Location: ' . BASE_URL . 'views/kasir/dashboard.php');
    } else {
        // Role lain (kasir_desktop tidak boleh akses web)
        logoutUser();
        setFlashMessage('error', 'Anda tidak memiliki akses ke aplikasi web!');
        header('Location: ' . BASE_URL . 'views/auth/login.php');
    }
    exit;
    
} elseif (isCustomerLoggedIn()) {
    // Customer sudah login
    // Redirect ke halaman customer home
    header('Location: ' . BASE_URL . 'views/customer/home.php');
    exit;
    
} else {
    // Belum login
    // Redirect ke halaman login
    header('Location: ' . BASE_URL . 'views/auth/login.php');
    exit;
}
?>