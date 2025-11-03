<?php
// koneksi.php

// Informasi untuk koneksi ke database
$host = "localhost"; // Nama server database, biasanya "localhost"
$user = "root";      // Username database, defaultnya "root" untuk XAMPP
$pass = "";          // Password database, defaultnya kosong untuk XAMPP
$db   = "db_toko";   // Nama database yang sudah kita buat

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>