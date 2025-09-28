<?php
require_once 'config.php';

function getAllUsers() {
    global $pdo;
    $stmt = $pdo->query("SELECT id, name, email, balance FROM users ORDER BY id");
    return $stmt->fetchAll();
}

function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, name, email, balance FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createUser($name, $email, $password, $balance=0.00) {
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, balance) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $hash, $balance]);
    return $pdo->lastInsertId();
}

function updateUser($id, $name, $email, $balance=null, $password=null) {
    global $pdo;
    if ($password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=?, balance=? WHERE id=?");
        $stmt->execute([$name, $email, $hash, $balance, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, balance=? WHERE id=?");
        $stmt->execute([$name, $email, $balance, $id]);
    }
    return $stmt->rowCount();
}

function deleteUser($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount();
}

function getTransactions($limit = 100) {
    global $pdo;
    $stmt = $pdo->prepare(
        "SELECT t.id, t.from_user_id, fu.name AS from_name, t.to_user_id, tu.name AS to_name, t.amount, t.remark, t.created_at
         FROM transactions t
         LEFT JOIN users fu ON t.from_user_id = fu.id
         LEFT JOIN users tu ON t.to_user_id = tu.id
         ORDER BY t.created_at DESC
         LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function transferFunds($fromId, $toId, $amount, $remark = null) {
    global $pdo;
    if ($fromId == $toId) return ['success'=>false, 'message'=>'Cannot transfer to same account.'];
    if ($amount <= 0) return ['success'=>false, 'message'=>'Invalid amount.'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT id, balance FROM users WHERE id IN (?, ?) FOR UPDATE");
        $stmt->execute([$fromId, $toId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $balances = [];
        foreach ($rows as $r) $balances[$r['id']] = (float)$r['balance'];

        if (!isset($balances[$fromId])) {
            $pdo->rollBack();
            return ['success'=>false,'message'=>'Sender account not found.'];
        }
        if (!isset($balances[$toId])) {
            $pdo->rollBack();
            return ['success'=>false,'message'=>'Recipient account not found.'];
        }

        if ($balances[$fromId] < $amount) {
            $pdo->rollBack();
            return ['success'=>false, 'message'=>'Insufficient balance.'];
        }

        $newFrom = $balances[$fromId] - $amount;
        $newTo   = $balances[$toId] + $amount;

        $u1 = $pdo->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $u1->execute([$newFrom, $fromId]);

        $u2 = $pdo->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $u2->execute([$newTo, $toId]);

        $ins = $pdo->prepare("INSERT INTO transactions (from_user_id, to_user_id, amount, remark) VALUES (?, ?, ?, ?)");
        $ins->execute([$fromId, $toId, $amount, $remark]);

        $pdo->commit();
        return ['success'=>true, 'message'=>'Transfer successful.'];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        return ['success'=>false, 'message'=>'Transfer failed: '.$e->getMessage()];
    }
}
