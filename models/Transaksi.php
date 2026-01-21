<?php
/**
 * File: models/Transaksi.php
 * Model untuk proses transaksi online
 */

class Transaksi {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Generate kode transaksi unik
     * Format: TRX-YYYYMMDD-XXX
     */
    public function generateKodeTransaksi() {
        $today = date('Ymd');
        $prefix = 'TRX-' . $today . '-';
        
        $sql = "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal_transaksi) = CURDATE()";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        
        $count = $result['total'] + 1;
        return $prefix . str_pad($count, 3, '0', STR_PAD_LEFT);
    }
    
    /**
     * Buat transaksi online (dari customer)
     */
    public function buatTransaksiOnline($idCustomer, $items, $alamatPengiriman, $wilayah) {
        try {
            $this->db->beginTransaction();
            
            // 1. Hitung total harga produk
            $totalHargaProduk = 0;
            $totalJumlahKaos = 0;
            
            foreach ($items as $item) {
                $totalHargaProduk += $item['harga_jual'] * $item['jumlah'];
                $totalJumlahKaos += $item['jumlah'];
            }
            
            // 2. Hitung ongkir
            $ongkirData = hitungOngkir($wilayah, $totalJumlahKaos);
            
            if ($ongkirData['error']) {
                $this->db->rollBack();
                return ['success' => false, 'message' => $ongkirData['message']];
            }
            
            $ongkir = $ongkirData['ongkir'];
            $beratKg = $ongkirData['berat_kg'];
            $totalHarga = $totalHargaProduk + $ongkir;
            
            // 3. Generate kode transaksi
            $kodeTransaksi = $this->generateKodeTransaksi();
            
            // 4. Insert transaksi
            $sqlTransaksi = "INSERT INTO transaksi 
                            (kode_transaksi, id_customer, jenis_transaksi, total_harga, 
                             status_transaksi, tanggal_transaksi) 
                            VALUES (:kode_transaksi, :id_customer, 'online', :total_harga, 
                                    'pending', NOW())";
            
            $stmtTransaksi = $this->db->prepare($sqlTransaksi);
            $stmtTransaksi->execute([
                'kode_transaksi' => $kodeTransaksi,
                'id_customer' => $idCustomer,
                'total_harga' => $totalHarga
            ]);
            
            $idTransaksi = $this->db->lastInsertId();
            
            // 5. Insert detail transaksi
            $sqlDetail = "INSERT INTO detail_transaksi 
                         (id_transaksi, id_kaos, jumlah, harga_jual_saat_ini, 
                          harga_pokok_saat_ini, subtotal) 
                         VALUES (:id_transaksi, :id_kaos, :jumlah, :harga_jual_saat_ini, 
                                 :harga_pokok_saat_ini, :subtotal)";
            
            $stmtDetail = $this->db->prepare($sqlDetail);
            
            foreach ($items as $item) {
                $subtotal = $item['harga_jual'] * $item['jumlah'];
                
                $stmtDetail->execute([
                    'id_transaksi' => $idTransaksi,
                    'id_kaos' => $item['id_kaos'],
                    'jumlah' => $item['jumlah'],
                    'harga_jual_saat_ini' => $item['harga_jual'],
                    'harga_pokok_saat_ini' => $item['harga_pokok'],
                    'subtotal' => $subtotal
                ]);
            }
            
            // 6. Insert pengiriman
            $sqlPengiriman = "INSERT INTO pengiriman 
                             (id_transaksi, alamat_pengiriman, wilayah, berat_kg, ongkir, status_pengiriman) 
                             VALUES (:id_transaksi, :alamat_pengiriman, :wilayah, :berat_kg, :ongkir, 'Belum Dikirim')";
            
            $stmtPengiriman = $this->db->prepare($sqlPengiriman);
            $stmtPengiriman->execute([
                'id_transaksi' => $idTransaksi,
                'alamat_pengiriman' => $alamatPengiriman,
                'wilayah' => $wilayah,
                'berat_kg' => $beratKg,
                'ongkir' => $ongkir
            ]);
            
            // 7. Insert pembayaran (pending)
            $sqlPembayaran = "INSERT INTO pembayaran 
                             (id_transaksi, metode_pembayaran, jumlah_bayar, tanggal_bayar) 
                             VALUES (:id_transaksi, 'Transfer Bank', :jumlah_bayar, NOW())";
            
            $stmtPembayaran = $this->db->prepare($sqlPembayaran);
            $stmtPembayaran->execute([
                'id_transaksi' => $idTransaksi,
                'jumlah_bayar' => $totalHarga
            ]);
            
            $this->db->commit();
            
            return [
                'success' => true,
                'message' => 'Transaksi berhasil dibuat',
                'id_transaksi' => $idTransaksi,
                'kode_transaksi' => $kodeTransaksi,
                'total_harga' => $totalHarga,
                'ongkir' => $ongkir
            ];
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Upload bukti transfer
     */
    public function uploadBuktiTransfer($idTransaksi, $buktiTransfer) {
        $sql = "UPDATE pembayaran SET bukti_transfer = :bukti_transfer 
                WHERE id_transaksi = :id_transaksi";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'bukti_transfer' => $buktiTransfer,
                'id_transaksi' => $idTransaksi
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Verifikasi pembayaran (oleh kasir web)
     */
    public function verifikasiPembayaran($idTransaksi, $idUser) {
        try {
            $this->db->beginTransaction();
            
            // 1. Update status transaksi
            $sqlTransaksi = "UPDATE transaksi SET status_transaksi = 'verified' 
                            WHERE id_transaksi = :id_transaksi";
            $stmtTransaksi = $this->db->prepare($sqlTransaksi);
            $stmtTransaksi->execute(['id_transaksi' => $idTransaksi]);
            
            // 2. Update pembayaran
            $sqlPembayaran = "UPDATE pembayaran 
                             SET verified_at = NOW(), verified_by = :verified_by 
                             WHERE id_transaksi = :id_transaksi";
            $stmtPembayaran = $this->db->prepare($sqlPembayaran);
            $stmtPembayaran->execute([
                'verified_by' => $idUser,
                'id_transaksi' => $idTransaksi
            ]);
            
            // 3. Kurangi stok
            $sqlDetail = "SELECT id_kaos, jumlah FROM detail_transaksi WHERE id_transaksi = :id_transaksi";
            $stmtDetail = $this->db->prepare($sqlDetail);
            $stmtDetail->execute(['id_transaksi' => $idTransaksi]);
            $details = $stmtDetail->fetchAll();
            
            $kaosModel = new Kaos();
            foreach ($details as $detail) {
                $kaosModel->updateStok($detail['id_kaos'], -$detail['jumlah']);
            }
            
            $this->db->commit();
            
            return ['success' => true, 'message' => 'Pembayaran berhasil diverifikasi'];
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get transaksi by ID
     */
    public function getTransaksiById($id) {
        $sql = "SELECT t.*, c.nama as nama_customer, c.email, c.no_telepon,
                       u.username as kasir_verifikasi, k.nama as nama_kasir
                FROM transaksi t
                LEFT JOIN customer c ON t.id_customer = c.id_customer
                LEFT JOIN users u ON t.id_user = u.id_user
                LEFT JOIN karyawan k ON u.id_karyawan = k.id_karyawan
                WHERE t.id_transaksi = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Get detail transaksi
     */
    public function getDetailTransaksi($idTransaksi) {
        $sql = "SELECT dt.*, ka.merek_kaos, ka.warna_kaos, ka.size, ka.type_kaos, ka.foto_kaos
                FROM detail_transaksi dt
                JOIN kaos ka ON dt.id_kaos = ka.id_kaos
                WHERE dt.id_transaksi = :id_transaksi";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_transaksi' => $idTransaksi]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get data pengiriman
     */
    public function getPengiriman($idTransaksi) {
        $sql = "SELECT * FROM pengiriman WHERE id_transaksi = :id_transaksi";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_transaksi' => $idTransaksi]);
        
        return $stmt->fetch();
    }
    
    /**
     * Get data pembayaran
     */
    public function getPembayaran($idTransaksi) {
        $sql = "SELECT p.*, u.username as kasir_verifikasi, k.nama as nama_kasir
                FROM pembayaran p
                LEFT JOIN users u ON p.verified_by = u.id_user
                LEFT JOIN karyawan k ON u.id_karyawan = k.id_karyawan
                WHERE p.id_transaksi = :id_transaksi";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_transaksi' => $idTransaksi]);
        
        return $stmt->fetch();
    }
    
    /**
     * Get transaksi customer
     */
    public function getTransaksiByCustomer($idCustomer) {
        $sql = "SELECT * FROM transaksi 
                WHERE id_customer = :id_customer 
                ORDER BY tanggal_transaksi DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_customer' => $idCustomer]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get transaksi pending (untuk kasir web)
     */
    public function getTransaksiPending() {
        $sql = "SELECT t.*, c.nama as nama_customer, c.email, c.no_telepon
                FROM transaksi t
                JOIN customer c ON t.id_customer = c.id_customer
                WHERE t.status_transaksi = 'pending' AND t.jenis_transaksi = 'online'
                ORDER BY t.tanggal_transaksi DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get semua transaksi dengan filter
     */
    public function getAllTransaksi($startDate = null, $endDate = null, $status = null) {
        $sql = "SELECT t.*, 
                       c.nama as nama_customer,
                       k.nama as nama_kasir
                FROM transaksi t
                LEFT JOIN customer c ON t.id_customer = c.id_customer
                LEFT JOIN users u ON t.id_user = u.id_user
                LEFT JOIN karyawan k ON u.id_karyawan = k.id_karyawan
                WHERE 1=1";
        
        $params = [];
        
        if ($startDate) {
            $sql .= " AND DATE(t.tanggal_transaksi) >= :start_date";
            $params['start_date'] = $startDate;
        }
        
        if ($endDate) {
            $sql .= " AND DATE(t.tanggal_transaksi) <= :end_date";
            $params['end_date'] = $endDate;
        }
        
        if ($status) {
            $sql .= " AND t.status_transaksi = :status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY t.tanggal_transaksi DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
}
?>