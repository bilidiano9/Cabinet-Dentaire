<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$patients = $pdo->query('SELECT * FROM patients ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
        <h1>Patients</h1>
        <p><?php echo count($patients); ?> patients</p>

        <p><a href="add_patient.php">Add a patient</a></p>

<label for="search">Search by name</label>
<input type="search" id="search">

        <section class="cards">
            <?php foreach ($patients as $p): ?>
                <article>
                    <p><a href="chart.php?id=<?php echo (int) $p['id']; ?>">Tooth chart</a></p>
                    <p><a href="edit_patient.php?id=<?php echo (int) $p['id']; ?>">Edit follow-up</a></p>
                    <p><a href="invoice.php?id=<?php echo (int) $p['id']; ?>">Invoice</a></p>
                    <p><a href="prescription.php?id=<?php echo (int) $p['id']; ?>">Prescription</a></p>
                    <h2><?php echo htmlspecialchars($p['name']); ?></h2>

                    <!-- TODO 9: print the phone number inside a <p>, escaped -->
                    <p>phone number:<?php echo htmlspecialchars($p['phone']); ?></p>    

                    <p>Last check-up:
    <?php echo $p['last_checkup'] ? date('d/m/Y', strtotime($p['last_checkup'])) : 'none yet'; ?>
    
    <?php if ($p['treatment_done']): ?>
    <p>Treatment finished</p>
<?php elseif ($p['next_visit'] && $p['next_visit'] >= date('Y-m-d')): ?>
    <p>Next visit: <?php echo date('d/m/Y', strtotime($p['next_visit'])); ?></p>
<?php else: ?>
    <p>No visit scheduled</p>
<?php endif; ?>

</p>

                    <?php
                    // TODO 10: if last_checkup is older than six months,
                    // print: <p class="badge">Recall due</p>
                    // Hint: strtotime('-6 months') is the limit,
                    // and a smaller timestamp means an older date.
                    $six_months_ago = strtotime('-6 months');
                    $last_checkup_timestamp = strtotime($p['last_checkup']);
                    
                    if ($p['last_checkup'] && $last_checkup_timestamp < $six_months_ago) {
                        echo '<p class="badge">Recall due</p>';
                    }
                    ?>
                </article>
            <?php endforeach; ?>
        </section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
