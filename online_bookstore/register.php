<?php
// register.php (included by index.php)
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $sex = $_POST['sex'] ?? 'M';
    $dob = ($_POST['dob'] ?? '') ? $_POST['dob'] : null;
    $languages = isset($_POST['languages']) ? implode(',', $_POST['languages']) : '';
    $address = trim($_POST['address'] ?? '');

    // simple validation
    if (!preg_match('/^[A-Za-z ]{6,}$/', $name)) $errors[] = 'Name invalid';
    if (strlen($password) < 6) $errors[] = 'Password too short';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';
    if (!preg_match('/^\d{10}$/', $phone)) $errors[] = 'Phone must be 10 digits';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password,phone,sex,dob,languages,address) VALUES (:n,:e,:p,:ph,:s,:dob,:langs,:addr)');
        $stmt->execute([
            ':n'=>$name, ':e'=>$email, ':p'=>$hash, ':ph'=>$phone, ':s'=>$sex, ':dob'=>$dob, ':langs'=>$languages, ':addr'=>$address
        ]);
        $success = true;
    }
}
?>

<h2>Register</h2>

<?php if($success): ?>
  <div style="padding:10px;background:#e6ffed;border:1px solid #bde5c8;color:#0a6a2b">Registration successful. You may <a href="index.php?page=login">login</a>.</div>
<?php endif; ?>

<?php if($errors): ?>
  <div style="padding:10px;background:#ffe6e6;border:1px solid #e5bdbd;color:#7a1616">
    <ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
  </div>
<?php endif; ?>

<form method="post" onsubmit="return validateRegistration(this)">
  <div class="form-row">
    <label>Name</label>
    <input type="text" name="name" required>
  </div>

  <div class="form-row">
    <label>Password</label>
    <input type="password" name="password" required>
  </div>

  <div class="form-row">
    <label>Email</label>
    <input type="email" name="email" required>
  </div>

  <div class="form-row">
    <label>Phone</label>
    <input type="text" name="phone" required>
  </div>

  <div class="form-row">
    <label>Sex</label>
    <label><input type="radio" name="sex" value="M" checked> Male</label>
    <label><input type="radio" name="sex" value="F"> Female</label>
  </div>

  <div class="form-row">
    <label>Date of birth</label>
    <input type="date" name="dob">
  </div>

  <div class="form-row">
    <label>Languages</label>
    <label><input type="checkbox" name="languages[]" value="English"> English</label>
    <label><input type="checkbox" name="languages[]" value="Telugu"> Telugu</label>
    <label><input type="checkbox" name="languages[]" value="Hindi"> Hindi</label>
    <label><input type="checkbox" name="languages[]" value="Tamil"> Tamil</label>
  </div>

  <div class="form-row">
    <label>Address</label>
    <textarea name="address" rows="3"></textarea>
  </div>

  <div class="form-row">
    <button class="btn" type="submit">Register</button>
  </div>
</form>
