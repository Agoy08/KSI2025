<?php
include 'koneksi.php';
require_once('tcpdf/tcpdf.php');

// Buat instance TCPDF
$pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false); // 'L' untuk Landscape

// Set informasi dokumen
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistem Akademik');
$pdf->SetTitle('Laporan Akademik Mahasiswa');
$pdf->SetSubject('Laporan Data Mahasiswa');

// Set margin
$pdf->SetMargins(10, 10, 10);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 15);

// Tambah halaman
$pdf->AddPage();

// Set font dan judul
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 15, 'LAPORAN AKADEMIK MAHASISWA', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 9);
$pdf->Ln(5);

// Buat header tabel HTML
$html = '<table border="1" cellpadding="4">
    <thead>
        <tr style="background-color:#f2f2f2; font-weight:bold;">
            <th width="10%">NIM</th>
            <th width="18%">Nama</th>
            <th width="18%">Jurusan</th>
            <th width="18%">Fakultas</th>
            <th width="18%">Mata Kuliah</th>
            <th width="8%">Nilai</th>
            <th width="10%">Semester</th>
        </tr>
    </thead>
    <tbody>';

// Query dasar
$sql = "SELECT m.nim, m.nama, j.nama_jurusan, j.fakultas, n.mata_kuliah, n.nilai, n.semester FROM mahasiswa m LEFT JOIN jurusan j ON m.jurusan_id = j.id LEFT JOIN nilai n ON m.id = n.mahasiswa_id";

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
        $html .= '<tr>
                    <td>'.htmlspecialchars($row["nim"]).'</td>
                    <td>'.htmlspecialchars($row["nama"]).'</td>
                    <td>'.htmlspecialchars($row["nama_jurusan"]).'</td>
                    <td>'.htmlspecialchars($row["fakultas"]).'</td>
                    <td>'.htmlspecialchars($row["mata_kuliah"]).'</td>
                    <td>'.htmlspecialchars($row["nilai"]).'</td>
                    <td>'.htmlspecialchars($row["semester"]).'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="7" style="text-align:center;">Tidak ada data yang ditemukan</td></tr>';
}

$html .= '</tbody></table>';

// Tulis HTML ke PDF
$pdf->writeHTML($html, true, false, true, false, '');

$conn->close();

// Output PDF untuk diunduh
$pdf->Output('laporan_akademik.pdf', 'I'); // 'I' untuk inline (tampil di browser), 'D' untuk download
exit();
?>