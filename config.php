<?php
/**
 * config.php
 * Central MySQLi configuration for DriveSmart project.
 */

// Database settings
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'drivesmart');

// Create mysqli connection (procedural)
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // Log real error but don't expose it to users
    error_log('Database connection error: ' . mysqli_connect_error());

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json');
    }

    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit;
}

// Ensure UTF-8 support
mysqli_set_charset($conn, 'utf8mb4');
