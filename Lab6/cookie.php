<?php
declare(strict_types=1);

/*
cookie.php — работа с cookie.
При первом запросе: "Добро пожаловать!".
При повторных: количество посещений и время последнего посещения.
*/

$visits = 1;
$lastVisit = '';

if (isset($_COOKIE['visits'])) {
	$visits = (int) filter_input(INPUT_COOKIE, 'visits', FILTER_VALIDATE_INT) ?? 1;
	if ($visits < 1) {
		$visits = 1;
	}
}
if (isset($_COOKIE['last_visit'])) {
	$lastVisit = trim(htmlspecialchars($_COOKIE['last_visit']));
}

$now = date('d-m-Y H:i:s');
setcookie('visits', (string) ($visits + 1), time() + 86400, '/');
setcookie('last_visit', $now, time() + 86400, '/');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
	<style>
		body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: auto; }
		h1 { text-align: center; }
		.info { background: #f0f0f0; padding: 15px; border-radius: 6px; margin-top: 20px; }
	</style>
</head>
<body>
	<h1>Последний визит</h1>
	<?php
	/*
	Задание 2
	- Выводите информацию о количестве посещений и дате последнего посещения
	*/
	if ($visits === 1 && empty($lastVisit)) {
		echo '<div class="info"><strong>Добро пожаловать!</strong></div>';
	} else {
		echo '<div class="info">';
		echo '<p>Вы зашли на страницу ' . htmlspecialchars((string) $visits) . ' раз</p>';
		echo '<p>Последнее посещение: ' . htmlspecialchars($lastVisit) . '</p>';
		echo '</div>';
	}
	?>
</body>
</html>
