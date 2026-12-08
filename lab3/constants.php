<?php
declare(strict_types=1);

$constants = get_defined_constants();
ksort($constants);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Константы PHP</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5df; padding: 7px 10px; text-align: left; vertical-align: top; }
        th { background: #edf2f7; }
        td:first-child { width: 30%; font-weight: 600; }
        code { overflow-wrap: anywhere; white-space: pre-wrap; }
    </style>
</head>
<body>
    <h1>Определённые в PHP константы</h1>
    <p>Всего констант: <?= count($constants) ?></p>
    <table>
        <thead>
        <tr><th>Имя константы</th><th>Значение</th></tr>
        </thead>
        <tbody>
        <?php foreach ($constants as $name => $value): ?>
            <?php
            if (is_bool($value)) {
                $valueText = $value ? 'true' : 'false';
            } elseif ($value === null) {
                $valueText = 'null';
            } elseif (is_scalar($value)) {
                $valueText = (string) $value;
            } else {
                $valueText = print_r($value, true);
            }
            ?>
            <tr>
                <td><?= htmlspecialchars((string) $name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                <td><code><?= htmlspecialchars($valueText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></code></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="index.php">← К заданиям Lab3</a></p>
</body>
</html>
