<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dental Clinic</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <!-- TODO 5: print $clinicName inside <strong>,
             escaped with htmlspecialchars -->
             <strong><?php echo htmlspecialchars($clinicName); ?></strong>
        <nav>
            <?php if (!empty($_SESSION['user_id'])): ?>
    <a href="logout.php">Log out</a>
<?php else: ?>
    <a href="login.php">Staff login</a>
<?php endif; ?>
            <a href="index.php">Home</a>
            <a href="appointments.php">Agenda</a>
            <a href="appointment.php">Book</a>
            <a href="patients.php">Patients</a>
            <a href="recalls.php">Recalls</a>

            <?php if (($_SESSION['role'] ?? '') === 'staff'): ?>
    <a href="orders.php">Orders</a>
<?php endif; ?>
        </nav>
    </header>

    <main>
 