<?php
// XAMPP default: user "root" with an empty password. Change here if yours is different.
function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;

    $host = '127.0.0.1';
    $port = '3306';
    $name = 'shop_db';
    $user = 'root';
    $pass = '';

    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        fail('Database connection failed. Start MySQL in XAMPP, import database.sql and check config/db.php', 500);
    }
    return $pdo;
}
