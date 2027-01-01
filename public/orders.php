<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = trim($_POST['item'] ?? '');
    $qty = (int) ($_POST['quantity'] ?? 0);
        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'supplier'");
    $stmt->execute([(int) ($_POST['supplier_id'] ?? 0)]);
    $supplier = $stmt->fetchColumn();

    if ($item !== '' && mb_strlen($item) <= 100 && $qty > 0 && $supplier) {
        $pdo->prepare('INSERT INTO orders (supplier_id, item, quantity) VALUES (?, ?, ?)')
            ->execute([$supplier, $item, $qty]);
    }
    header('Location: orders.php');
    exit;
}
$orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);$orders = $pdo->query('SELECT o.*, u.username AS supplier FROM orders o JOIN users u ON u.id = o.supplier_id ORDER BY o.id DESC')->fetchAll(PDO::FETCH_ASSOC);
$suppliers = $pdo->query("SELECT id, username FROM users WHERE role = 'supplier' ORDER BY username")->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['supply_orders']; ?></h1>
<form method="post">
    <?php echo csrf_field(); ?>
    <input name="item" placeholder="<?php echo $t['item']; ?>" aria-label="<?php echo $t['item']; ?>" maxlength="100" required>
    <input type="number" name="quantity" min="1" value="1" aria-label="<?php echo $t['quantity']; ?>" required>
        <select name="supplier_id" aria-label="<?php echo $t['role_supplier']; ?>" required>
        <?php foreach ($suppliers as $s): ?>
            <option value="<?php echo (int) $s['id']; ?>"><?php echo htmlspecialchars($s['username']); ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit"><?php echo $t['order_btn']; ?></button>
</form>

<?php foreach ($orders as $o): ?>
        <p><?php echo htmlspecialchars($o['supplier'] . ': ' . $o['item'] . ' x ' . $o['quantity'] . ' (' . ($t['status_' . $o['status']] ?? $o['status']) . ')'); ?></p>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>