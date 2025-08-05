<?php
// db.php — your PDO connection setup
$host = 'localhost';
$db = 'eventportal';  // adjust if needed
$user = 'root';
$pass = '';  // your MySQL password

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  ]);
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}
