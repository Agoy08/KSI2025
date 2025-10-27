<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa KSI2025</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Daftar Mahasiswa KSI2025</h1>

        <?php
        // --- SIMULASI DATA MAHASISWA (PHP NATIVE ARRAY) ---
        $mahasiswa = [
            ['nim' => '2025001', 'nama' => 'Budi Santoso', 'jurusan' => 'Teknik Informatika'],
            ['nim' => '2025002', 'nama' => 'Citra Dewi', 'jurusan' => 'Sistem Informasi'],
            ['nim' => '2025003', 'nama' => 'Ahmad Fauzi', 'jurusan' => 'Manajemen Bisnis'],
        ];
        ?>

        <table class="table table-striped table-bordered">
            <thead class="table-primary">
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Jurusan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <th scope="row"><?= $no++; ?></th>
                    <td><?= htmlspecialchars($mhs['nim']); ?></td>
                    <td><?= htmlspecialchars($mhs['nama']); ?></td>
                    <td><?= htmlspecialchars($mhs['jurusan']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>