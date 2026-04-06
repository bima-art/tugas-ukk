<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

// DEBUG REQUEST
// file_put_contents("debug_delete.txt", "Affected rows: "."REQUEST:\n".print_r($_POST, true));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false, 'message'=>'Invalid method']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success'=>false, 'message'=>'Invalid ID']);
    exit;
}

// Ambil nama foto
$get = $mysqli->prepare("SELECT photo FROM products WHERE id=?");
$get->bind_param("i", $id);
$get->execute();
$dat = $get->get_result()->fetch_assoc();

$stmt = $mysqli->prepare("DELETE FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    if (!empty($dat['photo']) && file_exists("uploads/".$dat['photo'])) {
        unlink("uploads/".$dat['photo']);
    }

    echo json_encode(["success"=>true]);
    exit;
}

echo json_encode(["success"=>false, "message"=>"Produk tidak ditemukan"]);
exit;
