<?php
// inner_join.php
require_once 'koneksi.php'; // Sertakan file koneksi database

echo "<h2>Daftar Pelanggan dengan Pesanan (INNER JOIN)</h2>";
echo "<table border='1' style='width:100%; border-collapse: collapse; text-align: left;'>";
echo "<thead><tr><th>ID Pelanggan</th><th>Nama Pelanggan</th><th>Email</th><th>ID Pesanan</th><th>Tanggal Pesanan</th><th>Total Pembelian</th></tr></thead>";
echo "<tbody>";

// Query SQL menggunakan INNER JOIN
$sql_inner_join = "SELECT 
    c.customer_id, 
    c.name AS customer_name, 
    c.email,
    o.order_id, 
    o.order_date, 
    o.total_amount
FROM 
    Customers c
INNER JOIN 
    Orders o ON c.customer_id = o.customer_id
ORDER BY 
    c.customer_id, o.order_date ASC";

$result_inner = $conn->query($sql_inner_join);

if ($result_inner->num_rows > 0) {
    // Menampilkan data per baris
    while ($row = $result_inner->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['customer_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['order_date']) . "</td>";
        // Format total pembelian menjadi Rupiah
        echo "<td>Rp " . number_format($row['total_amount'], 2, ',', '.') . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>Tidak ada pelanggan yang memiliki pesanan ditemukan.</td></tr>";
}

echo "</tbody>";
echo "</table>";

$conn->close(); // Tutup koneksi setelah selesai
?>