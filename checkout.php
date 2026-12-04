<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: basket.php');
    exit;
}

$cart = cart_get();
if (!$cart) {
    header('Location: basket.php');
    exit;
}

function bounce(string $msg, array $fields = []): void {
    $qs = http_build_query(['error' => $msg] + $fields);
    header('Location: basket.php?' . $qs);
    exit;
}

$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');


try {
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        bounce('Please enter a valid name and email.', compact('name','email','phone'));
    }
    $ids = array_keys($cart);
    $ph  = implode(',', array_fill(0, count($ids), '?'));
    $st  = $pdo->prepare("SELECT product_id, price, stock FROM products WHERE product_id IN ($ph)");
    $st->execute($ids);
    $byId = [];
    foreach ($st->fetchAll() as $p) {
        $byId[$p['product_id']] = $p;
    }

    foreach ($cart as $pid => $qty) {
        if (!isset($byId[$pid]) || $qty > (int)$byId[$pid]['stock']) {
            bounce('One of your items is out of stock or has insufficient quantity.', compact('name','email','phone'));
        }
    }

    $pdo->beginTransaction();

    $c = $pdo->prepare('SELECT customer_id FROM customers WHERE email = ?');
    $c->execute([$email]);
    $cid = $c->fetchColumn();
    if (!$cid) {
        $pdo->prepare('INSERT INTO customers(name,email,phone) VALUES (?,?,?)')
        ->execute([$name, $email, $phone]);
        $cid = (int)$pdo->lastInsertId();
    }

    $pdo->prepare('INSERT INTO orders(customer_id, order_date) VALUES (?, NOW())')
    ->execute([$cid]);
    $oid = (int)$pdo->lastInsertId();

    $ins = $pdo->prepare('INSERT INTO order_items(order_id, product_id, quantity) VALUES (?,?,?)');
    $dec = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE product_id = ?');
    foreach ($cart as $pid => $qty) {
        $ins->execute([$oid, $pid, $qty]);
        $dec->execute([$qty, $pid]);
    }

    $pdo->commit();

    cart_clear();
    header('Location: basket.php?ordered=' . $oid . '&email=' . urlencode($email));
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $msg = $e->getMessage();
    bounce($msg, compact('name','email','phone'));
}
