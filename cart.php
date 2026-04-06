<?php
session_start();
require_once 'db.php';

$cart = $_SESSION['cart'] ?? [];
$totalBuku = 0;
foreach ($cart as $c) $totalBuku += $c['qty'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Peminjaman Buku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="bg-light">
<div class="container py-4">

  <a href="siswa_index.php" class="btn btn-secondary mb-3">Kembali</a>
  <h3>Daftar Peminjaman Buku</h3>

  <?php if (empty($cart)): ?>
    <div class="alert alert-info">Belum ada buku yang dipinjam</div>
  <?php else: ?>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Judul Buku</th>
        <th>Jumlah</th>
        <th>Tanggal Pinjam</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cart as $buku): ?>
      <tr>
        <td><?= htmlspecialchars($buku['name']) ?></td>
        <td><?= $buku['qty'] ?></td>
        <td><?= date('d-m-Y') ?></td>
        <td>
          <a href="remove_item.php?id=<?= $buku['id'] ?>"
             class="btn btn-danger btn-sm"
             onclick="return confirm('Batalkan peminjaman buku ini?')">
            Batal
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="d-flex justify-content-between align-items-center">
    <h5>Total Buku Dipinjam: <b><?= $totalBuku ?></b></h5>
    <div>
      <a href="siswa_index.php" class="btn btn-light">Tambah Buku</a>
      <button id="btnCheckout" class="btn btn-success">Ajukan Peminjaman</button>
    </div>
  </div>

  <?php endif; ?>
</div>

<script>
document.getElementById("btnCheckout")?.addEventListener("click", function () {
  if (!confirm("Ajukan peminjaman buku?")) return;

  fetch("checkout.php", { method: "POST" })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        window.location.href = "bukti_peminjaman.php?id=" + data.transaction_id;
      } else {
        alert("Gagal: " + data.message);
      }
    })
    .catch(() => alert("Terjadi kesalahan"));
});
</script>
</body>
</html>
