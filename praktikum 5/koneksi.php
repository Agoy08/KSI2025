<?php
// koneksi.php
// Konfigurasi database
$host = 'localhost';
$db = 'e-commerce'; // Pastikan nama database ini sudah ada
$user = 'root'; 
$pass = ''; // Ganti dengan password database Anda jika ada

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set karakter set ke utf8mb4 jika diperlukan
$conn->set_charset("utf8mb4");

// Catatan: Tidak ada tag penutup PHP ?> di akhir file koneksi 
// untuk menghindari masalah header saat menyertakan file.