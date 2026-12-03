<?php
declare(strict_types=1);

$leftMenu = [
	['link' => 'Домой', 'href' => 'index.php'],
	['link' => 'О нас', 'href' => 'index.php?id=about'],
	['link' => 'Контакты', 'href' => 'index.php?id=contact'],
	['link' => 'Таблица умножения', 'href' => 'index.php?id=table'],
	['link' => 'Калькулятор', 'href' => 'index.php?id=calc'],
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
