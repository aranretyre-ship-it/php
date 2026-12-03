<?php
declare(strict_types=1);

/*
savepage.inc.php — сохранение информации о посещённых страницах в сессии.
*/

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['visited_pages'])) {
	$_SESSION['visited_pages'] = [];
}

// Добавляем текущую страницу в конец списка (последовательно)
$_SESSION['visited_pages'][] = $currentPage;
