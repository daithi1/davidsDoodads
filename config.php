<?php
session_start();//session started for the basket tab
// Database connection (edit user/password for your server)
try {
    $pdo = new PDO('mysql:host=localhost;dbname=doodads;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die($e->getMessage());
}
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function cart_get(): array { return $_SESSION['cart'] ?? []; }
function cart_add(int $pid, int $qty = 1): void {
    $cart = cart_get();
    $cart[$pid] = ($cart[$pid] ?? 0) + $qty;
    $_SESSION['cart'] = $cart;
}
function cart_set(int $pid, int $qty): void {
    $cart = cart_get();
    if ($qty <= 0) unset($cart[$pid]);
    else $cart[$pid] = $qty;
    $_SESSION['cart'] = $cart;
}
function cart_clear(): void { unset($_SESSION['cart']); }
function cart_count(): int { return array_sum(cart_get()); }

//all of these keep the cart out of the pages
