<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT name, birth_date FROM patients WHERE id = ?');
$stmt->execute([$id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$patient) { exit($t['not_found']); }
$name = $patient['name'];

$age = $patient['birth_date'] ? (new DateTime($patient['birth_date']))->diff(new DateTime())->y : null;
$type = ($age !== null && $age < 12) ? 'child' : 'adult';

if ($type === 'child') {
    $rows = [
        [55,54,53,52,51,61,62,63,64,65],
        [85,84,83,82,81,71,72,73,74,75],
    ];
} else {
    $type = 'adult';
    $rows = [
        [18,17,16,15,14,13,12,11,21,22,23,24,25,26,27,28],
        [48,47,46,45,44,43,42,41,31,32,33,34,35,36,37,38],
    ];
}
$statuses = ['healthy', 'cavity', 'filled', 'missing', 'extracted'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tooth = (int) ($_POST['tooth'] ?? 0);
    $status = $_POST['status'] ?? '';
    if (in_array($tooth, array_merge(...$rows), true) && in_array($status, $statuses, true)) {
        $pdo->prepare('REPLACE INTO teeth (patient_id, tooth, status) VALUES (?, ?, ?)')
            ->execute([$id, $tooth, $status]);
    }
    header("Location: chart.php?id=$id");
    exit;
}

$stmt = $pdo->prepare('SELECT tooth, status FROM teeth WHERE patient_id = ?');
$stmt->execute([$id]);
$saved = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);   // [tooth => status]

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['tooth_chart']; ?>: <?php echo htmlspecialchars($name); ?></h1>

<div class="chart" dir="ltr">
    <?php foreach ($rows as $row): ?>
        <div class="jaw">
            <?php foreach ($row as $n): $s = $saved[$n] ?? 'healthy'; ?>
                <button type="button" class="tooth <?php echo htmlspecialchars($s); ?>"
                        data-tooth="<?php echo $n; ?>" title="<?php echo htmlspecialchars($t[$s] ?? $s); ?>"><?php echo $n; ?></button>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>

<form method="post">
    <?php echo csrf_field(); ?>
    <p><?php echo $t['selected_tooth']; ?>: <strong id="selected"><?php echo $t['click_tooth']; ?></strong></p>
    <input type="hidden" name="tooth" id="tooth">
    <select name="status">
        <?php foreach ($statuses as $s): ?>
            <option value="<?php echo $s; ?>"><?php echo $t[$s]; ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit"><?php echo $t['save']; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>