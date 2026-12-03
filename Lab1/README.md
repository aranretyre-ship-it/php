# Лабораторная работа №1 — Знакомство с PHP

## Содержание

- [phpinfo.php](phpinfo.php) — информация о настройках PHP и веб-сервера
- [vars.php](vars.php) — работа с переменными и типами данных
- [if.php](if.php) — конструкции if-elseif-else
- [switch.php](switch.php) — конструкция switch
- [match.php](match.php) — конструкция match
- [array.php](array.php) — работа с массивами
- [constant.php](constant.php) — работа с константами
- [index.php](index.php) — главная страница со ссылками на все скрипты

## Запуск

Разместите содержимое папки `Lab1` в корне веб-сервера (например, в каталог `public_html/lab1`).

Убедитесь, что подключён PHP 8.x. Откройте в браузере:

```
http://localhost/lab1/index.php
```

или запустите встроенный сервер PHP из папки `Lab1`:

```
php -S localhost:8000
```

Затем перейдите по адресу `http://localhost:8000/`.

## Файл .htaccess

Файл `.htaccess` содержит настройки Apache (индексная страница, кодировка UTF-8, вывод ошибок). Он актуален для Apache. При использовании встроенного сервера `php -S` файл `.htaccess` не применяется.

