<?php
// =============================================
// Database Configuration
// Member 5: Ibrahimu Shaibu Atengwike (EASTC/BDTS/26/04166)
// =============================================

// Database configuration
define('DB_HOST', 'sql104.infinityfree.com');
define('DB_USER', 'if0_42260679');
define('DB_PASS', 'IGBqktYSAcLEb');
define('DB_NAME', 'if0_42260679_eastcso_portal');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Enable error reporting for development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Base URL for the application
define('BASE_URL', 'https://eastcso.kesug.com/');
?>