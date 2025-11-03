<?php
include '../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $kode = $_POST['kode_produk'];
  $nama = $_POST['nama_produk'];
  $kategori = $_POST['kategori'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];

  $stmt = $conn->prepare("INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssdi", $kode, $nama, $kategori, $harga, $stok);
  $stmt->execute();

  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body {
  background: linear-gradient(135deg, #007bff, #00b4d8);
  font-family: "Poppins", sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}
.card {
  border-radius: 20px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  max-width: 480px;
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
a {
  text-decoration: none;
  color: #0d6efd;
}
a:hover {
  text-decoration: underline;
}
</style>
</head>
<body>

<div class="card p-4">
  <div class="text-center mb-4">
    <i class="bi bi-box-seam fs-1 text-primary"></i>
    <h4 class="fw-bold mb-1">Tambah Produk</h4>
    <a href="index.php"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
  </div>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Kode Produk</label>
      <input type="text" name="kode_produk" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Produk</label>
      <input type="text" name="nama_produk" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Kategori</label>
      <input type="text" name="kategori" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Harga</label>
      <input type="number" step="0.01" name="harga" class="form-control" required>
    </div>
    <div class="mb-4">
      <label class="form-label">Stok</label>
      <input type="number" name="stok" class="form-control" required>
    </div>
    <button type="submit" class="btn-gradient w-100 py-2"><i class="bi bi-save me-1"></i> Simpan</button>
  </form>
</div>

</body>
</html>
