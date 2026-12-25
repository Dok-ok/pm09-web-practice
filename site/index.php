<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Компьютерный клуб';
$active = 'home';

$tariffs = db()->query('SELECT * FROM tariffs WHERE is_active = 1 ORDER BY sort_order, price_per_hour')->fetchAll();
$news = db()->query('SELECT * FROM news WHERE is_published = 1 ORDER BY published_at DESC LIMIT 3')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero container">
    <h1>Играй на <span>максимальных настройках</span></h1>
    <p><?= e(CLUB_NAME) ?> — современный компьютерный клуб: топовое железо, быстрый интернет,
       зоны для командных тренировок и регулярные турниры.</p>
    <div class="hero-actions">
        <a class="btn btn-neon" href="booking.php">Забронировать место</a>
        <a class="btn btn-outline" href="tariffs.php">Смотреть тарифы</a>
    </div>
</section>

<section class="section container">
    <div class="stats">
        <div class="stat card"><b>40</b><span class="muted">игровых мест</span></div>
        <div class="stat card"><b>RTX 4080</b><span class="muted">видеокарты</span></div>
        <div class="stat card"><b>240 Гц</b><span class="muted">мониторы</span></div>
        <div class="stat card"><b>24/7</b><span class="muted">режим работы</span></div>
    </div>
</section>

<section class="section container">
    <h2 class="section-title">Популярные тарифы</h2>
    <p class="section-sub">Актуальные цены за час игры. Полный список — в разделе «Тарифы».</p>
    <div class="grid grid-3">
        <?php foreach (array_slice($tariffs, 0, 3) as $t): ?>
            <div class="card">
                <h3><?= e($t['title']) ?></h3>
                <p class="price"><?= fmt_money($t['price_per_hour']) ?><span class="muted" style="font-size:1rem">/час</span></p>
                <p class="muted"><?= e($t['description']) ?></p>
                <p><span class="badge badge-new"><?= e($t['zone']) ?></span></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section container">
    <h2 class="section-title">Последние новости</h2>
    <p class="section-sub">События, акции и турниры клуба.</p>
    <div class="grid grid-3">
        <?php foreach ($news as $n): ?>
            <div class="card">
                <span class="date muted"><?= fmt_datetime($n['published_at']) ?></span>
                <h3><?= e($n['title']) ?></h3>
                <p class="muted"><?= e(mb_substr($n['body'], 0, 120)) ?>…</p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
