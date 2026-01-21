<?php
/**
 * File: models/Kaos.php
 * Model untuk CRUD Kaos
 */

class Kaos {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Tambah kaos baru
     */
    public function tambahKaos($data) {
        $sql = "INSERT INTO kaos (merek_kaos, type_kaos, warna_kaos, size, 
                harga_jual, harga_pokok, stok_kaos, foto_kaos) 
                VALUES (:merek_kaos, :type_kaos, :warna_kaos, :size, 
                :harga_jual, :harga_pokok, :stok_kaos, :foto_kaos)";
        
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                'merek_kaos' => $data['merek_kaos'],
                'type_kaos' => $data['type_kaos'],
                'warna_kaos' => $data['warna_kaos'],
                'size' => $data['size'],
                'harga_jual' => $data['harga_jual'],
                'harga_pokok' => $data['harga_pokok'],
                'stok_kaos' => $data['stok_kaos'],
                'foto_kaos' => $data['foto_kaos'] ?? 'default_kaos.jpg'
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Kaos berhasil ditambahkan'];
            }
            
            return ['success' => false, 'message' => 'Gagal menambahkan kaos'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Update kaos
     */
    public function updateKaos($data) {
        $sql = "UPDATE kaos 
                SET merek_kaos = :merek_kaos, type_kaos = :type_kaos, 
                    warna_kaos = :warna_kaos, size = :size, 
                    harga_jual = :harga_jual, harga_pokok = :harga_pokok, 
                    stok_kaos = :stok_kaos, foto_kaos = :foto_kaos 
                WHERE id_kaos = :id_kaos";
        
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                'merek_kaos' => $data['merek_kaos'],
                'type_kaos' => $data['type_kaos'],
                'warna_kaos' => $data['warna_kaos'],
                'size' => $data['size'],
                'harga_jual' => $data['harga_jual'],
                'harga_pokok' => $data['harga_pokok'],
                'stok_kaos' => $data['stok_kaos'],
                'foto_kaos' => $data['foto_kaos'],
                'id_kaos' => $data['id_kaos']
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Kaos berhasil diupdate'];
            }
            
            return ['success' => false, 'message' => 'Gagal update kaos'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Hapus kaos
     */
    public function hapusKaos($idKaos) {
        $sql = "DELETE FROM kaos WHERE id_kaos = :id_kaos";
        
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute(['id_kaos' => $idKaos]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Kaos berhasil dihapus'];
            }
            
            return ['success' => false, 'message' => 'Gagal hapus kaos'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get kaos by ID
     */
    public function getKaosById($id) {
        $sql = "SELECT * FROM kaos WHERE id_kaos = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Get semua kaos
     */
    public function getAllKaos() {
        $sql = "SELECT * FROM kaos ORDER BY merek_kaos, warna_kaos, size";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Get kaos dengan stok tersedia (untuk customer)
     */
    public function getKaosAvailable() {
        $sql = "SELECT * FROM kaos WHERE stok_kaos > 0 
                ORDER BY merek_kaos, warna_kaos, size";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Cari kaos (live search)
     */
    public function cariKaos($keyword) {
        $sql = "SELECT * FROM kaos 
                WHERE merek_kaos LIKE :keyword 
                OR warna_kaos LIKE :keyword 
                OR size LIKE :keyword 
                ORDER BY merek_kaos ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['keyword' => '%' . $keyword . '%']);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Update stok kaos
     */
    public function updateStok($idKaos, $jumlah) {
        $sql = "UPDATE kaos SET stok_kaos = stok_kaos + :jumlah WHERE id_kaos = :id_kaos";
        
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                'jumlah' => $jumlah,  // bisa + atau -
                'id_kaos' => $idKaos
            ]);
            
            return $result;
            
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Cek stok tersedia
     */
    public function cekStok($idKaos, $jumlahDibutuhkan) {
        $kaos = $this->getKaosById($idKaos);
        
        if ($kaos) {
            return $kaos['stok_kaos'] >= $jumlahDibutuhkan;
        }
        
        return false;
    }
    
    /**
     * Get total produk
     */
    public function getTotalProduk() {
        $sql = "SELECT COUNT(*) as total FROM kaos";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        
        return $result['total'];
    }
    
    /**
     * Get total stok semua produk
     */
    public function getTotalStok() {
        $sql = "SELECT SUM(stok_kaos) as total FROM kaos";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        
        return $result['total'] ?? 0;
    }
}
?>