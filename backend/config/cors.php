<?php
/**
 * CORS Configuration
 * Allows frontend (React) to communicate with backend (PHP)
 */

// Start session first (before any output)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Allow requests from React development server
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Max-Age: 86400'); // Cache preflight for 24 hours

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}
?>
