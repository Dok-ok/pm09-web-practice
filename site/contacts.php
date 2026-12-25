<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Контакты';
$active = 'contacts';
require __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h2 class="section-title">Контакты</h2>
    <p class="section-sub">Мы всегда на связи — приходите в клуб или пишите нам.</p>
    <div class="grid grid-3">
        <div class="card">
            <h3>📍 Адрес</h3>
            <p class="muted"><?= e(CLUB_ADDRESS) ?></p>
        </div>
        <div class="card">
            <h3>📞 Телефон</h3>
            <p class="muted"><?= e(CLUB_PHONE) ?></p>
        </div>
        <div class="card">
            <h3>✉️ E-mail</h3>
            <p class="muted"><?= e(CLUB_EMAIL) ?></p>
        </div>
    </div>
    <div class="card">
        <h3>Как нас найти</h3>
        <p class="muted">Клуб расположен в центре города, в 2 минутах от остановки общественного транспорта.
           Режим работы — круглосуточно.</p>
        <div style="height:260px;border-radius:12px;border:1px solid var(--border);
                    background:repeating-linear-gradient(45deg,#0d1523,#0d1523 12px,#101b2d 12px,#101b2d 24px);
                    display:flex;align-items:center;justify-content:center;color:var(--muted)">
            Карта (встраивается через картографический сервис)
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
