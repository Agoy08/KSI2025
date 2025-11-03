<?php
include 'koneksi.php';
require_once('tcpdf/tcpdf.php');

$pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistem Akademik');
$pdf->SetTitle('Rekapitulasi Nilai per Mata Kuliah');
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'REKAPITULASI NILAI PER MATA KULIAH', 0, 1, 'C');
$pdf->Ln(10);

$html = '<table border="1" cellpadding="5">
            <tr style="background-color:#f2f2f2; font-weight:bold;">
                <th width="40%">Mata Kuliah</th>
                <th width="20%">Jumlah Pengambil</th>
                <th width="10%">Nilai A</th>
                <th width="10%">Nilai B</th>
                <th width="10%">Nilai C</th>
                <th width="10%">Lainnya</th>
            </tr>';

// Query untuk menghitung rekapitulasi nilai
$sql = "SELECT
            mata_kuliah,
            COUNT(id) AS jumlah_pengambil,
            SUM(CASE WHEN nilai = 'A' THEN 1 ELSE 0 END) AS nilai_A,
            SUM(CASE WHEN nilai = 'B' THEN 1 ELSE 0 END) AS nilai_B,
            SUM(CASE WHEN nilai = 'C' THEN 1 ELSE 0 END) AS nilai_C,
            SUM(CASE WHEN nilai NOT IN ('A', 'B', 'C') THEN 1 ELSE 0 END) AS lainnya
        FROM nilai
        GROUP BY mata_kuliah
        ORDER BY mata_kuliah";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $html .= '<tr>
                    <td>'.htmlspecialchars($row["mata_kuliah"]).'</td>
                    <td style="text-align:center;">'.htmlspecialchars($row["jumlah_pengambil"]).'</td>
                    <td style="text-align:center;">'.htmlspecialchars($row["nilai_A"]).'</td>
                    <td style="text-align:center;">'.htmlspecialchars($row["nilai_B"]).'</td>
                    <td style="text-align:center;">'.htmlspecialchars($row["nilai_C"]).'</td>
                    <td style="text-align:center;">'.htmlspecialchars($row["lainnya"]).'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>';
}

$html .= '</table>';
$pdf->writeHTML($html, true, false, true, false, '');

$conn->close();
$pdf->Output('rekap_nilai_matakuliah.pdf', 'I');
exit();
?>