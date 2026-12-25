<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? CLUB_NAME;
$active = $active ?? '';
$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(CLUB_NAME) ?> — компьютерный клуб: тарифы, игровые зоны, турниры и онлайн-бронирование места.">
    <title><?= e($pageTitle) ?> — <?= e(CLUB_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <span class="brand-logo">🖥️</span>
            <span><?= e(CLUB_NAME) ?><small><?= e(CLUB_SLOGAN) ?></small></span>
        </a>
        <nav class="nav">
            <a class="<?= $active === 'home' ? 'active' : '' ?>" href="index.php">Главная</a>
            <a class="<?= $active === 'tariffs' ? 'active' : '' ?>" href="tariffs.php">Тарифы</a>
            <a class="<?= $active === 'news' ? 'active' : '' ?>" href="news.php">Новости</a>
            <a class="<?= $active === 'booking' ? 'active' : '' ?>" href="booking.php">Бронирование</a>
            <a class="<?= $active === 'contacts' ? 'active' : '' ?>" href="contacts.php">Контакты</a>
            <a class="btn btn-neon" href="admin/login.php">Вход для админа</a>
        </nav>
    </div>
</header>
<main>
<?php if ($flash): ?>
    <div class="container"><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div></div>
<?php endif; ?>
