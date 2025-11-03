<?php
require_once 'db.php';

// Ambil data mahasiswa dari tabel 'mahasiswa'
$stmt = $pdo->query("SELECT nim, nama, jurusan, angkatan FROM mahasiswa ORDER BY nama");
$mahasiswa = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<!-- ... header seperti sebelumnya ... -->
<body>
  <!-- navbar ... -->
  <main class="container my-5">
    <h2>Data Mahasiswa</h2>
    <p class="text-muted">Menampilkan data mahasiswa menggunakan PHP native + Bootstrap.</p>

    <div class="card">
      <div class="card-body">
        <table class="table table-striped">
          <thead> ... </thead>
          <tbody>
            <?php foreach($mahasiswa as $i => $m): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= htmlspecialchars($m['nim']) ?></td>
              <td><?= htmlspecialchars($m['nama']) ?></td>
              <td><?= htmlspecialchars($m['jurusan']) ?></td>
              <td><?= htmlspecialchars($m['angkatan']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
  <!-- footer ... -->
</body>
</html>
