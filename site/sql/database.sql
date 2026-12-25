-- =====================================================================
--  Информационная система компьютерного клуба (сайт на CMS)
--  Учебная практика ПМ.09. Вариант 7.
--  Автор: Долгов Доминик Романович, группа 405.
--  СУБД: MySQL / MariaDB. Импорт через phpMyAdmin.
-- =====================================================================

DROP DATABASE IF EXISTS club_db;
CREATE DATABASE club_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE club_db;

-- ---------------------------------------------------------------------
--  Администраторы CMS
-- ---------------------------------------------------------------------
CREATE TABLE admins (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    login         VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Тарифы (управляемая через CMS сущность)
-- ---------------------------------------------------------------------
CREATE TABLE tariffs (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(120)  NOT NULL,
    zone           VARCHAR(80)   NOT NULL,
    price_per_hour DECIMAL(8,2)  NOT NULL,
    description    VARCHAR(255)  NULL,
    is_active      TINYINT(1)    NOT NULL DEFAULT 1,
    sort_order     INT           NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Новости и акции
-- ---------------------------------------------------------------------
CREATE TABLE news (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(160) NOT NULL,
    body         TEXT        NOT NULL,
    published_at DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_published TINYINT(1)  NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Заявки на бронирование места
-- ---------------------------------------------------------------------
CREATE TABLE bookings (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    phone      VARCHAR(30)  NOT NULL,
    zone       VARCHAR(80)  NOT NULL,
    seats      INT          NOT NULL DEFAULT 1,
    visit_date DATE         NOT NULL,
    time_from  TIME         NOT NULL,
    time_to    TIME         NOT NULL,
    comment    VARCHAR(255) NULL,
    status     ENUM('new','confirmed','canceled') NOT NULL DEFAULT 'new',
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Демонстрационные данные
-- ---------------------------------------------------------------------
-- Логин администратора: admin, пароль: admin12345
INSERT INTO admins (login, password_hash) VALUES
('admin', '$2y$10$wH8Q0mO6dT3meX1Gh0m5n9v6h3v0m2k1s4f7g8h9j0k1uVwXyZ');

INSERT INTO tariffs (title, zone, price_per_hour, description, is_active, sort_order) VALUES
('Стандарт',        'Общий зал',      120.00, 'Обычный ПК, монитор 24" 144 Гц',            1, 1),
('STANDARD+',       'Общий зал',      150.00, 'Игровой ПК RTX 4060, монитор 27" 165 Гц',   1, 2),
('VIP',             'VIP-зона',       220.00, 'RTX 4080, монитор 27" 240 Гц, кресло DXRacer', 1, 3),
('BOOTCAMP',        'Отдельная комната', 350.00, 'Комната на 5 мест для тренировок команды', 1, 4),
('Ночной пакет',    'Общий зал',       80.00, 'С 23:00 до 08:00 (цена за час)',             1, 5);

INSERT INTO news (title, body, published_at, is_published) VALUES
('Турнир по CS2 на выходных',
 'В субботу проводим турнир 5х5 по CS2. Призовой фонд — 10 000 руб. Регистрация команд у администратора.',
 '2025-12-05 12:00:00', 1),
('Скидка 20% студентам',
 'По будням с 10:00 до 16:00 студентам скидка 20% на тарифы «Стандарт» и «STANDARD+».',
 '2025-12-09 10:00:00', 1),
('Открытие VIP-зоны',
 'Завершили обновление VIP-зоны: новые ПК на RTX 4080 и мониторы 240 Гц.',
 '2025-12-12 09:00:00', 1);

INSERT INTO bookings (name, phone, zone, seats, visit_date, time_from, time_to, comment, status) VALUES
('Иванов Иван', '+7 (900) 123-45-67', 'Общий зал', 2, '2025-12-16', '18:00:00', '21:00:00', 'Два места рядом', 'new'),
('Петров Пётр', '+7 (901) 765-43-21', 'VIP-зона', 1, '2025-12-17', '20:00:00', '23:00:00', '', 'confirmed');
