<?php $title = 'Orders'; include 'header.php';

$email    = trim($_GET['email'] ?? '');
$searched = ($email !== '');
$orders   = [];
$itemsByOrder = [];

if ($searched) {
  //pull orders for this email, newest first
  $st = $pdo->prepare(
    'SELECT o.order_id, o.order_date, c.name, c.email
    FROM orders o
    JOIN customers c ON c.customer_id = o.customer_id
    WHERE c.email = ?
    ORDER BY o.order_date DESC'
  );
  $st->execute([$email]);
  $orders = $st->fetchAll();

  //pull the line items for those orders in one query
  if ($orders) {
    $ids = array_column($orders, 'order_id');
    $ph  = implode(',', array_fill(0, count($ids), '?'));
    $ls  = $pdo->prepare(
      "SELECT oi.order_id, p.name, p.price, oi.quantity, p.price * oi.quantity AS line_total
      FROM order_items oi
      JOIN products p ON p.product_id = oi.product_id
      WHERE oi.order_id IN ($ph)"
    );
    $ls->execute($ids);
    foreach ($ls->fetchAll() as $row) {
      $itemsByOrder[$row['order_id']][] = $row;
    }
  }
}
?>
<h2>My Orders</h2>

<form method="get">
<label for="email">Email used at checkout</label>
<input type="email" name="email" id="email" required value="<?= h($email) ?>">
<button type="submit">Find my orders</button>
</form>

<?php if ($searched): ?>
<?php if (!$orders): ?>
<p class="msg err">No orders found for that email.</p>
<?php else: ?>
<table>
<tr><th>Order #</th><th>Date</th><th>Customer</th><th>Email</th><th>Items</th><th>Total</th></tr>
<?php foreach ($orders as $o):
$lines = $itemsByOrder[$o['order_id']] ?? [];
$total = 0;
$summary = [];
foreach ($lines as $l) {
  $total += $l['line_total'];
  $summary[] = (int)$l['quantity'] . ' × ' . $l['name'];
}
?>
<tr>
<td>#<?= (int)$o['order_id'] ?></td>
<td><?= h($o['order_date']) ?></td>
<td><?= h($o['name']) ?></td>
<td><?= h($o['email']) ?></td>
<td><?= h(implode(', ', $summary)) ?></td>
<td>&euro;<?= number_format($total, 2) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
<?php endif; ?>

</main></body></html>
