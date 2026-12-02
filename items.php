<?php $title = 'Browse Items'; include 'header.php';
$cats = $pdo->query('SELECT * FROM categories ORDER BY category_id')->fetchAll();
$cat = (int)($_GET['category'] ?? 0);
$sql = 'SELECT m.name, m.description, m.price, m.stock, m.image, c.name AS category
        FROM products m JOIN categories c ON c.category_id = m.category_id WHERE 1=1';
$params = [];
if ($cat) { $sql .= ' AND m.category_id = ?'; $params[] = $cat; }
$sql .= ' ORDER BY c.category_id, m.name';
$st = $pdo->prepare($sql); $st->execute($params); $items = $st->fetchAll(); ?>
<h2>Browse Items</h2>
<form method="get">
  <label for="category">Category</label>
  <select name="category" id="category" onchange="this.form.submit()"><option value="0">All</option>
  <?php foreach ($cats as $c): ?>
    <option value="<?= $c['category_id'] ?>" <?= $cat == $c['category_id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
  <?php endforeach; ?></select>
</form>
<table><tr><th>Image</th><th>Category</th><th>Item</th><th>Description</th><th>Price</th><th>Stock</th></tr>
<?php foreach ($items as $i): ?>
<tr>
<td><?php if ($i['image']): ?>
  <img src="images/<?= h($i['image']) ?>" alt="<?= h($i['name']) ?>" class="thumb">
<?php endif; ?></td>
<td><?= h($i['category']) ?></td><td><?= h($i['name']) ?></td>
<td><?= h($i['description']) ?></td><td>&euro;<?= number_format($i['price'], 2) ?></td><td><?= (int)$i['stock'] ?></td>
</tr>
<?php endforeach; ?></table>
