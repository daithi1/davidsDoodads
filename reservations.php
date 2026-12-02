<?php $title = 'Reservations'; include 'header.php';
$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['action'] ?? '') === 'add') {
            $name = trim($_POST['name']); $email = trim($_POST['email']); $phone = trim($_POST['phone']);
            $date = $_POST['res_date']; $time = $_POST['res_time'];
            $size = (int)$_POST['party_size']; $table = (int)$_POST['table_id'];
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $size < 1 || $date < date('Y-m-d')) {
                throw new Exception('Please enter valid details and a future date.');
            }
            $seats = $pdo->prepare('SELECT seats FROM restaurant_tables WHERE table_id = ?');
            $seats->execute([$table]);
            if ($size > (int)$seats->fetchColumn()) throw new Exception('Party is too big for that table.');
            $clash = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE table_id=? AND res_date=? AND res_time=? AND status='Confirmed'");
            $clash->execute([$table, $date, $time]);
            if ($clash->fetchColumn() > 0) throw new Exception('That table is already booked at that time.');
            $pdo->beginTransaction();
            $c = $pdo->prepare('SELECT customer_id FROM customers WHERE email = ?'); $c->execute([$email]);
            $cid = $c->fetchColumn();
            if (!$cid) {
                $pdo->prepare('INSERT INTO customers(name,email,phone) VALUES (?,?,?)')->execute([$name, $email, $phone]);
                $cid = $pdo->lastInsertId();
            }
            $pdo->prepare('INSERT INTO reservations(customer_id,table_id,res_date,res_time,party_size) VALUES (?,?,?,?,?)')
                ->execute([$cid, $table, $date, $time, $size]);
            $pdo->commit();
            $msg = 'Reservation added.';
        } elseif (($_POST['action'] ?? '') === 'status') {
            $status = $_POST['status'] === 'Cancelled' ? 'Cancelled' : 'Confirmed';
            $pdo->prepare('UPDATE reservations SET status = ? WHERE reservation_id = ?')
                ->execute([$status, (int)$_POST['reservation_id']]);
            $msg = 'Reservation updated.';
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $err = $e instanceof PDOException ? 'Database error.' : $e->getMessage();
    }
}
$tables = $pdo->query('SELECT * FROM restaurant_tables ORDER BY table_number')->fetchAll();
$fdate = $_GET['date'] ?? '';
$sql = 'SELECT r.*, c.name, c.email, t.table_number FROM reservations r
        JOIN customers c ON c.customer_id = r.customer_id
        JOIN restaurant_tables t ON t.table_id = r.table_id';
$params = [];
if ($fdate !== '') { $sql .= ' WHERE r.res_date = ?'; $params[] = $fdate; }
$st = $pdo->prepare($sql . ' ORDER BY r.res_date, r.res_time'); $st->execute($params); $rows = $st->fetchAll(); ?>
<h2>Reservations</h2>
<?php if ($msg): ?><p class="msg"><?= h($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="msg err"><?= h($err) ?></p><?php endif; ?>

<h3>View by date</h3>
<form method="get"><label for="date">Date</label>
<input type="date" name="date" id="date" value="<?= h($fdate) ?>"><button type="submit">Filter</button></form>
<table><tr><th>Date</th><th>Time</th><th>Name</th><th>Table</th><th>Guests</th><th>Status</th><th>Change</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= h($r['res_date']) ?></td><td><?= h(substr($r['res_time'], 0, 5)) ?></td><td><?= h($r['name']) ?></td>
<td><?= (int)$r['table_number'] ?></td><td><?= (int)$r['party_size'] ?></td><td><?= h($r['status']) ?></td>
<td><form method="post" class="inline"><input type="hidden" name="action" value="status">
<input type="hidden" name="reservation_id" value="<?= $r['reservation_id'] ?>">
<select name="status" style="width:auto"><option>Confirmed</option><option>Cancelled</option></select>
<button type="submit">Save</button></form></td></tr>
<?php endforeach; ?></table>

<h3>Book a table</h3>
<form method="post"><input type="hidden" name="action" value="add">
<label>Name</label><input name="name" required>
<label>Email</label><input type="email" name="email" required>
<label>Phone</label><input name="phone">
<label>Date</label><input type="date" name="res_date" required min="<?= date('Y-m-d') ?>">
<label>Time</label><input type="time" name="res_time" required>
<label>Guests</label><input type="number" name="party_size" min="1" max="6" required>
<label>Table</label><select name="table_id">
<?php foreach ($tables as $t): ?><option value="<?= $t['table_id'] ?>">Table <?= $t['table_number'] ?> (<?= $t['seats'] ?> seats)</option><?php endforeach; ?></select>
<button type="submit">Reserve</button></form>
<?php include 'footer.php'; ?>
