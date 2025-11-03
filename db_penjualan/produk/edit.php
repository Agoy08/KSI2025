<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_transaksi = $_GET['id'];

// ambil data transaksi
$transaksi = $conn->query("SELECT * FROM transaksi WHERE id_transaksi = $id_transaksi")->fetch_assoc();

// ambil data pelanggan
$pelanggan = $conn->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan");

// ambil data produk
$produk = $conn->query("SELECT * FROM produk ORDER BY nama_produk");

// ambil detail transaksi
$detail = $conn->query("SELECT * FROM detail_transaksi JOIN produk ON produk.id_produk = detail_transaksi.id_produk WHERE id_transaksi = $id_transaksi");

// jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $total_harga = $_POST['total_harga'];

    // update transaksi
    $stmt = $conn->prepare("UPDATE transaksi SET id_pelanggan=?, total_harga=? WHERE id_transaksi=?");
    $stmt->bind_param("idi", $id_pelanggan, $total_harga, $id_transaksi);
    $stmt->execute();

    // hapus detail lama
    $conn->query("DELETE FROM detail_transaksi WHERE id_transaksi = $id_transaksi");

    // masukkan detail baru
    foreach ($_POST['id_produk'] as $i => $id_produk) {
        $jumlah = $_POST['jumlah'][$i];
        $harga = $_POST['harga'][$i];
        $subtotal = $jumlah * $harga;

        if ($id_produk && $jumlah > 0) {
            $stmt = $conn->prepare("INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $id_transaksi, $id_produk, $jumlah, $subtotal);
            $stmt->execute();
        }
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Transaksi - Toko Elektronik Yotama</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body {
  background: linear-gradient(135deg, #007bff, #00b4d8);
  font-family: "Poppins", sans-serif;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}
.card {
  border-radius: 20px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  max-width: 950px;
  width: 100%;
}
.btn-gradient {
  background: linear-gradient(90deg, #007bff, #00b4d8);
  color: #fff;
  border: none;
  border-radius: 10px;
  transition: 0.3s;
}
.btn-gradient:hover {
  opacity: 0.9;
  transform: translateY(-2px);
}
.table input {
  border-radius: 8px;
  text-align: center;
}
a {
  text-decoration: none;
  color: #0d6efd;
}
a:hover {
  text-decoration: underline;
}
@media (prefers-color-scheme: dark) {
  body { background: linear-gradient(135deg, #001d3d, #003566); }
  .card { background-color: #1e2732; color: #f8f9fa; }
  .form-control, select { background-color: #2b3442; color: #f8f9fa; border: 1px solid #39414f; }
}
</style>
</head>
<body>

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square text-primary"></i> Edit Transaksi</h4>
    <a href="index.php"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
  </div>
  <hr>

  <form method="POST" id="formTransaksi">
    <div class="mb-4">
      <label class="form-label fw-semibold">Pelanggan</label>
      <select name="id_pelanggan" class="form-select" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php while ($p = $pelanggan->fetch_assoc()): ?>
          <option value="<?= $p['id_pelanggan'] ?>" <?= $p['id_pelanggan'] == $transaksi['id_pelanggan'] ? 'selected' : '' ?>>
            <?= $p['nama_pelanggan'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <h6 class="fw-bold mb-2">Daftar Produk</h6>
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>Produk</th>
            <th>Harga (Rp)</th>
            <th>Jumlah</th>
            <th>Subtotal (Rp)</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="produkBody">
          <?php while ($d = $detail->fetch_assoc()): ?>
          <tr>
            <td>
              <select name="id_produk[]" class="form-select produk" onchange="updateHarga(this)">
                <option value="">-- Pilih Produk --</option>
                <?php
                $produk->data_seek(0);
                while ($r = $produk->fetch_assoc()):
                ?>
                  <option value="<?= $r['id_produk'] ?>" data-harga="<?= $r['harga'] ?>" <?= $r['id_produk'] == $d['id_produk'] ? 'selected' : '' ?>>
                    <?= $r['nama_produk'] ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </td>
            <td><input type="number" class="form-control harga" name="harga[]" value="<?= $d['harga'] ?>" readonly></td>
            <td><input type="number" class="form-control jumlah" name="jumlah[]" min="1" value="<?= $d['jumlah'] ?>" onchange="hitungSubtotal(this)"></td>
            <td><input type="number" class="form-control subtotal" name="subtotal[]" value="<?= $d['subtotal'] ?>" readonly></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)"><i class="bi bi-x-circle"></i></button></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="text-end mb-3">
      <button type="button" class="btn btn-sm btn-outline-success" onclick="tambahBaris()"><i class="bi bi-plus-circle"></i> Tambah Produk</button>
    </div>

    <div class="d-flex justify-content-end align-items-center mb-3">
      <h6 class="me-3 fw-semibold">Total Harga :</h6>
      <input type="number" name="total_harga" id="totalHarga" class="form-control w-25 text-center fw-bold" value="<?= $transaksi['total_harga'] ?>" readonly>
    </div>

    <button type="submit" class="btn-gradient w-100 py-2"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
  </form>
</div>

<script>
function updateHarga(select) {
  const harga = select.selectedOptions[0].getAttribute('data-harga') || 0;
  const row = select.closest('tr');
  row.querySelector('.harga').value = harga;
  hitungSubtotal(row.querySelector('.jumlah'));
}

function hitungSubtotal(input) {
  const row = input.closest('tr');
  const harga = parseFloat(row.querySelector('.harga').value) || 0;
  const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
  const subtotal = harga * jumlah;
  row.querySelector('.subtotal').value = subtotal;
  hitungTotal();
}

function hitungTotal() {
  let total = 0;
  document.querySelectorAll('.subtotal').forEach(sub => total += parseFloat(sub.value) || 0);
  document.getElementById('totalHarga').value = total;
}

function tambahBaris() {
  const tbody = document.getElementById('produkBody');
  const tr = tbody.querySelector('tr').cloneNode(true);
  tr.querySelectorAll('input').forEach(i => i.value = '');
  tr.querySelector('select').selectedIndex = 0;
  tbody.appendChild(tr);
}

function hapusBaris(btn) {
  const tbody = document.getElementById('produkBody');
  if (tbody.rows.length > 1) {
    btn.closest('tr').remove();
    hitungTotal();
  }
}
</script>

</body>
</html>
