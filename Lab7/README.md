# Лабораторная работа №7 — Объектно-ориентированное программирование

## Структура

```
Lab7/
├── users.php
├── README.md
├── classes.puml
└── src/
    └── Classes/
        ├── User.php
        └── SuperUser.php
```

## Классы

### `App\Classes\User` (src/Classes/User.php)

- Публичные свойства `name` и `login` (тип `string`).
- Приватное свойство `password` (тип `string`).
- Конструктор с продвижением параметров до свойств.
- Метод `showInfo(): void` — выводит имя, логин и замаскированный пароль.
- Деструктор `__destruct(): void` — выводит `Пользователь [логин] удален.`.

### `App\Classes\SuperUser` (src/Classes/SuperUser.php)

- Наследуется от `User`.
- Свойство `role` (тип `string`).
- Конструктор принимает четвёртым параметром `role`, вызывает родительский конструктор с первыми тремя параметрами.
- Переопределённый метод `showInfo(): void` — дополнительно выводит роль.

## Пространство имён и автозагрузка

- Оба класса находятся в пространстве имён `App\Classes`.
- В `users.php` классы импортируются через `use App\Classes\User;` и `use App\Classes\SuperUser;`.
- Реализована автозагрузка через `spl_autoload_register()`, команды `require`/`require_once` удалены.

## Объекты

В `users.php` создано три объекта `User` и один объект `SuperUser`, для каждого вызван метод `showInfo()`.

## Запуск

Разместите папку `Lab7` на веб-сервере с PHP 8.x и откройте:

```
http://localhost/lab7/users.php
```

Или запустите встроенный сервер из папки `Lab7`:

```
php -S localhost:8000
```

Затем перейдите на `http://localhost:8000/users.php`.

## Диаграмма классов UML

Диаграмма представлена в файле [classes.puml](classes.puml) (PlantUML).

Для визуализации:
- Установите расширение PlantUML в VS Code, или
- Используйте сервер PlantUML: https://www.plantuml.com/plantuml/, или
- Сгенерируйте PNG локально: `java -jar plantuml.jar classes.puml`

> Инструмент генерации PNG в текущей среде не используется, оставлен корректный .puml-файл.
