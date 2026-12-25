<?php
/** Шапка страницы. Переменная $pageTitle задаётся до подключения. */
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$user = current_user();
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Трекер веса — веб-приложение для учёта и визуализации показателей веса.">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="index.php">
            <span class="logo-mark">⚖️</span> <?= e(APP_NAME) ?>
        </a>
        <nav class="main-nav">
            <?php if ($user): ?>
                <a href="dashboard.php">Мои объекты</a>
                <a href="profile.php">Профиль</a>
                <a class="btn btn-outline" href="logout.php">Выйти (<?= e($user['name']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a class="btn btn-primary" href="register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash = take_flash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
