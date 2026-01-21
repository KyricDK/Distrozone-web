<?php
/**
 * File: config/Database.php
 * Kelas Database untuk koneksi MySQL menggunakan PDO
 * Menggunakan Singleton Pattern
 */

class Database {
    
    // Singleton instance
    private static $instance = null;
    private $connection;
    
    // Konfigurasi database
    private $host = 'localhost';
    private $dbname = 'distrozone_db';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    /**
     * Private constructor untuk Singleton
     */
    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            
            // Set timezone
            $this->connection->exec("SET time_zone = '+07:00'");
            
        } catch (PDOException $e) {
            die("❌ Koneksi database gagal: " . $e->getMessage());
        }
    }
    
    /**
     * Mendapatkan instance Database (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Mendapatkan koneksi PDO
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Prevent cloning
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
?>