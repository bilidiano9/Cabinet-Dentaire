<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';
date_default_timezone_set('Africa/Algiers');

// Opening hours: 0 = Sunday ... 6 = Saturday. Friday (5) is closed.
$full = ['08:30', '17:00'];
$hours = [0 => $full, 1 => $full, 2 => $full, 3 => $full, 4 => ['08:30', '12:00'], 6 => $full];
$length = 30 * 60;   // one appointment, in seconds

// Times already booked (declined requests free their slot)
$taken = [];
$booked = $pdo->query("SELECT wanted_at FROM appointments WHERE status <> 'declined' AND wanted_at >= CURDATE()");
foreach ($booked->fetchAll(PDO::FETCH_COLUMN) as $when) {
    $taken[intdiv(strtotime($when), $length)] = true;
}

// Free slots for the next 14 days: ['2027-01-03' => ['08:30', '09:00', ...]]
$slots = [];
for ($i = 0; $i < 14; $i++) {
    $day = strtotime("today +$i days");
    $weekday = (int) date('w', $day);
    if (!isset($hours[$weekday])) { continue; }

    $date = date('Y-m-d', $day);
    [$from, $to] = $hours[$weekday];
    for ($s = strtotime("$date $from"); $s + $length <= strtotime("$date $to"); $s += $length) {
        if ($s > time() && !isset($taken[intdiv($s, $length)])) {
            $slots[$date][] = date('H:i', $s);
        }
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = str_replace(' ', '', $_POST['phone'] ?? '');
    $slot = $_POST['slot'] ?? '';                  // "2027-01-03 09:30"
    $birth = $_POST['birth_date'] ?? '';
    $free = in_array(substr($slot, 11), $slots[substr($slot, 0, 10)] ?? [], true);

    if ($name === '' || mb_strlen($name) > 100) {
        $error = $t['err_name'];
    } elseif (!preg_match('/^0[567][0-9]{8}$/', $phone)) {
        $error = $t['err_phone'];
    } elseif (!$free) {
        $error = $t['err_slot'];
    } elseif ($birth === '' || $birth > date('Y-m-d')) {
        $error = $t['err_birth'];
    } else {
        $pdo->prepare('INSERT INTO appointments (name, phone, wanted_at, birth_date) VALUES (?, ?, ?, ?)')
            ->execute([$name, $phone, $slot . ':00', $birth]);
        header('Location: appointment.php?sent=1');
        exit;
    }
}
require __DIR__ . '/../includes/header.php';
?>
<h1><?php echo $t['book_title']; ?></h1>
<?php if (isset($_GET['sent'])): ?>
    <p><?php echo $t['sent']; ?></p>
<?php endif; ?>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
    <?php echo csrf_field(); ?>
    
    <p><label><?php echo $t['name']; ?> <input name="name" maxlength="100" required></label></p>
    <p><label><?php echo $t['phone']; ?> <input type="tel" name="phone" dir="ltr" required></label></p>
    <p><label><?php echo $t['datetime']; ?>
        <select name="slot" required>
            <option value=""><?php echo $t['choose_time']; ?></option>
            <?php foreach ($slots as $date => $times): ?>
                <optgroup label="<?php echo $t['days'][(int) date('w', strtotime($date))] . ' ' . date('d/m', strtotime($date)); ?>">
                    <?php foreach ($times as $time): ?>
                        <option value="<?php echo "$date $time"; ?>"><?php echo date('d/m', strtotime($date)) . ' - ' . $time; ?></option>
                    <?php endforeach; ?>
                </optgroup>
            <?php endforeach; ?>
        </select>
    </label></p>
    <p><label><?php echo $t['birth']; ?> <input type="date" name="birth_date" max="<?php echo date('Y-m-d'); ?>" required></label></p>
    <button type="submit"><?php echo $t['send']; ?></button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>