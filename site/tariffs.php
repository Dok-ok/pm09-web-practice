<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Тарифы';
$active = 'tariffs';

$tariffs = db()->query('SELECT * FROM tariffs WHERE is_active = 1 ORDER BY sort_order, price_per_hour')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h2 class="section-title">Тарифы и цены</h2>
    <p class="section-sub">Стоимость указана за один час игры. Для команд доступны пакетные предложения.</p>
    <div class="card">
        <table>
            <thead>
                <tr><th>Тариф</th><th>Зона</th><th>Цена/час</th><th>Описание</th></tr>
            </thead>
            <tbody>
            <?php foreach ($tariffs as $t): ?>
                <tr>
                    <td><b><?= e($t['title']) ?></b></td>
                    <td><?= e($t['zone']) ?></td>
                    <td class="price" style="font-size:1.1rem"><?= fmt_money($t['price_per_hour']) ?></td>
                    <td class="muted"><?= e($t['description']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p style="margin-top:22px"><a class="btn btn-neon" href="booking.php">Забронировать место</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
