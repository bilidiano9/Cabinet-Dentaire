<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM patients WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) { exit('Patient not found.'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $last = $_POST['last_checkup'] ?? '';
    $done = isset($_POST['treatment_done']) ? 1 : 0;
    $next = $done ? '' : ($_POST['next_visit'] ?? '');   // finished = no next visit

    if ($last > date('Y-m-d')) {
        $error = 'A check-up date cannot be in the future.';
    } elseif ($next !== '' && $next < date('Y-m-d')) {
        $error = 'The next visit cannot be in the past.';
    } else {
        $pdo->prepare('UPDATE patients SET last_checkup = ?, next_visit = ?, treatment_done = ? WHERE id = ?')
            ->execute([$last ?: null, $next ?: null, $done, $id]);

            $birth = $_POST['birth_date'] ?? '';
            if ($birth <= date('Y-m-d')) {
              $pdo->prepare('UPDATE patients SET birth_date = ? WHERE id = ?')->execute([$birth ?: null, $id]);
    }

            
        header('Location: patients.php');
        exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<h1>Edit: <?php echo htmlspecialchars($p['name']); ?></h1>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <p><label>Last check-up
        <input type="date" name="last_checkup" max="<?php echo date('Y-m-d'); ?>"
               value="<?php echo htmlspecialchars($p['last_checkup'] ?? ''); ?>">
    </label></p>
    <p><label>Next visit
    <input type="date" name="next_visit" value="<?php echo htmlspecialchars($p['next_visit'] ?? ''); ?>">
</label></p>
<p><label><input type="checkbox" name="treatment_done" <?php echo $p['treatment_done'] ? 'checked' : ''; ?>> Treatment finished</label></p>

<p><label>Birth date
    <input type="date" name="birth_date" max="<?php echo date('Y-m-d'); ?>"
           value="<?php echo htmlspecialchars($p['birth_date'] ?? ''); ?>">
</label></p>

    <button type="submit">Save</button>
    
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>