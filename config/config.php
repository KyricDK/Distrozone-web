<?php
/**
 * File: config/config.php
 * Konfigurasi umum aplikasi
 */

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Base URL (sesuaikan dengan lokasi project Anda)
define('BASE_URL', 'http://localhost/DistroZoneWeb/');

// Path
define('ROOT_PATH', dirname(__DIR__) . '/');
define('UPLOAD_PATH', ROOT_PATH . 'public/uploads/');

// Upload folder paths
define('UPLOAD_KAOS', UPLOAD_PATH . 'kaos/');
define('UPLOAD_KARYAWAN', UPLOAD_PATH . 'karyawan/');
define('UPLOAD_BUKTI_TRANSFER', UPLOAD_PATH . 'bukti_transfer/');

// Upload URL paths (untuk akses via browser)
define('UPLOAD_KAOS_URL', BASE_URL . 'public/uploads/kaos/');
define('UPLOAD_KARYAWAN_URL', BASE_URL . 'public/uploads/karyawan/');
define('UPLOAD_BUKTI_TRANSFER_URL', BASE_URL . 'public/uploads/bukti_transfer/');

// Max file size (5MB)
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

// Allowed file extensions
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'gif']);

// Nama toko
define('NAMA_TOKO', 'DistroZone');
define('ALAMAT_TOKO', 'Jln. Raya Pegangsaan Timur No.29H Kelapa Gading Jakarta');

// Jam operasional (bisa diambil dari database, ini sebagai default)
define('JAM_BUKA_OFFLINE', '10:00');
define('JAM_TUTUP_OFFLINE', '20:00');
define('HARI_LIBUR_OFFLINE', 'Senin');
define('JAM_BUKA_ONLINE', '10:00');
define('JAM_TUTUP_ONLINE', '17:00');

// Error reporting (development mode)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>