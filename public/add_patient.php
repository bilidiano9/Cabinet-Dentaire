<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/db.php';

$error = '';
$name = '';
$phone = '';
$last = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // the form was submitted
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $last = $_POST['last_checkup'] ?? '';

    if ($name === '' || $phone === '') {
        $error = 'Name and phone are required.';
    } elseif (mb_strlen($name) > 100 || mb_strlen($phone) > 20) {
        $error = 'Name or phone is too long.';
        } elseif (!preg_match('/^0[567][0-9]{8}$/', str_replace(' ', '', $phone))) {
    $error = 'Enter a mobile number starting with 05, 06 or 07 (10 digits).';
    } else {
        // ? placeholders protect against SQL injection
        $stmt = $pdo->prepare('INSERT INTO patients (name, phone, last_checkup) VALUES (?, ?, ?)');
        $stmt->execute([$name, $phone, $last === '' ? null : $last]);
        header('Location: patients.php');             // back to the list
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>
<h1>New patient</h1>
<p><?php echo htmlspecialchars($error); ?></p>

<form method="post">
    <p><label>Name <input name="name" maxlength="100" required value="<?php echo htmlspecialchars($name); ?>"></label></p>
    <p><label>Phone <input type="tel" name="phone" maxlength="20" pattern="0[0-9 ]{8,13}" title="Example: 0550 00 00 01" required value="<?php echo htmlspecialchars($phone); ?>"></label></p>
    <p><label>Last check-up <input type="date" name="last_checkup" value="<?php echo htmlspecialchars($last); ?>"></label></p>
    <button type="submit">Save patient</button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>