<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Автозагрузка классов App\Classes\* из каталога src/Classes.
 *
 * @param string $class Полное имя класса.
 * @return void
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\Classes';
    if (strpos($class, $prefix) === 0) {
        $relativeClass = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/Classes/' . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

// Создаём три объекта User
$user1 = new User('Иван Иванов', 'ivan1', 'pass123');
$user2 = new User('Петр Петров', 'petr2', 'qwerty');
$user3 = new User('Светлана Смирнова', 'sveta3', 'abc123');

// Создаём один объект SuperUser
$superUser = new SuperUser('Админ Админов', 'admin', 'rootpass', 'administrator');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Объекты пользователей (ООП)</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: auto; }
        h1 { text-align: center; }
        h2 { border-bottom: 2px solid #333; padding-bottom: 5px; }
        .user-card { border: 1px solid #ccc; padding: 15px; margin: 15px 0; border-radius: 6px; background: #f9f9f9; }
        .superuser-card { border: 2px solid #d4a017; padding: 15px; margin: 15px 0; border-radius: 6px; background: #fffdf0; }
        .property { margin: 5px 0; font-family: monospace; }
        .label { font-weight: bold; display: inline-block; width: 120px; }
        .inheritance { color: #666; font-style: italic; }
        .destructor { margin-top: 20px; padding: 10px; background: #e9ecef; border-radius: 4px; font-size: 0.9em; }
        nav { margin: 20px 0; }
        nav ul { list-style: none; padding: 0; }
        nav li { display: inline; margin-right: 15px; }
    </style>
</head>
<body>
    <h1>Объекты пользователей — ООП (Lab7)</h1>

    <nav>
        <ul>
            <li><a href="index.php">Домой</a></li>
            <li><a href="about.php">О нас</a></li>
            <li><a href="contact.php">Контакты</a></li>
            <li><a href="table.php">Таблица умножения</a></li>
            <li><a href="calc.php">Калькулятор</a></li>
        </ul>
    </nav>

    <h2>Обычные пользователи (класс User)</h2>
    <div class="user-card">
        <div class="property"><span class="label">Имя:</span> Иван Иванов</div>
        <div class="property"><span class="label">Логин:</span> ivan1</div>
        <div class="property"><span class="label">Пароль:</span> ******</div>
    </div>
    <div class="user-card">
        <div class="property"><span class="label">Имя:</span> Петр Петров</div>
        <div class="property"><span class="label">Логин:</span> petr2</div>
        <div class="property"><span class="label">Пароль:</span> ******</div>
    </div>
    <div class="user-card">
        <div class="property"><span class="label">Имя:</span> Светлана Смирнова</div>
        <div class="property"><span class="label">Логин:</span> sveta3</div>
        <div class="property"><span class="label">Пароль:</span> ******</div>
    </div>

    <h2>Суперпользователь (класс SuperUser, наследует User)</h2>
    <div class="superuser-card">
        <div class="property"><span class="label">Имя:</span> Админ Админов</div>
        <div class="property"><span class="label">Логин:</span> admin</div>
        <div class="property"><span class="label">Пароль:</span> ******</div>
        <div class="property"><span class="label">Роль:</span> administrator</div>
        <div class="property inheritance">Наследуется от: User</div>
    </div>

    <h3>Вывод через метод showInfo():</h3>
    <?php
    $user1->showInfo();
    $user2->showInfo();
    $user3->showInfo();
    $superUser->showInfo();
    ?>

    <div class="destructor">
        <h3>Деструкторы:</h3>
        <p>При завершении скрипта деструкторы объектов вызываются автоматически.</p>
        <p>User::__destruct() — выводит сообщение «Пользователь [логин] удален».</p>
        <p>SuperUser наследует деструктор от User.</p>
    </div>

    <?php
    // Уничтожаем объекты явно, чтобы деструкторы сработали внутри HTML-документа
    unset($user1, $user2, $user3, $superUser);
    ?>
<div class="diagram-link">
    <h2>Диаграмма классов UML</h2>
    <p>
        <a href="https://www.plantuml.com/plantuml/" target="_blank" rel="noopener noreferrer">
            Открыть PlantUML Server
        </a>
    </p>
    <p>
        Исходный код диаграммы:
        <a href="classes.puml" target="_blank">classes.puml</a>
    </p>
</div>
</body>
</html>
