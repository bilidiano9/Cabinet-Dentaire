<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

// Patients whose last check-up is more than six months old, oldest first
$patients = $pdo->query(
    'SELECT * FROM patients
     WHERE WHERE last_checkup < CURDATE() - INTERVAL 6 MONTH
  AND (next_visit IS NULL OR next_visit < CURDATE())
     ORDER BY last_checkup'
)->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<h1>Recalls</h1>
<p><?php echo count($patients); ?> to call back</p>

<section class="cards">
    <?php foreach ($patients as $p): ?>
        <article>
            <h2><?php echo htmlspecialchars($p['name']); ?></h2>
            <p>Phone:
                <a href="tel:<?php echo htmlspecialchars(str_replace(' ', '', $p['phone'])); ?>">
                    <?php echo htmlspecialchars($p['phone']); ?>
                </a>
            </p>
            <p>Last check-up: <?php echo date('d/m/Y', strtotime($p['last_checkup'])); ?></p>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>