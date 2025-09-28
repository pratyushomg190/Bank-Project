<?php
require 'config.php';

$name = 'Admin';
$email = 'admin@example.com';
$password = 'admin123'; 
$balance = 10000.00;

$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);
if ($check->fetch()) {
    echo "Admin already exists.\n";
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $pdo->prepare("INSERT INTO users (name, email, password, balance) VALUES (?, ?, ?, ?)");
$insert->execute([$name, $email, $hash, $balance]);

echo "Admin created: $email (password: $password)\n";
