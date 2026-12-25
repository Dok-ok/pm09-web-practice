-- =====================================================================
--  Информационная система «Приложение для отслеживания веса»
--  Учебная практика ПМ.09. Вариант 7.
--  Автор: Долгов Доминик Романович, группа 405.
--  СУБД: MySQL / MariaDB. Импорт через phpMyAdmin.
-- =====================================================================

DROP DATABASE IF EXISTS weight_tracker;
CREATE DATABASE weight_tracker
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE weight_tracker;

-- ---------------------------------------------------------------------
--  Таблица пользователей
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100)  NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    password_hash VARCHAR(255)  NOT NULL,
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Объекты отслеживания (несколько объектов у одного пользователя)
-- ---------------------------------------------------------------------
CREATE TABLE objects (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT           NOT NULL,
    name          VARCHAR(100)  NOT NULL,
    target_weight DECIMAL(5,2)  NULL,
    unit          ENUM('kg','lb') NOT NULL DEFAULT 'kg',
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_objects_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Измерения веса (набор данных, полученных в разное время)
-- ---------------------------------------------------------------------
CREATE TABLE measurements (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    object_id   INT           NOT NULL,
    weight      DECIMAL(5,2)  NOT NULL,
    measured_at DATE          NOT NULL,
    note        VARCHAR(255)  NULL,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_measurements_object FOREIGN KEY (object_id)
        REFERENCES objects(id) ON DELETE CASCADE,
    INDEX idx_object_date (object_id, measured_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
--  Демонстрационные данные
-- ---------------------------------------------------------------------
-- Пароль для обоих пользователей: demo1234
INSERT INTO users (id, name, email, password_hash) VALUES
(1, 'Долгов Доминик', 'demo@example.com',
 '$2y$10$e0NRzQ4Zt0kQ0mO6dT3m.eX1Gh0m5n9v6h3v0m2k1s4f7g8h9j0k1');

INSERT INTO objects (id, user_id, name, target_weight, unit) VALUES
(1, 1, 'Доминик',  70.00, 'kg'),
(2, 1, 'Кот Барсик', 5.00, 'kg');

INSERT INTO measurements (object_id, weight, measured_at, note) VALUES
(1, 74.20, '2025-11-17', 'Начало ведения дневника'),
(1, 73.80, '2025-11-24', ''),
(1, 73.10, '2025-12-01', 'Снизил углеводы'),
(1, 72.60, '2025-12-08', ''),
(1, 72.00, '2025-12-15', 'Плановое взвешивание'),
(2, 5.30, '2025-11-20', 'Взвешивание у ветеринара'),
(2, 5.10, '2025-12-05', ''),
(2, 4.95, '2025-12-15', '');
