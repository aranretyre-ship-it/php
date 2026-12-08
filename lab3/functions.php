<?php
declare(strict_types=1);

$extensions = get_loaded_extensions();
sort($extensions, SORT_NATURAL | SORT_FLAG_CASE);
$totalFunctions = 0;
$extensionFunctions = [];

foreach ($extensions as $extension) {
    $functions = get_extension_funcs($extension);
    if ($functions === false) {
        $functions = [];
    }
    sort($functions, SORT_STRING);
    $extensionFunctions[$extension] = $functions;
    $totalFunctions += count($functions);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Функции загруженных модулей PHP</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 24px; line-height: 1.5; }
        section { margin: 18px 0; padding-bottom: 12px; border-bottom: 1px solid #dce4ed; }
        h2 { margin-bottom: 4px; font-size: 1.1rem; }
        .count { color: #637386; font-size: .92rem; }
        code { overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <h1>Функции загруженных PHP-модулей</h1>
    <p>Загружено модулей: <?= count($extensions) ?></p>
    <p>Общее количество функций: <strong><?= $totalFunctions ?></strong></p>

    <?php foreach ($extensionFunctions as $extension => $functions): ?>
        <section>
            <h2><?= htmlspecialchars($extension, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
            <p class="count">Функций: <?= count($functions) ?></p>
            <?php if ($functions === []): ?>
                <p>Для этого модуля список функций недоступен.</p>
            <?php else: ?>
                <p><code><?= htmlspecialchars(implode(', ', $functions), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></code></p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>

    <p><a href="index.php">← К заданиям Lab3</a></p>
</body>
</html>
