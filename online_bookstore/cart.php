<?php
// cart.php  (included)
echo "<h2>Your Cart</h2>";

$session_id = session_id();
$stmt = $pdo->prepare('SELECT id FROM carts WHERE session_id = :sess OR user_id = :uid LIMIT 1');
$stmt->execute([':sess'=>$session_id, ':uid'=>$_SESSION['user_id'] ?? null]);
$cart = $stmt->fetch();

if (!$cart) {
    echo "<p>Your cart is empty.</p>";
    exit;
}

$cart_id = $cart['id'];
$stmt = $pdo->prepare('SELECT ci.id as item_id, b.title, b.price, ci.qty FROM cart_items ci JOIN books b ON ci.book_id = b.id WHERE ci.cart_id = :cid');
$stmt->execute([':cid'=>$cart_id]);
$items = $stmt->fetchAll();

if (!$items) {
    echo "<p>Your cart is empty.</p>";
    exit;
}

$total = 0;
echo '<table><thead><tr><th>Book</th><th>Price</th><th>Qty</th><th>Amount</th><th></th></tr></thead><tbody>';
foreach ($items as $it) {
    $amt = $it['price'] * $it['qty'];
    $total += $amt;
    echo '<tr>';
    echo '<td>'.htmlspecialchars($it['title']).'</td>';
    echo '<td>₹'.number_format($it['price'],2).'</td>';
    echo '<td><input style="width:60px" type="number" value="'.(int)$it['qty'].'" min="0" onchange="updateQty('.(int)$it['item_id'].', this.value)"></td>';
    echo '<td>₹'.number_format($amt,2).'</td>';
    echo '<td><button class="btn secondary" onclick="updateQty('.(int)$it['item_id'].', 0)">Remove</button></td>';
    echo '</tr>';
}
echo '</tbody></table>';

echo '<h3>Total: ₹'.number_format($total,2).'</h3>';
?>


<script>
function updateQty(item_id, qty) {
    let formData = new FormData();
    formData.append("item_id", item_id);
    formData.append("qty", qty);

    fetch("update_cart.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.ok) {
            // Refresh cart after update or remove
            location.reload();
        } else {
            alert("Error updating cart");
        }
    })
    .catch(err => {
        console.error(err);
        alert("Network error");
    });
}
</script>
