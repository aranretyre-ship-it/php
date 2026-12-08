<?php
declare(strict_types=1);

/*
 * Загрузка JPEG-файлов с проверкой ошибки, размера, расширения,
 * реального MIME-типа и содержимого изображения.
 */
const UPLOAD_DIR = __DIR__ . '/upload';
const MAX_FILE_SIZE = 10485760; // 10 МБ

$uploadErrors = [
    UPLOAD_ERR_INI_SIZE => 'Размер файла превышает upload_max_filesize в настройках PHP.',
    UPLOAD_ERR_FORM_SIZE => 'Размер файла превышает ограничение формы.',
    UPLOAD_ERR_PARTIAL => 'Файл загружен только частично.',
    UPLOAD_ERR_NO_FILE => 'Выберите файл для загрузки.',
    UPLOAD_ERR_NO_TMP_DIR => 'На сервере отсутствует временная папка.',
    UPLOAD_ERR_CANT_WRITE => 'Сервер не смог записать файл на диск.',
    UPLOAD_ERR_EXTENSION => 'Загрузка остановлена расширением PHP.',
];

$message = '';
$messageType = '';
$fileInfo = null;
$uploaded = false;
$storedName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['fupload'])) {
        $message = 'Файл не был получен сервером.';
        $messageType = 'error';
    } else {
        $file = $_FILES['fupload'];
        $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($errorCode !== UPLOAD_ERR_OK) {
            $message = $uploadErrors[$errorCode] ?? 'Неизвестная ошибка загрузки (код ' . $errorCode . ').';
            $messageType = 'error';
        } else {
            $tmpName = (string) ($file['tmp_name'] ?? '');
            $originalName = basename((string) ($file['name'] ?? ''));
            $size = (int) ($file['size'] ?? 0);

            if ($tmpName === '' || !is_uploaded_file($tmpName)) {
                $message = 'Загруженный файл не прошёл проверку сервера.';
                $messageType = 'error';
            } elseif ($size <= 0 || $size > MAX_FILE_SIZE) {
                $message = 'Допустимый размер файла — от 1 байта до 10 МБ.';
                $messageType = 'error';
            } else {
                if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true) && !is_dir(UPLOAD_DIR)) {
                    $message = 'Не удалось создать каталог загрузок.';
                    $messageType = 'error';
                } elseif (!is_writable(UPLOAD_DIR)) {
                    $message = 'Нет прав на запись в каталог upload.';
                    $messageType = 'error';
                } else {
                    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                    $imageInfo = @getimagesize($tmpName);
                    $mime = $imageInfo['mime'] ?? '';

                    if (!in_array($extension, ['jpg', 'jpeg'], true) || $mime !== 'image/jpeg') {
                        $message = 'Разрешены только настоящие изображения JPEG с расширением .jpg или .jpeg.';
                        $messageType = 'error';
                    } else {
                        $hash = hash_file('sha256', $tmpName);
                        if ($hash === false) {
                            $message = 'Не удалось проверить файл.';
                            $messageType = 'error';
                        } else {
                            $storedName = $hash . '.jpg';
                            $destination = UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedName;

                            if (move_uploaded_file($tmpName, $destination)) {
                                $message = 'Файл успешно загружен.';
                                $messageType = 'ok';
                                $uploaded = true;
                                $fileInfo = [
                                    'name' => $originalName,
                                    'size' => $size,
                                    'mime' => $mime,
                                    'error' => $errorCode,
                                ];
                            } else {
                                $message = 'Не удалось сохранить файл. Проверьте права каталога upload.';
                                $messageType = 'error';
                            }
                        }
                    }
                }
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
        input[type="submit"], button { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
        .msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .msg.ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #e9ecef; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .info p { margin: 5px 0; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <h1>Загрузка файла на сервер</h1>

    <?php if ($message !== ''): ?>
        <div class="msg <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($fileInfo !== null): ?>
        <div class="info">
            <h2>Информация о файле</h2>
            <p><strong>Имя:</strong> <?= htmlspecialchars($fileInfo['name'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Размер:</strong> <?= (int) $fileInfo['size'] ?> байт</p>
            <p><strong>Тип MIME:</strong> <?= htmlspecialchars($fileInfo['mime'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Код ошибки:</strong> <?= (int) $fileInfo['error'] ?></p>
        </div>
    <?php endif; ?>

    <?php if ($uploaded): ?>
        <p><strong>Файл сохранён как:</strong> <?= htmlspecialchars($storedName, ENT_QUOTES, 'UTF-8') ?></p>
        <p><a href="upload/<?= rawurlencode($storedName) ?>" target="_blank" rel="noopener">Открыть загруженное изображение</a></p>
        <p><a href="upload/">Перейти в галерею изображений</a></p>
    <?php endif; ?>

    <form enctype="multipart/form-data" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_FILE_SIZE ?>">
        <label for="fupload">Выберите изображение JPEG:</label>
        <input id="fupload" type="file" name="fupload" accept=".jpg,.jpeg,image/jpeg" required>
        <br>
        <button type="submit">Загрузить</button>
    </form>

    <p>Разрешены изображения JPEG размером не более 10 МБ. Имя файла на сервере формируется по SHA-256.</p>
</body>
</html>
