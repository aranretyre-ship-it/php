<?php
declare(strict_types=1);

require_once 'data.inc.php';

// Инициализация заголовков страницы
$title = 'Сайт нашей школы';
$header = "$welcome, Гость!";
$id = strtolower(strip_tags(trim($_GET['id'] ?? '')));
switch ($id) {
	case 'about':
		$title = 'О сайте';
		$header = 'О нашем сайте';
		break;
	case 'contact':
		$title = 'Контакты';
		$header = 'Обратная связь';
		break;
	case 'table':
		$title = 'Таблица умножения';
		$header = 'Таблица умножения';
		break;
	case 'calc':
		$title = 'Он-лайн калькулятор';
		$header = 'Калькулятор';
		break;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= $title ?></title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header>
		<!-- Верхняя часть страницы -->
		<img src="logo.png" width="130" height="80" alt="Наш логотип" class="logo">
		<span class="slogan">приходите к нам учиться</span>
		<!-- Верхняя часть страницы -->
	</header>

	<section>
		<!-- Заголовок -->
		<h1><?= $header ?></h1>
		<!-- Заголовок -->
		<!-- Область основного контента -->
		<?php
		switch ($id) {
			case 'about':
				include 'about.php';
				break;
			case 'contact':
				include 'contact.php';
				break;
			case 'table':
				include 'table.php';
				break;
			case 'calc':
				include 'calc.php';
				break;
			default:
				include 'inc/index.inc.php';
		}
		?>
		<!-- Область основного контента -->
	</section>
	<nav>
		<h2>Навигация по сайту</h2>
		<!-- Меню -->
		<ul>
			<?php foreach ($leftMenu as $item): ?>
				<li><a href="<?= htmlspecialchars($item['href']) ?>"><?= htmlspecialchars($item['link']) ?></a></li>
			<?php endforeach; ?>
		</ul>
		<!-- Меню -->
	</nav>
	<footer>
		<!-- Нижняя часть страницы -->
		&copy; Супер Мега Веб-мастер, 2000 &ndash; <?php echo (int) getdate()['year']; ?>
		<!-- Нижняя часть страницы -->
	</footer>
</body>
</html>
