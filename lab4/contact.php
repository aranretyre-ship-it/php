<?php
declare(strict_types=1);

/*
Настройки почтовой отправки. Скопируйте этот блок в отдельный конфигурационный файл
и укажите реальные адреса для вашей среды. Не храните реальные почтовые адреса в репозитории.
*/
define('CONTACT_FROM_EMAIL', 'noreply@localhost');
define('CONTACT_FROM_NAME', 'Сайт школы');
define('CONTACT_RECIPIENT_EMAIL', 'recipient@example.com');

$message = '';
$messageType = '';
$subject = '';
$body = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
    $body = trim(filter_input(INPUT_POST, 'body', FILTER_SANITIZE_SPECIAL_CHARS));

    if ($subject !== '' && $body !== '') {
        $fromHeader = CONTACT_FROM_NAME . ' <' . CONTACT_FROM_EMAIL . '>';
        $headers = [
            'From: ' . $fromHeader,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
        ];

        $sent = @mail(CONTACT_RECIPIENT_EMAIL, $subject, $body, implode("\r\n", $headers) . "\r\n");

        if ($sent) {
            $message = 'Сообщение успешно отправлено.';
            $messageType = 'ok';
            $subject = '';
            $body = '';
        } else {
            $message = 'Почта не настроена на сервере. Сообщение не отправлено. Настройте SMTP в php.ini или обратитесь к администратору хостинга.';
            $messageType = 'error';
        }
    } else {
        $message = 'Заполните оба поля.';
        $messageType = 'error';
    }
}

$standalone = !isset($_SERVER['REQUEST_URI']) || basename($_SERVER['SCRIPT_NAME']) === 'contact.php';

if ($standalone): ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обратная связь</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: auto; }
        h1 { text-align: center; }
        form { border: 1px solid #ddd; padding: 20px; border-radius: 6px; background: #fafafa; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 6px; box-sizing: border-box; margin-top: 4px; }
        input[type="submit"] { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
        .msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .msg.ok { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
<?php endif; ?>

<!-- Область основного контента -->
<h2><?= $standalone ? 'Обратная связь' : 'Обратная связь' ?></h2>
<address>123456 Москва, Малый Американский переулок 21</address>
<h3>Задайте вопрос</h3>

<?php if ($message !== ''): ?>
    <div class="msg <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'] ?? 'contact.php') ?>">
    <label>Тема письма: <input type="text" name="subject" required value="<?= htmlspecialchars($subject) ?>"></label>
    <label>Содержание: <textarea name="body" cols="50" rows="10" required><?= htmlspecialchars($body) ?></textarea></label>
    <br>
    <input type="submit" value="Отправить">
</form>

<p><strong>Примечание:</strong> для реальной отправки почты через функцию <code>mail()</code> необходимо настроить SMTP в <code>php.ini</code> (или sendmail) и получить разрешение пользователя на отправку писем.</p>
<!-- Область основного контента -->

<?php if ($standalone): ?>
</body>
</html>
<?php endif;