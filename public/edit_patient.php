<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM patients WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) { exit($t['not_found']); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $last = $_POST['last_checkup'] ?? '';
    $birth = $_POST['birth_date'] ?? '';
    $done = isset($_POST['treatment_done']) ? 1 : 0;
    $next = $done ? '' : ($_POST['next_visit'] ?? '');   // finished = no next visit

    if ($last > date('Y-m-d')) {
        $error = $t['err_future'];
    } elseif ($next !== '' && $next < date('Y-m-d')) {
        $error = $t['err_next_past'];
    } elseif ($birth > date('Y-m-d')) {
        $error = $t['err_birth'];
    } else {
        $pdo->prepare('UPDATE patients SET last_checkup = ?, next_visit = ?, treatment_done = ?, birth_date = ? WHERE id = ?')
            ->execute([$last ?: null, $next ?: null, $done, $birth ?: null, $id]);
        header('Location: patients.php');
        exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['edit_followup']; ?>: <?php echo htmlspecialchars($p['name']); ?></h1>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <?php echo csrf_field(); ?>
    <p><label><?php echo $t['last_checkup']; ?>
        <input type="date" name="last_checkup" max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($p['last_checkup'] ?? ''); ?>">
    </label></p>
    <p><label><?php echo $t['next_visit']; ?>
        <input type="date" name="next_visit" value="<?php echo htmlspecialchars($p['next_visit'] ?? ''); ?>">
    </label></p>
    <p><label><input type="checkbox" name="treatment_done" <?php echo $p['treatment_done'] ? 'checked' : ''; ?>> <?php echo $t['treatment_done']; ?></label></p>
    <p><label><?php echo $t['birth']; ?>
        <input type="date" name="birth_date" max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($p['birth_date'] ?? ''); ?>">
    </label></p>
    <button type="submit"><?php echo $t['save']; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>