<?php
/* =============================================
   RK Interiors - Database Configuration
   ============================================= */

// Database credentials (Local XAMPP)
// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASS', '');
// define('DB_NAME', 'rk_interiors');

//  for live hostinger
define('DB_HOST', 'localhost');
define('DB_USER', 'u205100243_u205100243_rk_');   // e.g. u123456789_rk
define('DB_PASS', 'Kuldeep@2003!2026');
define('DB_NAME', 'u205100243_u205100243_rk_');       // e.g. u123456789_rkinteriors


// Admin login credentials
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'RKInteriors@2024');

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $this->connection->set_charset('utf8mb4');
        } catch (Exception $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql) {
        return $this->connection->query($sql);
    }
    
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }
    
    public function escape($value) {
        return $this->connection->real_escape_string($value);
    }
}

// Create tables if they don't exist
function initializeDatabase() {
    $db = Database::getInstance()->getConnection();
    
    // Create enquiries table
    $db->query("
        CREATE TABLE IF NOT EXISTS enquiries (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            name        VARCHAR(150) NOT NULL,
            phone       VARCHAR(20)  NOT NULL,
            email       VARCHAR(150),
            project_type VARCHAR(80),
            budget      VARCHAR(80),
            services    VARCHAR(255),
            message     TEXT,
            status      ENUM('new','contacted','closed') DEFAULT 'new',
            created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_status (status),
            INDEX idx_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    // Create admin_logs table (optional - for tracking admin actions)
    $db->query("
        CREATE TABLE IF NOT EXISTS admin_logs (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            admin_user  VARCHAR(50),
            action      VARCHAR(255),
            details     TEXT,
            ip_address  VARCHAR(45),
            created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

// Initialize database
initializeDatabase();