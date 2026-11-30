# PHP — 8 лабораторных работ

Репозиторий содержит восемь выполненных лабораторных работ по языку программирования PHP (источник заданий: https://fedyaevys.ru/php/index.html).

## Структура репозитория

```
php/
├── Lab1/  — Знакомство с PHP
├── Lab2/  — Циклы и пользовательские функции
├── Lab3/  — Встроенные функции + макет сайта (site.zip)
├── Lab4/  — Обработка форм
├── Lab5/  — Работа с файлами. Загрузка файлов на сервер
├── Lab6/  — Работа с протоколом HTTP: cookie, заголовки, сессии
├── Lab7/  — Объектно-ориентированное программирование
├── Lab8/  — Использование сервера баз данных MySQL в приложениях PHP
├── README.md
├── SECOND_AUDIT.md
└── .gitignore
```

## Содержание лабораторных

### Lab1 — Знакомство с PHP
`phpinfo.php`, `vars.php` (переменные и типы), `if.php` (if-elseif-else), `switch.php` (switch), `match.php` (match), `array.php` (массивы), `constant.php` (константы), `index.php` (главная со ссылками), `.htaccess`.

### Lab2 — Циклы и пользовательские функции
`for.php` (нечётные числа), `while.php` (посимвольный вывод), `table.php` (таблица умножения), `menu.php` (меню из массива), `gettable.php` (функция getTable), `getmenu.php` (функция getMenu). Дополнительно: анонимная функция `swap` (передача по ссылке), пользовательская функция `map`, стрелочная функция возведения в квадрат. Строгая типизация и PHPDoc.

### Lab3 — Встроенные функции
`strings.php` (строковые функции), `date.php` (time(), mktime(), getdate()), `constants.php` (все константы PHP), `functions.php` (функции загруженных модулей). Макет сайта на основе `site.zip`: `index.php`, `about.php`, `contact.php`, `calc.php`, `table.php`, `style.css`, `logo.png`, каталог `inc/` с подключаемыми файлами (`lib.inc.php`, `data.inc.php`, `top.inc.php`, `menu.inc.php`, `bottom.inc.php`, `index.inc.php`).

### Lab4 — Обработка форм
`index.php` с динамической навигацией через GET-параметр `id`, `data.inc.php`, `about.php`, `contact.php`, `calc.php` (онлайн-калькулятор с валидацией), `table.php` (таблица умножения через POST, сохранение значений в форме). Проверка входных данных, безопасный вывод (`htmlspecialchars`).

### Lab5 — Работа с файлами. Загрузка файлов
`file.php` (гостевая книга, хранение в `db/guestbook.txt`), `upload.php` (загрузка файлов с проверкой расширения, MIME-типа, размера, защитой от PHP-файлов, переименованием по SHA-256), `contact.php` (форма обратной связи), `upload/index.php` (галерея изображений). Каталоги `db/` и `upload/` с `.htaccess`.

### Lab6 — Cookie, заголовки HTTP, сессии
`cookie.php` (счётчик посещений, время последнего визита через cookie), `page1.php`/`page2.php`/`page3.php` (история посещений через сессии), `savepage.inc.php`, `visited.inc.php`, `menu.inc.php`, `.htaccess` (настройки сессий).

### Lab7 — ООП
`src/Classes/User.php` (публичные `name`/`login`, приватный `password`, конструктор с продвижением параметров, деструктор, `showInfo()`), `src/Classes/SuperUser.php` (наследует `User`, свойство `role`, переопределённые конструктор и `showInfo()`), `users.php` (три объекта `User`, один `SuperUser`, автозагрузка через `spl_autoload_register()`, пространство имён `App\Classes`), `classes.puml` (диаграмма классов PlantUML).

### Lab8 — MySQL гостевая книга
`gbook.php` (гостевая книга на PDO с подготовленными запросами: добавление, выборка, удаление), `config.example.php` (пример настроек), `create_db.sql` (скрипт создания БД `login_db` и таблицы `msgs`), `.gitignore` (исключает `config.php`). Реальные пароли не хранятся в репозитории.

## Требования

- PHP 8.x (проверено на PHP 8.5.12)
- Веб-сервер с поддержкой PHP (Apache, Nginx или встроенный сервер `php -S`)
- Для Lab8: сервер MySQL, расширение PHP `pdo_mysql`
- Расширения PHP: `fileinfo` (MIME-типы), `intl` (форматирование даты), `mbstring` (многобайтовые строки)

## Инструкция по запуску

1. Скопируйте содержимое репозитория в корень веб-сервера.
2. Убедитесь, что подключён PHP 8.x.
3. Откройте в браузере главную страницу нужной лабораторной, например:
   - `http://localhost/Lab1/index.php`
   - `http://localhost/Lab7/users.php`
   - `http://localhost/Lab8/gbook.php`
4. Либо запустите встроенный сервер PHP из папки лабораторной:
   ```
   php -S localhost:8000
   ```
   Затем перейдите по `http://localhost:8000/`.

## Настройка MySQL для Lab8

1. Разверните сервер MySQL и создайте базу данных `login_db`.
2. Выполните скрипт `Lab8/create_db.sql` (создаёт таблицу `msgs` со столбцами `id`, `name`, `email`, `msg`).
3. Скопируйте `Lab8/config.example.php` в `Lab8/config.php` и укажите реальные параметры подключения (`DB_USER`, `DB_PASSWORD`, `DB_HOST`, `DB_NAME`).
4. Файл `config.php` добавлен в `.gitignore` и не должен попадать в репозиторий. Реальные пароли не хранятся в коде.

## Проверка качества

Все PHP-файлы проверены через `php -l` (синтаксис) и протестированы через локальный HTTP-сервер (`php -S`) с помощью curl/Invoke-WebRequest. Подробные результаты тестирования см. в `SECOND_AUDIT.md`.

## Безопасность

- Пользовательские данные экранируются через `htmlspecialchars()` перед выводом.
- SQL-запросы выполняются через подготовленные выражения PDO (Lab8).
- Входящие данные фильтруются (`trim`, `strip_tags`, `filter_var`, `filter_input`).
- Загрузка исполняемых PHP-файлов запрещена (Lab5).
- `config.php` исключён из репозитория через `.gitignore`.
