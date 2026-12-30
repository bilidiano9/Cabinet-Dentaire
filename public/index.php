<?php
require __DIR__ . '/../includes/config.php';

$hour = date('H');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');

// Upper teeth shown in the hero, from left to right
$smile = ['premolar', 'premolar', 'canine', 'incisor', 'incisor',
          'incisor', 'incisor', 'canine', 'premolar', 'premolar'];

// Example hours. date('w'): 0 = Sunday ... 6 = Saturday
$week = [6 => 'Saturday', 0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday',
         3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday'];
$today = (int) date('w');

require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&display=swap">
<link rel="stylesheet" href="home.css">

<div class="home">
    <section class="stage">
        <div>
            <p><?php echo $greeting; ?></p>
            <h1>Your smile has a story. Let’s keep it a happy one.</h1>
            <a class="book" href="appointment.php">Request an appointment</a>
        </div>

        <div class="smile">
            <?php foreach ($smile as $i => $type):
                // Place each tooth on a half circle (basic trigonometry)
                $angle = deg2rad(10 + $i * 160 / (count($smile) - 1));
                $x = round(50 - 43 * cos($angle), 2);
                $y = round(82 - 68 * sin($angle), 2);
            ?>
                <button type="button" class="key <?php echo $type; ?>" data-type="<?php echo $type; ?>"
                        aria-label="About the <?php echo $type; ?>"
                        style="left: <?php echo $x; ?>%; top: <?php echo $y; ?>%;"></button>
            <?php endforeach; ?>
            <p id="tip" aria-live="polite">Tap a tooth</p>
        </div>
    </section>

    <section class="care">
        <h2>What we do</h2>
        <dl>
            <dt>Check-ups</dt><dd>We look for problems while they’re still small.</dd>
            <dt>Cleaning</dt><dd>Scaling and polishing for healthy gums.</dd>
            <dt>Fillings</dt><dd>Cavities treated, your natural tooth kept.</dd>
        </dl>
    </section>

    <section class="visit">
        <h2>Come see us</h2>
        <ul>
            <?php foreach ($week as $n => $day):
                $hours = $n === 5 ? 'Closed' : ($n === 4 ? '08:30 to 12:00' : '08:30 to 17:00');
            ?>
                <li<?php if ($n === $today) echo ' class="now"'; ?>>
                    <span><?php echo $day; ?></span><span><?php echo $hours; ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <p>Phone: 0666600397<br>Address: bordj el bahri-near EMP</p>
    </section>
</div>

<script src="home.js"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
