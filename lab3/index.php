<?php
declare(strict_types=1);

$tasks = [
    [
        'title' => 'Строковые функции',
        'description' => 'Обработка логина, проверка сложности пароля, изменение регистра имени, проверка email и безопасный вывод PHP-кода.',
        'file' => 'strings.php',
    ],
    [
        'title' => 'Дата и время',
        'description' => 'Работа с time(), mktime(), getdate(), локалью и форматированием даты; расчёт времени до дня рождения.',
        'file' => 'date.php',
    ],
    [
        'title' => 'Константы PHP',
        'description' => 'Просмотр имён и значений констант, определённых в PHP.',
        'file' => 'constants.php',
    ],
    [
        'title' => 'Функции модулей PHP',
        'description' => 'Список загруженных расширений, их функций и общее количество функций.',
        'file' => 'functions.php',
    ],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №3 — Встроенные функции PHP</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 18px;
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
            color: #202b38;
            background: #f3f6fa;
        }
        main { width: min(860px, 100%); margin: 0 auto; }
        h1 { margin: 0 0 8px; font-size: clamp(1.7rem, 4vw, 2.3rem); }
        .intro { margin: 0 0 26px; color: #536273; }
        .task {
            display: block;
            margin: 12px 0;
            padding: 18px 20px;
            color: inherit;
            text-decoration: none;
            background: #fff;
            border: 1px solid #dce4ed;
            border-radius: 12px;
        }
        .task:hover, .task:focus-visible { border-color: #547da8; outline: none; }
        .task h2 { margin: 0 0 4px; font-size: 1.15rem; color: #24527a; }
        .task p { margin: 0; color: #536273; }
        .extra { margin-top: 28px; padding-top: 16px; border-top: 1px solid #dce4ed; color: #657384; font-size: .92rem; }
    </style>
</head>
<body>
<main>
    <h1>Лабораторная работа №3</h1>
    <p class="intro">Тема: встроенные функции PHP. Выберите задание для просмотра результата.</p>

    <?php foreach ($tasks as $task): ?>
        <a class="task" href="<?= htmlspecialchars($task['file'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            <h2><?= htmlspecialchars($task['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($task['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        </a>
    <?php endforeach; ?>

    <p class="extra">Вспомогательный макет сайта сохранён отдельно в файлах этой папки и архиве site.zip. Калькулятор относится к лабораторной работе №4.</p>
</main>
</body>
</html>
