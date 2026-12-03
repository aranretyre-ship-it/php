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
    $prefix = 'App\\Classes\\';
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

echo '<h3>Объекты User:</h3>';
$user1->showInfo();
echo '<hr>';
$user2->showInfo();
echo '<hr>';
$user3->showInfo();

// Создаём один объект SuperUser
$superUser = new SuperUser('Админ Админов', 'admin', 'rootpass', 'administrator');

echo '<h3>Объект SuperUser:</h3>';
$superUser->showInfo();
