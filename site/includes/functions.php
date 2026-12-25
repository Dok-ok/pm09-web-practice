<?php
/**
 * Общие функции сайта: сессии, CSRF, вывод, авторизация администратора.
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function session_start_once(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    session_start_once();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void
{
    session_start_once();
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Ошибка проверки безопасности (CSRF).');
    }
}

function flash(string $message, string $type = 'success'): void
{
    session_start_once();
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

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

function current_admin(): ?array
{
    session_start_once();
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, login FROM admins WHERE id = ?');
    $stmt->execute([(int)$_SESSION['admin_id']]);
    return $stmt->fetch() ?: null;
}

function require_admin(): array
{
    $admin = current_admin();
    if ($admin === null) {
        redirect('login.php');
    }
    return $admin;
}

function fmt_money($value): string
{
    return number_format((float)$value, 0, ',', ' ') . ' ₽';
}

function fmt_datetime(string $value): string
{
    $ts = strtotime($value);
    return $ts ? date('d.m.Y H:i', $ts) : $value;
}

function fmt_date(string $value): string
{
    $ts = strtotime($value);
    return $ts ? date('d.m.Y', $ts) : $value;
}
