<?php
require_once 'functions.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$transactions = getTransactions(500);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Transactions</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <a href="index.php">← Back</a>
  <h2>All Transactions</h2>
  <table>
    <thead><tr><th>#</th><th>When</th><th>From</th><th>To</th><th>Amount</th><th>Remark</th></tr></thead>
    <tbody>
    <?php foreach($transactions as $t): ?>
      <tr>
        <td><?= e($t['id']) ?></td>
        <td><?= e($t['created_at']) ?></td>
        <td><?= e($t['from_name'] ?? 'External') ?></td>
        <td><?= e($t['to_name'] ?? 'External') ?></td>
        <td><?= number_format($t['amount'],2) ?></td>
        <td><?= e($t['remark']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
