<?php
declare(strict_types=1);

$result = null;
$error = null;
$num1 = '';
$num2 = '';
$operator = '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = trim($_POST['num1'] ?? '');
    $num2 = trim($_POST['num2'] ?? '');
    $operator = $_POST['operator'] ?? '+';

    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = 'Введите корректные числа.';
    } elseif (!in_array($operator, ['+', '-', '*', '/'], true)) {
        $error = 'Неверный оператор.';
    } else {
        $n1 = (float) $num1;
        $n2 = (float) $num2;
        match ($operator) {
            '+' => $result = $n1 + $n2,
            '-' => $result = $n1 - $n2,
            '*' => $result = $n1 * $n2,
            '/' => $result = ($n2 === 0.0) ? null : $n1 / $n2,
        };
        if ($operator === '/' && $n2 === 0.0) {
            $error = 'На ноль делить нельзя.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор школьника</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <!-- Верхняя часть страницы -->
    <img src="logo.png" width="130" height="80" alt="Наш логотип" class="logo">
    <span class="slogan">приходите к нам учиться</span>
    <!-- Верхняя часть страницы -->
  </header>
  <section>
    <!-- Заголовок -->
    <h1>Калькулятор школьника</h1>
    <!-- Заголовок -->
    <!-- Область основного контента -->
    <form method="post" action="">
      <label>Число 1:</label>
      <br>
      <input name="num1" type="text" value="<?= htmlspecialchars($num1) ?>">
      <br>
      <label>Оператор: </label>
      <br>
      <select name="operator">
        <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
        <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
        <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
        <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
      </select>
      <br>
      <label>Число 2: </label>
      <br>
      <input name="num2" type="text" value="<?= htmlspecialchars($num2) ?>">
      <br>
      <br>
      <input type="submit" value="Считать">
    </form>
    <?php if ($error !== null): ?>
      <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if ($result !== null): ?>
      <p>Результат: <?= htmlspecialchars((string) $result) ?></p>
    <?php endif; ?>
    <!-- Область основного контента -->
  </section>
  <nav>
    <h2>Навигация по сайту</h2>
    <!-- Меню -->
    <ul>
      <li><a href='index.php'>Домой</a></li>
      <li><a href='about.php'>О нас</a></li>
      <li><a href='contact.php'>Контакты</a></li>
      <li><a href='table.php'>Таблица умножения</a></li>
      <li><a href='calc.php'>Калькулятор</a></li>
    </ul>
    <!-- Меню -->
  </nav>
  <footer>
    <!-- Нижняя часть страницы -->
    &copy; Супер Мега Веб-мастер, 2000 &ndash; 2026
    <!-- Нижняя часть страницы -->
  </footer>
</body>
</html>