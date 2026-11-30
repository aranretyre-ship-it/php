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

/**
 * Отрисовывает навигационное меню.
 *
 * @param array $menu Массив структуры меню с ключами 'link' и 'href'.
 * @param bool $vertical Вертикальное отображение (true) или горизонтальное (false).
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
    $class = $vertical ? 'menu' : 'menu horizontal';
    echo '<ul class="' . htmlspecialchars($class) . '">';
    foreach ($menu as $item) {
        $link = htmlspecialchars($item['link']);
        $href = htmlspecialchars($item['href']);
        echo "<li><a href='$href'>$link</a></li>";
    }
    echo '</ul>';
}
