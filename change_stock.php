<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');
$id = intval($_POST['id'] ?? 0);
$delta = intval($_POST['delta'] ?? 0);
if($id <= 0 || $delta == 0){ echo json_encode(['success'=>false,'message'=>'Invalid']); exit; }
// update with check stock >= 0
$stmt = $mysqli->prepare("UPDATE products SET stock = stock + ? WHERE id = ? AND (stock + ?) >= 0");
$stmt->bind_param('iii', $delta, $id, $delta);
$stmt->execute();
if($stmt->affected_rows){
  $r = $mysqli->prepare("SELECT stock FROM products WHERE id = ?");
  $r->bind_param('i', $id);
  $r->execute();
  $res = $r->get_result()->fetch_assoc();
  echo json_encode(['success'=>true, 'new_stock'=>$res['stock']]);
} else {
  echo json_encode(['success'=>false,'message'=>'Gagal update stok (mungkin stok tidak cukup)']);
}
