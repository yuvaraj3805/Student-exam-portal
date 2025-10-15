<?php
$DB_HOST = getenv('DB_HOST') ?: 'mysql';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: 'rootpassword';
$DB_NAME = getenv('DB_NAME') ?: 'studentdb';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
?>
