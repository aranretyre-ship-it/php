# Лабораторная работа №8 — Использование сервера баз данных MySQL в приложениях PHP

## Содержание

- [gbook.php](gbook.php) — гостевая книга (добавление, выборка, удаление записей)
- [config.php](config.php) — настройки подключения к MySQL (добавлен в .gitignore)
- [config.example.php](config.example.php) — пример настроек подключения
- [create_db.sql](create_db.sql) — скрипт создания базы данных и таблицы `msgs`
- [.gitignore](.gitignore) — исключает config.php из репозитория
- [README.md](README.md) — этот файл

## Требования

- PHP 8.x с расширением PDO и pdo_mysql.
- Сервер MySQL с базой данных `login_db` и таблицей `msgs`.

## Настройка базы данных

1. Создайте базу данных `login_db`.
2. Выполните скрипт [create_db.sql](create_db.sql) (через phpMyAdmin или консоль MySQL):

```sql
-- создаёт базу login_db и таблицу msgs (id SERIAL, name VARCHAR(100), email VARCHAR(100), msg TEXT)
```

## Настройка подключения

1. Скопируйте [config.example.php](config.example.php) в `config.php`.
2. Укажите реальные значения `DB_USER`, `DB_PASSWORD`, `DB_HOST`, `DB_NAME`.
3. Файл `config.php` добавлен в `.gitignore` и не должен попадать в репозиторий.
4. Реальные пароли и секреты не хранятся в файлах проекта.

## Структура таблицы msgs

| Столбец | Тип | Описание |
|---------|-----|----------|
| id | SERIAL | Идентификатор записи (автоинкремент) |
| name | VARCHAR(100) | Имя автора |
| email | VARCHAR(100) | E-mail автора |
| msg | TEXT | Текст сообщения |
| created_at | TIMESTAMP | Дата создания |

## Функциональность гостевой книги

- Добавление новой записи через форму (POST).
- Выборка всех записей в обратном порядке (новые первые).
- Удаление записи по идентификатору (GET с подтверждением).
- Подготовленные SQL-запросы через PDO (защита от SQL-инъекций).
- Проверка и фильтрация пользовательских данных (trim, filter_input, filter_var).
- Обработка ошибок подключения и выполнения запросов (try/catch, PDO::ERRMODE_EXCEPTION).
- Безопасный вывод (htmlspecialchars).

## Запуск

Разместите папку `Lab8` на веб-сервере с PHP 8.x и подключённым MySQL, затем откройте:

```
http://localhost/lab8/gbook.php
```
