<?php
declare(strict_types=1);
$pageTitle = 'Дашборд';
$adminActive = 'dash';
require __DIR__ . '/_header.php';

$tariffsCount  = (int)db()->query('SELECT COUNT(*) FROM tariffs')->fetchColumn();
$newsCount     = (int)db()->query('SELECT COUNT(*) FROM news')->fetchColumn();
$bookingsCount = (int)db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
$newCount      = (int)db()->query("SELECT COUNT(*) FROM bookings WHERE status = 'new'")->fetchColumn();
$latest = db()->query('SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<h1>Дашборд</h1>
<div class="kpi-grid">
    <div class="kpi"><b><?= $tariffsCount ?></b><span class="muted">тарифов</span></div>
    <div class="kpi"><b><?= $newsCount ?></b><span class="muted">новостей</span></div>
    <div class="kpi"><b><?= $bookingsCount ?></b><span class="muted">всего заявок</span></div>
    <div class="kpi"><b><?= $newCount ?></b><span class="muted">новых заявок</span></div>
</div>

<div class="panel">
    <h2 class="mt-0">Последние заявки на бронирование</h2>
    <table>
        <thead><tr><th>Имя</th><th>Телефон</th><th>Зона</th><th>Дата</th><th>Время</th><th>Статус</th></tr></thead>
        <tbody>
        <?php foreach ($latest as $b): ?>
            <tr>
                <td><?= e($b['name']) ?></td>
                <td><?= e($b['phone']) ?></td>
                <td><?= e($b['zone']) ?></td>
                <td><?= fmt_date($b['visit_date']) ?></td>
                <td><?= e(substr($b['time_from'],0,5)) ?>–<?= e(substr($b['time_to'],0,5)) ?></td>
                <td>
                    <?php $cls = $b['status'] === 'new' ? 'badge-new' : ($b['status'] === 'confirmed' ? 'badge-ok' : 'badge-no'); ?>
                    <span class="badge <?= $cls ?>"><?= e($b['status']) ?></span>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$latest): ?><tr><td colspan="6" class="muted">Заявок пока нет.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <p style="margin-top:16px"><a class="btn btn-outline btn-sm" href="bookings.php">Все заявки &rarr;</a></p>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
