<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Константы PHP</title>
</head>
<body>
	<h1>Определённые в PHP константы</h1>
	<?php
	/*
	ЗАДАНИЕ 1
	- Создайте скрипт constants.php, который выводит имена и значения всех определённых в PHP констант
	*/
	$constants = get_defined_constants(true);
	$core = $constants['internal'] ?? [];
	ksort($core);

	echo '<table border="1" cellpadding="5" cellspacing="0">';
	echo '<tr><th>Имя константы</th><th>Значение</th></tr>';
	foreach ($core as $name => $value) {
		if (is_array($value) || is_object($value)) {
			$valueStr = 'array/object';
		} else {
			$valueStr = htmlspecialchars((string) $value);
		}
		echo '<tr><td>' . htmlspecialchars($name) . '</td><td>' . $valueStr . '</td></tr>';
	}
	echo '</table>';
	?>
</body>
</html>
