<?php
declare(strict_types=1);

/*
 * Галерея загруженных JPEG-изображений.
 */
$images = [];
$allowedExtensions = ['jpg', 'jpeg'];

if (is_dir(__DIR__)) {
    $files = scandir(__DIR__);
    if ($files !== false) {
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $path = __DIR__ . DIRECTORY_SEPARATOR . $file;
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            if (is_file($path)
                && in_array($extension, $allowedExtensions, true)
                && @getimagesize($path) !== false) {
                $images[] = $file;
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
    <title>Галерея изображений</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .gallery figure { margin: 0; padding: 8px; border: 1px solid #ddd; border-radius: 8px; }
        .gallery img { width: 100%; height: 200px; object-fit: contain; display: block; }
        .gallery figcaption { margin-top: 8px; font-size: 13px; overflow-wrap: anywhere; text-align: center; }
        .empty { text-align: center; color: #777; }
    </style>
</head>
<body>
    <h1>Галерея изображений</h1>

    <?php if ($images === []): ?>
        <p class="empty">Изображений пока нет. Сначала загрузите JPEG-файл.</p>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $image): ?>
                <figure>
                    <a href="<?= rawurlencode($image) ?>" target="_blank" rel="noopener">
                        <img src="<?= rawurlencode($image) ?>" alt="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                    </a>
                    <figcaption><?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p><a href="../upload.php">Вернуться к загрузке файла</a></p>
</body>
</html>
