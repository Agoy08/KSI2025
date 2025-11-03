<?php
// left_join.php
require_once 'koneksi.php'; // Sertakan file koneksi database

echo "<h2>Daftar Semua Pelanggan dan Pesanan (LEFT JOIN)</h2>";
echo "<table border='1' style='width:100%; border-collapse: collapse; text-align: left;'>";
echo "<thead><tr><th>ID Pelanggan</th><th>Nama Pelanggan</th><th>Email</th><th>ID Pesanan</th><th>Tanggal Pesanan</th><th>Total Pembelian</th></tr></thead>";
echo "<tbody>";

// Query SQL menggunakan LEFT JOIN
$sql_left_join = "SELECT 
    c.customer_id, 
    c.name AS customer_name, 
    c.email,
    o.order_id, 
    o.order_date, 
    o.total_amount
FROM 
    Customers c
LEFT JOIN 
    Orders o ON c.customer_id = o.customer_id
ORDER BY 
    c.customer_id, o.order_date ASC";

$result_left = $conn->query($sql_left_join);

if ($result_left->num_rows > 0) {
    $current_customer_id = null;
    
    // Menampilkan data per baris
    while ($row = $result_left->fetch_assoc()) {
        echo "<tr>";
        
        // Cek ID Pelanggan. Tampilkan detail pelanggan hanya sekali
        if ($row['customer_id'] != $current_customer_id) {
            // Baris baru, tampilkan detail pelanggan
            echo "<td>" . htmlspecialchars($row['customer_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            $current_customer_id = $row['customer_id'];
        } else {
            // Pelanggan yang sama, buat kolom kosong agar rapi
            echo "<td></td><td></td><td></td>";
        }

        // Tampilkan detail pesanan
        if ($row['order_id']) {
            // Jika ada pesanan
            echo "<td>" . htmlspecialchars($row['order_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['order_date']) . "</td>";
            // Format total pembelian
            echo "<td>Rp " . number_format($row['total_amount'], 2, ',', '.') . "</td>";
        } else {
            // Jika pelanggan tidak memiliki pesanan
            echo "<td colspan='3'>Belum ada pesanan</td>";
        }
        
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>Tidak ada pelanggan ditemukan.</td></tr>";
}

echo "</tbody>";
echo "</table>";

$conn->close(); // Tutup koneksi setelah selesai
?>