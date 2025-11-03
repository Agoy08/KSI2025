<?php include '../template/header.php'; include '../koneksi.php'; ?>

<h2 class="mb-4">📊 Laporan Penjualan</h2>

<form method="GET" class="row g-3 mb-4">
  <div class="col-md-4">
    <label class="form-label">Dari Tanggal</label>
    <input type="date" class="form-control" name="dari" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Sampai Tanggal</label>
    <input type="date" class="form-control" name="sampai" required>
  </div>
  <div class="col-md-4 d-flex align-items-end">
    <button type="submit" class="btn btn-success w-100">Tampilkan</button>
  </div>
</form>

<?php
if (isset($_GET['dari']) && isset($_GET['sampai'])) {
  $dari = $_GET['dari'];
  $sampai = $_GET['sampai'];
  echo "<h5 class='text-center mb-3'>Periode: $dari s.d. $sampai</h5>";
  echo "<div class='mb-3 text-center'>
          <a href='export_excel.php?dari=$dari&sampai=$sampai' class='btn btn-outline-success me-2'>Export Excel</a>
          <a href='export_pdf.php?dari=$dari&sampai=$sampai' target='_blank' class='btn btn-outline-danger'>Export PDF</a>
        </div>";

  $sql = "SELECT t.*, p.nama_pelanggan 
          FROM transaksi t 
          JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan 
          WHERE t.tanggal_transaksi BETWEEN '$dari' AND '$sampai'
          ORDER BY t.tanggal_transaksi ASC";
  $result = $conn->query($sql);
  $total_omzet = 0;
?>
<table class="table table-bordered table-striped">
  <thead class="table-info">
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Nama Pelanggan</th>
      <th>Total Transaksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1; while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['tanggal_transaksi'] ?></td>
        <td><?= $row['nama_pelanggan'] ?></td>
        <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
      </tr>
    <?php $total_omzet += $row['total_harga']; } ?>
    <tr class="table-warning">
      <td colspan="3" class="text-end"><b>Total Omzet</b></td>
      <td><b>Rp<?= number_format($total_omzet, 0, ',', '.') ?></b></td>
    </tr>
  </tbody>
</table>
<?php } ?>

<?php include '../template/footer.php'; ?>
