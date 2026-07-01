<?php
// ── Debug / error-reporting (remove or guard behind an env flag in production) ──
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', '/tmp/php_errors.log');

session_start();

$DB_HOST = getenv('MYSQLHOST') ?: 'localhost';
$DB_PORT = getenv('MYSQLPORT') ?: '3306';
$DB_NAME = getenv('MYSQLDATABASE') ?: 'if0_41859344_museo';
$DB_USER = getenv('MYSQLUSER') ?: 'root';
$DB_PASS = getenv('MYSQLPASSWORD') ?: '';

try {

    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

} catch (PDOException $e) {

    $errorMsg = sprintf(
        "[%s] PDO connection failed — host=%s port=%s db=%s user=%s — %s\n",
        date('Y-m-d H:i:s'),
        $DB_HOST, $DB_PORT, $DB_NAME, $DB_USER,
        $e->getMessage()
    );

    // Write to stderr so the error appears in Railway deployment logs
    file_put_contents('php://stderr', $errorMsg);

    // Also append to a file that survives the request for later inspection
    file_put_contents('/tmp/pdo_errors.log', $errorMsg, FILE_APPEND | LOCK_EX);

    // Surface the error to the browser (helpful during debugging)
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    die($errorMsg);

}