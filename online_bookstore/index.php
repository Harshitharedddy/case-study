<?php
session_start();
require 'db.php';
$page = $_GET['page'] ?? 'home';
$dept = $_GET['dept'] ?? null;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Online Bookstore</title>
  <link rel="stylesheet" href="style.css">
  <script src="scripts.js" defer></script>
</head>
<body>
  <header class="topbar">
    <div class="brand">ONLINE BOOKSTORE</div>
    <nav class="topnav">
      <a href="index.php?page=home">Home</a>
      <a href="index.php?page=login">Login</a>
      <a href="index.php?page=register">Register</a>
      <a href="index.php?page=catalogue">Catalogue</a>
      <a href="index.php?page=cart">Cart 
        

        (<?php
        $count = 0;
        if (isset($_SESSION['cart_count'])) $count = (int)$_SESSION['cart_count'];
        

        echo $count;
      ?>)</a>
      <?php if(isset($_SESSION['user_name'])): ?>
        <span class="user">Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?> | <a href="logout.php">Logout</a></span>
      <?php endif; ?>
      

    </nav>
  </header>

  <main class="layout">
    <aside class="leftmenu">
      <ul>
        <li><a href="index.php?page=catalogue&dept=CSE">CSE</a></li>
        <li><a href="index.php?page=catalogue&dept=ECE">ECE</a></li>
        <li><a href="index.php?page=catalogue&dept=EEE">EEE</a></li>
        <li><a href="index.php?page=catalogue&dept=IT">IT</a></li>
      </ul>
    </aside>

    <section class="content">
      <?php
      
        if ($page === 'home') {
            include __DIR__ . '/catalogue.php'; 
        } elseif ($page === 'catalogue') {
            include __DIR__ . '/catalogue.php';
        } elseif ($page === 'cart') {
            include __DIR__ . '/cart.php';
        } elseif ($page === 'register') {
            include __DIR__ . '/register.php';
        } elseif ($page === 'login') {
            include __DIR__ . '/login.php';
        } else {
            echo "<h2>Page not found</h2>";
        }
      ?>
    </section>
  </main>
</body>
</html>
