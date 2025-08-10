<?php
/**
 * Database Configuration for Stickman Guessing Game
 * XAMPP MySQL Connection Settings
 */

// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Default XAMPP MySQL password is empty
define('DB_NAME', 'stickman_game');

// Database connection class
class Database {
    private $connection;
    
    public function __construct() {
        $this->connect();
    }
    
    /**
     * Establish database connection
     */
    private function connect() {
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USERNAME,
                DB_PASSWORD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            // Log error and return user-friendly message
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection failed. Please check your configuration.");
        }
    }
    
    /**
     * Get database connection
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Execute a prepared statement
     */
    public function execute($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Database query failed: " . $e->getMessage());
            throw new Exception("Database operation failed.");
        }
    }
    
    /**
     * Get single row
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetch();
    }
    
    /**
     * Get multiple rows
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Get last inserted ID
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Clean up expired games
     */
    public function cleanupExpiredGames($hoursToExpire = 24) {
        $sql = "DELETE FROM games WHERE created_at < DATE_SUB(NOW(), INTERVAL ? HOUR)";
        $this->execute($sql, [$hoursToExpire]);
        return true;
    }
}

/**
 * Utility functions
 */
class GameUtils {
    /**
     * Generate unique alphanumeric code
     */
    public static function generateSecretCode($length = 6) {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }
        
        return $code;
    }
    
    /**
     * Validate word/phrase input
     */
    public static function validateWord($word) {
        $word = trim($word);

        if (empty($word)) {
            return ['valid' => false, 'message' => 'Word/phrase cannot be empty'];
        }

        if (strlen($word) < 2) {
            return ['valid' => false, 'message' => 'Word/phrase must be at least 2 characters long'];
        }

        if (strlen($word) > 100) {
            return ['valid' => false, 'message' => 'Word/phrase must be less than 100 characters'];
        }

        // Allow letters and spaces, but not consecutive spaces or leading/trailing spaces
        if (!preg_match('/^[a-zA-Z]+(\s+[a-zA-Z]+)*$/', $word)) {
            return ['valid' => false, 'message' => 'Word/phrase must contain only letters and single spaces between words'];
        }

        return ['valid' => true, 'word' => strtolower($word)];
    }
    
    /**
     * Validate secret code format
     */
    public static function validateSecretCode($code) {
        $code = trim(strtoupper($code));
        
        if (empty($code)) {
            return ['valid' => false, 'message' => 'Code cannot be empty'];
        }
        
        if (!preg_match('/^[A-Z0-9]{4,8}$/', $code)) {
            return ['valid' => false, 'message' => 'Invalid code format'];
        }
        
        return ['valid' => true, 'code' => $code];
    }
    
    /**
     * Send JSON response
     */
    public static function sendJsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');
        
        echo json_encode($data);
        exit;
    }
    
    /**
     * Handle CORS preflight requests
     */
    public static function handleCORS() {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type');
            http_response_code(200);
            exit;
        }
    }
}

// Set error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set timezone
date_default_timezone_set('UTC');
?>
