<?php
declare(strict_types=1);

/**
 * Проверяет сложность пароля.
 *
 * Пароль должен содержать минимум одну заглавную латинскую букву,
 * одну строчную и одну цифру, а длина должна быть не меньше 8 символов.
 *
 * @param string $password Пароль для проверки.
 * @return true|null Возвращает true, если пароль сложный, иначе null.
 */
function checkPassword(string $password): ?bool
{
    $hasUpper = (bool) preg_match('/[A-Z]/', $password);
    $hasLower = (bool) preg_match('/[a-z]/', $password);
    $hasDigit = (bool) preg_match('/[0-9]/', $password);
    $isLong = mb_strlen($password) >= 8;

    return $hasUpper && $hasLower && $hasDigit && $isLong;
}
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>Использование функций обработки строк</title>
</head>
<body>

<?php
/*
ЗАДАНИЕ 1
- Создайте строковую переменную $login и присвойте ей значение ' User '
- Создайте строковую переменную $password и присвойте ей значение 'megaP@ssw0rd'
- Создайте строковую переменную $name и присвойте ей значение 'иван'
- Создайте строковую переменную $email и присвойте ей значение 'ivan@petrov.ru'
- Создайте строковую переменную $code и присвойте ей значение '<?=$login?>'
*/
$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

/*
ЗАДАНИЕ 2
- Используя строковые функции, удалите пробельные символы в начале и конце переменной $login, а также сделайте все символы строчными (малыми)
- Проверьте значение переменной $password на сложность... Оформите полученный код в виде пользовательской функции.
- Используя строковые функции, сделайте первый символ значения переменной $name прописной (большой)
- Используя функцию фильтрации переменных проверьте корректность значения $email
- Используя строковые функции выведите значение переменной $code в браузер в том же виде как она задана в коде
*/

$login = mb_strtolower(trim($login));

$passwordOk = checkPassword($password) ? 'пароль сложный' : 'пароль не соответствует требованиям сложности';

$name = mb_ucfirst($name);

$emailValid = filter_var($email, FILTER_VALIDATE_EMAIL) ? 'email корректный' : 'email некорректный';

echo '<p>login: ' . htmlspecialchars($login) . '</p>';
echo '<p>password: ' . htmlspecialchars($passwordOk) . '</p>';
echo '<p>name: ' . htmlspecialchars($name) . '</p>';
echo '<p>email: ' . htmlspecialchars($emailValid) . '</p>';
echo '<p>code: ' . htmlspecialchars($code) . '</p>';
?>

</body>
</html>
