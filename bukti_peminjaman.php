<?php
session_start();
require_once 'db.php';

// Cek ID peminjaman
if (!isset($_GET['id'])) {
    die("ID peminjaman tidak ditemukan.");
}

$trans_id = intval($_GET['id']);

// Ambil data peminjaman
$qTrans = $mysqli->prepare("SELECT * FROM transactions WHERE id = ?");
$qTrans->bind_param("i", $trans_id);
$qTrans->execute();
$trans = $qTrans->get_result()->fetch_assoc();

if (!$trans) {
    die("Data peminjaman tidak ditemukan.");
}

// Ambil daftar buku yang dipinjam
$qItems = $mysqli->prepare("
    SELECT ti.qty, p.name
    FROM transaction_items ti
    JOIN products p ON p.id = ti.product_id
    WHERE ti.transaction_id = ?
");
$qItems->bind_param("i", $trans_id);
$qItems->execute();
$items = $qItems->get_result();

// Format data
$kodePinjam = "PB-" . $trans_id;
$tanggalPinjam = $trans['created_at'] ?? date("Y-m-d H:i:s");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Bukti Peminjaman Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body { background:#f8f9fa; }
  .nota-box {
      background:white;
      padding:25px;
      border-radius:10px;
      max-width:500px;
      margin:auto;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
  }
  hr { border-top:2px dashed #999; }
</style>
</head>

<body class="py-4">

<div class="nota-box">
    <h4 class="text-center">BUKTI PEMINJAMAN BUKU</h4>
    <hr>

    <p><strong>Kode Peminjaman:</strong> <?= $kodePinjam ?></p>
    <p><strong>Tanggal Pinjam:</strong> <?= date("d/m/Y H:i", strtotime($tanggalPinjam)) ?></p>

    <hr>

    <table class="table">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $items->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['qty'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <hr>

    <div class="text-center mt-4">
        <button class="btn btn-primary" onclick="window.print()">Print</button>
        <a href="siswa_index.php" class="btn btn-secondary">Kembali</a>
    </div>
</div>

</body>
</html>
