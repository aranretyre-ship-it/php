<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Проверьте, была ли корректно отправлена форма
- Если она была отправлена, отфильтруйте полученные значения
- В зависимости от оператора производите различные математические действия
- В случае деления, проверьте, делитель на равенство с нулем (на ноль делить нельзя)
- Сохраните полученный результат вычисления в переменной
*/
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_FLOAT);
	$num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_FLOAT);
	$operator = trim(strip_tags($_POST['operator'] ?? ''));

	if ($num1 === false || $num1 === null || $num2 === false || $num2 === null) {
		$error = 'Введите корректные числа.';
	} elseif (!in_array($operator, ['+', '-', '*', '/'], true)) {
		$error = 'Неверный оператор.';
	} elseif ($operator === '/' && (float) $num2 == 0.0) {
		$error = 'На ноль делить нельзя.';
	} else {
		switch ($operator) {
			case '+':
				$result = $num1 + $num2;
				break;
			case '-':
				$result = $num1 - $num2;
				break;
			case '*':
				$result = $num1 * $num2;
				break;
			case '/':
				$result = $num1 / $num2;
				break;
		}
	}
}
?>
<!-- Область основного контента -->
<h2>Он-лайн калькулятор</h2>
<?php
/*
ЗАДАНИЕ 2
- Если результат существует, выведите его
*/
if ($result !== null) {
	echo '<p>Результат: ' . htmlspecialchars((string) $result) . '</p>';
}
if ($error !== null) {
	echo '<p style="color: red;">' . htmlspecialchars($error) . '</p>';
}
?>

<form action="?id=calc" method="post">

<p><label for="num1">Число 1</label><br>
<input type="text" name="num1" id="num1" required value="<?= htmlspecialchars($_POST['num1'] ?? '') ?>"></p>

<p><label for="operator">Оператор</label><br>
<select name="operator" id="operator">
    <option value="+" <?= (($_POST['operator'] ?? '') === '+') ? 'selected' : '' ?>>+</option>
    <option value="-" <?= (($_POST['operator'] ?? '') === '-') ? 'selected' : '' ?>>-</option>
    <option value="*" <?= (($_POST['operator'] ?? '') === '*') ? 'selected' : '' ?>>*</option>
    <option value="/" <?= (($_POST['operator'] ?? '') === '/') ? 'selected' : '' ?>>/</option>
</select></p>

<p><label for="num2">Число 2</label><br>
<input type="text" name="num2" id="num2" required value="<?= htmlspecialchars($_POST['num2'] ?? '') ?>"></p>

<button type="submit">Считать!</button>

</form>
<!-- Область основного контента -->
