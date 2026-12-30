<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = str_replace(' ', '', $_POST['phone'] ?? '');
    $time = strtotime($_POST['wanted_at'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter your name.';
    } elseif (!preg_match('/^0[567][0-9]{8}$/', $phone)) {
        $error = 'Enter a mobile number starting with 05, 06 or 07.';
    } elseif (!$time || $time < time()) {
        $error = 'Choose a date and time in the future.';
    } else {
        $pdo->prepare('INSERT INTO appointments (name, phone, wanted_at) VALUES (?, ?, ?)')
            ->execute([$name, $phone, date('Y-m-d H:i:s', $time)]);
        header('Location: appointment.php?sent=1');
        exit;
    }

    $pdo->prepare("UPDATE patients SET next_visit = DATE(?), treatment_done = 0
               WHERE name = ? AND REPLACE(phone, ' ', '') = ?")
    ->execute([$a['wanted_at'], $a['name'], $a['phone']]);
    
}
require __DIR__ . '/../includes/header.php';
?>
<h1>Request an appointment</h1>
<?php if (isset($_GET['sent'])): ?>
    <p>Request sent. The clinic will call you to confirm.</p>
<?php endif; ?>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <p><label>Name <input name="name" maxlength="100" required></label></p>
    <p><label>Phone <input type="tel" name="phone" required></label></p>
    <p><label>Date and time <input type="datetime-local" name="wanted_at" required></label></p>
    <button type="submit">Send request</button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>