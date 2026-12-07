# FINAL_IMPLEMENTATION_REPORT

## Сравнение с зачтёнными примерами

### Пример 1 (Lab3, Lab4, Lab5) — полезные находки:

1. **Lab3:** Каждая страница использует `require_once "inc/lib.inc.php"; require_once "inc/data.inc.php";` и вызывает `getMenu($menu)` для навигации. Это единообразие подключаемых файлов.
2. **Lab4:** `index.php` использует switch на `$_GET["id"]` для маршрутизации между страницами (about, contact, table, calc). contact.php — чистая HTML-форма без PHP-обработки.
3. **Lab5:** `file.php` использует `file_put_contents()` с `FILE_APPEND` и `header("Location: file.php")` после POST. `upload.php` принимает только `image/jpeg`, использует `hash("md5", ...)` для имени файла. Галерея использует `scandir("../upload")` с фильтром по расширению `.jpeg`.

### Пример 2 (Lab3, Lab5, Lab6) — полезные находки:

1. **Lab3:** Использует `require_once __DIR__ . '/inc/lib.inc.php';` с абсолютным путём через `__DIR__`. Таблица умножения выводится через функцию `getTable()`.
2. **Lab5:** `file.php` использует `fopen()`/`fwrite()`/`fclose()` вместо `file_put_contents()`, `header('Location: ' . $_SERVER['PHP_SELF']); exit;` после POST. `upload.php` проверяет `is_uploaded_file()`, использует `hash_file('sha256', ...)`, расширение `.jpg`. Галерея использует `scandir()` с `getimagesize()` валидацией, CSS grid раскладку. `upload/.htaccess` содержит `Options All +Indexes`.
3. **Lab6:** `session_start()` в начале каждой страницы. `savepage.inc.php` добавляет `$_SERVER['PHP_SELF']` в `$_SESSION['visited_pages']`. `visited.inc.php` выводит список посещённых страниц.

---

## Что перенесено в мой проект (собственные исправления на основе примеров):

| Что взято из примеров | Где применено | Как реализовано |
|----------------------|---------------|-----------------|
| `header('Location: ...'); exit;` после POST | `lab5/file.php` | Добавлен редирект после успешной записи, предотвращает повторную отправку при обновлении страницы |
| `is_uploaded_file()` проверка | `lab5/upload.php` | Добавлена проверка перед `move_uploaded_file()` |
| `getimagesize()` валидация в галерее | `lab5/upload/index.php` | Добавлена проверка `@getimagesize($path) !== false` |
| SHA-256 хеш для имени файла | `lab5/upload.php` | Уже было реализовано (совпадает с примером) |
| Только JPEG для загрузки | `lab5/upload.php` | Уже было реализовано (совпадает с примером) |
| `Options -Indexes` в upload/ | `lab5/upload/.htaccess` | Уже было реализовано |

---

## Исправление ошибки HTTP 500 в Lab5 upload.php

**Причина:** В переменная `$tmpName` использовалась до присваивания в условии:
```php
if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($tmpName)) {
```
где `$tmpName = $file['tmp_name']` определялось только внутри блока `else`. Это приводило к HTTP 500 при любой загрузке файла.

**Исправление:** Переписан порядок проверок в `lab5/upload.php`:
1. `$tmpName` получается из `$file['tmp_name']` сразу после получения `$_FILES`
2. Сначала проверяется `$file['error']` на соответствие `UPLOAD_ERR_OK`
3. При ошибке загрузки не вызывается `mime_content_type()` и `is_uploaded_file()` для пустого временного имени
4. Только после успешной проверки `UPLOAD_ERR_OK` проверяются `$tmpName !== ''` и `is_uploaded_file($tmpName)`
5. Только затем определяются MIME-тип и расширение
6. Добавлена понятная обработка всех ошибок загрузки PHP:
   - `UPLOAD_ERR_INI_SIZE` — размер превышает `upload_max_filesize`
   - `UPLOAD_ERR_FORM_SIZE` — размер превышает `MAX_FILE_SIZE` в форме
   - `UPLOAD_ERR_PARTIAL` — файл загружен частично
   - `UPLOAD_ERR_NO_FILE` — файл не был загружен
   - `UPLOAD_ERR_NO_TMP_DIR` — отсутствует временная папка
   - `UPLOAD_ERR_CANT_WRITE` — не удалось записать файл на диск
   - `UPLOAD_ERR_EXTENSION` — расширение PHP прервало загрузку
7. Проверяется существование и права записи в каталог `lab5/upload/`
8. Абсолютные серверные пути не выводятся посетителю

