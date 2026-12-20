<?php
declare(strict_types=1);

$host     = 'localhost';
$dbname   = 'db_kost';
$username = 'root';
$password = '';   // default Laragon kosong

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
    echo "Koneksi database berhasil!";
} catch (PDOException $e) {
    error_log('WebProfile database connection: ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa pengaturan config/database.php.');
}