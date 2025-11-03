<?php
require '../vendor/autoload.php';
include '../koneksi.php';

use TCPDF;

$dari = $_GET['dari'];
$sampai = $_GET['sampai'];

$pdf = new TCPDF();
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'LAPORAN PENJUALAN', 0, 1, 'C');

$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, "Periode: $dari s.d. $sampai", 0, 1, 'C');
$pdf->Ln(5);

$html = '<table border="1" cellpadding="4">
<tr style="font-weight:bold;">
  <td width="40" align="center">No</td>
  <td width="120">Tanggal</td>
  <td width="200">Pelanggan</td>
  <td width="100" align="right">Total</td>
</tr>';

$sql = "SELECT t.*, p.nama_pelanggan 
        FROM transaksi t 
        JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
        WHERE t.tanggal_transaksi BETWEEN '$dari' AND '$sampai'
        ORDER BY t.tanggal_transaksi ASC";
$result = $conn->query($sql);
$no = 1;
$total_omzet = 0;

while ($row = $result->fetch_assoc()) {
  $html .= "<tr>
    <td align='center'>$no</td>
    <td>{$row['tanggal_transaksi']}</td>
    <td>{$row['nama_pelanggan']}</td>
    <td align='right'>Rp".number_format($row['total_harga'], 0, ',', '.')."</td>
  </tr>";
  $total_omzet += $row['total_harga'];
  $no++;
}

$html .= "<tr>
  <td colspan='3' align='right'><b>Total Omzet</b></td>
  <td align='right'><b>Rp".number_format($total_omzet, 0, ',', '.')."</b></td>
</tr></table>";

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("Laporan_Penjualan_$dari-$sampai.pdf", 'I');
?>
