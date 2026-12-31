<?php
require __DIR__ . '/../includes/config.php';

$hour = date('H');
$greeting = $t[$hour < 12 ? 'morning' : ($hour < 18 ? 'afternoon' : 'evening')];

$smile = ['premolar', 'premolar', 'canine', 'incisor', 'incisor',
          'incisor', 'incisor', 'canine', 'premolar', 'premolar'];
$today = (int) date('w');   // 0 = Sunday ... 6 = Saturday

require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&display=swap">
<link rel="stylesheet" href="home.css">

<div class="home">
    <section class="stage">
        <div>
            <p><?php echo $greeting; ?></p>
            <h1><?php echo $t['headline']; ?></h1>
            <a class="book" href="appointment.php"><?php echo $t['book_title']; ?></a>
        </div>
        <div class="smile">
            <?php foreach ($smile as $i => $type):
                $angle = deg2rad(10 + $i * 160 / (count($smile) - 1));
                $x = round(50 - 43 * cos($angle), 2);
                $y = round(82 - 68 * sin($angle), 2);
            ?>
                <button type="button" class="key <?php echo $type; ?>"
                        data-tip="<?php echo htmlspecialchars($t[$type]); ?>"
                        aria-label="<?php echo htmlspecialchars($t[$type]); ?>"
                        style="left: <?php echo $x; ?>%; top: <?php echo $y; ?>%;"></button>
            <?php endforeach; ?>
            <p id="tip" aria-live="polite"><?php echo $t['tap']; ?></p>
        </div>
    </section>

    <section class="care">
        <h2><?php echo $t['what']; ?></h2>
        <dl>
            <?php foreach (['checkup', 'cleaning', 'filling'] as $s): ?>
                <dt><?php echo $t[$s]; ?></dt><dd><?php echo $t[$s . '_text']; ?></dd>
            <?php endforeach; ?>
        </dl>
    </section>

    <section class="visit">
        <h2><?php echo $t['visit']; ?></h2>
        <ul>
            <?php foreach ([6, 0, 1, 2, 3, 4, 5] as $n):
                $hours = $n === 5 ? $t['closed'] : ($n === 4 ? '08:30 - 12:00' : '08:30 - 17:00');
            ?>
                <li<?php if ($n === $today) echo ' class="now"'; ?>>
                    <span><?php echo $t['days'][$n]; ?></span><bdi><?php echo $hours; ?></bdi>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><?php echo $t['phone']; ?>: <bdi dir="ltr">0550 00 00 00</bdi><br><?php echo $t['address']; ?></p>
    </section>
</div>

<script>
document.querySelectorAll('.smile .key').forEach(function (key) {
    key.addEventListener('click', function () {
        document.querySelectorAll('.smile .key').forEach(function (k) {
            k.classList.remove('on');
        });
        key.classList.add('on');
        document.getElementById('tip').textContent = key.dataset.tip;
    });
});
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
