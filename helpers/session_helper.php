<?php
/**
 * File: helpers/session_helper.php
 * Helper untuk session management
 */

// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Set session untuk user (admin/kasir)
 */
function setUserSession($user) {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id'] = $user['id_user'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_name'] = $user['nama'];
    $_SESSION['user_username'] = $user['username'];
    $_SESSION['user_foto'] = $user['foto_karyawan'];
}

/**
 * Set session untuk customer
 */
function setCustomerSession($customer) {
    $_SESSION['customer_logged_in'] = true;
    $_SESSION['customer_id'] = $customer['id_customer'];
    $_SESSION['customer_name'] = $customer['nama'];
    $_SESSION['customer_username'] = $customer['username'];
    $_SESSION['customer_email'] = $customer['email'];
}

/**
 * Cek apakah user sudah login
 */
function isUserLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

/**
 * Cek apakah customer sudah login
 */
function isCustomerLoggedIn() {
    return isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true;
}

/**
 * Cek role user
 */
function isAdmin() {
    return isUserLoggedIn() && $_SESSION['user_role'] === 'admin';
}

function isKasirWeb() {
    return isUserLoggedIn() && $_SESSION['user_role'] === 'kasir_web';
}

/**
 * Get user ID
 */
function getUserId() {
    return isUserLoggedIn() ? $_SESSION['user_id'] : null;
}

/**
 * Get customer ID
 */
function getCustomerId() {
    return isCustomerLoggedIn() ? $_SESSION['customer_id'] : null;
}

/**
 * Get user name
 */
function getUserName() {
    if (isUserLoggedIn()) {
        return $_SESSION['user_name'];
    } elseif (isCustomerLoggedIn()) {
        return $_SESSION['customer_name'];
    }
    return 'Guest';
}

/**
 * Logout user
 */
function logoutUser() {
    unset($_SESSION['user_logged_in']);
    unset($_SESSION['user_id']);
    unset($_SESSION['user_role']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_username']);
    unset($_SESSION['user_foto']);
}

/**
 * Logout customer
 */
function logoutCustomer() {
    unset($_SESSION['customer_logged_in']);
    unset($_SESSION['customer_id']);
    unset($_SESSION['customer_name']);
    unset($_SESSION['customer_username']);
    unset($_SESSION['customer_email']);
}

/**
 * Logout semua (user dan customer)
 */
function logoutAll() {
    session_destroy();
    session_start();
}

/**
 * Redirect jika tidak login (untuk admin/kasir)
 */
function requireLogin($redirectTo = 'auth/login.php') {
    if (!isUserLoggedIn()) {
        header("Location: " . BASE_URL . $redirectTo);
        exit;
    }
}

/**
 * Redirect jika customer tidak login
 */
function requireCustomerLogin($redirectTo = 'auth/login.php') {
    if (!isCustomerLoggedIn()) {
        header("Location: " . BASE_URL . $redirectTo);
        exit;
    }
}

/**
 * Redirect jika bukan admin
 */
function requireAdmin($redirectTo = 'index.php') {
    requireLogin();
    if (!isAdmin()) {
        header("Location: " . BASE_URL . $redirectTo);
        exit;
    }
}

/**
 * Redirect jika bukan kasir web
 */
function requireKasirWeb($redirectTo = 'index.php') {
    requireLogin();
    if (!isKasirWeb()) {
        header("Location: " . BASE_URL . $redirectTo);
        exit;
    }
}

/**
 * Set flash message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type, // success, error, warning, info
        'message' => $message
    ];
}

/**
 * Get dan hapus flash message
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Display flash message HTML
 */
function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $type = $flash['type'];
        $message = htmlspecialchars($flash['message']);
        
        $alertClass = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ];
        
        $class = $alertClass[$type] ?? 'alert-info';
        
        echo "<div class='alert {$class} alert-dismissible fade show' role='alert'>";
        echo $message;
        echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
        echo "</div>";
    }
}
?>