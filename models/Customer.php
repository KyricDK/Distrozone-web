<?php
/**
 * File: models/Customer.php
 * Model untuk autentikasi dan CRUD customer
 */

class Customer {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Login customer
     */
    public function login($username, $password) {
        $sql = "SELECT * FROM customer WHERE username = :username";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        
        $customer = $stmt->fetch();
        
        if ($customer && password_verify($password, $customer['password'])) {
            return $customer;
        }
        
        return false;
    }
    
    /**
     * Register customer baru
     */
    public function register($data) {
        // Cek username dan email sudah ada atau belum
        if ($this->isUsernameExists($data['username'])) {
            return ['success' => false, 'message' => 'Username sudah digunakan'];
        }
        
        if ($this->isEmailExists($data['email'])) {
            return ['success' => false, 'message' => 'Email sudah digunakan'];
        }
        
        $sql = "INSERT INTO customer (nama, alamat, no_telepon, email, username, password) 
                VALUES (:nama, :alamat, :no_telepon, :email, :username, :password)";
        
        $stmt = $this->db->prepare($sql);
        
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        
        try {
            $result = $stmt->execute([
                'nama' => $data['nama'],
                'alamat' => $data['alamat'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'username' => $data['username'],
                'password' => $hashedPassword
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Registrasi berhasil'];
            }
            
            return ['success' => false, 'message' => 'Registrasi gagal'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Cek username sudah ada
     */
    public function isUsernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as total FROM customer 
                   WHERE username = :username AND id_customer != :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['username' => $username, 'id' => $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM customer WHERE username = :username";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['username' => $username]);
        }
        
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    /**
     * Cek email sudah ada
     */
    public function isEmailExists($email, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) as total FROM customer 
                   WHERE email = :email AND id_customer != :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['email' => $email, 'id' => $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM customer WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['email' => $email]);
        }
        
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    /**
     * Get customer by ID
     */
    public function getCustomerById($id) {
        $sql = "SELECT * FROM customer WHERE id_customer = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return $stmt->fetch();
    }
    
    /**
     * Get semua customer
     */
    public function getAllCustomers() {
        $sql = "SELECT * FROM customer ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Update profile customer
     */
    public function updateProfile($data) {
        $sql = "UPDATE customer 
                SET nama = :nama, alamat = :alamat, no_telepon = :no_telepon, email = :email 
                WHERE id_customer = :id_customer";
        
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                'nama' => $data['nama'],
                'alamat' => $data['alamat'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'id_customer' => $data['id_customer']
            ]);
            
            return ['success' => $result, 'message' => $result ? 'Profil berhasil diupdate' : 'Gagal update profil'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Update password customer
     */
    public function updatePassword($idCustomer, $newPassword) {
        $sql = "UPDATE customer SET password = :password WHERE id_customer = :id_customer";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'password' => password_hash($newPassword, PASSWORD_BCRYPT),
                'id_customer' => $idCustomer
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>