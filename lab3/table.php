<?php
declare(strict_types=1);

$cols = 5;
$rows = 5;
$color = '#ffff00';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $colsInput = trim($_POST['cols'] ?? '');
    $rowsInput = trim($_POST['rows'] ?? '');
    $color = trim($_POST['color'] ?? '#ffff00');

    $cols = (int) $colsInput;
    $rows = (int) $rowsInput;

    if ($colsInput === '' || $rowsInput === '' || !is_numeric($colsInput) || !is_numeric($rowsInput)) {
        $error = 'Введите корректные числовые значения для строк и колонок.';
        $cols = 5;
        $rows = 5;
    } elseif ($cols < 1 || $rows < 1) {
        $error = 'Количество строк и колонок должно быть больше 0.';
        $cols = 5;
        $rows = 5;
    } elseif ($cols > 20 || $rows > 20) {
        $error = 'Максимальный размер таблицы — 20x20.';
        $cols = 5;
        $rows = 5;
    } else {
        $cols = (int) $colsInput;
        $rows = (int) $rowsInput;
    }

    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
        $color = '#ffff00';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Таблица умножения</title>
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
    <h1>Таблица умножения</h1>
    <!-- Заголовок -->
    <!-- Область основного контента -->
    <form method="post" action="">
      <label>Количество колонок: </label>
      <br>
      <input name='cols' type='text' value="<?= htmlspecialchars((string) $cols) ?>">
      <br>
      <label>Количество строк: </label>
      <br>
      <input name='rows' type='text' value="<?= htmlspecialchars((string) $rows) ?>">
      <br>
      <label>Цвет: </label>
      <br>
      <input name='color' type='color' value="<?= htmlspecialchars($color) ?>">
      <br>
      <br>
      <input type='submit' value='Создать'>
    </form>
    <br>
    <?php if ($error !== null): ?>
      <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <!-- Таблица -->
    <table style="border: 2px solid black; border-collapse: collapse; background-color: <?= htmlspecialchars($color) ?>;">
      <?php
      for ($row = 1; $row <= $rows; $row++) {
          echo '<tr>';
          for ($col = 1; $col <= $cols; $col++) {
              $value = $col * $row;
              if ($row === 1 || $col === 1) {
                  echo '<th style="padding: 10px; border: 1px solid black; font-weight: bold; text-align: center; background-color: #e0e0e0;">' . htmlspecialchars((string) $value) . '</th>';
              } else {
                  echo '<td style="padding: 10px; border: 1px solid black;">' . htmlspecialchars((string) $value) . '</td>';
              }
          }
          echo '</tr>';
      }
      ?>
    </table>
    <!-- Таблица -->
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