<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Новости';
$active = 'news';

$news = db()->query('SELECT * FROM news WHERE is_published = 1 ORDER BY published_at DESC')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h2 class="section-title">Новости и акции</h2>
    <p class="section-sub">Следите за турнирами, скидками и обновлениями клуба.</p>
    <div class="card">
        <?php if (!$news): ?>
            <p class="muted">Пока новостей нет.</p>
        <?php endif; ?>
        <?php foreach ($news as $n): ?>
            <article class="news-item">
                <span class="date"><?= fmt_datetime($n['published_at']) ?></span>
                <h3><?= e($n['title']) ?></h3>
                <p><?= nl2br(e($n['body'])) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
