<?php
include '../koneksi.php';
$id = $_GET['id'];
$pelanggan = $conn->query("SELECT * FROM pelanggan WHERE id_pelanggan = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $no_hp = $_POST['no_hp'];
  $alamat = $_POST['alamat'];

  $stmt = $conn->prepare("UPDATE pelanggan SET nama_pelanggan=?, email=?, no_hp=?, alamat=? WHERE id_pelanggan=?");
  $stmt->bind_param("ssssi", $nama, $email, $no_hp, $alamat, $id);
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
<title>Edit Pelanggan - Toko Elektronik Yotama</title>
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
.btn-gradient:hover { opacity: 0.9; transform: translateY(-2px); }
a { text-decoration: none; color: #0d6efd; }
a:hover { text-decoration: underline; }
@media (prefers-color-scheme: dark) {
  body { background: linear-gradient(135deg, #001d3d, #003566); }
  .card { background-color: #1e2732; color: #f8f9fa; }
  .form-control { background-color: #2b3442; color: #f8f9fa; border: 1px solid #39414f; }
}
</style>
</head>
<body>

<div class="card p-4">
  <div class="text-center mb-4">
    <i class="bi bi-person-fill-gear fs-1 text-primary"></i>
    <h4 class="fw-bold mb-1">Edit Data Pelanggan</h4>
    <a href="index.php"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
  </div>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="<?= $pelanggan['nama_pelanggan'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= $pelanggan['email'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">No HP</label>
      <input type="text" name="no_hp" class="form-control" value="<?= $pelanggan['no_hp'] ?>" required>
    </div>
    <div class="mb-4">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="3" required><?= $pelanggan['alamat'] ?></textarea>
    </div>
    <button type="submit" class="btn-gradient w-100 py-2"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
  </form>
</div>

</body>
</html>
