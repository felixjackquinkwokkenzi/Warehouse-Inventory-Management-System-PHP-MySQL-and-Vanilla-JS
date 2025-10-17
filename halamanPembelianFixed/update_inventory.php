<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$itemId = $data['itemId'];
$jumlah = $data['jumlah'];
$user_id = $_SESSION['user_id'];

if ($jumlah <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid quantity']);
    exit();
}

$sql = "SELECT user_id FROM inventory WHERE id = :item_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['item_id' => $itemId]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item || $item['user_id'] != $user_id) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit();
}

$sql = "UPDATE inventory SET stock = stock + :jumlah WHERE id = :item_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['jumlah' => $jumlah, 'item_id' => $itemId]);

$sql_insert = "INSERT INTO pembelian (item_id, jumlah, supplier, user_id) VALUES (:item_id, :jumlah, :supplier, :user_id)";
$stmt = $pdo->prepare($sql_insert);
$stmt->execute(['item_id' => $itemId, 'jumlah' => $jumlah, 'supplier' => $data['supplier'], 'user_id' => $user_id]);

http_response_code(200);
