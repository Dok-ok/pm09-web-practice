<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
$admin = require_admin();
$pageTitle = $pageTitle ?? 'Панель управления';
$adminActive = $adminActive ?? '';
$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — CMS «<?= e(CLUB_NAME) ?>»</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin">
<div class="admin-layout">
    <aside class="admin-side">
        <a class="brand" href="index.php">
            <span class="brand-logo">🖥️</span>
            <span><?= e(CLUB_NAME) ?><small>CMS · панель управления</small></span>
        </a>
        <nav>
            <a class="<?= $adminActive === 'dash' ? 'active' : '' ?>" href="index.php">📊 Дашборд</a>
            <a class="<?= $adminActive === 'tariffs' ? 'active' : '' ?>" href="tariffs.php">💰 Тарифы</a>
            <a class="<?= $adminActive === 'news' ? 'active' : '' ?>" href="news.php">📰 Новости</a>
            <a class="<?= $adminActive === 'bookings' ? 'active' : '' ?>" href="bookings.php">🗓️ Заявки</a>
            <a href="../index.php" target="_blank">🌐 Открыть сайт</a>
            <a href="logout.php">🚪 Выйти (<?= e($admin['login']) ?>)</a>
        </nav>
    </aside>
    <main class="admin-main">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
