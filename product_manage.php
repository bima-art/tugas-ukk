<?php
session_start();
require_once 'db.php';
//Simple auth: allow if logged in; otherwise still allow but show notice
$user = $_SESSION['user'] ?? null;

// fetch products
$stmt = $mysqli->prepare("SELECT id, name, price, stock, sku, description, photo FROM products ORDER BY id DESC");
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Manajemen Buku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Manajemen Buku</h2>
      <div>
        <a href="index.php" class="btn btn-light">Kembali ke Perpus</a>
        <a href="product_manage.php" class="btn btn-primary">Refresh</a>
      </div>
    </div>

    <?php if (!$user): ?>
      <div class="alert alert-warning">Anda belum login. Data produk tetap bisa dikelola, tapi disarankan login untuk audit.</div>
    <?php endif; ?>

    <div class="card mb-3 p-3">
      <h5>Tambah Buku Baru</h5>
      <form id="addProductForm" method="post" action="save_product.php" enctype="multipart/form-data">
        <input type="hidden" name="action" value="create">
        <div class="row">
          <div class="col-md-4">
            <label class="form-label">Nama</label>
            <input name="name" class="form-control" required>
          </div>
                   <div class="col-md-2">
            <label class="form-label">Stok</label>
            <input name="stock" class="form-control" required type="number" min="0" value="0">
          </div>
          <div class="col-md-2">
            <label class="form-label">Kode</label>
            <input name="sku" class="form-control">
          </div>
          <div class="col-md-4 mt-2">
            <label class="form-label">Foto Buku</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
          </div>
          <div class="col-md-12 mt-2">
            <label class="form-label">Deskripsi</label>
            <input name="description" class="form-control">
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-success">Simpan Buku</button>
        </div>
      </form>
    </div>

    <div class="card p-3">
      <h5>Daftar Buku</h5>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama</th>
              <th>Stok</th>
              <th>Kode</th>
              <th>Foto</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($products as $p): ?>
              <tr data-id="<?= $p['id'] ?>">
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><span class="stock-value"><?= $p['stock'] ?></span></td>
                <td><?= htmlspecialchars($p['sku']) ?></td>

                <td>
                  <?php if (!empty($p['photo'])): ?>
                    <img src="uploads/<?= htmlspecialchars($p['photo']) ?>"
                      style="width:60px; height:auto; border-radius:5px;">
                  <?php else: ?>
                    <span class="text-muted">Tidak ada foto</span>
                  <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($p['description']) ?></td>

                <td>
                  <button class="btn btn-sm btn-outline-primary edit-btn"
                    data-id="<?= $p['id'] ?>"
                    data-name="<?= htmlspecialchars($p['name'], ENT_QUOTES) ?>"
                    data-price="<?= $p['price'] ?>"
                    data-stock="<?= $p['stock'] ?>"
                    data-sku="<?= htmlspecialchars($p['sku'], ENT_QUOTES) ?>"
                    data-desc="<?= htmlspecialchars($p['description'], ENT_QUOTES) ?>">
                    Edit
                  </button>

                  <button class="btn btn-sm btn-warning increase-stock" data-id="<?= $p['id'] ?>">+ Stok</button>
                  <button class="btn btn-sm btn-secondary decrease-stock" data-id="<?= $p['id'] ?>">- Stok</button>
                  <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $p['id'] ?>">
                    Hapus
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Edit -->
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form id="editForm" method="post" action="save_product.php" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="id" id="edit-id">
          <div class="modal-header">
            <h5 class="modal-title">Edit Produk</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input name="name" id="edit-name" class="form-control" required>
              </div>
             
              <div class="col-md-3">
                <label class="form-label">Kode</label>
                <input name="sku" id="edit-sku" class="form-control">
              </div>
              <div class="col-md-8">
                <label class="form-label">photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
              </div>
              <div class="col-md-12 mt-2">
                <label class="form-label">Deskripsi</label>
                <input name="description" id="edit-desc" class="form-control">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    // Product management interactions
    document.addEventListener('click', function(e) {
      if (e.target.classList.contains('edit-btn')) {
        const btn = e.target;
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-name').value = btn.dataset.name;
        document.getElementById('edit-sku').value = btn.dataset.sku;
        document.getElementById('edit-desc').value = btn.dataset.desc;
        var modal = new bootstrap.Modal(document.getElementById('editModal'));
        modal.show();
      }

      if (e.target.classList.contains('delete-btn')) {
        if (!confirm('Hapus produk ini?')) return;
        const id = e.target.dataset.id;
        fetch('delete_product.php', {
            method: 'POST',
            body: new URLSearchParams({
              id: id
            })
          })
          .then(r => r.json()).then(data => {
            if (data.success) {
              e.target.closest('tr').remove();
              alert('Produk dihapus');
            } else alert('Gagal: ' + (data.message || 'unknown'));
          });
      }

      if (e.target.classList.contains('increase-stock') || e.target.classList.contains('decrease-stock')) {
        const id = e.target.dataset.id;
        let delta = e.target.classList.contains('increase-stock') ? 1 : -1;
        const amount = prompt('Masukkan jumlah untuk ' + (delta > 0 ? 'menambah' : 'mengurangi') + ' stok', '1');
        if (!amount) return;
        const v = parseInt(amount);
        if (isNaN(v) || v <= 0) {
          alert('Jumlah tidak valid');
          return;
        }
        fetch('change_stock.php', {
            method: 'POST',
            body: new URLSearchParams({
              id: id,
              delta: delta > 0 ? v : -v
            })
          })
          .then(r => r.json()).then(data => {
            if (data.success) {
              const tr = document.querySelector('tr[data-id="' + id + '"]');
              tr.querySelector('.stock-value').textContent = data.new_stock;
              toast('Stok diperbarui');
            } else alert('Gagal: ' + (data.message || 'unknown'));
          });
      }
    });
  </script>
</body>

</html>