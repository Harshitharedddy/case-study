<?php
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pwd = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id,name,password FROM users WHERE email = :e LIMIT 1');
    $stmt->execute([':e'=>$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($pwd, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['name'];

        
        $session_id = session_id();
        $stmt = $pdo->prepare('UPDATE carts SET user_id = :uid WHERE session_id = :sess');
        $stmt->execute([':uid'=>$u['id'], ':sess'=>$session_id]);

        header('Location: index.php?page=home'); exit;
    } else {
        $err = 'Invalid credentials';
    }
}
?>

<h2>Login</h2>
<?php if($err) echo '<div style="color:#b20000;padding:10px;">'.htmlspecialchars($err).'</div>'; ?>

<form method="post">
  <div class="form-row"><label>Email</label><input type="email" name="email" required></div>
  <div class="form-row"><label>Password</label><input type="password" name="password" required></div>
  <div class="form-row"><button class="btn" type="submit">Login</button></div>
</form>
