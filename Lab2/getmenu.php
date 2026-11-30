<?php
declare(strict_types=1);

/**
 * Отрисовывает навигационное меню.
 *
 * @param array $menu Массив структуры меню с ключами 'link' и 'href'.
 * @param bool $vertical Вертикальное отображение (true) или горизонтальное (false).
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
    $class = $vertical ? 'menu' : 'menu horizontal';
    echo '<ul class="' . htmlspecialchars($class) . '">';
    foreach ($menu as $item) {
        $link = htmlspecialchars($item['link']);
        $href = htmlspecialchars($item['href']);
        echo "<li><a href='$href'>$link</a></li>";
    }
    echo '</ul>';
}

$leftMenu = [
	['link' => 'Домой', 'href' => 'index.php'],
	['link' => 'О нас', 'href' => 'about.php'],
	['link' => 'Контакты', 'href' => 'contact.php'],
	['link' => 'Таблица умножения', 'href' => 'table.php'],
	['link' => 'Калькулятор', 'href' => 'calc.php'],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Меню</title>
	<style>
		.menu {
			list-style-type: none;
			margin: 0;
			padding: 0;
		}

		.horizontal li {
			display: inline;
			padding: 5px
		}
	</style>
</head>
<body>
	<h1>Меню</h1>
	<?php
	/*
	ЗАДАНИЕ 3
	- Отрисуйте вертикальное меню вызывая функцию getMenu() с одним параметром
	*/
	echo '<h3>Вертикальное меню:</h3>';
	getMenu($leftMenu);

	/*
	ЗАДАНИЕ 4
	- Отрисуйте горизонтальное меню вызывая функцию getMenu() со вторым параметром равным false
	*/
	echo '<h3>Горизонтальное меню:</h3>';
	getMenu($leftMenu, false);
	?> 
</body>
</html>
