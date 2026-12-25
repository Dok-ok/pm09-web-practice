<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass  = (string)($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        flash('Вы вошли в систему.');
        redirect('dashboard.php');
    }
    $error = 'Неверный e-mail или пароль.';
}

$pageTitle = 'Вход';
require __DIR__ . '/includes/header.php';
?>
<div class="card form-narrow">
    <h1>Вход</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="login.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button class="btn btn-primary" type="submit">Войти</button>
    </form>
    <p class="muted" style="margin-top:16px">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
    <p class="muted">Демо-доступ: <b>demo@example.com</b> / <b>demo1234</b> (после импорта дампа).</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
