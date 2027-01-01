<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ? AND status = 'pending'");
    $stmt->execute([$id]);
    $a = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($a && in_array($action, ['confirmed', 'declined'], true)) {
        $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?')->execute([$action, $id]);

        if ($action === 'confirmed') {
            // Already a patient? Same name and same phone (spaces ignored)
            $stmt = $pdo->prepare("SELECT id FROM patients WHERE name = ? AND REPLACE(phone, ' ', '') = ?");
            $stmt->execute([$a['name'], $a['phone']]);

            if ($stmt->fetchColumn() === false) {
                $pdo->prepare('INSERT INTO patients (name, phone, birth_date) VALUES (?, ?, ?)')
    ->execute([$a['name'], $a['phone'], $a['birth_date']]);
            }
        }
    }
    header('Location: appointments.php');
    exit;
}
$list = $pdo->query("SELECT * FROM appointments WHERE wanted_at >= CURDATE() AND status <> 'declined'")
    ->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['agenda']; ?></h1>
<section class="cards">
    <?php foreach ($list as $a): ?>
        <article>
            <h2><?php echo htmlspecialchars($a['name']); ?></h2>
            <p><?php echo date('d/m/Y H:i', strtotime($a['wanted_at'])); ?></p>
            <p><span dir="ltr"><?php echo htmlspecialchars($a['phone']); ?></span>
               (<?php echo htmlspecialchars($t['status_' . $a['status']] ?? $a['status']); ?>)</p>
            <?php if ($a['status'] === 'pending'): ?>
                <form method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo (int) $a['id']; ?>">
                    <button name="action" value="confirmed"><?php echo $t['confirm']; ?></button>
                    <button name="action" value="declined"><?php echo $t['decline']; ?></button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>