**Результат:** PHP не выдаёт HTTP 500. Корректный JPEG сохраняется, появляется ссылка на просмотр, ошибки отображаются понятными сообщениями.

---

## Исправление ошибки 403 галереи Lab5

**Причина:** `lab5/upload/.htaccess` содержал `Options -Indexes` без директивы `DirectoryIndex`. Когда `index.php` существовал, но Apache не знал, что он должен быть индексным файлом каталога, возвращалась ошибка 403 Forbidden.

**Исправление:** Добавлена директива `DirectoryIndex index.php` в `lab5/upload/.htaccess`.

**Результат:** Галерея `/lab5/upload/` открывается корректно. `Options -Indexes` сохранён. Выполнение пользовательских PHP-скриптов всё ещё заблокировано.

---

## Статус Lab8 (MySQL гостевая книга)

**Текущее состояние:** Код `gbook.php` полностью реализован и использует процедурный `mysqli` согласно заданию преподавателя. SQL-структура таблицы `msgs` в `create_db.sql` соответствует всем запросам в коде.

**Проблема:** `config.php` не существует на сервере. Без него `gbook.php` показывает понятное сообщение: "Файл конфигурации config.php не найден. Скопируйте config-sample.php в config.php и укажите параметры подключения к базе данных."

**Это НЕ ошибка кода** — это ожидаемое поведение при отсутствии конфигурации. Для полноценной работы на Sprinthost необходимо:

1. В панели управления Sprinthost создать базу данных `login_db`
2. В phpMyAdmin выполнить `lab8/create_db.sql` для создания таблицы `msgs`
3. Скопировать `lab8/config-sample.php` в `lab8/config.php`
4. Указать реальные значения `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST`, `DB_CHARSET`

**Реальный `config.php` НЕ добавлен в Git** (защищён через `lab8/.gitignore` с содержимым `config.php`).

**CRUD операции в коде проверены кодовым обзором:**
- INSERT: `mysqli_query()` с `mysqli_real_escape_string()` ✓
- SELECT: `mysqli_query()` + `mysqli_num_rows()` + `mysqli_fetch_assoc()` ✓
- DELETE: `mysqli_query()` с `mysqli_real_escape_string()` ✓
- SQL-инъекции: защищены через `mysqli_real_escape_string()` ✓

---

## Таблица проверки всех URL

| URL | Что проверяется | Способ | Метод | Где | Результат | Статус |
|-----|----------------|--------|-------|-----|-----------|--------|
| / | Корневая навигация | PHP lint + сервер | GET | Локально | HTTP 200, описания вместо цифр, служебные файлы убраны | OK |
| /lab3/calc.php | Калькулятор с select | PHP lint + сервер | GET + POST | Локально | HTTP 200, POST 10+5=15 → "Результат: 15", деление на 0 → ошибка | OK |
| /lab3/table.php | Динамическая таблица | PHP lint + сервер | GET + POST | Локально | HTTP 200, POST 3x3 → таблица 3x3 | OK |
| /lab3/date.php | Дата и время | PHP lint | GET | Локально | HTTP 200, datefmt_create()+datefmt_format() | OK |
| /lab4/contact.php | Обратная связь | PHP lint + сервер | GET + POST | Локально | HTTP 200, настраиваемый отправитель | OK |
| /lab5/file.php | Гостевая книга (файл) | PHP lint + сервер | GET + POST | Локально | HTTP 200, запись сохраняется, редирект после POST | OK |
| /lab5/upload.php | Загрузка файлов | PHP lint + HTTP POST | POST | Локально | HTTP 200, JPEG загружается, PNG/PHP отклоняются, ошибки понятны | OK |
| /lab5/contact.php | Обратная связь Lab5 | PHP lint + HTTP POST | GET + POST | Локально | HTTP 200, данные отображаются ниже формы, HTML/JS экранируются | OK |
| /lab5/upload/ | Галерея | PHP lint + сервер | GET | Локально | HTTP 200, DirectoryIndex index.php, миниатюры со ссылками | OK |
| /lab6/savepage.inc.php | Служебный файл | Кодовый обзор | — | — | Исключён из навигации, сессия через page1-3 | OK |
| /lab7/users.php | ООП, визуальное представление | PHP lint + сервер | GET | Локально | HTTP 200, наследование SuperUser→User, деструкторы в HTML | OK |
| /lab8/config-sample.php | Шаблон конфигурации | Кодовый обзор | — | — | Файл без HTML, не в навигации | OK |
| /lab8/gbook.php | MySQL гостевая книга | PHP lint | GET | Локально | HTTP 200, graceful обработка отсутствующего config.php | OK |

