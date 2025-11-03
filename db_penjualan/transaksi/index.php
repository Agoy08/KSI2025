<?php include '../template/header.php'; include '../koneksi.php'; ?>

<h2 class="mb-4">💰 Data Transaksi</h2>
<a href="tambah.php" class="btn btn-primary mb-3">+ Buat Transaksi Baru</a>

<table class="table table-hover table-bordered">
  <thead class="table-warning">
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Pelanggan</th>
      <th>Total Harga</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1;
    $sql = "SELECT t.*, p.nama_pelanggan 
            FROM transaksi t 
            JOIN pelanggan p ON t.id_pelanggan=p.id_pelanggan 
            ORDER BY t.id_transaksi DESC";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['tanggal_transaksi'] ?></td>
      <td><?= $row['nama_pelanggan'] ?></td>
      <td>Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
      <td><a href="detail.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-info">Detail</a></td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<?php include '../template/footer.php'; ?>
