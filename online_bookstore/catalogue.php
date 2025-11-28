<?php
// catalogue.php  (included from index.php)
$dept = $_GET['dept'] ?? null;
$search = $_GET['search'] ?? "";

// TITLE
if ($dept) {
    echo "<h2>Catalogue - " . htmlspecialchars($dept) . "</h2>";
} else {
    echo "<h2>Catalogue - All Departments</h2>";
}

// ----------------------------
// SEARCH + DEPT FILTER QUERY
// ----------------------------
$query = "SELECT * FROM books WHERE 1";
$params = [];

if ($dept) {
    $query .= " AND department = :d";
    $params[':d'] = $dept;
}

if (!empty($search)) {
    $query .= " AND (title LIKE :s OR author LIKE :s OR publisher LIKE :s)";
    $params[':s'] = "%$search%";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<!-- SEARCH BAR -->
<form method="GET" style="margin-bottom:15px; display:flex; gap:10px;">
    <?php if ($dept): ?>
        <input type="hidden" name="dept" value="<?php echo htmlspecialchars($dept); ?>">
    <?php endif; ?>

    <input type="text" name="search" placeholder="Search books..."
           value="<?php echo htmlspecialchars($search); ?>"
           style="flex:1; padding:8px; border:1px solid #ccc; border-radius:4px;">
    <button class="btn">Search</button>
</form>


<!-- BOOK LIST TABLE -->
<table>
  <thead>
    <tr><th>Cover</th><th>Book</th><th>Author</th><th>Publisher</th><th>Price</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach($books as $b): ?>
      <tr>
        <td><img src="<?php echo htmlspecialchars($b['cover']); ?>" alt="cover" style="width:170px;height:190px;object-fit:cover"></td>
        <td><?php echo htmlspecialchars($b['title']); ?></td>
        <td><?php echo htmlspecialchars($b['author']); ?></td>
        <td><?php echo htmlspecialchars($b['publisher']); ?></td>
        <td>₹<?php echo number_format($b['price'],2); ?></td>
        <td><button class="btn" onclick="addToCart(<?php echo (int)$b['id']; ?>)">Add to cart</button></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<script>
function addToCart(book_id) {
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'book_id=' + book_id
    })
    .then(response => response.json())
    .then(result => {
        if (result.ok) {
            alert("Book added to cart!");

            const c = document.getElementById("cart-count");
            if (c) c.textContent = result.cart_count;
        } else {
            alert("Error: " + result.error);
        }
    })
    .catch(err => {
        alert("Failed to add item to cart.");
        console.error(err);
    });
}
</script>
