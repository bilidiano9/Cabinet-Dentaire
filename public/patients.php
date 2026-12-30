<?php
require __DIR__ . '/../includes/config.php';

// Fake data until MySQL is ready. Each patient is an associative array
// (like a C struct, but you access fields by name: $p['name']).
// Dates use year-month-day, the same format MySQL uses.
$patients = [
    ['name' => 'Amine Example',   'phone' => '0550 00 00 01', 'last_checkup' => '2026-11-12'],
    ['name' => 'Sara Example',    'phone' => '0550 00 00 02', 'last_checkup' => '2026-03-05'],
    ['name' => 'Yacine Example',  'phone' => '0550 00 00 03', 'last_checkup' => '2026-08-21'],
    // TODO 8: add two more patients, one of them not seen for over six months
    ['name' => 'Ammar Example', 'phone' => '0550000004', 'last_checkup' => '2026-05-30'],
    ['name' => 'youcef Example', 'phone' => '0550000005', 'last_checkup' => '2026-08-14'],
];

require __DIR__ . '/../includes/header.php';
?>
        <h1>Patients</h1>
        <p><?php echo count($patients); ?> patients</p>
        
<label for="search">Search by name</label>
<input type="search" id="search">

        <section class="cards">
            <?php foreach ($patients as $p): ?>
                <article>
                    <h2><?php echo htmlspecialchars($p['name']); ?></h2>

                    <!-- TODO 9: print the phone number inside a <p>, escaped -->
                    <p>phone number:<?php echo htmlspecialchars($p['phone']); ?></p>    

                    <p>Last check-up:
                        <?php echo date('d/m/Y', strtotime($p['last_checkup'])); ?>
                    </p>

                    <?php
                    // TODO 10: if last_checkup is older than six months,
                    // print: <p class="badge">Recall due</p>
                    // Hint: strtotime('-6 months') is the limit,
                    // and a smaller timestamp means an older date.
                    $six_months_ago = strtotime('-6 months');
                    $last_checkup_timestamp = strtotime($p['last_checkup']);
                    
                    if ($last_checkup_timestamp < $six_months_ago) {
                        echo '<p class="badge">Recall due</p>';
                    }
                    ?>
                </article>
            <?php endforeach; ?>
        </section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
