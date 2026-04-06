<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
  echo json_encode(['success'=>false,'message'=>'Keranjang kosong']); exit;
}

$user_id = $_SESSION['user']['id'] ?? null;

$mysqli->begin_transaction();
try{
  $total = 0;
  foreach($cart as $c) $total += $c['price'] * $c['qty'];

  $stmt = $mysqli->prepare("INSERT INTO transactions (total, user_id) VALUES (?, ?)");
  $stmt->bind_param('di', $total, $user_id);
  $stmt->execute();
  $trans_id = $stmt->insert_id;

  $stmtItem = $mysqli->prepare("INSERT INTO transaction_items (transaction_id, product_id, qty, price) VALUES (?,?,?,?)");
  $stmtUpdateStock = $mysqli->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

  foreach($cart as $c){
    $stmtItem->bind_param('iiid', $trans_id, $c['id'], $c['qty'], $c['price']);
    $stmtItem->execute();

    $stmtUpdateStock->bind_param('iii', $c['qty'], $c['id'], $c['qty']);
    $stmtUpdateStock->execute();
    if($stmtUpdateStock->affected_rows == 0){
      throw new Exception('Stok tidak cukup untuk: ' . $c['name']);
    }
  }
  $mysqli->commit();
  unset($_SESSION['cart']);
  echo json_encode(['success'=>true, 'transaction_id'=>$trans_id]);
} catch(Exception $e){
  $mysqli->rollback();
  echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
