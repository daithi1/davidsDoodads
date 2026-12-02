<?php $title = 'Home'; include 'header.php';
$n = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(); ?>
<h2>Welcome to David's Doodads!</h2>
<p>As the #1 doohickey shop in Limerick, we pride ourselves in our vast variety of various trinkets, doodads, and knick-nacks. Our collection combines both variety and exceptional quality. It is our guarantee that you will only find the most useless and obsolete items here. Enjoy!</p>
<p><a href="items.php">Browse Doohickeys</a></p>
