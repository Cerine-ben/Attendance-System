<link rel="stylesheet" href="../frontend/style.css">

<?php
$host = 'localhost';
$db   = 'attendance_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, $options);
} catch (PDOException $e) {
    file_put_contents("db_errors.log", $e->getMessage(), FILE_APPEND);
    die("Database connection error!");
}
