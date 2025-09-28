<?php
require_once 'functions.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$user = getUserById($id);
if (!$user) { $_SESSION['flash'] = "User not found."; header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $balance = (float)($_POST['balance'] ?? 0);
    $password = $_POST['password'] ?? null;

    if (!$name) $errors[] = "Name required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email required.";

    if (empty($errors)) {
        updateUser($id, $name, $email, $balance, $password ? $password : null);
        $_SESSION['flash'] = "User updated.";
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit User</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <a href="index.php">← Back</a>
  <h2>Edit User</h2>
  <?php if ($errors) foreach($errors as $er) echo "<div class='error'>".e($er)."</div>"; ?>
  <form method="post">
    <label>Name: <input name="name" value="<?= e($user['name']) ?>" required></label>
    <label>Email: <input name="email" value="<?= e($user['email']) ?>" type="email" required></label>
    <label>New Password (leave blank to keep): <input name="password" type="password"></label>
    <label>Balance: <input name="balance" type="number" step="0.01" value="<?= number_format($user['balance'],2,'.','') ?>"></label>
    <button>Save</button>
  </form>
</body>
</html>
