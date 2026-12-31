<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$patients = $pdo->query('SELECT * FROM patients ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
$limit = strtotime('-6 months');

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['patients']; ?></h1>
<p><?php echo $t['patients']; ?>: <?php echo count($patients); ?></p>
<p><a href="add_patient.php"><?php echo $t['add_patient']; ?></a></p>

<label for="search"><?php echo $t['search']; ?></label>
<input type="search" id="search">

<section class="cards">
    <?php foreach ($patients as $p): ?>
        <article>
            <p><a href="chart.php?id=<?php echo (int) $p['id']; ?>"><?php echo $t['tooth_chart']; ?></a></p>
            <p><a href="edit_patient.php?id=<?php echo (int) $p['id']; ?>"><?php echo $t['edit_followup']; ?></a></p>
            <p><a href="invoice.php?id=<?php echo (int) $p['id']; ?>"><?php echo $t['invoice']; ?></a></p>
            <p><a href="prescription.php?id=<?php echo (int) $p['id']; ?>"><?php echo $t['prescription']; ?></a></p>
            <h2><?php echo htmlspecialchars($p['name']); ?></h2>
            <p><?php echo $t['phone']; ?>: <span dir="ltr"><?php echo htmlspecialchars($p['phone']); ?></span></p>
            <p><?php echo $t['last_checkup']; ?>:
                <?php echo $p['last_checkup'] ? date('d/m/Y', strtotime($p['last_checkup'])) : $t['none_yet']; ?></p>

            <?php if ($p['treatment_done']): ?>
                <p><?php echo $t['treatment_done']; ?></p>
            <?php elseif ($p['next_visit'] && $p['next_visit'] >= date('Y-m-d')): ?>
                <p><?php echo $t['next_visit']; ?>: <?php echo date('d/m/Y', strtotime($p['next_visit'])); ?></p>
            <?php else: ?>
                <p><?php echo $t['no_visit']; ?></p>
            <?php endif; ?>

            <?php if ($p['last_checkup'] && strtotime($p['last_checkup']) < $limit): ?>
                <p class="badge"><?php echo $t['recall_due']; ?></p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>