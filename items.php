<?php $title = 'Browse Items'; include 'header.php';

//handles add to basket POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
  $pid = (int)$_POST['product_id'];
  $st = $pdo->prepare('SELECT stock FROM products WHERE product_id = ?');
  $st->execute([$pid]);
  $stock = (int)$st->fetchColumn();
  if ($stock > 0) {
    cart_add($pid, 1);
  }
  header('Location: items.php?category=' . (int)($_POST['category'] ?? 0) . '&added=1');
  exit;
}

$cats = $pdo->query('SELECT * FROM categories ORDER BY category_id')->fetchAll();
$cat  = (int)($_GET['category'] ?? 0);
$sql  = 'SELECT m.product_id, m.name, m.description, m.price, m.stock, m.image, c.name AS category
FROM products m JOIN categories c ON c.category_id = m.category_id WHERE 1=1';
$params = [];
if ($cat) { $sql .= ' AND m.category_id = ?'; $params[] = $cat; }
$sql .= ' ORDER BY c.category_id, m.name';
$st = $pdo->prepare($sql); $st->execute($params); $items = $st->fetchAll();
?>
<h2>Browse Items</h2>

<?php if (!empty($_GET['added'])): ?>
<p class="msg">Item added to basket. <a href="basket.php">View basket</a></p>
<?php endif; ?>

<form method="get">
<label for="category">Category</label>
<select name="category" id="category" onchange="this.form.submit()"><option value="0">All</option>
<?php foreach ($cats as $c): ?>
<option value="<?= $c['category_id'] ?>" <?= $cat == $c['category_id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
<?php endforeach; ?></select>
</form>

<table>
<tr><th>Image</th><th>Category</th><th>Item</th><th>Description</th><th>Price</th><th>Stock</th><th>Add to Basket</th></tr>
<?php foreach ($items as $i): ?>
<tr>
<td><?php if ($i['image']): ?>
<img src="images/<?= h($i['image']) ?>" alt="<?= h($i['name']) ?>" class="thumb">
<?php endif; ?></td>
<td><?= h($i['category']) ?></td>
<td><?= h($i['name']) ?></td>
<td><?= h($i['description']) ?></td>
<td>&euro;<?= number_format($i['price'], 2) ?></td>
<td><?= (int)$i['stock'] ?></td>
<td>
<?php if ((int)$i['stock'] > 0): ?>
<form method="post" class="add-form">
<input type="hidden" name="add_to_cart" value="1">
<input type="hidden" name="product_id" value="<?= (int)$i['product_id'] ?>">
<input type="hidden" name="category" value="<?= $cat ?>">
<button type="submit" class="add-btn">Add to basket</button>
</form>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>

<script>
//delegated listener - ONE copy, handles every .add-form on the page
document.addEventListener('submit', async (e) => {
  const form = e.target.closest('.add-form');
  if (!form) return;
  e.preventDefault();

  //shows "Added!" above the button
  let note = form.querySelector('.added-note');
  if (!note) {
    note = document.createElement('div');
    note.className = 'added-note';
note.textContent = 'Added!';
note.style.cssText = 'color:#2e7d32;font-weight:bold;font-size:.75rem;margin-bottom:.2rem;';
form.insertBefore(note, form.firstChild);
  }

  try {
    await fetch('items.php', {
      method: 'POST',
      body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });
  } catch (err) {
    note.textContent = 'Failed to add';
note.style.color = '#b00020';
  } finally {
    setTimeout(() => note.remove(), 1500);
  }
});
</script>

</main></body></html>
