<?php
declare(strict_types=1);

/*
Загрузка файла на сервер с проверкой расширения, MIME-типа, размера и защитой от PHP-файлов.
*/

const UPLOAD_DIR = __DIR__ . '/upload';
const MAX_FILE_SIZE = 10485760; // 10 МБ
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
	$file = $_FILES['fupload'];

	if ($file['error'] !== UPLOAD_ERR_OK) {
		$message = 'Ошибка загрузки файла (код ошибки: ' . htmlspecialchars((string) $file['error']) . ').';
		$messageType = 'error';
	} else {
		$originalName = $file['name'];
		$tmpName = $file['tmp_name'];
		$size = $file['size'];

		$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
		$mime = mime_content_type($tmpName);

		$errors = [];

		if (!in_array($ext, $allowedExtensions, true)) {
			$errors[] = 'Недопустимое расширение файла.';
		}
		if (!in_array($mime, $allowedMimes, true)) {
			$errors[] = 'Недопустимый MIME-тип файла: ' . htmlspecialchars($mime);
		}
		if ($size > MAX_FILE_SIZE) {
			$errors[] = 'Файл слишком велик (максимум 10 МБ).';
		}
		if (in_array($ext, ['php', 'phtml', 'php3', 'php4', 'php5', 'phar'], true)) {
			$errors[] = 'Загрузка исполняемых PHP-файлов запрещена.';
		}

		if (empty($errors)) {
			$hash = hash_file('sha256', $tmpName);
			$newName = $hash . '.' . $ext;
			$dest = UPLOAD_DIR . DIRECTORY_SEPARATOR . $newName;

			if (move_uploaded_file($tmpName, $dest)) {
				$message = 'Файл загружен как ' . htmlspecialchars($newName);
				$messageType = 'ok';
			} else {
				$message = 'Не удалось переместить загруженный файл.';
				$messageType = 'error';
			}
		} else {
			$message = implode('<br>', array_map('htmlspecialchars', $errors));
			$messageType = 'error';
		}
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
	<style>
		body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: auto; }
		h1 { text-align: center; }
		form { border: 1px solid #ddd; padding: 20px; border-radius: 6px; background: #fafafa; }
		label { display: block; margin-top: 10px; font-weight: bold; }
		input[type="submit"] { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
		.msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
		.msg.ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
		.msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
		details { margin-top: 20px; background: #f0f0f0; padding: 10px; border-radius: 4px; }
	</style>
</head>
<body>
	<h1>Загрузка файла на сервер</h1>

	<?php if ($message !== ''): ?>
		<div class="msg <?= $messageType ?>"><?= $message ?></div>
	<?php endif; ?>

	<form enctype="multipart/form-data" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
		<p>
			<input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_FILE_SIZE ?>">
			<input type="file" name="fupload"><br>
			<button type="submit">Загрузить</button>
		</p>
	</form>

	<details>
		<summary>Требования к файлу</summary>
		<ul>
			<li>Разрешенные расширения: jpg, jpeg, png, gif, webp.</li>
			<li>Допустимые MIME-типы: image/jpeg, image/png, image/gif, image/webp.</li>
			<li>Максимальный размер: 10 МБ.</li>
			<li>Загрузка исполняемых PHP-файлов запрещена.</li>
			<li>Имя файла переопределяется на SHA-256 хеш с сохранением расширения.</li>
		</ul>
	</details>
</body>
</html>
