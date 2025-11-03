<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: ../auth/login.php");
  exit;
}
include '../koneksi.php';

// Ambil data statistik
$pelanggan = $conn->query("SELECT COUNT(*) as total FROM pelanggan")->fetch_assoc()['total'];
$produk = $conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
$transaksi_hari_ini = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE tanggal_transaksi = CURDATE()")->fetch_assoc()['total'];
$total_omzet = $conn->query("SELECT IFNULL(SUM(total_harga),0) as total FROM transaksi")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
  background-color: #f6f8fb;
  font-family: "Poppins", sans-serif;
}
.navbar {
  background: linear-gradient(90deg, #0d6efd, #0a58ca);
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.navbar-brand, .navbar-text {
  color: #fff !important;
}
.card {
  border: none;
  border-radius: 15px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
  transition: all 0.2s ease-in-out;
}
.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}
.quick-card {
  transition: all 0.3s ease;
  border-radius: 15px;
  text-align: center;
  padding: 25px 10px;
  font-weight: 500;
}
.quick-card:hover {
  color: #fff !important;
  transform: translateY(-5px);
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.quick-card i {
  font-size: 2.3rem;
  margin-bottom: 10px;
}
.btn-logout {
  border: 1px solid #fff;
}
h2 {
  margin-top: 25px;
  font-weight: 600;
}
.navbar-brand {
  font-size: 1.1rem;
  letter-spacing: 0.3px;
}
.navbar-text {
  font-size: 0.95rem;
}
.navbar {
  background: linear-gradient(90deg, #0069d9, #007bff, #00b4d8);
  box-shadow: 0 2px 10px rgba(0,0,0,0.15);
}
.navbar-text {
  font-size: 0.95rem;
}
.btn-light:hover {
  background-color: #f8f9fa;
  color: #0d6efd;
  transform: translateY(-2px);
}

</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg py-3 shadow-sm">
  <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
    <!-- Logo & Nama Brand -->
    <div class="d-flex align-items-center">
      <div class="rounded-circle bg-white d-flex justify-content-center align-items-center me-3" 
           style="width: 45px; height: 45px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
        <span style="font-size: 1.6rem; color: #0d6efd;">⚡</span>
      </div>
      <div>
        <h5 class="mb-0 fw-bold" style="background: linear-gradient(90deg, #007bff, #00b4d8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
          Toko Elektronik Yotama
        </h5>
        <small class="text-light" style="opacity: 0.9;">Solusi Elektronik Cepat & Handal</small>
      </div>
    </div>

    <!-- Bagian kanan: Dropdown Profil -->
    <div class="dropdown">
      <button class="btn btn-outline-light dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-circle me-1"></i> Halo, Yoga Pratama
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow-sm">
        <li>
          <a class="dropdown-item" href="../auth/ubah_password.php">
            <i class="bi bi-shield-lock me-2 text-primary"></i> Ubah Password
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <a class="dropdown-item text-danger fw-semibold" href="../auth/logout.php">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>



<!-- Container -->
<div class="container mt-5">
  <h2 class="text-center mb-5">Dashboard Sistem Penjualan</h2>

  <!-- Statistik Cards -->
  <div class="row text-center mb-5 g-4">
    <div class="col-md-3 col-6">
      <div class="card border-primary">
        <div class="card-body">
          <h6 class="text-primary fw-bold"><i class="bi bi-people-fill"></i> Pelanggan</h6>
          <h2 class="fw-semibold"><?= $pelanggan ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card border-success">
        <div class="card-body">
          <h6 class="text-success fw-bold"><i class="bi bi-box-seam"></i> Produk</h6>
          <h2 class="fw-semibold"><?= $produk ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card border-warning">
        <div class="card-body">
          <h6 class="text-warning fw-bold"><i class="bi bi-cash-coin"></i> Transaksi Hari Ini</h6>
          <h2 class="fw-semibold"><?= $transaksi_hari_ini ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card border-danger">
        <div class="card-body">
          <h6 class="text-danger fw-bold"><i class="bi bi-graph-up-arrow"></i> Total Omzet</h6>
          <h4 class="fw-semibold text-danger">Rp<?= number_format($total_omzet, 0, ',', '.') ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigasi Cepat -->
  <h4 class="text-center mb-4">Navigasi Cepat</h4>
  <div class="row g-4 mb-5 text-center">
    <div class="col-md-3 col-6">
      <a href="../produk/index.php" class="text-decoration-none text-primary quick-card border border-primary d-block">
        <i class="bi bi-box"></i><br>Kelola Produk
      </a>
    </div>
    <div class="col-md-3 col-6">
      <a href="../pelanggan/index.php" class="text-decoration-none text-success quick-card border border-success d-block">
        <i class="bi bi-person-lines-fill"></i><br>Data Pelanggan
      </a>
    </div>
    <div class="col-md-3 col-6">
      <a href="../transaksi/index.php" class="text-decoration-none text-warning quick-card border border-warning d-block">
        <i class="bi bi-bag-check-fill"></i><br>Transaksi Penjualan
      </a>
    </div>
    <div class="col-md-3 col-6">
      <a href="../laporan/index.php" class="text-decoration-none text-danger quick-card border border-danger d-block">
        <i class="bi bi-file-earmark-bar-graph"></i><br>Laporan Penjualan
      </a>
    </div>
  </div>

<!-- Statistik Ringkas -->
<h4 class="text-center mb-4">Statistik Penjualan Mingguan</h4>
<div class="row text-center">
  <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm p-3">
      <i class="bi bi-cash-coin text-success fs-2 mb-2"></i>
      <h6 class="text-muted">Omzet Minggu Ini</h6>
      <h4 class="fw-bold text-success">Rp<?= number_format($total_omzet,0,',','.') ?></h4>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm p-3">
      <i class="bi bi-receipt text-primary fs-2 mb-2"></i>
      <h6 class="text-muted">Transaksi Minggu Ini</h6>
      <h4 class="fw-bold text-primary"><?= $transaksi_hari_ini ?>x</h4>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm p-3">
      <i class="bi bi-graph-up-arrow text-warning fs-2 mb-2"></i>
      <h6 class="text-muted">Produk Terjual</h6>
      <h4 class="fw-bold text-warning">
        <?= $conn->query("SELECT IFNULL(SUM(jumlah),0) AS total FROM detail_transaksi WHERE id_detail IN (SELECT id_detail FROM detail_transaksi JOIN transaksi ON transaksi.id_transaksi=detail_transaksi.id_transaksi WHERE WEEK(tanggal_transaksi)=WEEK(CURDATE()))")->fetch_assoc()['total']; ?>
      </h4>
    </div>
  </div>
</div>


<?php
// Data grafik penjualan mingguan
$data = $conn->query("
  SELECT DATE(tanggal_transaksi) AS tanggal, SUM(total_harga) AS total
  FROM transaksi
  WHERE tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
  GROUP BY DATE(tanggal_transaksi)
  ORDER BY tanggal_transaksi ASC
");
$tanggal = [];
$total = [];
while ($row = $data->fetch_assoc()) {
  $tanggal[] = $row['tanggal'];
  $total[] = $row['total'];
}
?>

<script>
const ctx = document.getElementById('chartPenjualan').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode($tanggal) ?>,
    datasets: [{
      label: 'Total Penjualan (Rp)',
      data: <?= json_encode($total) ?>,
      backgroundColor: 'rgba(13, 110, 253, 0.3)',
      borderColor: '#0d6efd',
      fill: true,
      borderWidth: 2,
      tension: 0.3
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'top' }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          callback: function(value) {
            return 'Rp' + value.toLocaleString('id-ID');
          }
        }
      }
    }
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
