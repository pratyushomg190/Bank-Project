<?php
require_once 'functions.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $balance = (float)($_POST['balance'] ?? 0);

    if (!$name) $errors[] = "Name required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";
    if (!$password) $errors[] = "Password required.";

    if (empty($errors)) {
        try {
            createUser($name, $email, $password, $balance);
            $_SESSION['flash'] = "User created.";
            header('Location: index.php'); exit;
        } catch (Exception $e) {
            $errors[] = "Error: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create User</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <a href="index.php">← Back</a>
  <h2>Create User</h2>
  <?php if ($errors): foreach($errors as $er) echo "<div class='error'>".e($er)."</div>"; endforeach; ?>
  <form method="post">
    <label>Name: <input name="name" required></label>
    <label>Email: <input name="email" type="email" required></label>
    <label>Password: <input name="password" type="password" required></label>
    <label>Initial Balance: <input name="balance" type="number" step="0.01" value="0.00"></label>
    <button>Create</button>
  </form>
</body>
</html>
