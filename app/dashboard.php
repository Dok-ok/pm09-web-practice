<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name   = trim((string)($_POST['name'] ?? ''));
    $target = $_POST['target_weight'] !== '' ? (float)$_POST['target_weight'] : null;
    $unit   = ($_POST['unit'] ?? 'kg') === 'lb' ? 'lb' : 'kg';

    if (mb_strlen($name) < 2) {
        $errors[] = 'Укажите название объекта (не менее 2 символов).';
    }
    if ($target !== null && ($target <= 0 || $target > 500)) {
        $errors[] = 'Целевой вес указан некорректно.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO objects (user_id, name, target_weight, unit) VALUES (?, ?, ?, ?)');
        $stmt->execute([$user['id'], $name, $target, $unit]);
        flash('Объект «' . $name . '» добавлен.');
        redirect('dashboard.php');
    }
}

// Объекты пользователя с агрегированными данными
$sql = 'SELECT o.*,
               COUNT(m.id)              AS cnt,
               MIN(m.measured_at)       AS first_date,
               MAX(m.measured_at)       AS last_date
        FROM objects o
        LEFT JOIN measurements m ON m.object_id = o.id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute([$user['id']]);
$objects = $stmt->fetchAll();

// Последний и первый вес по каждому объекту
$lastStmt = db()->prepare('SELECT weight FROM measurements WHERE object_id = ? ORDER BY measured_at DESC, id DESC LIMIT 1');
$firstStmt = db()->prepare('SELECT weight FROM measurements WHERE object_id = ? ORDER BY measured_at ASC, id ASC LIMIT 1');

$pageTitle = 'Мои объекты';
require __DIR__ . '/includes/header.php';
?>
<div class="flex between">
    <h1 class="mt-0">Мои объекты наблюдения</h1>
    <span class="muted">Всего объектов: <?= count($objects) ?></span>
</div>

<?php foreach ($errors as $err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="grid grid-2">
    <div>
        <?php if (!$objects): ?>
            <div class="card"><p class="muted mb-0">Пока нет объектов. Добавьте первый объект справа.</p></div>
        <?php endif; ?>
        <?php foreach ($objects as $obj):
            $lastStmt->execute([$obj['id']]);  $last  = $lastStmt->fetchColumn();
            $firstStmt->execute([$obj['id']]); $first = $firstStmt->fetchColumn();
            $delta = ($last !== false && $first !== false) ? (float)$last - (float)$first : null;
            ?>
            <div class="card">
                <div class="flex between">
                    <h2 class="mt-0 mb-0"><?= e($obj['name']) ?></h2>
                    <span class="muted"><?= (int)$obj['cnt'] ?> измерений</span>
                </div>
                <p class="muted">
                    Цель: <?= $obj['target_weight'] !== null ? fmt_weight($obj['target_weight']) . ' ' . e($obj['unit']) : 'не задана' ?>
                    <?php if ($obj['last_date']): ?>
                        · Последнее: <?= fmt_date($obj['last_date']) ?>
                    <?php endif; ?>
                </p>
                <div class="flex">
                    <div><span class="muted">Текущий вес:</span>
                        <b><?= $last !== false ? fmt_weight($last) . ' ' . e($obj['unit']) : '—' ?></b>
                    </div>
                    <?php if ($delta !== null): ?>
                        <?php $cls = $delta < 0 ? 'badge-down' : ($delta > 0 ? 'badge-up' : 'badge-flat'); ?>
                        <span class="badge <?= $cls ?>">
                            <?= $delta > 0 ? '+' : '' ?><?= fmt_weight($delta) ?> <?= e($obj['unit']) ?>
                        </span>
                    <?php endif; ?>
                </div>
                <p style="margin-top:14px">
                    <a class="btn btn-ghost btn-sm" href="object.php?id=<?= (int)$obj['id'] ?>">Открыть и добавить измерение</a>
                </p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <h2 class="mt-0">Новый объект</h2>
        <form method="post" action="dashboard.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" id="name" name="name" placeholder="Например: Доминик" required>
            </div>
            <div class="form-group">
                <label for="target_weight">Целевой вес (необязательно)</label>
                <input type="number" step="0.1" min="0" id="target_weight" name="target_weight">
            </div>
            <div class="form-group">
                <label for="unit">Единица измерения</label>
                <select id="unit" name="unit">
                    <option value="kg">Килограммы (кг)</option>
                    <option value="lb">Фунты (lb)</option>
                </select>
            </div>
            <button class="btn btn-primary" type="submit">Добавить объект</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
