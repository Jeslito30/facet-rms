<?php
/**
 * FaCET-RMS Database Configuration
 * Faculty of Computing and Engineering Technology - Room Management System
 * 
 * This file contains secure database connection configuration using PDO
 * with prepared statements to prevent SQL injection attacks.
 * 
 * @author FaCET Development Team
 * @version 1.0
 * @since 2025
 */

// Prevent direct access to this file
if (!defined('FACET_RMS_ACCESS')) {
    die('Direct access not permitted');
}

/**
 * Database Configuration Class
 * Handles all database connections and configurations
 */
class DatabaseConfig {
    
    // Database connection parameters
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'facet_rms';
    private const DB_USER = 'root'; // Change this to your database username
    private const DB_PASS = '';     // Change this to your database password
    private const DB_CHARSET = 'utf8mb4';
    
    // Connection options for PDO
    private const PDO_OPTIONS = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ];
    
    private static $instance = null;
    private $connection = null;
    
    /**
     * Private constructor to prevent direct instantiation
     * Implements Singleton pattern for database connection
     */
    private function __construct() {
        $this->connect();
    }
    
    /**
     * Get singleton instance of DatabaseConfig
     * 
     * @return DatabaseConfig
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Establish database connection using PDO
     * 
     * @throws PDOException if connection fails
     */
    private function connect() {
        try {
            $dsn = "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=" . self::DB_CHARSET;
            
            $this->connection = new PDO($dsn, self::DB_USER, self::DB_PASS, self::PDO_OPTIONS);
            
            // Log successful connection (in production, use proper logging)
            error_log("Database connection established successfully");
            
        } catch (PDOException $e) {
            // Log error securely (don't expose sensitive information)
            error_log("Database connection failed: " . $e->getMessage());
            
            // Show user-friendly error message
            die("Database connection failed. Please contact the administrator.");
        }
    }
    
    /**
     * Get the PDO connection object
     * 
     * @return PDO
     */
    public function getConnection() {
        // Reconnect if connection is lost
        if ($this->connection === null) {
            $this->connect();
        }
        
        return $this->connection;
    }
    
    /**
     * Test database connection
     * 
     * @return bool
     */
    public function testConnection() {
        try {
            $stmt = $this->connection->query("SELECT 1");
            return $stmt !== false;
        } catch (PDOException $e) {
            error_log("Database connection test failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get database information
     * 
     * @return array
     */
    public function getDatabaseInfo() {
        try {
            $stmt = $this->connection->query("SELECT VERSION() as version, DATABASE() as database_name");
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Failed to get database info: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Begin database transaction
     * 
     * @return bool
     */
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }
    
    /**
     * Commit database transaction
     * 
     * @return bool
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Rollback database transaction
     * 
     * @return bool
     */
    public function rollback() {
        return $this->connection->rollBack();
    }
    
    /**
     * Check if currently in a transaction
     * 
     * @return bool
     */
    public function inTransaction() {
        return $this->connection->inTransaction();
    }
    
    /**
     * Get last inserted ID
     * 
     * @return string
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Prepare a statement for execution
     * 
     * @param string $sql SQL statement
     * @return PDOStatement
     */
    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }
    
    /**
     * Execute a query and return the statement
     * 
     * @param string $sql SQL statement
     * @return PDOStatement
     */
    public function query($sql) {
        return $this->connection->query($sql);
    }
    
    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization of the instance
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

/**
 * Database Helper Functions
 * Convenient functions for common database operations
 */

/**
 * Get database connection instance
 * 
 * @return PDO
 */
function getDB() {
    return DatabaseConfig::getInstance()->getConnection();
}

/**
 * Execute a prepared statement with parameters
 * 
 * @param string $sql SQL statement
 * @param array $params Parameters for the statement
 * @return PDOStatement
 */
function executeQuery($sql, $params = []) {
    $db = getDB();
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Fetch a single row from database
 * 
 * @param string $sql SQL statement
 * @param array $params Parameters for the statement
 * @return array|false
 */
function fetchRow($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt->fetch();
}

/**
 * Fetch all rows from database
 * 
 * @param string $sql SQL statement
 * @param array $params Parameters for the statement
 * @return array
 */
function fetchAll($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt->fetchAll();
}

/**
 * Insert data and return the last inserted ID
 * 
 * @param string $sql SQL statement
 * @param array $params Parameters for the statement
 * @return string
 */
function insertAndGetId($sql, $params = []) {
    $db = getDB();
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $db->lastInsertId();
}

/**
 * Update data and return affected rows count
 * 
 * @param string $sql SQL statement
 * @param array $params Parameters for the statement
 * @return int
 */
function updateData($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt->rowCount();
}

/**
 * Delete data and return affected rows count
 * 
 * @param string $sql SQL statement
 * @param array $params Parameters for the statement
 * @return int
 */
function deleteData($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt->rowCount();
}

/**
 * Check if a record exists
 * 
 * @param string $table Table name
 * @param string $column Column name
 * @param mixed $value Value to check
 * @return bool
 */
function recordExists($table, $column, $value) {
    $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ?";
    $stmt = executeQuery($sql, [$value]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Get count of records
 * 
 * @param string $table Table name
 * @param string $where WHERE clause (optional)
 * @param array $params Parameters for WHERE clause
 * @return int
 */
function getRecordCount($table, $where = '', $params = []) {
    $sql = "SELECT COUNT(*) FROM {$table}";
    if ($where) {
        $sql .= " WHERE {$where}";
    }
    $stmt = executeQuery($sql, $params);
    return (int) $stmt->fetchColumn();
}

/**
 * Sanitize input data
 * 
 * @param mixed $data Data to sanitize
 * @return mixed
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    if (is_string($data)) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    return $data;
}

/**
 * Validate email address
 * 
 * @param string $email Email to validate
 * @return bool
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hash password securely
 * 
 * @param string $password Plain text password
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password against hash
 * 
 * @param string $password Plain text password
 * @param string $hash Hashed password
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate secure random token
 * 
 * @param int $length Token length
 * @return string
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Log system activity
 * 
 * @param int $userId User ID (optional)
 * @param string $action Action performed
 * @param string $tableName Table name (optional)
 * @param int $recordId Record ID (optional)
 * @param array $oldValues Old values (optional)
 * @param array $newValues New values (optional)
 * @return bool
 */
function logActivity($userId = null, $action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
    try {
        $sql = "INSERT INTO system_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $userId,
            $action,
            $tableName,
            $recordId,
            $oldValues ? json_encode($oldValues) : null,
            $newValues ? json_encode($newValues) : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ];
        
        executeQuery($sql, $params);
        return true;
    } catch (Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
        return false;
    }
}

/**
 * Send notification to user
 * 
 * @param int $userId User ID
 * @param string $title Notification title
 * @param string $message Notification message
 * @param string $type Notification type (info, success, warning, error)
 * @param string $relatedTable Related table name (optional)
 * @param int $relatedId Related record ID (optional)
 * @return bool
 */
function sendNotification($userId, $title, $message, $type = 'info', $relatedTable = null, $relatedId = null) {
    try {
        $sql = "INSERT INTO notifications (user_id, title, message, type, related_table, related_id) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        executeQuery($sql, [$userId, $title, $message, $type, $relatedTable, $relatedId]);
        return true;
    } catch (Exception $e) {
        error_log("Failed to send notification: " . $e->getMessage());
        return false;
    }
}

// Initialize database connection when this file is included
try {
    $db = DatabaseConfig::getInstance();
    
    // Test connection
    if (!$db->testConnection()) {
        throw new Exception("Database connection test failed");
    }
    
    // Set timezone for database operations
    executeQuery("SET time_zone = '+00:00'");
    
} catch (Exception $e) {
    error_log("Database initialization failed: " . $e->getMessage());
    die("System temporarily unavailable. Please try again later.");
}

// Define access constant to prevent direct access
define('FACET_RMS_ACCESS', true);

?>
