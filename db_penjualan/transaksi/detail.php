<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_transaksi = $_GET['id'];

// ambil data transaksi & pelanggan
$q = "
SELECT t.*, p.nama_pelanggan, p.email, p.no_hp 
FROM transaksi t 
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan 
WHERE t.id_transaksi = $id_transaksi
";
$transaksi = $conn->query($q)->fetch_assoc();

// ambil detail produk transaksi
$detail = $conn->query("
SELECT d.*, pr.nama_produk, pr.harga 
FROM detail_transaksi d 
JOIN produk pr ON pr.id_produk = d.id_produk 
WHERE d.id_transaksi = $id_transaksi
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Transaksi - Toko Elektronik Yotama</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body {
  background: linear-gradient(135deg, #007bff, #00b4d8);
  font-family: "Poppins", sans-serif;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}
.card {
  border-radius: 20px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  max-width: 800px;
  width: 100%;
}
.btn-gradient {
  background: linear-gradient(90deg, #007bff, #00b4d8);
  color: white;
  border: none;
  border-radius: 10px;
  transition: all 0.3s ease;
}
.btn-gradient:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}
hr {
  border-top: 2px dashed rgba(0,0,0,0.1);
}
@media print {
  body {
    background: #fff !important;
  }
  .no-print {
    display: none !important;
  }
  .card {
    box-shadow: none !important;
    border: none !important;
  }
}
@media (prefers-color-scheme: dark) {
  body { background: linear-gradient(135deg, #001d3d, #003566); }
  .card { background-color: #1e2732; color: #f8f9fa; }
  table { color: #f8f9fa; }
}
</style>
</head>
<body>

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-receipt text-primary"></i> Detail Transaksi</h4>
    <a href="index.php" class="no-print"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
  </div>
  <hr>

  <!-- Informasi Umum -->
  <div class="mb-3">
    <p class="mb-1"><strong>ID Transaksi:</strong> <?= $transaksi['id_transaksi'] ?></p>
    <p class="mb-1"><strong>Tanggal:</strong> <?= date('d F Y', strtotime($transaksi['tanggal_transaksi'])) ?></p>
    <p class="mb-1"><strong>Pelanggan:</strong> <?= $transaksi['nama_pelanggan'] ?></p>
    <p class="mb-1"><strong>No HP:</strong> <?= $transaksi['no_hp'] ?></p>
    <p class="mb-3"><strong>Email:</strong> <?= $transaksi['email'] ?></p>
  </div>

  <!-- Tabel Produk -->
  <div class="table-responsive mb-4">
    <table class="table table-bordered align-middle text-center">
      <thead class="table-primary">
        <tr>
          <th>Nama Produk</th>
          <th>Harga (Rp)</th>
          <th>Jumlah</th>
          <th>Subtotal (Rp)</th>
        </tr>
      </thead>
      <tbody>
        <?php $total = 0; while ($d = $detail->fetch_assoc()): $total += $d['subtotal']; ?>
        <tr>
          <td><?= $d['nama_produk'] ?></td>
          <td><?= number_format($d['harga'], 0, ',', '.') ?></td>
          <td><?= $d['jumlah'] ?></td>
          <td><?= number_format($d['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="3" class="text-end">Total Harga:</th>
          <th><?= "Rp " . number_format($total, 0, ',', '.') ?></th>
        </tr>
      </tfoot>
    </table>
  </div>

  <!-- Tombol -->
  <div class="d-flex justify-content-between no-print">
    <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
    <a href="index.php" class="btn btn-gradient"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>

  <div class="text-center mt-4">
    <small class="text-muted">Terima kasih telah berbelanja di <strong>Toko Elektronik Yotama</strong></small>
  </div>
</div>

</body>
</html>
