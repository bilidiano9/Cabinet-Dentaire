<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$today = $pdo->query(
    "SELECT * FROM appointments
     WHERE DATE(wanted_at) = CURDATE() AND status <> 'declined'
     ORDER BY wanted_at"
)->fetchAll(PDO::FETCH_ASSOC);

$pending = $pdo->query(
    "SELECT COUNT(*) FROM appointments WHERE status = 'pending' AND wanted_at >= CURDATE()"
)->fetchColumn();

// Same rule as the recalls page
$recalls = $pdo->query(
    'SELECT COUNT(*) FROM patients
     WHERE last_checkup < CURDATE() - INTERVAL 6 MONTH
       AND (next_visit IS NULL OR next_visit < CURDATE())'
)->fetchColumn();

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['dashboard']; ?></h1>

<section class="cards">
    <article>
        <h2><?php echo (int) $pending; ?></h2>
        <p><a href="appointments.php"><?php echo $t['pending_requests']; ?></a></p>
    </article>
    <article>
        <h2><?php echo (int) $recalls; ?></h2>
        <p><a href="recalls.php"><?php echo $t['to_call']; ?></a></p>
    </article>
</section>

<h2><?php echo $t['today_appointments']; ?></h2>
<?php if (!$today): ?>
    <p><?php echo $t['no_appointments']; ?></p>
<?php endif; ?>
<?php foreach ($today as $a): ?>
    <p>
        <strong><?php echo date('H:i', strtotime($a['wanted_at'])); ?></strong>
        <?php echo htmlspecialchars($a['name']); ?>
        (<?php echo htmlspecialchars($t['status_' . $a['status']] ?? $a['status']); ?>)
    </p>
<?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>