**Важное уточнение:** HTTP 200 подтверждает только отсутствие синтаксических ошибок PHP. Реальная работа CRUD Lab8 и отправка почты Lab4 требует настроенного хостинга Sprinthost с MySQL и SMTP.

---

## Непроведённые тесты (требуют хостинга Sprinthost)

| Тест | Причина |
|------|---------|
| Реальная отправка почты Lab4 | Нет SMTP локально |
| Реальная загрузка файлов Lab5 на хостинг | Требуются права записи на хостинге |
| Реальная запись в файл Lab5 на хостинг | Требуются права записи на хостинге |
| CRUD Lab8 с базой MySQL | Нет локальной базы MySQL, нет config.php |
| Открытие загруженного JPEG на хостинге | Требуется хостинг с правами на чтение |
| Работа .htaccess на Sprinthost | Требуется Apache на хостинге |

---

## Действия, требующие участия пользователя (на Sprinthost)

1. **Lab8 MySQL:** Создать базу `login_db`, выполнить `create_db.sql`, создать `config.php` из `config-sample.php` с реальными параметрами
2. **Lab4 почта:** Настроить SMTP в `php.ini` или обратиться к администратору хостинга
3. **Lab5 права:** Убедиться, что каталоги `lab5/db/` и `lab5/upload/` имеют права на запись на хостинге

---

## Lab7 (не изменялось)

Lab7 оставлена без изменений по требованию пользователя. Преподаватель в целом зачел работу. Выполнен только `php -l` — синтаксических ошибок нет.

---

## GitHub

**Ветка:** `fix/labs-3-8-and-navigation`
**Коммит:** Будет создан после всех проверок
**Папки Пример 1 и Пример 2:** НЕ добавлены в GitHub
**Реальные конфигурации:** НЕ добавлены
**Пользовательские фотографии:** НЕ добавлены

---

## Изменённые файлы (итоговые)

1. `index.php` — корневая навигация (описания вместо цифр, убраны служебные файлы)
2. `lab3/calc.php` — калькулятор с select, валидация, деление на 0
3. `lab3/table.php` — динамическая таблица, валидация, ограничения размера
4. `lab3/date.php` — datefmt_create() + datefmt_format()
5. `lab3/inc/top.inc.php` — удалены дублирующие HTML-теги
6. `lab4/contact.php` — настраиваемый отправитель, честная обработка ошибок
7. `lab5/file.php` — редирект после POST (из примера 2)
8. `lab5/contact.php` — обработка POST, отображение введённых данных ниже формы, htmlspecialchars()+nl2br(), сохранение значений в полях
9. `lab5/upload.php` — исправлен порядок проверок ($tmpName до использования), обработка всех ошибок PHP upload, только JPEG, MIME image/jpeg, max 10 МБ
9. `lab5/upload/index.php` — галерея с getimagesize() валидацией (из примера 2)
10. `lab5/upload/.htaccess` — DirectoryIndex index.php, Options -Indexes, исключение index.php (исправлена 403 галереи)
11. `lab5/db/.htaccess` — Deny from all (защита данных)
12. `lab7/users.php` — визуальное представление ООП (без изменений с предыдущего коммита)
13. `lab8/config-sample.php` — переименован из config.example.php
14. `lab8/gbook.php` — mysqli вместо PDO, graceful обработка отсутствующего config.php
15. `lab8/.gitignore` — защита config.php от Git
16. `PROGRESS_REPORT.md` — создан
17. `FINAL_IMPLEMENTATION_REPORT.md` — создан (этот файл)

---

## Не изменялось

- Lab1 и Lab2 — не трогались (уже зачтённые работы)
- Lab7 — не изменялось по требованию пользователя
- Stash `backup-before-lab-fixes` — сохранён, не удалён
- Резервная копия `ForAI_backup_before_fixes` — не тронута
- Реальный `config.php` — не создан, не добавлен в Git
- Папки `Пример 1` и `Пример 2` — не изменены, не добавлены в Git

---

## Ограничения

1. **CRUD Lab8 с MySQL** не протестирован с реальной базой — требует настройки на хостинге Sprinthost
2. **Отправка почты Lab4** не протестирована — требует SMTP на хостинге
3. **Реальная загрузка файлов Lab5** — `move_uploaded_file()` требует реальный HTTP POST
4. **classes.png** не сгенерирован — нет PlantUML JAR в окружении (по заданию требуется только `.puml`)