<?php $title = 'Menu'; include 'header.php';
$cats = $pdo->query('SELECT * FROM categories ORDER BY category_id')->fetchAll();
$cat = (int)($_GET['category'] ?? 0);
$veg = isset($_GET['veg']);
$sql = 'SELECT m.name, m.description, m.price, m.vegetarian, c.name AS category
        FROM menu_items m JOIN categories c ON c.category_id = m.category_id WHERE 1=1';
$params = [];
if ($cat) { $sql .= ' AND m.category_id = ?'; $params[] = $cat; }
if ($veg) { $sql .= ' AND m.vegetarian = 1'; }
$sql .= ' ORDER BY c.category_id, m.name';
$st = $pdo->prepare($sql); $st->execute($params); $items = $st->fetchAll(); ?>
<h2>Menu</h2>
<form method="get">
  <label for="category">Category</label>
  <select name="category" id="category"><option value="0">All</option>
  <?php foreach ($cats as $c): ?>
    <option value="<?= $c['category_id'] ?>" <?= $cat == $c['category_id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
  <?php endforeach; ?></select>
  <label><input type="checkbox" name="veg" style="width:auto" <?= $veg ? 'checked' : '' ?>> Vegetarian only</label>
  <button type="submit">Show</button>
</form>
<table><tr><th>Category</th><th>Dish</th><th>Description</th><th>Price</th></tr>
<?php foreach ($items as $i): ?>
<tr><td><?= h($i['category']) ?></td><td><?= h($i['name']) ?><?= $i['vegetarian'] ? ' (V)' : '' ?></td>
<td><?= h($i['description']) ?></td><td>&euro;<?= number_format($i['price'], 2) ?></td></tr>
<?php endforeach; ?></table>
<?php include 'footer.php'; ?>
