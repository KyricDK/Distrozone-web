<?php
/**
 * File: models/Laporan.php
 * Model untuk generate laporan keuangan dan laba rugi
 */

class Laporan {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get laporan untuk kasir tertentu
     */
    public function getLaporanKasir($idUser, $startDate, $endDate) {
        $sql = "SELECT 
                    COUNT(DISTINCT t.id_transaksi) as total_transaksi,
                    SUM(dt.subtotal) as total_pendapatan,
                    SUM(dt.harga_pokok_saat_ini * dt.jumlah) as total_hpp
                FROM transaksi t
                JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
                WHERE t.id_user = :id_user
                AND t.status_transaksi IN ('completed', 'verified')
                AND DATE(t.tanggal_transaksi) BETWEEN :start_date AND :end_date";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_user' => $idUser,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        
        $result = $stmt->fetch();
        
        $totalPendapatan = $result['total_pendapatan'] ?? 0;
        $totalHPP = $result['total_hpp'] ?? 0;
        $labaKotor = $totalPendapatan - $totalHPP;
        $persentaseLaba = $totalPendapatan > 0 ? ($labaKotor / $totalPendapatan) * 100 : 0;
        
        return [
            'total_transaksi' => $result['total_transaksi'] ?? 0,
            'total_pendapatan' => $totalPendapatan,
            'total_hpp' => $totalHPP,
            'laba_kotor' => $labaKotor,
            'persentase_laba' => round($persentaseLaba, 2)
        ];
    }
    
    /**
     * Get laporan untuk admin (semua kasir)
     */
    public function getLaporanAdmin($startDate, $endDate) {
        $sql = "SELECT 
                    COUNT(DISTINCT t.id_transaksi) as total_transaksi,
                    SUM(dt.subtotal) as total_pendapatan,
                    SUM(dt.harga_pokok_saat_ini * dt.jumlah) as total_hpp
                FROM transaksi t
                JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
                WHERE t.status_transaksi IN ('completed', 'verified')
                AND DATE(t.tanggal_transaksi) BETWEEN :start_date AND :end_date";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        
        $result = $stmt->fetch();
        
        $totalPendapatan = $result['total_pendapatan'] ?? 0;
        $totalHPP = $result['total_hpp'] ?? 0;
        $labaKotor = $totalPendapatan - $totalHPP;
        $persentaseLaba = $totalPendapatan > 0 ? ($labaKotor / $totalPendapatan) * 100 : 0;
        
        return [
            'total_transaksi' => $result['total_transaksi'] ?? 0,
            'total_pendapatan' => $totalPendapatan,
            'total_hpp' => $totalHPP,
            'laba_kotor' => $labaKotor,
            'persentase_laba' => round($persentaseLaba, 2)
        ];
    }
    
    /**
     * Get laporan per kasir
     */
    public function getLaporanPerKasir($startDate, $endDate) {
        $sql = "SELECT 
                    k.nama as nama_kasir,
                    u.role,
                    COUNT(DISTINCT t.id_transaksi) as total_transaksi,
                    SUM(dt.subtotal) as total_pendapatan,
                    SUM(dt.harga_pokok_saat_ini * dt.jumlah) as total_hpp
                FROM transaksi t
                JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
                JOIN users u ON t.id_user = u.id_user
                JOIN karyawan k ON u.id_karyawan = k.id_karyawan
                WHERE t.status_transaksi IN ('completed', 'verified')
                AND DATE(t.tanggal_transaksi) BETWEEN :start_date AND :end_date
                GROUP BY k.id_karyawan, k.nama, u.role
                ORDER BY total_pendapatan DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        
        $results = $stmt->fetchAll();
        
        foreach ($results as &$row) {
            $totalPendapatan = $row['total_pendapatan'] ?? 0;
            $totalHPP = $row['total_hpp'] ?? 0;
            $labaKotor = $totalPendapatan - $totalHPP;
            $persentaseLaba = $totalPendapatan > 0 ? ($labaKotor / $totalPendapatan) * 100 : 0;
            
            $row['laba_kotor'] = $labaKotor;
            $row['persentase_laba'] = round($persentaseLaba, 2);
        }
        
        return $results;
    }
    
