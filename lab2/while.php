<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Цикл while</title>
</head>
<body>
	<h1>Цикл while</h1>
	<?php
	/*
	ЗАДАНИЕ
	- Создайте переменную $var и присвойте ей строковое значение 'ПРИВЕТ'
	- Используя цикл while выведите значение переменной $var в столбик так,
	  чтобы на выходе в браузере получилось:
	  П
	  Р
	  И
	  В
	  Е
	  Т
	*/
	$var = 'ПРИВЕТ';
	$len = mb_strlen($var);
	$pos = 0;
	while ($pos < $len) {
		echo htmlspecialchars(mb_substr($var, $pos, 1)) . '<br>';
		$pos++;
	}
	?> 
</body>
</html>
