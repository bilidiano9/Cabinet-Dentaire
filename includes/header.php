<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang === 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dental Clinic</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/../public/style.css'); ?>">
</head>
<body>
    <header>
        <strong><?php echo htmlspecialchars($clinicName); ?></strong>
        <nav>
                        <a href="index.php"><?php echo $t['home']; ?></a>
            <a href="appointment.php"><?php echo $t['book']; ?></a>

            <?php if (($_SESSION['role'] ?? '') === 'staff'): ?>
                                <a href="dashboard.php"><?php echo $t['dashboard']; ?></a>
                <a href="appointments.php"><?php echo $t['agenda']; ?></a>
                <a href="patients.php"><?php echo $t['patients']; ?></a>
                <a href="recalls.php"><?php echo $t['recalls']; ?></a>
                <a href="orders.php"><?php echo $t['orders']; ?></a>
                <a href="add_account.php"><?php echo $t['add_account']; ?></a>
            <?php endif; ?>

            

            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="change_password.php"><?php echo $t['change_password']; ?></a>
                <a href="logout.php"><?php echo $t['logout']; ?></a>
            <?php else: ?>
                <a href="login.php"><?php echo $t['login']; ?></a>
            <?php endif; ?>

            <?php foreach (['en' => 'EN', 'fr' => 'FR', 'ar' => 'ع'] as $code => $label): ?>
                <a href="?<?php echo htmlspecialchars(http_build_query(array_merge($_GET, ['lang' => $code]))); ?>"><?php echo $label; ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <main>