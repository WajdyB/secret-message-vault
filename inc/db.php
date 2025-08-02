<?php
/**
 * Database connection configuration
 * Uses PDO for secure database operations
 */

// Database configuration
$db_config = [
    'host' => $_ENV['DB_HOST'] ?? 'localhost',
    'dbname' => $_ENV['DB_NAME'] ?? 'secret_vault',
    'username' => $_ENV['DB_USER'] ?? 'root',
    'password' => $_ENV['DB_PASS'] ?? '',
    'charset' => 'utf8mb4'
];

// PDO options for security and performance
$pdo_options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
];

try {
    // Create PDO connection
    $dsn = "mysql:host={$db_config['host']};dbname={$db_config['dbname']};charset={$db_config['charset']}";
    $pdo = new PDO($dsn, $db_config['username'], $db_config['password'], $pdo_options);
    
    // Set timezone to UTC for consistency
    $pdo->exec("SET time_zone = '+00:00'");
    
} catch (PDOException $e) {
    // Log error but don't expose details to user
    error_log("Database connection failed: " . $e->getMessage());
    
    // In production, show generic error
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
        die('Database connection failed. Please try again later.');
    } else {
        // In development, show more details
        die('Database connection failed: ' . $e->getMessage());
    }
}

/**
 * Helper function to safely execute database queries
 * @param string $sql SQL query
 * @param array $params Parameters for prepared statement
 * @return PDOStatement|false
 */
function executeQuery($sql, $params = []) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Database query failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Helper function to get a single row from database
 * @param string $sql SQL query
 * @param array $params Parameters for prepared statement
 * @return array|false
 */
function getRow($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt ? $stmt->fetch() : false;
}

/**
 * Helper function to get multiple rows from database
 * @param string $sql SQL query
 * @param array $params Parameters for prepared statement
 * @return array|false
 */
function getRows($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt ? $stmt->fetchAll() : false;
}
?> 