<?php
include '../koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM pelanggan WHERE id_pelanggan='$id'");
echo "<script>alert('Data berhasil dihapus');window.location='index.php'</script>";
?>
