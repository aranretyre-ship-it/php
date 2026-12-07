<?php
declare(strict_types=1);

/*
Гостевая книга. Данные хранятся в текстовом файле db/guestbook.txt,
одна строка — один пользователь.
*/

const GUESTBOOK_FILE = __DIR__ . '/db/guestbook.txt';

$message = '';
$messageType = '';

$dir = __DIR__ . '/db';
if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
}

// Запись записи в файл при отправке формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim(strip_tags($_POST['fname'] ?? ''));
    $lname = trim(strip_tags($_POST['lname'] ?? ''));

    if ($fname !== '' && $lname !== '') {
        $date = date('Y-m-d H:i:s');
        $line = $date . ' | ' . htmlspecialchars($fname) . ' ' . htmlspecialchars($lname) . PHP_EOL;

        if (is_writable($dir) || @touch(GUESTBOOK_FILE)) {
            $file = fopen(GUESTBOOK_FILE, 'a');
            if ($file !== false) {
                fwrite($file, $line);
                fclose($file);
                header('Location: ' . htmlspecialchars($_SERVER['PHP_SELF']));
                exit;
            } else {
                $message = 'Ошибка открытия файла для записи.';
                $messageType = 'error';
            }
        } else {
            $message = 'Нет прав на запись в каталог с данными.';
            $messageType = 'error';
        }
    } else {
        $message = 'Заполните оба поля.';
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
	<style>
		body { font-family: Arial, sans-serif; padding: 20px; max-width: 700px; margin: auto; }
		h1 { text-align: center; }
		form { margin-bottom: 30px; border: 1px solid #ddd; padding: 20px; border-radius: 6px; background: #fafafa; }
		label { display: block; margin-top: 10px; font-weight: bold; }
		input[type="text"] { width: 100%; padding: 6px; box-sizing: border-box; margin-top: 4px; }
		input[type="submit"] { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
		.msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
		.msg.ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
		.msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
		ul { list-style: none; padding: 0; }
		li { border-bottom: 1px solid #eee; padding: 10px 0; }
		li:last-child { border-bottom: none; }
	</style>
</head>
<body>
	<h1>Гостевая книга</h1>

	<?php if ($message !== ''): ?>
		<div class="msg <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
	<?php endif; ?>

	<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
		<label>Имя: <input type="text" name="fname" required></label>
		<label>Фамилия: <input type="text" name="lname" required></label>
		<br>
		<input type="submit" value="Отправить!">
	</form>

	<?php
	if (file_exists(GUESTBOOK_FILE)) {
		$lines = file(GUESTBOOK_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		echo '<h2>Записи (' . htmlspecialchars((string) count($lines)) . ')</h2>';
		echo '<ul>';
		foreach ($lines as $index => $line) {
			echo '<li>#' . htmlspecialchars((string) ($index + 1)) . ' ' . htmlspecialchars($line) . '</li>';
		}
		echo '</ul>';
		echo '<p>Размер файла: ' . htmlspecialchars((string) filesize(GUESTBOOK_FILE)) . ' байт.</p>';
	} else {
		echo '<p>Записей пока нет.</p>';
	}
	?>
</body>
</html>