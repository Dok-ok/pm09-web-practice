<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect('dashboard.php');
}

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass  = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password2'] ?? '');

    if (mb_strlen($name) < 2) {
        $errors[] = 'Укажите имя (не менее 2 символов).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный e-mail.';
    }
    if (strlen($pass) < 6) {
        $errors[] = 'Пароль должен содержать не менее 6 символов.';
    }
    if ($pass !== $pass2) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Пользователь с таким e-mail уже зарегистрирован.';
        }
    }

    if (!$errors) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = db()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $hash]);
        $_SESSION['user_id'] = (int)db()->lastInsertId();
        flash('Регистрация прошла успешно. Добро пожаловать!');
        redirect('dashboard.php');
    }
}

$pageTitle = 'Регистрация';
require __DIR__ . '/includes/header.php';
?>
<div class="card form-narrow">
    <h1>Регистрация</h1>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" action="register.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="form-group">
            <label for="name">Имя</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password2">Повторите пароль</label>
            <input type="password" id="password2" name="password2" required>
        </div>
        <button class="btn btn-primary" type="submit">Зарегистрироваться</button>
    </form>
    <p class="muted" style="margin-top:16px">Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
