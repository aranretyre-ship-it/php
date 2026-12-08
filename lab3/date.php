<?php
declare(strict_types=1);

// Текущая дата и время.
$now = time();
$nowInfo = getdate($now);
$hour = (int) $nowInfo['hours'];

// Укажите здесь месяц и день своего рождения.
$birthdayMonth = 5;
$birthdayDay = 15;

// Метка времени дня рождения (год используется только как исходный пример).
$birthday = mktime(0, 0, 0, $birthdayMonth, $birthdayDay, 2000);

// Приветствие в зависимости от текущего часа.
if ($hour >= 0 && $hour < 6) {
    $welcome = 'Доброй ночи';
} elseif ($hour >= 6 && $hour < 12) {
    $welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
    $welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
    $welcome = 'Добрый вечер';
} else {
    $welcome = 'Доброй ночи';
}

// Устанавливаем русскую локаль, если она доступна на сервере.
setlocale(LC_ALL, 'ru_RU.UTF-8', 'ru_RU.utf8', 'ru_RU', 'Russian_Russia.1251');

// Форматируем дату через Intl, если соответствующее расширение включено.
$formattedDate = false;
if (class_exists('IntlDateFormatter') && function_exists('datefmt_create')) {
    $formatter = datefmt_create('ru_RU', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
    if ($formatter !== null && $formatter !== false) {
        $formattedDate = datefmt_format($formatter, $now);
    }
}

// Резервный вариант для хостинга без расширения intl.
if ($formattedDate === false) {
    $months = [
        1 => 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
        'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря',
    ];
    $weekdays = [
        0 => 'воскресенье', 'понедельник', 'вторник', 'среда',
        'четверг', 'пятница', 'суббота',
    ];
    $formattedDate = $nowInfo['mday'] . ' ' . $months[$nowInfo['mon']] . ' '
        . $nowInfo['year'] . ' года, ' . $weekdays[$nowInfo['wday']]
        . ' ' . date('H:i:s', $now);
}

// Находим ближайший следующий день рождения.
$birthdayMonth = (int) date('n', $birthday);
$birthdayDay = (int) date('j', $birthday);
$currentYear = (int) date('Y', $now);
$nextBirthday = mktime(0, 0, 0, $birthdayMonth, $birthdayDay, $currentYear);

if ($nextBirthday <= $now) {
    $nextBirthday = mktime(0, 0, 0, $birthdayMonth, $birthdayDay, $currentYear + 1);
}

$secondsLeft = $nextBirthday - $now;
$days = intdiv($secondsLeft, 86400);
$hoursLeft = intdiv($secondsLeft % 86400, 3600);
$minutes = intdiv($secondsLeft % 3600, 60);
$seconds = $secondsLeft % 60;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Функции даты и времени PHP</title>
</head>
<body>
    <h1>Использование функций даты и времени</h1>
    <p><?= htmlspecialchars($welcome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>Сегодня <?= htmlspecialchars((string) $formattedDate, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>До моего дня рождения осталось:
        <?= $days ?> дн. <?= $hoursLeft ?> ч. <?= $minutes ?> мин. <?= $seconds ?> сек.
    </p>
    <p><a href="index.php">← К заданиям Lab3</a></p>
</body>
</html>
