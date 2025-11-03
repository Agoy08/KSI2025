<?php include '../template/header.php'; include '../koneksi.php'; ?>

<h2 class="mb-4">👥 Data Pelanggan</h2>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Pelanggan</a>

<table class="table table-striped table-bordered align-middle">
  <thead class="table-primary">
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Email</th>
      <th>No HP</th>
      <th>Alamat</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1;
    $result = $conn->query("SELECT * FROM pelanggan");
    while ($row = $result->fetch_assoc()) {
    ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['nama_pelanggan'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['no_hp'] ?></td>
      <td><?= $row['alamat'] ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="hapus.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<?php include '../template/footer.php'; ?>
