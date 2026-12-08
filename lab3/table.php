<?php
declare(strict_types=1);

$cols = 5;
$rows = 5;
$color = '#ffff00';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $colsInput = trim($_POST['cols'] ?? '');
    $rowsInput = trim($_POST['rows'] ?? '');
    $colorInput = trim($_POST['color'] ?? '#ffff00');

    if ($colsInput === '' || $rowsInput === '' || !ctype_digit($colsInput) || !ctype_digit($rowsInput)) {
        $error = 'Введите целые положительные значения для строк и колонок.';
    } else {
        $requestedCols = (int) $colsInput;
        $requestedRows = (int) $rowsInput;

        if ($requestedCols < 1 || $requestedRows < 1 || $requestedCols > 20 || $requestedRows > 20) {
            $error = 'Количество строк и колонок должно быть от 1 до 20.';
        } else {
            $cols = $requestedCols;
            $rows = $requestedRows;
        }
    }

    if (preg_match('/^#[0-9a-fA-F]{6}$/', $colorInput) === 1) {
        $color = $colorInput;
    } else {
        $error = $error ?? 'Выберите корректный цвет.';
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
    <img src="logo.png" width="130" height="80" alt="Наш логотип" class="logo">
    <span class="slogan">приходите к нам учиться</span>
  </header>
  <section>
    <h1>Таблица умножения</h1>
    <form method="post" action="">
      <label for="cols">Количество колонок:</label><br>
      <input id="cols" name="cols" type="number" min="1" max="20" value="<?= $cols ?>" required><br>
      <label for="rows">Количество строк:</label><br>
      <input id="rows" name="rows" type="number" min="1" max="20" value="<?= $rows ?>" required><br>
      <label for="color">Цвет:</label><br>
      <input id="color" name="color" type="color" value="<?= htmlspecialchars($color, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><br><br>
      <button type="submit">Создать</button>
    </form>
    <?php if ($error !== null): ?>
      <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php endif; ?>
    <table style="border-collapse: collapse; background-color: <?= htmlspecialchars($color, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>;">
      <?php for ($row = 1; $row <= $rows; $row++): ?>
        <tr>
          <?php for ($col = 1; $col <= $cols; $col++): ?>
            <?php $value = $row * $col; ?>
            <?php if ($row === 1 || $col === 1): ?>
              <th><?= $value ?></th>
            <?php else: ?>
              <td><?= $value ?></td>
            <?php endif; ?>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </table>
  </section>
  <nav>
    <h2>Навигация по сайту</h2>
    <ul>
      <li><a href="index.php">Домой</a></li>
      <li><a href="about.php">О нас</a></li>
      <li><a href="contact.php">Контакты</a></li>
      <li><a href="table.php">Таблица умножения</a></li>
    </ul>
  </nav>
  <footer>&copy; Учебный макет сайта, 2000 &ndash; <?= (int) date('Y') ?></footer>
</body>
</html>
