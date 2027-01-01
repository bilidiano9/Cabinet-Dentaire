<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

// Any logged-in user (staff or supplier)
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $hash = $stmt->fetchColumn();

    if ($hash === false || !password_verify($current, $hash)) {
        $error = $t['err_current'];
    } elseif (strlen($new) < 8) {
        $error = $t['err_password'];
    } elseif ($new !== $confirm) {
        $error = $t['err_match'];
    } else {
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['user_id']]);
        session_regenerate_id(true);
        header('Location: change_password.php?done=1');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['change_password']; ?></h1>
<?php if (isset($_GET['done'])): ?>
    <p><?php echo $t['password_changed']; ?></p>
<?php endif; ?>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <?php echo csrf_field(); ?>
    <p><label><?php echo $t['current_password']; ?> <input type="password" name="current" required></label></p>
    <p><label><?php echo $t['new_password']; ?> <input type="password" name="new" minlength="8" required></label></p>
    <p><label><?php echo $t['confirm_password']; ?> <input type="password" name="confirm" minlength="8" required></label></p>
    <button type="submit"><?php echo $t['change_password']; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>