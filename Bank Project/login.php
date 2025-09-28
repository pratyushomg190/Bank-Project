<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: index.php'); exit;
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <h2>Login</h2>
  <?php if($error) echo "<div class='error'>".e($error)."</div>"; ?>
  <form method="post">
    <label>Email: <input name="email" type="email" required></label>
    <label>Password: <input name="password" type="password" required></label>
    <button>Login</button>
  </form>
  <p>If first time: run <code>setup_admin.php</code> to create an admin user.</p>
</body>
</html>
