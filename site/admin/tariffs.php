<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_admin();

// --- Обработка действий ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'delete') {
        db()->prepare('DELETE FROM tariffs WHERE id = ?')->execute([(int)$_POST['id']]);
        flash('Тариф удалён.');
    } elseif ($action === 'toggle') {
        db()->prepare('UPDATE tariffs SET is_active = 1 - is_active WHERE id = ?')->execute([(int)$_POST['id']]);
        flash('Статус тарифа изменён.');
    } elseif ($action === 'save') {
        $id    = (int)($_POST['id'] ?? 0);
        $title = trim((string)$_POST['title']);
        $zone  = trim((string)$_POST['zone']);
        $price = (float)$_POST['price_per_hour'];
        $desc  = trim((string)$_POST['description']);
        $sort  = (int)($_POST['sort_order'] ?? 0);

        if ($title === '' || $zone === '' || $price <= 0) {
            flash('Заполните название, зону и цену.', 'error');
        } elseif ($id > 0) {
            db()->prepare('UPDATE tariffs SET title=?, zone=?, price_per_hour=?, description=?, sort_order=? WHERE id=?')
                ->execute([$title, $zone, $price, $desc ?: null, $sort, $id]);
            flash('Тариф обновлён.');
        } else {
            db()->prepare('INSERT INTO tariffs (title, zone, price_per_hour, description, sort_order) VALUES (?,?,?,?,?)')
                ->execute([$title, $zone, $price, $desc ?: null, $sort]);
            flash('Тариф добавлен.');
        }
    }
    redirect('tariffs.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM tariffs WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$tariffs = db()->query('SELECT * FROM tariffs ORDER BY sort_order, price_per_hour')->fetchAll();

$pageTitle = 'Тарифы';
$adminActive = 'tariffs';
require __DIR__ . '/_header.php';
?>
<h1>Управление тарифами</h1>
<div class="two-col">
    <div class="panel">
        <table>
            <thead><tr><th>Название</th><th>Зона</th><th>Цена/час</th><th>Активен</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($tariffs as $t): ?>
                <tr>
                    <td><b><?= e($t['title']) ?></b></td>
                    <td><?= e($t['zone']) ?></td>
                    <td><?= fmt_money($t['price_per_hour']) ?></td>
                    <td>
                        <form class="inline-form" method="post" action="tariffs.php">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                            <button class="btn btn-sm <?= $t['is_active'] ? 'btn-outline' : 'btn-danger' ?>" type="submit">
                                <?= $t['is_active'] ? 'вкл' : 'выкл' ?>
                            </button>
                        </form>
                    </td>
                    <td class="actions">
                        <a class="btn btn-outline btn-sm" href="tariffs.php?edit=<?= (int)$t['id'] ?>">✎</a>
                        <form class="inline-form" method="post" action="tariffs.php" onsubmit="return confirm('Удалить тариф?');">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                            <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h2 class="mt-0"><?= $edit ? 'Редактировать тариф' : 'Новый тариф' ?></h2>
        <form method="post" action="tariffs.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>">
            <div class="form-group">
                <label>Название</label>
                <input type="text" name="title" value="<?= e($edit['title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Зона</label>
                <input type="text" name="zone" value="<?= e($edit['zone'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Цена за час, ₽</label>
                <input type="number" step="1" min="1" name="price_per_hour" value="<?= e($edit['price_per_hour'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Описание</label>
                <input type="text" name="description" value="<?= e($edit['description'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Порядок вывода</label>
                <input type="number" name="sort_order" value="<?= e($edit['sort_order'] ?? 0) ?>">
            </div>
            <button class="btn btn-neon" type="submit"><?= $edit ? 'Сохранить' : 'Добавить' ?></button>
            <?php if ($edit): ?><a class="btn btn-outline" href="tariffs.php">Отмена</a><?php endif; ?>
        </form>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
