<?php
require_once 'functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$users = getAllUsers();
$transactions = getTransactions(10);
$msg = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bank App - Dashboard</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header>
    <h1>Bank Transfer App</h1>
    <div class="nav">
      <a href="create_user.php">Create User</a>
      <a href="transactions.php">All Transactions</a>
      <a href="logout.php">Logout</a>
    </div>
  </header>

  <main>
    <?php if($msg): ?>
      <div class="flash"><?= e($msg) ?></div>
    <?php endif; ?>

    <section>
      <h2>Users</h2>
      <table>
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Balance</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach($users as $u): ?>
            <tr>
              <td><?= e($u['id']) ?></td>
              <td><?= e($u['name']) ?></td>
              <td><?= e($u['email']) ?></td>
              <td><?= number_format($u['balance'],2) ?></td>
              <td>
                <a href="edit_user.php?id=<?= e($u['id']) ?>">Edit</a> |
                <a href="delete_user.php?id=<?= e($u['id']) ?>" onclick="return confirm('Delete user?')">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

    <section>
      <h2>Make a Transfer</h2>
      <form id="transferForm" action="transfer.php" method="post">
        <label>From:
          <select name="from_id" required>
            <option value="">-- Select --</option>
            <?php foreach($users as $u): ?>
              <option value="<?= e($u['id']) ?>"><?= e($u['name']) ?> (<?= e($u['email']) ?>) - <?= number_format($u['balance'],2) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>To:
          <select name="to_id" required>
            <option value="">-- Select --</option>
            <?php foreach($users as $u): ?>
              <option value="<?= e($u['id']) ?>"><?= e($u['name']) ?> (<?= e($u['email']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Amount: <input type="number" name="amount" step="0.01" min="0.01" required></label>
        <label>Remark: <input type="text" name="remark" maxlength="255"></label>
        <button type="submit">Transfer</button>
      </form>
    </section>

    <section>
      <h2>Recent Transactions</h2>
      <table>
        <thead><tr><th>When</th><th>From</th><th>To</th><th>Amount</th><th>Remark</th></tr></thead>
        <tbody>
        <?php foreach($transactions as $t): ?>
          <tr>
            <td><?= e($t['created_at']) ?></td>
            <td><?= e($t['from_name'] ?? 'External') ?></td>
            <td><?= e($t['to_name'] ?? 'External') ?></td>
            <td><?= number_format($t['amount'],2) ?></td>
            <td><?= e($t['remark']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>

  <script src="assets/script.js"></script>
</body>
</html>
