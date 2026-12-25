<?php
/**
 * Конфигурация сайта компьютерного клуба и подключение к БД.
 */
declare(strict_types=1);

// --- Параметры подключения к БД (для бесплатного хостинга уточняются в панели) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'club_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// --- Название и контакты клуба (используются в шаблонах) ---
define('CLUB_NAME', 'CYBER ARENA');
define('CLUB_SLOGAN', 'Компьютерный клуб нового поколения');
define('CLUB_ADDRESS', 'г. Тетюши, ул. Фрунзе, д. 23');
define('CLUB_PHONE', '+7 (900) 000-00-00');
define('CLUB_EMAIL', 'info@cyberarena.ru');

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
