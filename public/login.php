<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);          // new session ID after login
        $_SESSION['user_id'] = $user['id'];
        header('Location: patients.php');
        exit;
    }
    $error = 'Wrong username or password.';
}

require __DIR__ . '/../includes/header.php';
?>
<h1>Staff login</h1>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <p><label>Username <input name="username" required></label></p>
    <p><label>Password <input type="password" name="password" required></label></p>
    <button type="submit">Log in</button>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>