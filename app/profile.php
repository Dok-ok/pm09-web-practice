<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim((string)($_POST['name'] ?? ''));
    $cur  = (string)($_POST['current_password'] ?? '');
    $new  = (string)($_POST['new_password'] ?? '');

    if (mb_strlen($name) < 2) $errors[] = 'Укажите корректное имя.';

    $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([$user['id']]);
    $hash = (string)$stmt->fetchColumn();

    $changePass = ($new !== '' || $cur !== '');
    if ($changePass) {
        if (!password_verify($cur, $hash)) $errors[] = 'Текущий пароль указан неверно.';
        if (strlen($new) < 6) $errors[] = 'Новый пароль должен содержать не менее 6 символов.';
    }

    if (!$errors) {
        if ($changePass) {
            db()->prepare('UPDATE users SET name = ?, password_hash = ? WHERE id = ?')
                ->execute([$name, password_hash($new, PASSWORD_DEFAULT), $user['id']]);
            flash('Профиль и пароль обновлены.');
        } else {
            db()->prepare('UPDATE users SET name = ? WHERE id = ?')->execute([$name, $user['id']]);
            flash('Профиль обновлён.');
        }
        redirect('profile.php');
    }
}

// Статистика
$cnt = db()->prepare('SELECT COUNT(*) FROM objects WHERE user_id = ?');
$cnt->execute([$user['id']]);
$objectsCount = (int)$cnt->fetchColumn();

$mcnt = db()->prepare('SELECT COUNT(*) FROM measurements m JOIN objects o ON o.id = m.object_id WHERE o.user_id = ?');
$mcnt->execute([$user['id']]);
$measureCount = (int)$mcnt->fetchColumn();

$pageTitle = 'Профиль';
require __DIR__ . '/includes/header.php';
?>
<h1 class="mt-0">Профиль</h1>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="grid grid-2">
    <div class="card">
        <h2 class="mt-0">Личные данные</h2>
        <form method="post" action="profile.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text" id="name" name="name" value="<?= e($user['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" value="<?= e($user['email']) ?>" disabled>
            </div>
            <hr style="border:none;border-top:1px solid var(--border);margin:18px 0">
            <p class="muted">Смена пароля (заполните, только если хотите изменить):</p>
            <div class="form-group">
                <label for="current_password">Текущий пароль</label>
                <input type="password" id="current_password" name="current_password">
            </div>
            <div class="form-group">
                <label for="new_password">Новый пароль</label>
                <input type="password" id="new_password" name="new_password">
            </div>
            <button class="btn btn-primary" type="submit">Сохранить</button>
        </form>
    </div>
    <div class="card">
        <h2 class="mt-0">Статистика аккаунта</h2>
        <p>Объектов наблюдения: <b><?= $objectsCount ?></b></p>
        <p>Всего измерений: <b><?= $measureCount ?></b></p>
        <p class="muted">Дата регистрации: <?= fmt_date($user['created_at']) ?></p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
