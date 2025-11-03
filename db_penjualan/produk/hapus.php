<?php
include '../koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM produk WHERE id_produk='$id'");
echo "<script>alert('Produk dihapus');window.location='index.php'</script>";
?>
