<?php
/**
 * File: models/User.php
 * Model untuk autentikasi dan CRUD user (Admin/Kasir)
 */

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Login untuk Admin dan Kasir Web (Password PLAIN TEXT)
     */
    public function login($username, $password) {
        $sql = "SELECT u.*, k.nama, k.no_telepon, k.foto_karyawan 
                FROM users u 
                JOIN karyawan k ON u.id_karyawan = k.id_karyawan 
                WHERE u.username = :username";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        
        $user = $stmt->fetch();
        
        // Cek password PLAIN TEXT (tidak pakai hash)
        if ($user && $password === $user['password']) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Cek apakah username sudah ada
     */
    public function isUsernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as total FROM users 
                   WHERE username = :username AND id_user != :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['username' => $username, 'id' => $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM users WHERE username = :username";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['username' => $username]);
        }
        
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    /**
     * Mendapatkan user berdasarkan ID
     */
    public function getUserById($id) {
        $sql = "SELECT u.*, k.nama, k.alamat, k.no_telepon, k.nik, k.foto_karyawan 
                FROM users u 
                JOIN karyawan k ON u.id_karyawan = k.id_karyawan 
                WHERE u.id_user = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Get semua user
     */
    public function getAllUsers() {
        $sql = "SELECT u.*, k.nama, k.no_telepon 
                FROM users u 
                JOIN karyawan k ON u.id_karyawan = k.id_karyawan 
                ORDER BY u.created_at DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Update password user (Plain text, tidak di-hash)
     */
    public function updatePassword($idUser, $newPassword) {
        $sql = "UPDATE users SET password = :password WHERE id_user = :id_user";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'password' => $newPassword, // Plain text, tidak di-hash
            'id_user' => $idUser
        ]);
    }
}
?>