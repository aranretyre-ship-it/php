<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте переменную $day и присвойте ей с помощью функции date('N') номер текущего дня недели.
*/
$day = (int) date('N');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Конструкция match</title>
</head>
<body>
	<h1>Конструкция match</h1>
	<?php
	/*
	ЗАДАНИЕ 3
	- Выполните задание 2 используя управляющую конструкцию match.
	*/
	$result = match (true) {
		$day >= 1 && $day <= 5 => 'Это рабочий день',
		$day === 6 || $day === 7 => 'Это выходной день',
		default => 'Неизвестный день',
	};

	echo $result;
	?>
</body>
</html>
