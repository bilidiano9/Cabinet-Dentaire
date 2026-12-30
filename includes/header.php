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
            <a href="index.php">Home</a>
            <a href="#">Agenda</a>
            <a href="patients.php">Patients</a>
            <a href="recalls.php">Recalls</a>
        </nav>
    </header>

    <main>
 