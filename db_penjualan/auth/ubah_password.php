<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];
$message = "";

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    // Verifikasi password lama
    if (!password_verify($password_lama, $user['password'])) {
        $message = '<div class="alert alert-danger">❌ Password lama salah!</div>';
    } elseif ($password_baru !== $konfirmasi) {
        $message = '<div class="alert alert-warning">⚠️ Password baru tidak sama dengan konfirmasi!</div>';
    } else {
        // Hash password baru
        $hashed = password_hash($password_baru, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE user SET password = ? WHERE username = ?");
        $update->bind_param("ss", $hashed, $username);
        $update->execute();

        $message = '<div class="alert alert-success">✅ Password berhasil diubah!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ubah Password - Toko Elektronik Yotama</title>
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
  max-width: 450px;
  width: 100%;
}

.btn-save {
  background: linear-gradient(90deg, #007bff, #00b4d8);
  color: #fff;
  border: none;
  border-radius: 10px;
  padding: 10px;
  width: 100%;
  transition: all 0.3s ease;
}
.btn-save:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}

a.back {
  display: inline-block;
  margin-top: 15px;
  text-decoration: none;
  color: #007bff;
}
a.back:hover {
  text-decoration: underline;
}

@media (prefers-color-scheme: dark) {
  body {
    background: linear-gradient(135deg, #001d3d, #003566);
  }
  .card {
    background-color: #1e2732;
    color: #f8f9fa;
  }
  .form-control {
    background-color: #2b3442;
    color: #f8f9fa;
    border: 1px solid #39414f;
  }
}
</style>
</head>
<body>

<div class="card p-4">
  <div class="text-center mb-3">
    <div class="rounded-circle bg-light shadow-sm d-inline-flex align-items-center justify-content-center mb-2" 
         style="width: 55px; height: 55px;">
      <i class="bi bi-shield-lock-fill" style="font-size: 1.8rem; color: #0d6efd;"></i>
    </div>
    <h4 class="fw-bold mb-1">Ubah Password</h4>
    <p class="text-muted mb-3">Toko Elektronik Yotama</p>
  </div>

  <?= $message ?>

  <form method="POST">
    <div class="mb-3">
      <label for="password_lama" class="form-label">Password Lama</label>
      <input type="password" name="password_lama" id="password_lama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="password_baru" class="form-label">Password Baru</label>
      <input type="password" name="password_baru" id="password_baru" class="form-control" required>
    </div>

    <div class="mb-4">
      <label for="konfirmasi" class="form-label">Konfirmasi Password Baru</label>
      <input type="password" name="konfirmasi" id="konfirmasi" class="form-control" required>
    </div>

    <button type="submit" class="btn-save">Simpan Perubahan</button>
  </form>

  <div class="text-center">
    <a href="../dashboard/index.php" class="back"><i class="bi bi-arrow-left-circle"></i> Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>
