<?php
// add_to_cart.php
session_start();
require 'db.php';

header('Content-Type: application/json');

$book_id = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;
if (!$book_id) { echo json_encode(['ok'=>false,'error'=>'invalid book']); exit; }

// ensure book exists
$stmt = $pdo->prepare('SELECT id FROM books WHERE id = :id');
$stmt->execute([':id'=>$book_id]);
if (!$stmt->fetch()) { echo json_encode(['ok'=>false,'error'=>'book not found']); exit; }

// find or create cart for this session (if user logged in, attach to user)
$session_id = session_id();
$user_id = $_SESSION['user_id'] ?? null;

// try to find cart
$stmt = $pdo->prepare('SELECT id FROM carts WHERE session_id = :sess OR user_id = :uid LIMIT 1');
$stmt->execute([':sess'=>$session_id, ':uid'=>$user_id]);
$cart = $stmt->fetch();

if (!$cart) {
    $stmt = $pdo->prepare('INSERT INTO carts (session_id, user_id) VALUES (:sess, :uid)');
    $stmt->execute([':sess'=>$session_id, ':uid'=>$user_id]);
    $cart_id = $pdo->lastInsertId();
} else {
    $cart_id = $cart['id'];
}

// Insert or update cart_items
$stmt = $pdo->prepare('SELECT id, qty FROM cart_items WHERE cart_id = :cid AND book_id = :bid');
$stmt->execute([':cid'=>$cart_id, ':bid'=>$book_id]);
$item = $stmt->fetch();

if ($item) {
    $stmt = $pdo->prepare('UPDATE cart_items SET qty = qty + 1 WHERE id = :id');
    $stmt->execute([':id'=>$item['id']]);
} else {
    $stmt = $pdo->prepare('INSERT INTO cart_items (cart_id, book_id, qty) VALUES (:cid, :bid, 1)');
    $stmt->execute([':cid'=>$cart_id, ':bid'=>$book_id]);
}

// update session cart count (simple)
$stmt = $pdo->prepare('SELECT SUM(qty) as c FROM cart_items WHERE cart_id = :cid');
$stmt->execute([':cid'=>$cart_id]);
$c = $stmt->fetchColumn();
$_SESSION['cart_count'] = (int)$c;

echo json_encode(['ok'=>true,'cart_count'=>$_SESSION['cart_count']]);
