<?php include '../template/header.php'; include '../koneksi.php'; ?>

<h2 class="mb-4">📦 Data Produk</h2>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Produk</a>

<table class="table table-bordered table-striped align-middle">
  <thead class="table-success">
    <tr>
      <th>No</th>
      <th>Kode</th>
      <th>Nama Produk</th>
      <th>Kategori</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1;
    $result = $conn->query("SELECT * FROM produk");
    while ($row = $result->fetch_assoc()) {
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['kode_produk'] ?></td>
      <td><?= $row['nama_produk'] ?></td>
      <td><?= $row['kategori'] ?></td>
      <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
      <td><?= $row['stok'] ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="hapus.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<?php include '../template/footer.php'; ?>
