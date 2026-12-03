<?php
require_once 'config.php';

// ---- Only accept POST ----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: basket.php');
    exit;
}

// ---- Basket must not be empty ----
$cart = cart_get();
if (!$cart) {
    header('Location: basket.php');
    exit;
}

// ---- Helper: bounce back to basket with an error + preserved fields ----
function bounce(string $msg, array $fields = []): void {
    $qs = http_build_query(['error' => $msg] + $fields);
    header('Location: basket.php?' . $qs);
    exit;
}

// ---- Pull customer inputs ----
$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// Card fields are posted but deliberately ignored.
// (Nothing is charged, nothing is stored.)

try {
    // ---- Basic customer validation ----
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        bounce('Please enter a valid name and email.', compact('name','email','phone'));
    }

    // ---- Load product prices + stock for the basket ----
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

    // ---- Do the inserts in one transaction ----
    $pdo->beginTransaction();

    // Find or create customer by email
    $c = $pdo->prepare('SELECT customer_id FROM customers WHERE email = ?');
    $c->execute([$email]);
    $cid = $c->fetchColumn();
    if (!$cid) {
        $pdo->prepare('INSERT INTO customers(name,email,phone) VALUES (?,?,?)')
        ->execute([$name, $email, $phone]);
        $cid = (int)$pdo->lastInsertId();
    }

    // Create order
    $pdo->prepare('INSERT INTO orders(customer_id, order_date) VALUES (?, NOW())')
    ->execute([$cid]);
    $oid = (int)$pdo->lastInsertId();

    // Insert line items + decrement stock
    $ins = $pdo->prepare('INSERT INTO order_items(order_id, product_id, quantity) VALUES (?,?,?)');
    $dec = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE product_id = ?');
    foreach ($cart as $pid => $qty) {
        $ins->execute([$oid, $pid, $qty]);
        $dec->execute([$qty, $pid]);
    }

    $pdo->commit();

    // Success: clear basket, redirect to basket with success flag
    cart_clear();
    header('Location: basket.php?ordered=' . $oid . '&email=' . urlencode($email));
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // Shows real error for debugging — swap to 'Database error.' once it's working
    $msg = $e->getMessage();
    bounce($msg, compact('name','email','phone'));
}
