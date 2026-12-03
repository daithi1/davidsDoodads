<?php $title = 'Basket'; include 'header.php';

// Handle quantity changes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (($_POST['action'] ?? '') === 'update') {
    cart_set((int)$_POST['product_id'], (int)$_POST['qty']);
    header('Location: basket.php');
    exit;
  }
}

// Success / error banners from checkout.php redirects
$ordered = (int)($_GET['ordered'] ?? 0);
$error   = $_GET['error'] ?? '';

$cart = cart_get();
$lines = [];
$total = 0;
$hasStockIssue = false;

if ($cart) {
  $ids = array_keys($cart);
  $ph  = implode(',', array_fill(0, count($ids), '?'));
  $st  = $pdo->prepare("SELECT product_id, name, price, stock FROM products WHERE product_id IN ($ph)");
  $st->execute($ids);
  foreach ($st->fetchAll() as $p) {
    $qty = (int)($cart[$p['product_id']] ?? 0);
    if ($qty < 1) continue;
    $line_total = $p['price'] * $qty;
    $total += $line_total;
    $overStock = $qty > (int)$p['stock'];
    if ($overStock) $hasStockIssue = true;
    $lines[] = $p + ['qty' => $qty, 'line_total' => $line_total, 'over' => $overStock];
  }
}
?>
<h2>Your Basket</h2>

<?php if ($ordered): ?>
<p class="msg">
Order placed! Your order id is <strong>#<?= $ordered ?></strong>.
<a href="history.php?email=<?= h($_GET['email'] ?? '') ?>&order=<?= $ordered ?>">View it</a>
</p>
<?php endif; ?>

<?php if ($error): ?>
<p class="msg err"><?= h($error) ?></p>
<?php endif; ?>

<?php if (!$lines): ?>
<p>Your basket is empty. <a href="items.php">Browse items</a></p>
<?php else: ?>

<?php if ($hasStockIssue): ?>
<p class="msg err">
Some items in your basket exceed the available stock.
Reduce the quantities marked below before checking out.
</p>
<?php endif; ?>

<table>
<tr><th>Item</th><th>Price</th><th>Quantity</th><th>Line total</th><th></th></tr>
<?php foreach ($lines as $l): ?>
<tr class="<?= $l['over'] ? 'row-warn' : '' ?>">
<td>
<?= h($l['name']) ?>
<?php if ($l['over']): ?>
<br><small class="stock-warn">
Only <?= (int)$l['stock'] ?> in stock (you have <?= (int)$l['qty'] ?>)
</small>
<?php endif; ?>
</td>
<td>&euro;<?= number_format($l['price'], 2) ?></td>
<td>
<form method="post" class="inline qty-form">
<input type="hidden" name="action" value="update">
<input type="hidden" name="product_id" value="<?= (int)$l['product_id'] ?>">
<button type="submit" name="qty" value="<?= $l['qty'] - 1 ?>" class="qty-btn">−</button>
<span class="qty-num"><?= (int)$l['qty'] ?></span>
<button type="submit" name="qty" value="<?= $l['qty'] + 1 ?>" class="qty-btn">+</button>
</form>
</td>
<td>&euro;<?= number_format($l['line_total'], 2) ?></td>
<td>
<form method="post" class="inline">
<input type="hidden" name="action" value="update">
<input type="hidden" name="product_id" value="<?= (int)$l['product_id'] ?>">
<button type="submit" name="qty" value="0" class="remove-btn">Remove</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<tr>
<th colspan="3">Total</th>
<th colspan="2">&euro;<?= number_format($total, 2) ?></th>
</tr>
</table>

<h3>Checkout</h3>
<form method="post" action="checkout.php">
<label>Name</label>
<input name="name" required value="<?= h($_GET['name'] ?? '') ?>">

<label>Email</label>
<input type="email" name="email" required value="<?= h($_GET['email'] ?? '') ?>">

<label>Phone</label>
<input name="phone" value="<?= h($_GET['phone'] ?? '') ?>">
<h3>Card details</h3>

<label for="card_name">Name on card</label>
<input name="card_name" id="card_name" required
autocomplete="cc-name"
value="<?= h($_GET['card_name'] ?? '') ?>">

<label for="card_number">Card number</label>
<input name="card_number" id="card_number" required
inputmode="numeric"
autocomplete="cc-number"
placeholder="1234 5678 9012 3456"
maxlength="19"
pattern="\d{4} ?\d{4} ?\d{4} ?\d{4}"
title="16 digits, spaces optional"
value="<?= h($_GET['card_number'] ?? '') ?>">

<label for="card_expiry">Expiry (MM/YY)</label>
<input name="card_expiry" id="card_expiry" required
inputmode="numeric"
autocomplete="cc-exp"
placeholder="MM/YY"
maxlength="5"
pattern="(0[1-9]|1[0-2])/\d{2}"
title="MM/YY, e.g. 09/27"
value="<?= h($_GET['card_expiry'] ?? '') ?>">

<label for="card_cvv">CVV</label>
<input name="card_cvv" id="card_cvv" required
inputmode="numeric"
autocomplete="cc-csc"
placeholder="123"
maxlength="4"
pattern="\d{3,4}"
title="3 or 4 digits"
value="<?= h($_GET['card_cvv'] ?? '') ?>">

<button type="submit" <?= $hasStockIssue ? 'disabled title="Fix stock issues first"' : '' ?>>
Place order
</button>
</form>

<?php endif; ?>

</main></body></html>