    /**
     * Get produk terlaris
     */
    public function getProdukTerlaris($startDate, $endDate, $limit = 10) {
        $sql = "SELECT 
                    k.id_kaos,
                    k.merek_kaos,
                    k.warna_kaos,
                    k.size,
                    k.foto_kaos,
                    SUM(dt.jumlah) as total_terjual,
                    SUM(dt.subtotal) as total_pendapatan
                FROM detail_transaksi dt
                JOIN kaos k ON dt.id_kaos = k.id_kaos
                JOIN transaksi t ON dt.id_transaksi = t.id_transaksi
                WHERE t.status_transaksi IN ('completed', 'verified')
                AND DATE(t.tanggal_transaksi) BETWEEN :start_date AND :end_date
                GROUP BY k.id_kaos
                ORDER BY total_terjual DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get statistik penjualan per hari
     */
    public function getPenjualanPerHari($startDate, $endDate) {
        $sql = "SELECT 
                    DATE(tanggal_transaksi) as tanggal,
                    COUNT(*) as total_transaksi,
                    SUM(total_harga) as total_penjualan
                FROM transaksi
                WHERE status_transaksi IN ('completed', 'verified')
                AND DATE(tanggal_transaksi) BETWEEN :start_date AND :end_date
                GROUP BY DATE(tanggal_transaksi)
                ORDER BY tanggal ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get transaksi per jenis (offline/online)
     */
    public function getTransaksiPerJenis($startDate, $endDate) {
        $sql = "SELECT 
                    jenis_transaksi,
                    COUNT(*) as total_transaksi,
                    SUM(total_harga) as total_penjualan
                FROM transaksi
                WHERE status_transaksi IN ('completed', 'verified')
                AND DATE(tanggal_transaksi) BETWEEN :start_date AND :end_date
                GROUP BY jenis_transaksi";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get ringkasan dashboard
     */
    public function getDashboardSummary() {
        $today = date('Y-m-d');
        $thisMonth = date('Y-m-01');
        
        // Transaksi hari ini
        $sqlToday = "SELECT COUNT(*) as total, SUM(total_harga) as pendapatan
                     FROM transaksi
                     WHERE DATE(tanggal_transaksi) = :today
                     AND status_transaksi IN ('completed', 'verified')";
        $stmtToday = $this->db->prepare($sqlToday);
        $stmtToday->execute(['today' => $today]);
        $today_data = $stmtToday->fetch();
        
        // Transaksi bulan ini
        $sqlMonth = "SELECT COUNT(*) as total, SUM(total_harga) as pendapatan
                     FROM transaksi
                     WHERE DATE(tanggal_transaksi) >= :this_month
                     AND status_transaksi IN ('completed', 'verified')";
        $stmtMonth = $this->db->prepare($sqlMonth);
        $stmtMonth->execute(['this_month' => $thisMonth]);
        $month_data = $stmtMonth->fetch();
        
        // Transaksi pending
        $sqlPending = "SELECT COUNT(*) as total FROM transaksi 
                       WHERE status_transaksi = 'pending'";
        $stmtPending = $this->db->query($sqlPending);
        $pending_data = $stmtPending->fetch();
        
        // Total customer
        $sqlCustomer = "SELECT COUNT(*) as total FROM customer";
        $stmtCustomer = $this->db->query($sqlCustomer);
        $customer_data = $stmtCustomer->fetch();
        
        return [
            'transaksi_hari_ini' => $today_data['total'] ?? 0,
            'pendapatan_hari_ini' => $today_data['pendapatan'] ?? 0,
            'transaksi_bulan_ini' => $month_data['total'] ?? 0,
            'pendapatan_bulan_ini' => $month_data['pendapatan'] ?? 0,
            'transaksi_pending' => $pending_data['total'] ?? 0,
            'total_customer' => $customer_data['total'] ?? 0
        ];
    }
}
?>