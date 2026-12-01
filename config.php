<?php
// Employee Information System - Datu Allyomar G. Sainudin
// Database settings. Change the username and password to match your local MySQL setup.
$host = 'localhost';
$dbName = 'employee_db';
$username = 'root'; // Replace with your local database user (XAMPP default: root).
$password = '';     // Replace with your local database password (XAMPP default: empty).

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php.');
}
