<?php
include 'koneksi.php'; // Sertakan file koneksi
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Akademik Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2, h3 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a.button, button {
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            margin-right: 5px;
        }
        .csv { background-color: #28a745; }
        .excel { background-color: #217346; }
        .pdf { background-color: #dc3545; }
        form { margin-bottom: 20px; padding: 15px; background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 5px;}
        form label { margin-right: 10px; }
        form select, form input { padding: 5px; }
    </style>
</head>
<body>

    <h2>Data Akademik Mahasiswa</h2>

    <p>
        <a href="export_csv.php" class="button csv">Ekspor Semua ke CSV</a>
        <a href="export_excel.php" class="button excel">Ekspor Semua ke Excel</a>
        <a href="export_pdf.php" class="button pdf">Ekspor Semua ke PDF</a>
        <a href="rekap_matakuliah.php" class="button csv" target="_blank">Rekap Nilai per Matkul</a>
    </p>

    <hr>

    <h3>Filter Laporan</h3>
    <form action="" method="get">
        <label for="jurusan">Jurusan:</label>
        <select name="jurusan" id="jurusan">
            <option value="">Semua Jurusan</option>
            <?php
                $query_jurusan = "SELECT id, nama_jurusan FROM jurusan ORDER BY nama_jurusan";
                $result_jurusan = $conn->query($query_jurusan);
                while($j = $result_jurusan->fetch_assoc()) {
                    // Cek apakah jurusan ini sedang dipilih
                    $selected = (isset($_GET['jurusan']) && $_GET['jurusan'] == $j['id']) ? 'selected' : '';
                    echo "<option value='{$j['id']}' $selected>{$j['nama_jurusan']}</option>";
                }
            ?>
        </select>
    
        <label for="semester">Semester:</label>
        <input type="text" name="semester" id="semester" placeholder="Contoh: 1" value="<?php echo isset($_GET['semester']) ? htmlspecialchars($_GET['semester']) : ''; ?>">
    
        <button type="submit" class="button excel">Tampilkan Data</button>
    </form>


    <table>

<thead>
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>IPK</th>
        <th>Aksi</th> // Tambahkan kolom Aksi
    </tr>
</thead>
<tbody>
    <?php
        // Query ini kita sederhanakan untuk tampilan utama
        $sql = "SELECT m.id, m.nim, m.nama, j.nama_jurusan, m.ipk 
                FROM mahasiswa m 
                LEFT JOIN jurusan j ON m.jurusan_id = j.id 
                ORDER BY m.nama";
        
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["nim"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["nama_jurusan"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["ipk"]) . "</td>";
                // Tambahkan link ke skrip transkrip dengan mengirimkan id mahasiswa
                echo "<td><a href='export_transkrip.php?mahasiswa_id=" . $row['id'] . "' target='_blank'>Cetak Transkrip</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Tidak ada data mahasiswa</td></tr>";
        }
    ?>
</tbody>
    </table>

</body>
</html>