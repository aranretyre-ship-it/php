<?php
declare(strict_types=1);

/*
Гостевая книга с использованием MySQL и PDO.

- Подключение через config.php (PDO, подготовленные запросы).
- Добавление записи (POST).
- Выборка записей (SELECT, обратный порядок).
- Удаление записи (GET с подтверждением).
- Проверка и фильтрация пользовательских данных.
- Обработка ошибок подключения и запросов.
*/

require_once __DIR__ . '/config.php';

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = null;
$connectError = '';

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
} catch (\PDOException $e) {
    $connectError = $e->getMessage();
}

// Обработка добавления записи
$addMessage = '';
$addError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo !== null) {
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $msg = trim(filter_input(INPUT_POST, 'msg', FILTER_SANITIZE_SPECIAL_CHARS));

    if ($name === '' || $email === '' || $msg === '') {
        $addError = 'Заполните все поля.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $addError = 'Укажите корректный адрес электронной почты.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO msgs (name, email, msg) VALUES (:name, :email, :msg)');
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':msg' => $msg,
            ]);
            header('Location: ' . htmlspecialchars($_SERVER['PHP_SELF']));
            exit;
        } catch (\PDOException $e) {
            $addError = 'Ошибка добавления записи: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// Обработка удаления записи
$deleteMessage = '';
$deleteError = '';

if (isset($_GET['delete']) && $pdo !== null) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    if ($id === false || $id === null) {
        $deleteError = 'Неверный идентификатор записи.';
    } else {
        try {
            $stmt = $pdo->prepare('DELETE FROM msgs WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $deleteMessage = 'Запись удалена.';
            header('Location: ' . htmlspecialchars($_SERVER['PHP_SELF']));
            exit;
        } catch (\PDOException $e) {
            $deleteError = 'Ошибка удаления записи: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// Выборка записей
$messages = [];
$total = 0;
$selectError = '';

if ($pdo !== null) {
    try {
        $stmt = $pdo->query('SELECT id, name, email, msg, created_at FROM msgs ORDER BY id DESC');
        $messages = $stmt->fetchAll();
        $total = count($messages);
    } catch (\PDOException $e) {
        $selectError = 'Ошибка выборки записей: ' . htmlspecialchars($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга (MySQL)</title>
	<style>
		body { font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: auto; }
		h1 { text-align: center; }
		form { border: 1px solid #ddd; padding: 20px; border-radius: 6px; background: #fafafa; margin-bottom: 30px; }
		label { display: block; margin-top: 10px; font-weight: bold; }
		input[type="text"], input[type="email"], textarea { width: 100%; padding: 6px; box-sizing: border-box; margin-top: 4px; }
		input[type="submit"] { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
		.msg { padding: 10px; border-radius: 4px; margin-bottom: 20px; }
		.msg.ok { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
		.msg.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
		table { width: 100%; border-collapse: collapse; margin-top: 20px; }
		th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
		th { background: #eee; }
		.delete { color: #721c24; cursor: pointer; text-decoration: underline; font-size: 13px; }
		.err { border: 1px solid #dc3545; padding: 15px; border-radius: 6px; background: #f8d7da; color: #721c24; margin-bottom: 20px; }
		small { color: #666; }
	</style>
</head>
<body>
	<h1>Гостевая книга</h1>

	<?php if ($connectError !== ''): ?>
		<div class="err">
			<strong>Ошибка подключения к базе данных:</strong> <?= htmlspecialchars($connectError) ?><br>
			<small>Настройте config.php и создайте базу данных по create_db.sql.</small>
		</div>
	<?php endif; ?>

	<?php if ($addMessage !== ''): ?>
		<div class="msg ok"><?= htmlspecialchars($addMessage) ?></div>
	<?php endif;
	if ($addError !== ''): ?>
		<div class="msg error"><?= htmlspecialchars($addError) ?></div>
	<?php endif;
	if ($deleteMessage !== ''): ?>
		<div class="msg ok"><?= htmlspecialchars($deleteMessage) ?></div>
	<?php endif;
	if ($deleteError !== ''): ?>
		<div class="msg error"><?= htmlspecialchars($deleteError) ?></div>
	<?php endif; ?>

	<form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
		<label>Ваше имя: <input type="text" name="name" required></label>
		<label>Ваш E-mail: <input type="email" name="email" required></label>
		<label>Сообщение: <textarea name="msg" cols="50" rows="5" required></textarea></label>
		<br>
		<input type="submit" value="Добавить!">
	</form>

	<?php if ($selectError !== ''): ?>
		<div class="msg error"><?= htmlspecialchars($selectError) ?></div>
	<?php endif; ?>

	<h2>Записей: <?= htmlspecialchars((string) $total) ?></h2>
	<?php if (empty($messages)): ?>
		<p>Записей пока нет.</p>
	<?php else: ?>
		<table>
			<thead>
				<tr>
					<th>#</th>
					<th>Имя</th>
					<th>E-mail</th>
					<th>Сообщение</th>
					<th>Дата</th>
					<th>Удалить</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($messages as $row): ?>
					<tr>
						<td><?= htmlspecialchars((string) $row['id']) ?></td>
						<td><?= htmlspecialchars($row['name']) ?></td>
						<td><?= htmlspecialchars($row['email']) ?></td>
						<td><?= htmlspecialchars($row['msg']) ?></td>
						<td><?= htmlspecialchars($row['created_at']) ?></td>
						<td>
							<a href="?delete=<?= (int) $row['id'] ?>" class="delete"
							   onclick="return confirm('Удалить запись #<?= (int) $row['id'] ?>?')">
								Удалить
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</body>
</html>
