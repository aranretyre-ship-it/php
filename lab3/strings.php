<?php
declare(strict_types=1);

/**
 * Проверяет сложность пароля: длина не менее 8 символов,
 * хотя бы одна заглавная и строчная латинская буква и одна цифра.
 */
function checkPassword(string $password): bool
{
    return strlen($password) >= 8
        && preg_match('/[A-Z]/', $password) === 1
        && preg_match('/[a-z]/', $password) === 1
        && preg_match('/[0-9]/', $password) === 1;
}

/**
 * Делает первую букву UTF-8 строки заглавной.
 * Не требует расширения mbstring.
 */
function uppercaseFirstUtf8(string $value): string
{
    if ($value === '' || preg_match('/^./us', $value, $match) !== 1) {
        return $value;
    }

    $first = $match[0];

    if (function_exists('mb_strtoupper')) {
        $upper = mb_strtoupper($first, 'UTF-8');
    } else {
        $upper = strtr($first, [
            'а' => 'А', 'б' => 'Б', 'в' => 'В', 'г' => 'Г', 'д' => 'Д',
            'е' => 'Е', 'ё' => 'Ё', 'ж' => 'Ж', 'з' => 'З', 'и' => 'И',
            'й' => 'Й', 'к' => 'К', 'л' => 'Л', 'м' => 'М', 'н' => 'Н',
            'о' => 'О', 'п' => 'П', 'р' => 'Р', 'с' => 'С', 'т' => 'Т',
            'у' => 'У', 'ф' => 'Ф', 'х' => 'Х', 'ц' => 'Ц', 'ч' => 'Ч',
            'ш' => 'Ш', 'щ' => 'Щ', 'ъ' => 'Ъ', 'ы' => 'Ы', 'ь' => 'Ь',
            'э' => 'Э', 'ю' => 'Ю', 'я' => 'Я',
        ]);
    }

    return $upper . substr($value, strlen($first));
}

$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

// Удаляем пробелы по краям и приводим логин к нижнему регистру.
$login = strtolower(trim($login));

// Проверяем пароль пользовательской функцией.
$passwordStatus = checkPassword($password)
    ? 'пароль соответствует требованиям сложности'
    : 'пароль не соответствует требованиям сложности';

// Делаем первую букву имени заглавной.
$name = uppercaseFirstUtf8($name);

// Проверяем корректность адреса электронной почты.
$emailStatus = filter_var($email, FILTER_VALIDATE_EMAIL) !== false
    ? 'email корректный'
    : 'email некорректный';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Строковые функции PHP</title>
</head>
<body>
    <h1>Использование функций обработки строк</h1>
    <p>Логин: <?= htmlspecialchars($login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>Проверка пароля: <?= htmlspecialchars($passwordStatus, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>Имя: <?= htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>Проверка email: <?= htmlspecialchars($emailStatus, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>Строка с PHP-кодом: <code><?= htmlspecialchars($code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></code></p>
    <p><a href="index.php">← К заданиям Lab3</a></p>
</body>
</html>
