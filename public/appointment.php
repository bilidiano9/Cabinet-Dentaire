<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = str_replace(' ', '', $_POST['phone'] ?? '');
    $time = strtotime($_POST['wanted_at'] ?? '');
    $birth = $_POST['birth_date'] ?? '';

          if ($name === '' || mb_strlen($name) > 100) {
        $error = $t['err_name'];
    } elseif (!preg_match('/^0[567][0-9]{8}$/', $phone)) {
        $error = $t['err_phone'];
    } elseif (!$time || $time < time()) {
        $error = $t['err_time'];
    } elseif ($birth === '' || $birth > date('Y-m-d')) {
        $error = $t['err_birth'];
    } else {
        $pdo->prepare('INSERT INTO appointments (name, phone, wanted_at, birth_date) VALUES (?, ?, ?, ?)')
            ->execute([$name, $phone, date('Y-m-d H:i:s', $time), $birth]);
        header('Location: appointment.php?sent=1');
        exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['book_title']; ?></h1>
<?php if (isset($_GET['sent'])): ?>
    <p><?php echo $t['sent']; ?></p>
<?php endif; ?>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <p><label><?php echo $t['name']; ?> <input name="name" maxlength="100" required></label></p>
    <p><label><?php echo $t['phone']; ?> <input type="tel" name="phone" dir="ltr" required></label></p>
    <p><label><?php echo $t['datetime']; ?> <input type="datetime-local" name="wanted_at" required></label></p>
    <p><label><?php echo $t['birth']; ?> <input type="date" name="birth_date" max="<?php echo date('Y-m-d'); ?>" required></label></p>
    <button type="submit"><?php echo $t['send']; ?></button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
