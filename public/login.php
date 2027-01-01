<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    header('Location: ' . ($user['role'] === 'supplier' ? 'supplier.php' : 'dashboard.php'));
    exit;
}
    $error = $t['wrong'];
}

require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['login_title']; ?></h1>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <?php echo csrf_field(); ?>
    <p><label><?php echo $t['username']; ?> <input name="username" required></label></p>
    <p><label><?php echo $t['password']; ?> <input type="password" name="password" required></label></p>
    <button type="submit"><?php echo $t['login_title']; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>