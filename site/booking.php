<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Бронирование';
$active = 'booking';

$errors = [];
$ok = false;

$zones = db()->query('SELECT DISTINCT zone FROM tariffs WHERE is_active = 1 ORDER BY zone')->fetchAll(PDO::FETCH_COLUMN);
$data = ['name' => '', 'phone' => '', 'zone' => $zones[0] ?? 'Общий зал', 'seats' => 1,
         'visit_date' => date('Y-m-d'), 'time_from' => '18:00', 'time_to' => '21:00', 'comment' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($data as $key => $_) {
        $data[$key] = trim((string)($_POST[$key] ?? $data[$key]));
    }
    $seats = (int)$data['seats'];

    if (mb_strlen($data['name']) < 2) $errors[] = 'Укажите имя.';
    if (!preg_match('/^[0-9+()\-\s]{7,30}$/', $data['phone'])) $errors[] = 'Укажите корректный телефон.';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['visit_date'])) $errors[] = 'Укажите дату визита.';
    if ($seats < 1 || $seats > 10) $errors[] = 'Количество мест — от 1 до 10.';
    if ($data['time_to'] <= $data['time_from']) $errors[] = 'Время окончания должно быть позже начала.';

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO bookings (name, phone, zone, seats, visit_date, time_from, time_to, comment)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$data['name'], $data['phone'], $data['zone'], $seats,
                        $data['visit_date'], $data['time_from'], $data['time_to'],
                        $data['comment'] !== '' ? $data['comment'] : null]);
        $ok = true;
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h2 class="section-title">Бронирование игрового места</h2>
    <p class="section-sub">Оставьте заявку — администратор подтвердит бронь по телефону.</p>

    <?php if ($ok): ?>
        <div class="alert alert-success">Заявка принята! Мы перезвоним для подтверждения брони.</div>
    <?php endif; ?>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <div class="card form-narrow">
        <form method="post" action="booking.php" data-booking>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" id="name" name="name" value="<?= e($data['name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="text" id="phone" name="phone" value="<?= e($data['phone']) ?>" placeholder="+7 (___) ___-__-__" required>
            </div>
            <div class="form-group">
                <label for="zone">Зона</label>
                <select id="zone" name="zone">
                    <?php foreach ($zones as $z): ?>
                        <option value="<?= e($z) ?>" <?= $data['zone'] === $z ? 'selected' : '' ?>><?= e($z) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="seats">Количество мест</label>
                <input type="number" id="seats" name="seats" min="1" max="10" value="<?= e($data['seats']) ?>" required>
            </div>
            <div class="form-group">
                <label for="visit_date">Дата визита</label>
                <input type="date" id="visit_date" name="visit_date" value="<?= e($data['visit_date']) ?>" required>
            </div>
            <div class="flex">
                <div class="form-group" style="flex:1">
                    <label for="time_from">С</label>
                    <input type="time" id="time_from" name="time_from" value="<?= e($data['time_from']) ?>" required>
                </div>
                <div class="form-group" style="flex:1">
                    <label for="time_to">По</label>
                    <input type="time" id="time_to" name="time_to" value="<?= e($data['time_to']) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="comment">Комментарий</label>
                <input type="text" id="comment" name="comment" value="<?= e($data['comment']) ?>">
            </div>
            <button class="btn btn-neon" type="submit">Отправить заявку</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
