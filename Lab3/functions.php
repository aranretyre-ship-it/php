<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функции загруженных модулей PHP</title>
</head>
<body>
	<h1>Функции загруженных PHP-модулей</h1>
	<?php
	/*
	ЗАДАНИЕ 2
	- Создайте скрипт functions.php, который выводит для каждого загруженного модуля (get_loaded_extensions)
	  имена всех функций (get_extension_funcs). В конце списка выведите общее количество функций.
	*/
	$extensions = get_loaded_extensions();
	$total = 0;

	echo '<table border="1" cellpadding="5" cellspacing="0">';
	echo '<tr><th>Модуль</th><th>Функции</th></tr>';
	foreach ($extensions as $ext) {
		$funcs = get_extension_funcs($ext);
		if ($funcs === false) {
			$funcs = [];
		}
		$count = count($funcs);
		$total += $count;
		echo '<tr>';
		echo '<td>' . htmlspecialchars($ext) . '</td>';
		echo '<td>' . ($count ? htmlspecialchars(implode(', ', $funcs)) : '(нет функций)') . '</td>';
		echo '</tr>';
	}
	echo '</table>';

	echo '<p>Общее количество функций: ' . htmlspecialchars((string) $total) . '</p>';
	?>
</body>
</html>
