<?php
declare(strict_types=1);

$subject = '';
$body = '';
$message = '';
$messageType = '';
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $body = trim((string) ($_POST['body'] ?? ''));

    if ($subject === '' || $body === '') {
        $message = 'Заполните оба поля.';
        $messageType = 'error';
    } elseif (strlen($subject) > 200 || strlen($body) > 20000) {
        $message = 'Тема слишком длинная или сообщение превышает 20 000 символов.';
        $messageType = 'error';
    } else {
        // Удаляем переводы строк из темы, чтобы исключить внедрение заголовков.
        $cleanSubject = str_replace(["\r", "\n"], '', $subject);
        $to = 'aranretyre@gmail.com';

        // Отправитель должен использовать домен сайта и быть разрешён хостингом.
        $from = 'noreply@a1333631.xsph.ru';
        $encodedSubject = '=?UTF-8?B?' . base64_encode($cleanSubject) . '?=';
        $headers = [
            'From: ' . $from,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit'
        ];

        try {
            $sent = mail($to, $encodedSubject, $body, implode("\r\n", $headers));
        } catch (Throwable $exception) {
            $sent = false;
            error_log('Ошибка отправки формы обратной связи: ' . $exception->getMessage());
        }

        if ($sent) {
            $submitted = true;
            $message = 'Письмо передано почтовому серверу. Проверьте входящие и папку «Спам».';
            $messageType = 'success';
        } else {
            $message = 'Не удалось передать письмо почтовому серверу. Проверьте настройки почты в панели хостинга.';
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
    <title>Обратная связь</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 700px; margin: auto; }
        h1 { text-align: center; }
        form { border: 1px solid #ddd; padding: 20px; border-radius: 6px; background: #fafafa; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 6px; box-sizing: border-box; margin-top: 4px; }
        input[type="submit"] { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
        .msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .msg.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .submitted-msg { border: 1px solid #ccc; padding: 15px; border-radius: 6px; background: #f9f9f9; margin-top: 20px; }
        .submitted-msg h2 { margin-top: 0; font-size: 1.1em; border-bottom: 1px solid #ddd; padding-bottom: 8px; }
        .submitted-msg p { margin: 8px 0; }
        .submitted-msg .label { font-weight: bold; display: inline-block; width: 120px; }
        .submitted-msg .content { white-space: pre-wrap; overflow-wrap: anywhere; }
        .note { margin-top: 20px; font-size: 0.9em; color: #666; }
    </style>
</head>
<body>
    <h1>Обратная связь</h1>

    <?php if ($message !== ''): ?>
        <div class="msg <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">
        <label>Тема письма:
            <input type="text" name="subject" maxlength="200" value="<?= htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') ?>" required>
        </label>
        <label>Содержание:
            <textarea name="body" cols="50" rows="10" maxlength="20000" required><?= htmlspecialchars($body, ENT_QUOTES, 'UTF-8') ?></textarea>
        </label>
        <input type="submit" value="Отправить">
    </form>

    <?php if ($submitted): ?>
        <div class="submitted-msg">
            <h2>Отправленное сообщение</h2>
            <p><span class="label">Тема:</span> <span class="content"><?= htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') ?></span></p>
            <p><span class="label">Содержание:</span> <span class="content"><?= nl2br(htmlspecialchars($body, ENT_QUOTES, 'UTF-8')) ?></span></p>
        </div>
    <?php endif; ?>

    <p class="note">Сообщения адресуются на aranretyre@gmail.com. Фактическая доставка зависит от настроек почтового сервера хостинга.</p>
</body>
</html>
