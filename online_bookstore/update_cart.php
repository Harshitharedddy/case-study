<?php
// update_cart.php
session_start();
require 'db.php';
header('Content-Type: application/json');

$item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

if (!$item_id) { echo json_encode(['ok'=>false]); exit; }

if ($qty <= 0) {
    $stmt = $pdo->prepare('DELETE FROM cart_items WHERE id = :id');
    $stmt->execute([':id'=>$item_id]);
} else {
    $stmt = $pdo->prepare('UPDATE cart_items SET qty = :q WHERE id = :id');
    $stmt->execute([':q'=>$qty, ':id'=>$item_id]);
}

// update session cart count
$session_id = session_id();
$stmt = $pdo->prepare('SELECT id FROM carts WHERE session_id = :sess OR user_id = :uid LIMIT 1');
$stmt->execute([':sess'=>$session_id, ':uid'=>$_SESSION['user_id'] ?? null]);
$cart = $stmt->fetch();
if ($cart) {
    $stmt = $pdo->prepare('SELECT SUM(qty) FROM cart_items WHERE cart_id = :cid');
    $stmt->execute([':cid'=>$cart['id']]);
    $_SESSION['cart_count'] = (int)$stmt->fetchColumn();
} else {
    $_SESSION['cart_count'] = 0;
}

echo json_encode(['ok'=>true]);
