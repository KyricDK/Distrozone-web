<?php
/**
 * File: models/Karyawan.php
 * Model untuk CRUD Karyawan
 */

class Karyawan {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Tambah karyawan baru beserta user
     */
    public function tambahKaryawan($data) {
        try {
            // Mulai transaksi
            $this->db->beginTransaction();
            
            // 1. Insert karyawan
            $sqlKaryawan = "INSERT INTO karyawan (nama, alamat, no_telepon, nik, foto_karyawan) 
                           VALUES (:nama, :alamat, :no_telepon, :nik, :foto_karyawan)";
            
            $stmtKaryawan = $this->db->prepare($sqlKaryawan);
            $stmtKaryawan->execute([
                'nama' => $data['nama'],
                'alamat' => $data['alamat'],
                'no_telepon' => $data['no_telepon'],
                'nik' => $data['nik'],
                'foto_karyawan' => $data['foto_karyawan'] ?? 'default.jpg'
            ]);
            
            // Dapatkan ID karyawan yang baru dibuat
            $idKaryawan = $this->db->lastInsertId();
            
            // 2. Insert user (password PLAIN TEXT, tidak di-hash)
            $sqlUser = "INSERT INTO users (id_karyawan, username, password, role) 
                       VALUES (:id_karyawan, :username, :password, :role)";
            
            $stmtUser = $this->db->prepare($sqlUser);
            $stmtUser->execute([
                'id_karyawan' => $idKaryawan,
                'username' => $data['username'],
                'password' => $data['password'], // Plain text, tidak di-hash
                'role' => $data['role']
            ]);
            
            // Commit transaksi
            $this->db->commit();
            
            return ['success' => true, 'message' => 'Karyawan berhasil ditambahkan'];
            
        } catch (PDOException $e) {
            // Rollback jika error
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Update karyawan
     */
    public function updateKaryawan($data) {
        $sql = "UPDATE karyawan 
                SET nama = :nama, alamat = :alamat, no_telepon = :no_telepon, 
                    nik = :nik, foto_karyawan = :foto_karyawan 
                WHERE id_karyawan = :id_karyawan";
        
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                'nama' => $data['nama'],
                'alamat' => $data['alamat'],
                'no_telepon' => $data['no_telepon'],
                'nik' => $data['nik'],
                'foto_karyawan' => $data['foto_karyawan'],
                'id_karyawan' => $data['id_karyawan']
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Karyawan berhasil diupdate'];
            }
            
            return ['success' => false, 'message' => 'Gagal update karyawan'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Hapus karyawan
     */
    public function hapusKaryawan($idKaryawan) {
        $sql = "DELETE FROM karyawan WHERE id_karyawan = :id_karyawan";
        
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute(['id_karyawan' => $idKaryawan]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Karyawan berhasil dihapus'];
            }
            
            return ['success' => false, 'message' => 'Gagal hapus karyawan'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get karyawan by ID
     */
    public function getKaryawanById($id) {
        $sql = "SELECT k.*, u.username, u.role 
                FROM karyawan k 
                LEFT JOIN users u ON k.id_karyawan = u.id_karyawan 
                WHERE k.id_karyawan = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Get semua karyawan
     */
    public function getAllKaryawan() {
        $sql = "SELECT k.*, u.username, u.role 
                FROM karyawan k 
                LEFT JOIN users u ON k.id_karyawan = u.id_karyawan 
                ORDER BY k.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Cari karyawan (live search)
     */
    public function cariKaryawan($keyword) {
        $sql = "SELECT k.*, u.username, u.role 
                FROM karyawan k 
                LEFT JOIN users u ON k.id_karyawan = u.id_karyawan 
                WHERE k.nama LIKE :keyword OR k.nik LIKE :keyword 
                ORDER BY k.nama ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['keyword' => '%' . $keyword . '%']);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Cek NIK sudah ada
     */
    public function isNikExists($nik, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as total FROM karyawan 
                   WHERE nik = :nik AND id_karyawan != :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['nik' => $nik, 'id' => $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM karyawan WHERE nik = :nik";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['nik' => $nik]);
        }
        
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
}
?>