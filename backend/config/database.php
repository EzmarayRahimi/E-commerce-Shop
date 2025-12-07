<?php
/**
 * Database Configuration
 * This file handles the database connection using PDO
 */

// Database credentials for Laragon
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_shop');
define('DB_USER', 'root');
define('DB_PASS', ''); 

/**
 * Get database connection
 * Returns a PDO instance for database operations
 */
function getDBConnection() {
    try {
        // Create PDO connection with error mode set to exception
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $conn;
    } catch(PDOException $e) {
        // Log error and return null
        error_log("Connection failed: " . $e->getMessage());
        return null;
    }
}
?>
