<?php $title = 'Home'; include 'header.php';
$n = $pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn(); ?>
<h2>Welcome</h2>
<p>Fresh Italian-inspired food, made daily. Browse our <?= (int)$n ?> dishes, check an order, or book a table.</p>
<p><a href="menu.php">View the menu</a> &middot; <a href="reservations.php">Reserve a table</a></p>
<?php include 'footer.php'; ?>
