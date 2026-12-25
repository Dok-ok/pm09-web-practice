<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$pageTitle = 'Главная';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Следите за своим весом удобно</h1>
    <p>Веб-приложение хранит измерения веса, полученные в разное время, строит графики
       динамики и позволяет вести сразу несколько объектов наблюдения.</p>
    <a class="btn btn-primary" href="register.php">Начать бесплатно</a>
</section>

<div class="grid grid-3">
    <div class="card">
        <h3>🔐 Личный кабинет</h3>
        <p class="muted">Регистрация и вход по e-mail. Все показатели привязаны к вашему аккаунту.</p>
    </div>
    <div class="card">
        <h3>⚖️ Несколько объектов</h3>
        <p class="muted">Ведите вес для себя, близких или питомцев — у каждого объекта своя цель и история.</p>
    </div>
    <div class="card">
        <h3>📈 Наглядный график</h3>
        <p class="muted">Динамика веса отображается графиком и таблицей с указанием прироста или снижения.</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
