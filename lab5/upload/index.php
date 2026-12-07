<?php
declare(strict_types=1);

/*
Галерея изображений из каталога upload.
*/

$dir = __DIR__;
$images = [];
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (is_dir($dir)) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $file;
        if (is_file($path)) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExtensions, true) && @getimagesize($path) !== false) {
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
		body { font-family: Arial, sans-serif; padding: 20px; }
		h1 { text-align: center; }
		.gallery { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; }
		.gallery figure { margin: 0; border: 1px solid #ccc; padding: 5px; border-radius: 6px; }
		.gallery img { max-width: 260px; max-height: 200px; display: block; }
		.gallery figcaption { font-size: 14px; text-align: center; color: #555; }
		.empty { text-align: center; color: #888; font-size: 18px; }
	</style>
</head>
<body>
	<h1>Галерея изображений</h1>
	<div class="gallery">
		<?php if (empty($images)): ?>
			<p class="empty">Изображений не найдено.</p>
		<?php else: ?>
			<?php foreach ($images as $image): ?>
				<figure>
					<a href="<?= htmlspecialchars($image) ?>" target="_blank">
						<img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($image) ?>" loading="lazy">
					</a>
					<figcaption><?= htmlspecialchars($image) ?></figcaption>
				</figure>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</body>
</html>