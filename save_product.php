<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

// Ambil data POST
$action = $_POST['action'] ?? '';
$name = trim($_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
$sku = trim($_POST['sku'] ?? '');
$desc = trim($_POST['description'] ?? '');

// === Function untuk upload foto ===
function uploadPhoto() {
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== 0) {
        return null;
    }

    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];

    if (!in_array($ext, $allowed)) {
        return null;
    }

    $filename = time() . '_' . rand(1000,9999) . '.' . $ext;

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/$filename");
    return $filename;
}

// ===================================================================
// ========================= CREATE BARU ==============================
// ===================================================================

if($action === 'create'){

  // Upload Foto
  $photoName = null;

  if (!empty($_FILES['photo']['name'])) {
      $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
      $photoName = time() . "_" . rand(1000,9999) . "." . $ext;
      move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photoName);
  }

  // INSERT dengan kolom photo
  $stmt = $mysqli->prepare("
      INSERT INTO products (name, price, stock, sku, description, photo)
      VALUES (?, ?, ?, ?, ?, ?)
  ");
  $stmt->bind_param('sdisss', $name, $price, $stock, $sku, $desc, $photoName);
  $stmt->execute();

  if($stmt->affected_rows){
    // Redirect jika dari form
    if(!empty($_SERVER['HTTP_REFERER'])){
      header('Location: product_manage.php');
      exit;
    } else {
      echo json_encode(['success'=>true, 'id'=>$stmt->insert_id]);
    }
  } else {
    echo json_encode(['success'=>false, 'message'=>'Gagal menyimpan produk']);
  }
}


// ===================================================================
// ========================== UPDATE ================================
// ===================================================================

elseif ($action === 'update') {

    $id = intval($_POST['id'] ?? 0);
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $sku = $_POST['sku'];
    $desc = $_POST['description'];

    if ($id <= 0) {
        echo json_encode(['success'=>false, 'message'=>'Invalid ID']);
        exit;
    }

    // Coba upload foto baru
    $newPhoto = uploadPhoto();

    if ($newPhoto !== "") {
        // Update termasuk foto
        $stmt = $mysqli->prepare("
            UPDATE products 
            SET name=?, price=?, sku=?, description=?, photo=?
            WHERE id=?
        ");
        $stmt->bind_param("sdsssi", $name, $price, $sku, $desc, $newPhoto, $id);

    } else {
        // Foto tidak diubah
        $stmt = $mysqli->prepare("
            UPDATE products 
            SET name=?, price=?, sku=?, description=?
            WHERE id=?
        ");
        $stmt->bind_param("sdssi", $name, $price, $sku, $desc, $id);
    }

    $stmt->execute();

    if ($stmt->errno == 0) {
        header("Location: product_manage.php");
        exit;
    }

    echo json_encode(['success'=>false, 'message'=>'Gagal update produk']);
    exit;
}


// ===================================================================
// ========================= ACTION TIDAK DIKENALI ====================
// ===================================================================

else {
    echo json_encode(['success'=>false, 'message'=>'Unknown action']);
}
