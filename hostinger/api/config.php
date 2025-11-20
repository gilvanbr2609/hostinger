<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$DB_HOST = '185.245.180.1';
$DB_USER = 'ogar4353_gilvan';
$DB_PASS = 'ads2025.2';
$DB_NAME = 'ogar4353_sistemacompras';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['error' => 'DB connection failed: ' . $conn->connect_error]));
}
$conn->set_charset('utf8mb4');
?>