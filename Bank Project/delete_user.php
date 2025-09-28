<?php
require_once 'functions.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    deleteUser($id);
    $_SESSION['flash'] = "User deleted (if existed).";
}
header('Location: index.php'); exit;
