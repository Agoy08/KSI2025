<?php
include 'koneksi.php';

$filename = "laporan_akademik_" . date('Ymd') . ".xls";

// Set header untuk download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Query dasar dengan alias untuk header kolom yang rapi
$sql = "SELECT m.nim AS NIM, m.nama AS Nama, j.nama_jurusan AS Jurusan, j.fakultas AS Fakultas, m.ipk AS IPK, n.mata_kuliah AS 'Mata Kuliah', n.nilai AS Nilai, n.semester AS Semester FROM mahasiswa m LEFT JOIN jurusan j ON m.jurusan_id = j.id LEFT JOIN nilai n ON m.id = n.mahasiswa_id";

// Tambahkan kondisi WHERE jika ada filter dari URL
$where = [];
if (!empty($_GET['jurusan'])) {
    $jurusan_id = $conn->real_escape_string($_GET['jurusan']);
    $where[] = "m.jurusan_id = '$jurusan_id'";
}
if (!empty($_GET['semester'])) {
    $semester = $conn->real_escape_string($_GET['semester']);
    $where[] = "n.semester = '$semester'";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

$sql .= " ORDER BY m.nama, n.semester";
$result = $conn->query($sql);

$flag = false;
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        if (!$flag) {
            // Tampilkan header kolom sebagai baris pertama
            echo implode("\t", array_keys($row)) . "\n";
            $flag = true;
        }
        // Tampilkan data baris, dipisahkan dengan tab
        echo implode("\t", array_values($row)) . "\n";
    }
}

$conn->close();
exit();
?>