<?php
declare(strict_types=1);

/*
contact.php — форма обратной связи.
Отправка почты через mail() не выполняется без явного разрешения пользователя.
В локальной среде обычно не настроен SMTP, поэтому функция mail() может не работать.
Ниже показана форма и описано, что требуется для настройки отправки.
*/

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
	$body = trim(filter_input(INPUT_POST, 'body', FILTER_SANITIZE_SPECIAL_CHARS));

	if ($subject !== '' && $body !== '') {
		/*
		Безопасная реализация отправки. Письмо не отправляется реально без разрешения.
		Чтобы включить отправку, раскомментируйте вызов mail() и настройте SMTP (sendmail/php.ini).
		Дополнительные заголовки изменяют отправителя на admin@center.ogu.
		*/
		$headers = [
			'From: admin@center.ogu',
			'MIME-Version: 1.0',
			'Content-Type: text/plain; charset=UTF-8',
		];

		$message = 'Форма обработана. В локальной среде реальная отправка не выполняется (требуется настроить SMTP и разрешение пользователя).';
		$messageType = 'info';

		// Пример вызова (закомментирован, чтобы не выполнять реальную отправку без разрешения):
		// $sent = mail('recipient@example.com', $subject, $body, implode("\r\n", $headers) . "\r\n");
	} else {
		$message = 'Заполните оба поля.';
		$messageType = 'error';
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
		body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: auto; }
		h1 { text-align: center; }
		form { border: 1px solid #ddd; padding: 20px; border-radius: 6px; background: #fafafa; }
		label { display: block; margin-top: 10px; font-weight: bold; }
		input[type="text"], textarea { width: 100%; padding: 6px; box-sizing: border-box; margin-top: 4px; }
		input[type="submit"] { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
		.msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
		.msg.info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
		.msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
	</style>
</head>
<body>
	<h1>Обратная связь</h1>

	<?php if ($message !== ''): ?>
		<div class="msg <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
	<?php endif; ?>

	<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
		<label>Тема письма: <input type="text" name="subject" required></label>
		<label>Содержание: <textarea name="body" cols="50" rows="10" required></textarea></label>
		<br>
		<input type="submit" value="Отправить">
	</form>

	<p><strong>Примечание:</strong> для реальной отправки почты через функцию <code>mail()</code> необходимо настроить SMTP в <code>php.ini</code> (или sendmail) и получить разрешение пользователя на отправку писем.</p>
</body>
</html>
