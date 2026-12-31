<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = trim($_POST['item'] ?? '');
    $qty = (int) ($_POST['quantity'] ?? 0);
    $supplier = $pdo->query("SELECT id FROM users WHERE role = 'supplier' LIMIT 1")->fetchColumn();

    if ($item !== '' && mb_strlen($item) <= 100 && $qty > 0 && $supplier) {
        $pdo->prepare('INSERT INTO orders (supplier_id, item, quantity) VALUES (?, ?, ?)')
            ->execute([$supplier, $item, $qty]);
    }
    header('Location: orders.php');
    exit;
}
$orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/../includes/header.php';
?>
<h1>Supply orders</h1>
<form method="post">
    <input name="item" placeholder="Item" aria-label="Item" maxlength="100" required>
    <input type="number" name="quantity" min="1" value="1" aria-label="Quantity" required>
    <button type="submit">Order</button>
</form>
<?php foreach ($orders as $o): ?>
    <p><?php echo htmlspecialchars($o['item'] . ' x ' . $o['quantity'] . ' (' . $o['status'] . ')'); ?></p>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>