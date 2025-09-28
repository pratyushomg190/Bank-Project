<?php
require_once 'functions.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from = (int)($_POST['from_id'] ?? 0);
    $to   = (int)($_POST['to_id'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    $remark = trim($_POST['remark'] ?? '');

    $res = transferFunds($from, $to, $amount, $remark);
    $_SESSION['flash'] = $res['message'];
    header('Location: index.php'); exit;
}

header('Location: index.php'); exit;
