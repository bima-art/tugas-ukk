<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

require_once 'db.php';  

// ambil produk
$stmt = $mysqli->prepare("SELECT id, name, price, stock, sku, photo FROM products ORDER BY name");
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);

// data user
$user = $_SESSION['user'];
?>

<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Perpus Musaba</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Daftar Buku</h2>
      <div>
        <?php if ($user): ?>
          <span class="me-2">Halo, <?= htmlspecialchars($user['name']) ?></span>
          <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-outline-primary btn-sm">Login</a>
          <a href="register.php" class="btn btn-primary btn-sm">Register</a>
        <?php endif; ?>
        <a href="product_manage.php" class="btn btn-success ms-2">Admin</a>
      </div>
    </div>

    <div class="row">
      <?php foreach ($products as $p): ?>
        <div class="col-md-4">
          <div class="card mb-3">
            <?php if (!empty($p['photo'])): ?>
              <img src="uploads/<?= htmlspecialchars($p['photo']) ?> "
                class="product-img card-img-top">
            <?php else: ?>
              <div class="bg-light d-flex align-items-center justify-content-center"
                style="height:180px; font-size:14px; color:#888;">
                Tidak ada foto
              </div>
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
              <p class="card-text">
                Stok: <?= $p['stock'] ?>
              </p>

              <div class="d-flex">
                <input type="number" class="form-control me-2 qty-input"
                  min="1" value="1" style="width:90px" data-id="<?= $p['id'] ?>">
              </div>

            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <script>
    async function fetchCartCount() {
      try {
        const r = await fetch('cart.php?count=1');
        const t = await r.text();
        // not shown here, could be used to update UI
      } catch (e) {}
    }

    fetchCartCount();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>