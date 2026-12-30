<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$stmt = $pdo->prepare('SELECT name FROM patients WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$name = $stmt->fetchColumn();
if ($name === false) { exit('Patient not found.'); }

require __DIR__ . '/../includes/header.php';
?>
<h1>Prescription</h1>
<p><strong><?php echo htmlspecialchars($clinicName); ?></strong></p>
<p>Patient: <?php echo htmlspecialchars($name); ?></p>
<p>Date: <?php echo date('d/m/Y'); ?></p>

<table id="invoice">
    <thead>
        <tr><th>Medicine</th><th>Dose</th><th>Duration</th><th class="no-print"></th></tr>
    </thead>
    <tbody>
        <tr>
            <td><input aria-label="Medicine"></td>
            <td><input aria-label="Dose"></td>
            <td><input aria-label="Duration"></td>
            <td class="no-print"><button type="button" class="remove">Remove</button></td>
        </tr>
    </tbody>
</table>

<p>Dentist's signature:</p>
<br><br>
<p class="no-print">
    <button type="button" id="add-line">Add line</button>
    <button type="button" onclick="window.print()">Print</button>
</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>