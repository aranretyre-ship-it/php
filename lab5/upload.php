<?php
declare(strict_types=1);

/*
Загрузка файла на сервер с проверкой расширения, MIME-типа, размера и защитой от PHP-файлов.
Только файлы типа image/jpeg допускаются к загрузке.
*/

const UPLOAD_DIR = __DIR__ . '/upload';
const MAX_FILE_SIZE = 10485760; // 10 МБ

$uploadErrors = [
    UPLOAD_ERR_INI_SIZE => 'Размер файла превышает значение upload_max_filesize в php.ini.',
    UPLOAD_ERR_FORM_SIZE => 'Размер файла превышает значение MAX_FILE_SIZE в форме.',
    UPLOAD_ERR_PARTIAL => 'Файл загружен только частично.',
    UPLOAD_ERR_NO_FILE => 'Файл не был загружен.',
    UPLOAD_ERR_NO_TMP_DIR => 'Отсутствует временная папка.',
    UPLOAD_ERR_CANT_WRITE => 'Не удалось записать файл на диск.',
    UPLOAD_ERR_EXTENSION => 'Расширение PHP прервало загрузку файла.',
];

$message = '';
$messageType = '';
$fileInfo = null;
$uploaded = false;
$storedName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
    $file = $_FILES['fupload'];

    $errorCode = (int) $file['error'];
    $originalName = $file['name'];
    $size = $file['size'];
    $tmpName = $file['tmp_name'];

    // Сначала проверяем код ошибки загрузки
    if ($errorCode !== UPLOAD_ERR_OK) {
        $message = isset($uploadErrors[$errorCode])
            ? $uploadErrors[$errorCode]
            : 'Неизвестная ошибка загрузки файла (код: ' . htmlspecialchars((string) $errorCode) . ').';
        $messageType = 'error';
    } elseif ($tmpName === '' || !is_uploaded_file($tmpName)) {
        $message = 'Файл не был загружен на сервер.';
        $messageType = 'error';
    } else {
        // Проверяем каталог загрузок
        if (!is_dir(UPLOAD_DIR)) {
            @mkdir(UPLOAD_DIR, 0755, true);
        }
        if (!is_writable(UPLOAD_DIR)) {
            $message = 'Нет прав на запись в каталог загрузок.';
            $messageType = 'error';
        } else {
            $mime = mime_content_type($tmpName);
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            $errors = [];

            // Разрешаем только JPEG
            if ($ext !== 'jpg' && $ext !== 'jpeg') {
                $errors[] = 'Недопустимое расширение файла. Разрешены только .jpg и .jpeg.';
            }
            if ($mime !== 'image/jpeg') {
                $errors[] = 'Недопустимый MIME-тип файла: ' . htmlspecialchars($mime) . '. Требуется image/jpeg.';
            }
            if ($size > MAX_FILE_SIZE) {
                $errors[] = 'Файл слишком велик (максимум 10 МБ).';
            }
            if (in_array($ext, ['php', 'phtml', 'php3', 'php4', 'php5', 'phar'], true)) {
                $errors[] = 'Загрузка исполняемых PHP-файлов запрещена.';
            }

            if (empty($errors)) {
                $fileInfo = [
                    'name' => $originalName,
                    'size' => $size,
                    'tmp_name' => $tmpName,
                    'type' => $mime,
                    'error' => $errorCode,
                ];

                $hash = hash_file('sha256', $tmpName);
                $storedName = $hash . '.' . $ext;
                $dest = UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedName;

                if (move_uploaded_file($tmpName, $dest)) {
                    $message = 'Файл успешно загружен.';
                    $messageType = 'ok';
                    $uploaded = true;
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
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
	<style>
		body { font-family: Arial, sans-serif; padding: 20px; max-width: 700px; margin: auto; }
		h1 { text-align: center; }
		form { border: 1px solid #ddd; padding: 20px; border-radius: 6px; background: #fafafa; }
		label { display: block; margin-top: 10px; font-weight: bold; }
		input[type="submit"] { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
		.msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
		.msg.ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
		.msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
		.info { background: #e9ecef; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
		.info p { margin: 5px 0; }
		.link { margin-top: 10px; display: inline-block; }
	</style>
</head>
<body>
	<h1>Загрузка файла на сервер</h1>

	<?php if ($message !== ''): ?>
		<div class="msg <?= $messageType ?>"><?= $message ?></div>
	<?php endif; ?>

	<?php if ($fileInfo !== null): ?>
		<div class="info">
			<h3>Информация о файле:</h3>
			<p><strong>Имя:</strong> <?= htmlspecialchars($fileInfo['name']) ?></p>
			<p><strong>Размер:</strong> <?= htmlspecialchars((string) $fileInfo['size']) ?> байт</p>
			<p><strong>Временное имя:</strong> <?= htmlspecialchars(basename($fileInfo['tmp_name'])) ?></p>
			<p><strong>Тип (MIME):</strong> <?= htmlspecialchars($fileInfo['type']) ?></p>
			<p><strong>Код ошибки:</strong> <?= htmlspecialchars((string) $fileInfo['error']) ?></p>
		</div>
	<?php endif; ?>

	<?php if ($uploaded): ?>
		<p><strong>Файл сохранён как:</strong> <?= htmlspecialchars($storedName) ?></p>
		<a href="upload/<?= htmlspecialchars($storedName) ?>" class="link">Открыть загруженный файл</a><br>
		<a href="upload/" class="link">Перейти в галерею изображений</a>
	<?php endif; ?>

	<form enctype="multipart/form-data" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
		<p>
			<input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_FILE_SIZE ?>">
			<label>Выберите файл JPEG:</label><br>
			<input type="file" name="fupload" accept=".jpg,.jpeg"><br>
			<button type="submit">Загрузить</button>
		</p>
	</form>

	<details>
		<summary>Требования к файлу</summary>
		<ul>
			<li>Разрешены только файлы формата JPEG (.jpg, .jpeg).</li>
			<li>MIME-тип должен быть image/jpeg.</li>
			<li>Максимальный размер: 10 МБ.</li>
			<li>Загрузка исполняемых файлов запрещена.</li>
			<li>Имя файла переопределяется на SHA-256 хеш с сохранением расширения.</li>
		</ul>
	</details>
</body>
</html>