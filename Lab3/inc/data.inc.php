<?php
declare(strict_types=1);

/*
Значения параметров функций getTable() и getMenu()
*/

$leftMenu = [
	['link' => 'Домой', 'href' => 'index.php'],
	['link' => 'О нас', 'href' => 'about.php'],
	['link' => 'Контакты', 'href' => 'contact.php'],
	['link' => 'Таблица умножения', 'href' => 'table.php'],
	['link' => 'Калькулятор', 'href' => 'calc.php'],
];

$welcomeHour = (int) getdate()['hours'];
if ($welcomeHour >= 0 && $welcomeHour < 6) {
	$welcome = 'Доброй ночи';
} elseif ($welcomeHour >= 6 && $welcomeHour < 12) {
	$welcome = 'Доброе утро';
} elseif ($welcomeHour >= 12 && $welcomeHour < 18) {
	$welcome = 'Добрый день';
} elseif ($welcomeHour >= 18 && $welcomeHour <= 23) {
	$welcome = 'Добрый вечер';
} else {
	$welcome = 'Доброй ночи';
}
