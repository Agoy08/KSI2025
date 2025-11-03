<?php
// data mahasiswa (array asosiatif)
$mahasiswa = [
  ["nim" => "20231001", "nama" => "Ahmad Fauzi", "jurusan" => "Sistem Informasi", "angkatan" => "2023"],
  ["nim" => "20231002", "nama" => "Siti Aisyah",  "jurusan" => "Teknik Informatika", "angkatan" => "2023"],
  ["nim" => "20221005", "nama" => "Budi Santoso", "jurusan" => "Sistem Informasi", "angkatan" => "2022"],
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>KSI2025 - Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">KSI2025</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Data Mahasiswa</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-5">
    <h2>Data Mahasiswa</h2>
    <p class="text-muted">Menampilkan data mahasiswa menggunakan PHP native + Bootstrap.</p>

    <div class="card">
      <div class="card-body">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>NIM</th>
              <th>Nama</th>
              <th>Jurusan</th>
              <th>Angkatan</th>
            </tr>
          </thead>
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

  <footer class="bg-light py-3 mt-5">
    <div class="container text-center">
      <small>&copy; 2025 KSI - Nama Kamu</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
