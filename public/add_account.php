<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';   // staff only
require __DIR__ . '/../includes/db.php';

$error = '';
$username = '';
$role = 'staff';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $role = ($_POST['role'] ?? '') === 'supplier' ? 'supplier' : 'staff';

    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$username]);

    if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) {
        $error = $t['err_username'];
    } elseif (strlen($password) < 8) {
        $error = $t['err_password'];
    } elseif ($password !== $confirm) {
        $error = $t['err_match'];
    } elseif ($stmt->fetchColumn() !== false) {
        $error = $t['err_taken'];
    } else {
        $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)")
            ->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);
        header('Location: add_account.php?created=1');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['add_account']; ?></h1>
<?php if (isset($_GET['created'])): ?>
    <p><?php echo $t['account_created']; ?></p>
<?php endif; ?>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <?php echo csrf_field(); ?>
    <p><label><?php echo $t['username']; ?> <input name="username" maxlength="30" required value="<?php echo htmlspecialchars($username); ?>"></label></p>
    <p><label><?php echo $t['password']; ?> <input type="password" name="password" minlength="8" required></label></p>
    <p><label><?php echo $t['confirm_password']; ?> <input type="password" name="confirm" minlength="8" required></label></p>
        <p><label><?php echo $t['role']; ?>
        <select name="role">
            <option value="staff"><?php echo $t['role_staff']; ?></option>
            <option value="supplier"><?php echo $t['role_supplier']; ?></option>
        </select>
    </label></p>
    <button type="submit"><?php echo $t['add_account']; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>