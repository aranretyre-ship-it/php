<?php
declare(strict_types=1);

/**
 * Отрисовывает таблицу умножения в виде HTML-таблицы.
 *
 * @param int $cols Количество столбцов.
 * @param int $rows Количество строк.
 * @param string $color Цвет фона ячеек таблицы.
 * @return int Количество вызовов функции.
 */
function getTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): int
{
    static $count = 0;
    $count++;

    echo '<table style="border: 2px solid black; border-collapse: collapse; background-color: ' . htmlspecialchars($color) . ';">';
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
    echo '</table>';

    return $count;
}

// Анонимная функция swap, меняющая местами значения двух переменных, переданных по ссылке.
$swap = function (&$a, &$b): void {
    $tmp = $a;
    $a = $b;
    $b = $tmp;
};

/**
 * Функция map, принимающая массив и 콜лбэк, применяемый к каждому элементу.
 *
 * @param array $array Исходный массив.
 * @param callable $callback Функция обратного вызова.
 * @return array Изменённый массив.
 */
function map(array $array, callable $callback): array
{
    $result = [];
    foreach ($array as $key => $value) {
        $result[$key] = $callback($value);
    }
    return $result;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения (функция)</title>
	<style>
		table {
			border: 2px solid black;
			border-collapse: collapse;
		}

		th,
		td {
			padding: 10px;
			border: 1px solid black;
		}

		th {
			background-color: yellow;
		}
	</style>
</head>
<body> 
	<h1>Таблица умножения</h1>
	<?php
	/*
	ЗАДАНИЕ 3
	- Отрисуйте таблицу умножения вызывая функцию getTable() с различными параметрами
	- Создайте локальную статическую переменную $count для подсчёта числа вызовов функции getTable()
	- Функция getTable() должна возвращать значение переменной $count
	*/
	$c1 = getTable(5, 5, '#ffcccc');
	$c2 = getTable(4, 4, '#ccffcc');
	$c3 = getTable(3, 3, '#ccccff');
	echo '<p>Общее число вызовов getTable(): ' . htmlspecialchars((string) ($c1 + $c2 + $c3)) . '</p>';

	/*
	ЗАДАНИЕ 4
	- Измените входящие параметры функции getTable() на параметры по умолчанию
	- Добавьте описание функции getTable() с помощью стандарта PHPDoc https://ru.wikipedia.org/wiki/PHPDoc
	*/

	/*
	ЗАДАНИЕ 5
	- Отрисуйте таблицу умножения вызывая функцию getTable() без параметров
	- Отрисуйте таблицу умножения вызывая функцию getTable() с одним параметром
	- Отрисуйте таблицу умножения вызывая функцию getTable() с двумя параметрами
	- Используя статическую переменную $count выведите общее число вызовов функции getTable()
	*/
	$c4 = getTable();
	$c5 = getTable(7);
	$c6 = getTable(6, 8);
	echo '<p>Общее число вызовов getTable(): ' . htmlspecialchars((string) ($c4 + $c5 + $c6)) . '</p>';

	/*
	Дополнительно: анонимная функция swap (передача по ссылке)
	*/
	$a = 5;
	$b = 8;
	$swap($a, $b);
	echo '<p>swap: a = ' . htmlspecialchars((string) $a) . ', b = ' . htmlspecialchars((string) $b) . '</p>';

	/*
	Дополнительно: пользовательская функция map со стрелочной функцией возведения в квадрат
	*/
	$numbers = [1, 2, 3, 4, 5];
	$squared = map($numbers, fn(int $x): int => $x ** 2);
	echo '<p>Квадраты чисел: ' . htmlspecialchars(implode(', ', $squared)) . '</p>';
	?> 
</body>
</html>
