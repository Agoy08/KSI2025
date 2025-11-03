<?php
require '../vendor/autoload.php';
include '../koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$dari = $_GET['dari'];
$sampai = $_GET['sampai'];

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'LAPORAN PENJUALAN');
$sheet->setCellValue('A2', "Periode: $dari s.d. $sampai");
$sheet->setCellValue('A4', 'No');
$sheet->setCellValue('B4', 'Tanggal');
$sheet->setCellValue('C4', 'Nama Pelanggan');
$sheet->setCellValue('D4', 'Total Harga');

$sql = "SELECT t.*, p.nama_pelanggan 
        FROM transaksi t 
        JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
        WHERE t.tanggal_transaksi BETWEEN '$dari' AND '$sampai'
        ORDER BY t.tanggal_transaksi ASC";
$result = $conn->query($sql);

$baris = 5;
$no = 1;
$total_omzet = 0;

while ($row = $result->fetch_assoc()) {
  $sheet->setCellValue("A$baris", $no++);
  $sheet->setCellValue("B$baris", $row['tanggal_transaksi']);
  $sheet->setCellValue("C$baris", $row['nama_pelanggan']);
  $sheet->setCellValue("D$baris", $row['total_harga']);
  $total_omzet += $row['total_harga'];
  $baris++;
}

$sheet->setCellValue("C$baris", "Total Omzet");
$sheet->setCellValue("D$baris", $total_omzet);

$writer = new Xlsx($spreadsheet);
$filename = "Laporan_Penjualan_$dari-$sampai.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
$writer->save('php://output');
?>
