<?php
// db.php - koneksi database menggunakan PDO
// Ganti nilai sesuai environment XAMPP / MySQL
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ksi2025');        // nama database yang akan kamu pakai (buat di phpMyAdmin)
define('DB_USER', 'root');
define('DB_PASS', '');              // default XAMPP kosong

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Bila terjadi error, tampilkan pesan sederhana (untuk development).
    echo "Koneksi gagal: " . $e->getMessage();
    exit;
}
