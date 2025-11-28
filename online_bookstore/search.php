<?php
session_start();
require 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Search Results</h2>

<?php
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q === '') {
    echo "<p>Please type something to search.</p>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE title LIKE :q OR author LIKE :q");
$stmt->execute([':q' => "%$q%"]);
$books = $stmt->fetchAll();

if (!$books) {
    echo "<p>No books found for '<b>".htmlspecialchars($q)."</b>'</p>";
    exit;
}

// show results
echo "<ul>";
foreach ($books as $b) {
    echo "<li>";
    echo "<b>".$b['title']."</b> — ₹".$b['price'];
    echo " <button onclick=\"addToCart(".$b['id'].")\">Add to Cart</button>";
    echo "</li>";
}
echo "</ul>";
?>

<script>
function addToCart(id) {
    let fd = new FormData();
    fd.append("book_id", id);

    fetch("add_to_cart.php", { method:"POST", body: fd })
        .then(r=>r.json())
        .then(d=>{
            if(d.ok){
                alert("Added to cart");
            }
        });
}
</script>

</body>
</html>
