<?php include '../koneksi.php'; ?>

<form method="GET">
  Dari: <input type="date" name="dari">
  Sampai: <input type="date" name="sampai">
  <button type="submit">Tampilkan</button>
</form>

<?php
if (isset($_GET['dari']) && isset($_GET['sampai'])) {
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];

    $q = $conn->query("SELECT * FROM transaksi WHERE tanggal_transaksi BETWEEN '$dari' AND '$sampai'");
    while ($r = $q->fetch_assoc()) {
        echo "ID Transaksi: {$r['id_transaksi']} - Total: Rp{$r['total_harga']}<br>";
    }
}
?>
