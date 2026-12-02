<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title ?? 'La Trattoria') ?></title>
<link rel="stylesheet" href="style.css">
<script src="roach.js" defer></script>
</head>
<body>
<header><h1>David's Doodads</h1>
<nav><a href="index.php">Home</a><a href="items.php">Items</a><a href="orders.php">Orders</a><a href="reservations.php">Reservations</a></nav></header>
<main>
