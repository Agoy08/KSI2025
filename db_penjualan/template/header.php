<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar {
      background-color: #0d6efd;
    }
    .navbar-brand, .nav-link, .navbar-text {
      color: #fff !important;
    }
    .container-content {
      margin-top: 30px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="../dashboard/index.php">🛒 Sistem Penjualan</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="../pelanggan/index.php">Pelanggan</a></li>
        <li class="nav-item"><a class="nav-link" href="../produk/index.php">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="../transaksi/index.php">Transaksi</a></li>
        <li class="nav-item"><a class="nav-link" href="../laporan/index.php">Laporan</a></li>
      </ul>
      <span class="navbar-text me-3">Halo, <b><?= $_SESSION['user'] ?></b> (<?= $_SESSION['role'] ?>)</span>
      <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container container-content">
