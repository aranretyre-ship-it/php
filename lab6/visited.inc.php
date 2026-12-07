<?php
declare(strict_types=1);

/*
visited.inc.php — вывод информации о посещённых страницах.
*/

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

if (!isset($_SESSION['visited_pages'])) {
	$_SESSION['visited_pages'] = [];
}

$visited = $_SESSION['visited_pages'];
?>
<h3>Список посещённых страниц</h3>
<?php if (empty($visited)): ?>
	<p>Страницы пока не посещались.</p>
<?php else: ?>
	<ol>
		<?php foreach ($visited as $index => $page): ?>
			<li><?= htmlspecialchars((string) ($index + 1)) . '. ' . htmlspecialchars($page) ?></li>
		<?php endforeach; ?>
	</ol>
<?php endif; ?>
