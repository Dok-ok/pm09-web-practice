<?php
/**
 * Конфигурация подключения к базе данных и вспомогательные функции PDO.
 * Информационная система «Приложение для отслеживания веса».
 */
declare(strict_types=1);

// --- Параметры подключения (для бесплатного хостинга уточняются в панели) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'weight_tracker');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// --- Настройки приложения ---
define('APP_NAME', 'Трекер веса');
define('APP_UNIT_DEFAULT', 'kg');

/**
 * Возвращает единое соединение с БД (шаблон «одиночка»).
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Ошибка подключения к базе данных: ' . $e->getMessage());
        }
    }
    return $pdo;
}
