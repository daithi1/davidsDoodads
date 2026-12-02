<?php $title = 'Pre-Orders'; include 'header.php';
$orders = $pdo->query('SELECT o.order_id, o.order_date, c.name FROM orders o
          JOIN customers c ON c.customer_id = o.customer_id ORDER BY o.order_date DESC')->fetchAll();
$sel = (int)($_GET['order'] ?? 0); ?>
<h2>Pre-Orders</h2>
<form method="get">
  <label for="order">Select Pre-Order</label>
  <select name="order" id="order">
  <?php foreach ($orders as $o): ?>
    <option value="<?= $o['order_id'] ?>" <?= $sel == $o['order_id'] ? 'selected' : '' ?>>
      #<?= $o['order_id'] ?> - <?= h($o['name']) ?> (<?= h($o['order_date']) ?>)</option>
  <?php endforeach; ?></select>
  <button type="submit">View</button>
</form>
<?php if ($sel):
  $st = $pdo->prepare('SELECT m.name, m.price, oi.quantity, m.price * oi.quantity AS line_total
        FROM order_items oi JOIN menu_items m ON m.item_id = oi.item_id WHERE oi.order_id = ?');
  $st->execute([$sel]); $lines = $st->fetchAll(); $total = 0; ?>
<table><tr><th>Item</th><th>Price</th><th>Qty</th><th>Total</th></tr>
<?php foreach ($lines as $l): $total += $l['line_total']; ?>
<tr><td><?= h($l['name']) ?></td><td>&euro;<?= number_format($l['price'], 2) ?></td>
<td><?= (int)$l['quantity'] ?></td><td>&euro;<?= number_format($l['line_total'], 2) ?></td></tr>
<?php endforeach; ?>
<tr><th colspan="3">Order total</th><th>&euro;<?= number_format($total, 2) ?></th></tr></table>
<?php endif; include 'footer.php'; ?>
