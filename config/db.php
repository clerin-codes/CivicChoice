<?php
// PROJECT: CivicChoice | Stack: PHP + PDO MySQL + Tailwind CSS | $pdo = DB connection

$host   = 'localhost';
$dbname = 'civicChoice_db';
$user   = 'root';
$pass   = ''; // XAMPP default: empty password

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Never expose raw DB error to end users in production
    error_log('DB connection error: ' . $e->getMessage());
    die('Database connection failed. Please try again later.');
}
