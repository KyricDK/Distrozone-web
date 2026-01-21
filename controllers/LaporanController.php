<?php
/**
 * File: controllers/LaporanController.php
 * Controller untuk generate dan tampilkan laporan
 */

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Laporan.php';
require_once __DIR__ . '/../helpers/session_helper.php';

class LaporanController {
    
    /**
     * Get laporan kasir (untuk kasir yang login)
     */
    public function laporanKasir() {
        // Cek login kasir web
        requireKasirWeb();
        
        $idUser = getUserId();
        $startDate = $_GET['start_date'] ?? date('Y-m-01'); // Awal bulan
        $endDate = $_GET['end_date'] ?? date('Y-m-d'); // Hari ini
        
        $laporanModel = new Laporan();
        $laporan = $laporanModel->getLaporanKasir($idUser, $startDate, $endDate);
        
        // Return sebagai JSON jika AJAX request
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode($laporan);
            exit;
        }
        
        // Atau return data untuk view
        return $laporan;
    }
    
    /**
     * Get laporan admin (semua kasir)
     */
    public function laporanAdmin() {
        // Cek login admin
        requireAdmin();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01'); // Awal bulan
        $endDate = $_GET['end_date'] ?? date('Y-m-d'); // Hari ini
        
        $laporanModel = new Laporan();
        $laporan = $laporanModel->getLaporanAdmin($startDate, $endDate);
        
        // Return sebagai JSON jika AJAX request
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode($laporan);
            exit;
        }
        
        // Atau return data untuk view
        return $laporan;
    }
    
    /**
     * Get laporan per kasir (untuk admin)
     */
    public function laporanPerKasir() {
        // Cek login admin
        requireAdmin();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        $laporanModel = new Laporan();
        $laporan = $laporanModel->getLaporanPerKasir($startDate, $endDate);
        
        // Return sebagai JSON jika AJAX request
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode($laporan);
            exit;
        }
        
        return $laporan;
    }
    
    /**
     * Get produk terlaris
     */
    public function produkTerlaris() {
        // Login required
        requireLogin();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $limit = (int) ($_GET['limit'] ?? 10);
        
        $laporanModel = new Laporan();
        $produk = $laporanModel->getProdukTerlaris($startDate, $endDate, $limit);
        
        // Return sebagai JSON
        header('Content-Type: application/json');
        echo json_encode($produk);
        exit;
    }
    
    /**
     * Get penjualan per hari (untuk grafik)
     */
    public function penjualanPerHari() {
        // Login required
        requireLogin();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        $laporanModel = new Laporan();
        $data = $laporanModel->getPenjualanPerHari($startDate, $endDate);
        
        // Return sebagai JSON untuk Chart.js
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Get transaksi per jenis (offline/online)
     */
    public function transaksiPerJenis() {
        // Login required
        requireLogin();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        $laporanModel = new Laporan();
        $data = $laporanModel->getTransaksiPerJenis($startDate, $endDate);
        
        // Return sebagai JSON untuk Chart.js
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Get summary dashboard
     */
    public function dashboardSummary() {
        // Login required
        requireLogin();
        
        $laporanModel = new Laporan();
        $summary = $laporanModel->getDashboardSummary();
        
        // Return sebagai JSON
        header('Content-Type: application/json');
        echo json_encode($summary);
        exit;
    }
    
    /**
     * Export laporan ke Excel (placeholder)
     */
    public function exportExcel() {
        // Login required
        requireLogin();
        
        // TODO: Implement export Excel menggunakan PHPSpreadsheet atau library lain
        setFlashMessage('info', 'Fitur export Excel akan segera tersedia');
        header('Location: ' . BASE_URL . 'views/admin/laporan.php');
        exit;
    }
    
    /**
     * Export laporan ke PDF (placeholder)
     */
    public function exportPDF() {
        // Login required
        requireLogin();
        
        // TODO: Implement export PDF menggunakan TCPDF atau library lain
        setFlashMessage('info', 'Fitur export PDF akan segera tersedia');
        header('Location: ' . BASE_URL . 'views/admin/laporan.php');
        exit;
    }
}

// Handle request
if (isset($_GET['action'])) {
    $controller = new LaporanController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'laporan_kasir':
            $controller->laporanKasir();
            break;
        case 'laporan_admin':
            $controller->laporanAdmin();
            break;
        case 'laporan_per_kasir':
            $controller->laporanPerKasir();
            break;
        case 'produk_terlaris':
            $controller->produkTerlaris();
            break;
        case 'penjualan_per_hari':
            $controller->penjualanPerHari();
            break;
        case 'transaksi_per_jenis':
            $controller->transaksiPerJenis();
            break;
        case 'dashboard_summary':
            $controller->dashboardSummary();
            break;
        case 'export_excel':
            $controller->exportExcel();
            break;
        case 'export_pdf':
            $controller->exportPDF();
            break;
        default:
            header('Location: ' . BASE_URL);
            break;
    }
} else {
    header('Location: ' . BASE_URL);
}
?>