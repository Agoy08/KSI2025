<?php
include 'koneksi.php';
require_once('tcpdf/tcpdf.php');

// Validasi input ID Mahasiswa
if (!isset($_GET['mahasiswa_id']) || !is_numeric($_GET['mahasiswa_id'])) {
    die("Error: ID Mahasiswa tidak valid.");
}
$mahasiswa_id = (int)$_GET['mahasiswa_id'];

// 1. Ambil data utama mahasiswa
$query_mhs = "SELECT m.nim, m.nama, j.nama_jurusan, j.fakultas, m.ipk 
              FROM mahasiswa m 
              LEFT JOIN jurusan j ON m.jurusan_id = j.id 
              WHERE m.id = $mahasiswa_id";
$result_mhs = $conn->query($query_mhs);

if ($result_mhs->num_rows == 0) {
    die("Error: Mahasiswa dengan ID tersebut tidak ditemukan.");
}
$data_mhs = $result_mhs->fetch_assoc();

// Inisialisasi PDF
$pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistem Akademik');
$pdf->SetTitle('Transkrip Nilai - ' . $data_mhs['nama']);
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(TRUE, 15);
$pdf->AddPage();

// KOP Laporan
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'TRANSKRIP NILAI AKADEMIK', 0, 1, 'C');
$pdf->SetFont('helvetica', '', 11);
$pdf->Ln(10);

// Informasi Mahasiswa
$pdf->Cell(30, 7, 'Nama', 0, 0);
$pdf->Cell(5, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, $data_mhs['nama'], 0, 1);

$pdf->Cell(30, 7, 'NIM', 0, 0);
$pdf->Cell(5, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, $data_mhs['nim'], 0, 1);

$pdf->Cell(30, 7, 'Jurusan', 0, 0);
$pdf->Cell(5, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, $data_mhs['nama_jurusan'], 0, 1);

$pdf->Cell(30, 7, 'Fakultas', 0, 0);
$pdf->Cell(5, 7, ':', 0, 0, 'C');
$pdf->Cell(0, 7, $data_mhs['fakultas'], 0, 1);
$pdf->Ln(10);

// Tabel Nilai
$html = '<table border="1" cellpadding="5">
            <tr style="background-color:#f2f2f2; font-weight:bold;">
                <th width="15%">Semester</th>
                <th width="65%">Mata Kuliah</th>
                <th width="20%">Nilai</th>
            </tr>';

// 2. Ambil data nilai mahasiswa
$query_nilai = "SELECT semester, mata_kuliah, nilai FROM nilai WHERE mahasiswa_id = $mahasiswa_id ORDER BY semester, mata_kuliah";
$result_nilai = $conn->query($query_nilai);

if ($result_nilai->num_rows > 0) {
    while($row = $result_nilai->fetch_assoc()) {
        $html .= '<tr>
                    <td>'.htmlspecialchars($row["semester"]).'</td>
                    <td>'.htmlspecialchars($row["mata_kuliah"]).'</td>
                    <td style="text-align:center;">'.htmlspecialchars($row["nilai"]).'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="3" style="text-align:center;">Belum ada data nilai.</td></tr>';
}

$html .= '</table>';
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Ln(10);

// Informasi IPK
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Indeks Prestasi Kumulatif (IPK): ' . number_format($data_mhs['ipk'], 2), 0, 1, 'R');

$conn->close();
$pdf->Output('transkrip_' . $data_mhs['nim'] . '.pdf', 'I');
exit();
?>