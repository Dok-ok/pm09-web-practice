<?php
/**
 * Общие функции приложения: сессии, авторизация, CSRF, вывод данных.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

/** Безопасный вывод строки в HTML. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Запуск сессии (однократно). */
function session_start_once(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

/** Текущий авторизованный пользователь или null. */
function current_user(): ?array
{
    session_start_once();
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?');
    $stmt->execute([(int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

/** Требует авторизации: иначе редирект на страницу входа. */
function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        redirect('login.php');
    }
    return $user;
}

/** Перенаправление. */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Токен защиты от CSRF. */
function csrf_token(): string
{
    session_start_once();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Проверка CSRF-токена для POST-запросов. */
function csrf_check(): void
{
    session_start_once();
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)$token)) {
        http_response_code(419);
        exit('Ошибка проверки безопасности (CSRF). Обновите страницу и повторите действие.');
    }
}

/** Записать flash-сообщение. */
function flash(string $message, string $type = 'success'): void
{
    session_start_once();
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

/** Прочитать и очистить flash-сообщение. */
function take_flash(): ?array
{
    session_start_once();
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/** Форматирование числа веса. */
function fmt_weight($value): string
{
    return number_format((float)$value, 2, ',', ' ');
}

/** Форматирование даты (ГГГГ-ММ-ДД -> ДД.ММ.ГГГГ). */
function fmt_date(string $date): string
{
    $ts = strtotime($date);
    return $ts ? date('d.m.Y', $ts) : $date;
}
