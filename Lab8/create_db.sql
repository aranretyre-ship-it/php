-- Скрипт создания базы данных и таблицы для гостевой книги (Lab8)
-- Выполните этот скрипт в phpMyAdmin или через консоль MySQL перед запуском приложения.

CREATE DATABASE IF NOT EXISTS `login_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `login_db`;

CREATE TABLE IF NOT EXISTS `msgs` (
    `id` SERIAL PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `msg` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
