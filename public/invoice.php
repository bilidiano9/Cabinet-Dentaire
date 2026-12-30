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
<h1>Invoice</h1>
<p><strong><?php echo htmlspecialchars($clinicName); ?></strong></p>
<p>Patient: <?php echo htmlspecialchars($name); ?></p>
<p>Date: <?php echo date('d/m/Y'); ?></p>

<table id="invoice">
    <thead>
        <tr><th>Treatment</th><th>Qty</th><th>Price (DA)</th><th class="no-print"></th></tr>
    </thead>
    <tbody>
        <tr>
            <td><input aria-label="Treatment"></td>
            <td><input type="number" class="qty" value="1" min="1" aria-label="Quantity"></td>
            <td><input type="number" class="price" value="0" min="0" aria-label="Price"></td>
            <td class="no-print"><button type="button" class="remove">Remove</button></td>
        </tr>
    </tbody>
</table>

<p><strong>Total: <span id="total">0</span> DA</strong></p>
<p class="no-print">
    <button type="button" id="add-line">Add line</button>
    <button type="button" onclick="window.print()">Print</button>
</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>