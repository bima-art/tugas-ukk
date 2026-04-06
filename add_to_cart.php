<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
if($product_id <= 0 || $qty <= 0){
  echo json_encode(['success'=>false, 'message'=>'Invalid input']); exit;
}

$stmt = $mysqli->prepare("SELECT id, name, price, stock FROM products WHERE id=?");
$stmt->bind_param('i',$product_id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
if(!$product){
  echo json_encode(['success'=>false, 'message'=>'Produk tidak ditemukan']); exit;
}
if($qty > $product['stock']){
  echo json_encode(['success'=>false, 'message'=>'Qty melebihi stok']); exit;
}

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if(isset($_SESSION['cart'][$product_id])){
  $_SESSION['cart'][$product_id]['qty'] += $qty;
} else {
  $_SESSION['cart'][$product_id] = [
    'id' => $product['id'],
    'name' => $product['name'],
    'price' => $product['price'],
    'qty' => $qty
  ];
}

echo json_encode(['success'=>true]);
