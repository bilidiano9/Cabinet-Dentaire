<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT name FROM patients WHERE id = ?');
$stmt->execute([$id]);
$name = $stmt->fetchColumn();
if ($name === false) { exit($t['not_found']); }

// chart status => [name on the invoice, price in DA]
$prices = [
    'filled'  => [$t['filling_item'], 4500],
    'cavity'  => [$t['cavity_item'], 3000],
    'extracted' => [$t['extraction_item'], 1000],
];

$stmt = $pdo->prepare('SELECT tooth, status FROM teeth WHERE patient_id = ? ORDER BY tooth');
$stmt->execute([$id]);

$lines = [];
$total = 0;
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    if (isset($prices[$row['status']])) {
        [$label, $price] = $prices[$row['status']];
        $lines[] = [$label . ' (' . $t['tooth_word'] . ' ' . $row['tooth'] . ')', $price];
        $total += $price;
    }
}
if (!$lines) {
    $lines[] = ['', 0];   // one empty line to fill by hand
}

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['invoice']; ?></h1>
<p><strong><?php echo htmlspecialchars($clinicName); ?></strong></p>
<p><?php echo $t['patient']; ?>: <?php echo htmlspecialchars($name); ?></p>
<p><?php echo $t['date']; ?>: <?php echo date('d/m/Y'); ?></p>

<table id="invoice">
    <thead>
        <tr>
            <th><?php echo $t['treatment']; ?></th>
            <th><?php echo $t['qty']; ?></th>
            <th><?php echo $t['price']; ?></th>
            <th class="no-print"></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lines as [$label, $price]): ?>
            <tr>
                <td><input aria-label="<?php echo $t['treatment']; ?>" value="<?php echo htmlspecialchars($label); ?>"></td>
                <td><input type="number" class="qty" value="1" min="1" aria-label="<?php echo $t['qty']; ?>"></td>
                <td><input type="number" class="price" value="<?php echo (int) $price; ?>" min="0" aria-label="<?php echo $t['price']; ?>"></td>
                <td class="no-print"><button type="button" class="remove"><?php echo $t['remove']; ?></button></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><strong><?php echo $t['total']; ?>: <span id="total"><?php echo $total; ?></span> DA</strong></p>
<p class="no-print">
    <button type="button" id="add-line"><?php echo $t['add_line']; ?></button>
    <button type="button" onclick="window.print()"><?php echo $t['print_btn']; ?></button>
</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>