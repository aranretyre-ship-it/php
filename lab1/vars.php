<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте переменную $name и присвойте ей значение содержащее Ваше имя.
- Создайте переменную $age и присвойте ей значение содержащее Ваш возраст.
*/
$name = 'Андрей';
$age = 20;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Переменные и вывод</title>
</head>
<body>
	<h1>Переменные и вывод</h1>
	<?php
	/*
	ЗАДАНИЕ 2
	- Выведите с помощью echo фразу "Меня зовут: $name".
	- Выведите фразу "Мне $age лет".
	- Выведите информацию о типе переменных $name и $age.
	- Удалите переменные $name и $age.
	- Измените код так, чтобы каждая фраза начиналась с новой строки.
	- Изолируйте код PHP от HTML-разметки.
	*/
	echo 'Меня зовут: ' . htmlspecialchars($name) . '<br>';
	echo 'Мне ' . htmlspecialchars((string) $age) . ' лет<br>';
	echo 'Тип \$name: ' . gettype($name) . '<br>';
	echo 'Тип \$age: ' . gettype($age) . '<br>';

	unset($name, $age);
	?>
</body>
</html>
