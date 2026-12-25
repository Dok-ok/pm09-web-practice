<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        db()->prepare('DELETE FROM bookings WHERE id = ?')->execute([$id]);
        flash('Заявка удалена.');
    } elseif ($action === 'status') {
        $status = (string)$_POST['status'];
        if (in_array($status, ['new', 'confirmed', 'canceled'], true)) {
            db()->prepare('UPDATE bookings SET status = ? WHERE id = ?')->execute([$status, $id]);
            flash('Статус заявки обновлён.');
        }
    }
    redirect('bookings.php');
}

$bookings = db()->query('SELECT * FROM bookings ORDER BY created_at DESC')->fetchAll();

$pageTitle = 'Заявки';
$adminActive = 'bookings';
require __DIR__ . '/_header.php';
?>
<h1>Заявки на бронирование</h1>
<div class="panel">
    <table>
        <thead>
            <tr><th>#</th><th>Имя</th><th>Телефон</th><th>Зона</th><th>Мест</th>
                <th>Дата</th><th>Время</th><th>Комментарий</th><th>Статус</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= (int)$b['id'] ?></td>
                <td><b><?= e($b['name']) ?></b></td>
                <td><?= e($b['phone']) ?></td>
                <td><?= e($b['zone']) ?></td>
                <td><?= (int)$b['seats'] ?></td>
                <td><?= fmt_date($b['visit_date']) ?></td>
                <td><?= e(substr($b['time_from'],0,5)) ?>–<?= e(substr($b['time_to'],0,5)) ?></td>
                <td class="muted"><?= $b['comment'] !== null ? e($b['comment']) : '—' ?></td>
                <td>
                    <form method="post" action="bookings.php" class="inline-form">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="status">
                        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                        <select class="status-select" name="status" onchange="this.form.submit()">
                            <option value="new" <?= $b['status']==='new'?'selected':'' ?>>Новая</option>
                            <option value="confirmed" <?= $b['status']==='confirmed'?'selected':'' ?>>Подтверждена</option>
                            <option value="canceled" <?= $b['status']==='canceled'?'selected':'' ?>>Отменена</option>
                        </select>
                    </form>
                </td>
                <td>
                    <form method="post" action="bookings.php" onsubmit="return confirm('Удалить заявку?');">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$bookings): ?><tr><td colspan="10" class="muted">Заявок нет.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
