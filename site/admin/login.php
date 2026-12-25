<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';

if (current_admin()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = trim((string)($_POST['login'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT id, password_hash FROM admins WHERE login = ?');
    $stmt->execute([$login]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($pass, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        flash('Вы вошли в панель управления.');
        redirect('index.php');
    }
    $error = 'Неверный логин или пароль.';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход в CMS — <?= e(CLUB_NAME) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin" style="display:flex;align-items:center;justify-content:center;min-height:100vh">
    <div class="card form-narrow" style="width:100%">
        <h1 class="mt-0">Вход в CMS</h1>
        <p class="muted">Панель управления сайтом «<?= e(CLUB_NAME) ?>».</p>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" value="admin" required>
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-neon" type="submit">Войти</button>
        </form>
        <p class="muted" style="margin-top:14px">Демо-доступ: <b>admin</b> / <b>admin12345</b></p>
        <p class="muted"><a href="../index.php">&larr; Вернуться на сайт</a></p>
    </div>
</body>
</html>
