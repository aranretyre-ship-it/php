<?php
declare(strict_types=1);

/*
 * Гостевая книга. Каждая запись хранится отдельной строкой
 * в файле db/guestbook.txt.
 */
const GUESTBOOK_FILE = __DIR__ . '/db/guestbook.txt';

$message = '';
$messageType = '';

$dataDir = dirname(GUESTBOOK_FILE);
if (!is_dir($dataDir) && !mkdir($dataDir, 0755, true) && !is_dir($dataDir)) {
    $message = 'Не удалось создать каталог для гостевой книги.';
    $messageType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim(strip_tags((string) ($_POST['fname'] ?? '')));
    $lname = trim(strip_tags((string) ($_POST['lname'] ?? '')));
    $fname = str_replace(["\r", "\n"], ' ', $fname);
    $lname = str_replace(["\r", "\n"], ' ', $lname);

    if ($fname === '' || $lname === '') {
        $message = 'Заполните оба поля.';
        $messageType = 'error';
    } elseif ($messageType !== 'error') {
        $line = date('Y-m-d H:i:s') . ' | ' . $fname . ' ' . $lname . PHP_EOL;
        $written = file_put_contents(GUESTBOOK_FILE, $line, FILE_APPEND | LOCK_EX);

        if ($written !== false) {
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }

        $message = 'Не удалось сохранить запись. Проверьте права на запись в каталог db.';
        $messageType = 'error';
    }
}

$entries = [];
if (is_file(GUESTBOOK_FILE)) {
    $loadedEntries = file(GUESTBOOK_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($loadedEntries !== false) {
        $entries = $loadedEntries;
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
        .msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        ul { list-style: none; padding: 0; }
        li { border-bottom: 1px solid #eee; padding: 10px 0; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <h1>Гостевая книга</h1>

    <?php if ($message !== ''): ?>
        <div class="msg <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">
        <label>Имя: <input type="text" name="fname" maxlength="100" required></label>
        <label>Фамилия: <input type="text" name="lname" maxlength="100" required></label>
        <input type="submit" value="Отправить!">
    </form>

    <h2>Записи (<?= count($entries) ?>)</h2>
    <?php if ($entries === []): ?>
        <p>Записей пока нет.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($entries as $index => $entry): ?>
                <li>#<?= $index + 1 ?> — <?= htmlspecialchars($entry, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (is_file(GUESTBOOK_FILE)): ?>
        <p>Размер файла: <?= (int) filesize(GUESTBOOK_FILE) ?> байт.</p>
    <?php endif; ?>
</body>
</html>
