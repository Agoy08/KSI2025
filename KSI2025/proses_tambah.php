<?php
require_once 'db.php';

// ambil data POST, lakukan validasi minimal
$nim = trim($_POST['nim'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');
$angkatan = intval($_POST['angkatan'] ?? 0);

if ($nim === '' || $nama === '' || $jurusan === '' || $angkatan === 0) {
    die('Data tidak lengkap. <a href="tambah.php">Kembali</a>');
}

// gunakan prepared statement untuk mencegah SQL injection
$stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, jurusan, angkatan) VALUES (:nim, :nama, :jurusan, :angkatan)");
$stmt->execute([
    ':nim' => $nim,
    ':nama' => $nama,
    ':jurusan' => $jurusan,
    ':angkatan' => $angkatan,
]);

// setelah berhasil, redirect kembali ke index.php
header('Location: index.php');
exit;
