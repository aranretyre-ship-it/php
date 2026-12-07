<?php
declare(strict_types=1);

/*
Верхняя часть файла table.php — обработка POST-запроса.
*/
$cols = 10;
$rows = 10;
$color = '#ffff00';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$cols = abs((int) $_POST['cols']);
	$rows = abs((int) $_POST['rows']);
	$color = trim(strip_tags($_POST['color']));
}
$cols = ($cols) ? $cols : 10;
$rows = ($rows) ? $rows : 10;
$color = ($color) ? $color : '#ffff00';
?>
<!-- Область основного контента -->
<h2>Таблица умножения</h2>
<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="post">
  <p><label>Количество колонок: </label><br>
  <input name='cols' type='text' value="<?= htmlspecialchars((string) $cols) ?>"><br></p>
  <p><label>Количество строк: </label><br>
  <input name='rows' type='text' value="<?= htmlspecialchars((string) $rows) ?>"><br></p>
  <p><label>Цвет: </label><br>
  <input name='color' type='color' value="<?= htmlspecialchars($color) ?>"><br></p>
  <p><br><input type='submit' value='Создать'></p>
</form>
<br>
<!-- Таблица -->
<table style="border: 2px solid black; border-collapse: collapse; background-color: <?= htmlspecialchars($color) ?>;">
  <?php
  /**
   * Отрисовывает таблицу умножения.
   *
   * @param int $cols Количество столбцов.
   * @param int $rows Количество строк.
   * @param string $color Цвет фона ячеек.
   * @return void
   */
  function drawTable(int $cols, int $rows, string $color): void
  {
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
  }

  drawTable($cols, $rows, $color);
  ?>
</table>
<!-- Таблица -->
<!-- Область основного контента -->
