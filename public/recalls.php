<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

// Patients whose last check-up is more than six months old, oldest first
$patients = $pdo->query(
    'SELECT * FROM patients
     WHERE last_checkup < CURDATE() - INTERVAL 6 MONTH
       AND (next_visit IS NULL OR next_visit < CURDATE())
     ORDER BY last_checkup'
)->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['recalls']; ?></h1>
<p><?php echo $t['to_call']; ?>: <?php echo count($patients); ?></p>

<section class="cards">
    <?php foreach ($patients as $p): ?>
        <article>
            <h2><?php echo htmlspecialchars($p['name']); ?></h2>
            <p><?php echo $t['phone']; ?>:
                <a dir="ltr" href="tel:<?php echo htmlspecialchars(str_replace(' ', '', $p['phone'])); ?>">
                    <?php echo htmlspecialchars($p['phone']); ?>
                </a>
            </p>
            <p><?php echo $t['last_checkup']; ?>: <?php echo date('d/m/Y', strtotime($p['last_checkup'])); ?></p>
                        <?php
            // WhatsApp needs the international format: 0550... becomes 213550...
            $intl = '213' . substr(str_replace(' ', '', $p['phone']), 1);
            $message = sprintf($t['wa_message'], $p['name'], $clinicName);
            $link = 'https://wa.me/' . $intl . '?text=' . rawurlencode($message);
            ?>
            <p><a href="<?php echo htmlspecialchars($link); ?>" target="_blank" rel="noopener"><?php echo $t['whatsapp']; ?></a></p>



        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>