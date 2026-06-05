<?php

function sumNumbers(float $x, float $y): float
{
    return $x + $y;
}

function differenceNumbers(float $x, float $y): float
{
    return $x - $y;
}

function productNumbers(float $x, float $y): float
{
    return $x * $y;
}

function quotientNumbers(float $x, float $y): string|float
{
    return $y == 0
        ? 'Деление невозможно'
        : $x / $y;
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Task 3</title>
    <link rel="stylesheet" href="src/assets/styles/style.css">
</head>
<body>

<div class="card">
    <h2>Задание 3</h2>

    <ul>
        <li><?= sumNumbers(7, 2) ?></li>
        <li><?= differenceNumbers(7, 2) ?></li>
        <li><?= productNumbers(7, 2) ?></li>
        <li><?= quotientNumbers(7, 2) ?></li>
    </ul>
</div>

</body>
</html>
