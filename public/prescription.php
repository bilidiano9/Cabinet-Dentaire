<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$stmt = $pdo->prepare('SELECT name FROM patients WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$name = $stmt->fetchColumn();
if ($name === false) { exit($t['not_found']); }

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['prescription']; ?></h1>
<p><strong><?php echo htmlspecialchars($clinicName); ?></strong></p>
<p><?php echo $t['patient']; ?>: <?php echo htmlspecialchars($name); ?></p>
<p><?php echo $t['date']; ?>: <?php echo date('d/m/Y'); ?></p>

<table id="invoice">
    <thead>
        <tr><th><?php echo $t['medicine']; ?></th><th><?php echo $t['dose']; ?></th><th><?php echo $t['duration']; ?></th><th class="no-print"></th></tr>
    </thead>
    <tbody>
        <tr>
            <td><input aria-label="<?php echo $t['medicine']; ?>"></td>
            <td><input aria-label="<?php echo $t['dose']; ?>"></td>
            <td><input aria-label="<?php echo $t['duration']; ?>"></td>
            <td class="no-print"><button type="button" class="remove"><?php echo $t['remove']; ?></button></td>
        </tr>
    </tbody>
</table>

<p><?php echo $t['signature']; ?>:</p>
<br><br>
<p class="no-print">
    <button type="button" id="add-line"><?php echo $t['add_line']; ?></button>
    <button type="button" onclick="window.print()"><?php echo $t['print_btn']; ?></button>
</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>