<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM objects WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $user['id']]);
$object = $stmt->fetch();

if (!$object) {
    http_response_code(404);
    flash('Объект не найден.', 'error');
    redirect('dashboard.php');
}

$errors = [];

// Добавление измерения
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $weight = (float)str_replace(',', '.', (string)($_POST['weight'] ?? ''));
    $date   = trim((string)($_POST['measured_at'] ?? ''));
    $note   = trim((string)($_POST['note'] ?? ''));

    if ($weight <= 0 || $weight > 999) {
        $errors[] = 'Укажите корректный вес.';
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) === false) {
        $errors[] = 'Укажите корректную дату измерения.';
    } elseif (strtotime($date) > time()) {
        $errors[] = 'Дата измерения не может быть в будущем.';
    }

    if (!$errors) {
        $ins = db()->prepare('INSERT INTO measurements (object_id, weight, measured_at, note) VALUES (?, ?, ?, ?)');
        $ins->execute([$object['id'], $weight, $date, $note !== '' ? $note : null]);
        flash('Измерение сохранено.');
        redirect('object.php?id=' . $object['id']);
    }
}

// Все измерения объекта
$mStmt = db()->prepare('SELECT * FROM measurements WHERE object_id = ? ORDER BY measured_at ASC, id ASC');
$mStmt->execute([$object['id']]);
$measurements = $mStmt->fetchAll();

$chartLabels = [];
$chartValues = [];
foreach ($measurements as $m) {
    $chartLabels[] = fmt_date($m['measured_at']);
    $chartValues[] = (float)$m['weight'];
}
$chartJson = json_encode(['labels' => $chartLabels, 'values' => $chartValues], JSON_UNESCAPED_UNICODE);

$pageTitle = $object['name'];
require __DIR__ . '/includes/header.php';
?>
<p class="muted"><a href="dashboard.php">&larr; К моим объектам</a></p>
<div class="flex between">
    <h1 class="mt-0"><?= e($object['name']) ?></h1>
    <form method="post" action="object_delete.php" onsubmit="return confirm('Удалить объект и все его измерения?');">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$object['id'] ?>">
        <button class="btn btn-danger btn-sm" type="submit">Удалить объект</button>
    </form>
</div>

<?php foreach ($errors as $err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="card">
    <h2 class="mt-0">Динамика веса</h2>
    <div class="chart-wrap" id="weight-chart"></div>
</div>

<div class="grid grid-2">
    <div class="card">
        <h2 class="mt-0">История измерений</h2>
        <?php if (!$measurements): ?>
            <p class="muted mb-0">Измерений пока нет. Добавьте первое справа.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Дата</th><th>Вес, <?= e($object['unit']) ?></th><th>Комментарий</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach (array_reverse($measurements) as $m): ?>
                    <tr>
                        <td><?= fmt_date($m['measured_at']) ?></td>
                        <td><b><?= fmt_weight($m['weight']) ?></b></td>
                        <td class="muted"><?= $m['note'] !== null ? e($m['note']) : '—' ?></td>
                        <td style="text-align:right">
                            <form method="post" action="measurement_delete.php">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                                <input type="hidden" name="object_id" value="<?= (int)$object['id'] ?>">
                                <button class="btn btn-ghost btn-sm" type="submit" title="Удалить">✕</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="mt-0">Добавить измерение</h2>
        <form method="post" action="object.php?id=<?= (int)$object['id'] ?>">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label for="weight">Вес (<?= e($object['unit']) ?>)</label>
                <input type="number" step="0.01" min="0" id="weight" name="weight" required>
            </div>
            <div class="form-group">
                <label for="measured_at">Дата измерения</label>
                <input type="date" id="measured_at" name="measured_at" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label for="note">Комментарий (необязательно)</label>
                <input type="text" id="note" name="note" maxlength="255">
            </div>
            <button class="btn btn-primary" type="submit">Сохранить измерение</button>
        </form>
    </div>
</div>

<script src="assets/js/chart.js"></script>
<script>
    var chartData = <?= $chartJson ?>;
    renderWeightChart(document.getElementById('weight-chart'),
        chartData.labels, chartData.values, { unit: '<?= e($object['unit']) ?>' });
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
