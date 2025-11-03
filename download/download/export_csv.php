<?php
include 'koneksi.php';

// Nama file dinamis
$filename = "laporan_akademik_" . date('Ymd') . ".csv";

// Set header untuk download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Header kolom
fputcsv($output, array('NIM', 'Nama', 'Jurusan', 'Fakultas', 'IPK', 'Mata Kuliah', 'Nilai', 'Semester'));

// Query dasar
$sql = "SELECT m.nim, m.nama, j.nama_jurusan, j.fakultas, m.ipk, n.mata_kuliah, n.nilai, n.semester FROM mahasiswa m LEFT JOIN jurusan j ON m.jurusan_id = j.id LEFT JOIN nilai n ON m.id = n.mahasiswa_id";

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

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

fclose($output);
$conn->close();
exit();
?>