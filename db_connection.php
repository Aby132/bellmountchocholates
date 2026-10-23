<?php
// Enable full error reporting (IMPORTANT for debugging)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Load environment variables if available
require_once __DIR__ . '/env_loader.php';

// Database credentials with environment variable fallbacks
$servername = getenv('DB_HOST') ?: "localhost";
$username   = getenv('DB_USER') ?: "root";
$password   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$dbname     = getenv('DB_NAME') ?: "bellmount";

// In PHP 8.1 - 8.5, mysqli default error reporting is MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die(
        "<strong>Database Connection Failed</strong><br>" .
        "Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
    );
}