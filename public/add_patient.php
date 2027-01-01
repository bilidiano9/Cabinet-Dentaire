<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$error = '';
$name = '';
$phone = '';
$last = '';
$birth = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $last = $_POST['last_checkup'] ?? '';
    $birth = $_POST['birth_date'] ?? '';

    if ($name === '' || $phone === '') {
        $error = $t['err_required'];
    } elseif (mb_strlen($name) > 100 || mb_strlen($phone) > 20) {
        $error = $t['err_long'];
    } elseif (!preg_match('/^0[567][0-9]{8}$/', str_replace(' ', '', $phone))) {
        $error = $t['err_phone'];
    } elseif ($birth === '' || $birth > date('Y-m-d')) {
        $error = $t['err_birth'];
    } elseif ($last !== '' && $last > date('Y-m-d')) {
        $error = $t['err_future'];
    } else {
        // ? placeholders protect against SQL injection
        $stmt = $pdo->prepare('INSERT INTO patients (name, phone, last_checkup, birth_date) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $phone, $last === '' ? null : $last, $birth]);
        header('Location: patients.php');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['new_patient']; ?></h1>
<p><?php echo htmlspecialchars($error); ?></p>

<form method="post">
    <?php echo csrf_field(); ?>
    <p><label><?php echo $t['name']; ?> <input name="name" maxlength="100" required value="<?php echo htmlspecialchars($name); ?>"></label></p>
    <p><label><?php echo $t['phone']; ?> <input type="tel" name="phone" dir="ltr" maxlength="20" pattern="0[0-9 ]{8,13}" title="<?php echo $t['phone_example']; ?>" required value="<?php echo htmlspecialchars($phone); ?>"></label></p>
    <p><label><?php echo $t['last_checkup']; ?> <input type="date" name="last_checkup" value="<?php echo htmlspecialchars($last); ?>"></label></p>
    <p><label><?php echo $t['birth']; ?> <input type="date" name="birth_date" max="<?php echo date('Y-m-d'); ?>" required value="<?php echo htmlspecialchars($birth); ?>"></label></p>
    <button type="submit"><?php echo $t['save_patient']; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>