<?php
require __DIR__ . '/../includes/config.php';
// TODO 3: create a variable $today with today's date as day/month/year
//         (function: date)
$today = date('d/m/Y');

// TODO 4: create a variable $greeting:
//         "Bonjour" before 18:00, "Bonsoir" otherwise
//         (date('H') gives the current hour; use if / else)
$hour = date('H');
if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 18) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}
require __DIR__ . '/../includes/header.php';
?>
       <section class="hero">
            <!-- TODO 6: print $greeting inside an <h1> -->
            <h1><?php echo htmlspecialchars($greeting); ?></h1>
            <!-- TODO 7: print $today inside a <p> -->
            <p><?php echo htmlspecialchars($today); ?></p>
        </section>

        <section class="cards">
            <article>
                <h2>Agenda</h2>
                <p>Appointments by practitioner.</p>
            </article>
            <article>
                <h2>Patients</h2>
                <p>Files, dental schema and invoices.</p>
            </article>
            <article>
                <h2>Recalls</h2>
                <p>Patients to follow up with after six months.</p>
            </article>
        </section>
        <?php require __DIR__ . '/../includes/footer.php'; ?>
  
