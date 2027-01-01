<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

if (($_SESSION['role'] ?? '') !== 'supplier') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("UPDATE orders SET status = 'delivered' WHERE id = ? AND supplier_id = ?")
        ->execute([(int) ($_POST['id'] ?? 0), $_SESSION['user_id']]);
    header('Location: supplier.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM orders WHERE supplier_id = ? ORDER BY id DESC');
$stmt->execute([$_SESSION['user_id']]);
require __DIR__ . '/../includes/header.php';
?>
<h1>My orders</h1>
<?php foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $o): ?>
    <form method="post">
        <?php echo csrf_field(); ?>
        <p><?php echo htmlspecialchars($o['item'] . ' x ' . $o['quantity'] . ' (' . $o['status'] . ')'); ?>
        <?php if ($o['status'] === 'pending'): ?>
            <button name="id" value="<?php echo (int) $o['id']; ?>">Mark delivered</button>
        <?php endif; ?></p>
    </form>
    
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>