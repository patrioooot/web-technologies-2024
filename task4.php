<?php

function add(float $a, float $b): float
{
    return $a + $b;
}

function subtract(float $a, float $b): float
{
    return $a - $b;
}

function multiply(float $a, float $b): float
{
    return $a * $b;
}

function divide(float $a, float $b): string|float
{
    return $b == 0
        ? 'Ошибка'
        : $a / $b;
}

function mathOperation(
    float $arg1,
    float $arg2,
    string $operation
): string|float {

    switch ($operation) {

        case 'сложение':
            return add($arg1, $arg2);

        case 'вычитание':
            return subtract($arg1, $arg2);

        case 'умножение':
            return multiply($arg1, $arg2);

        case 'деление':
            return divide($arg1, $arg2);

        default:
            return 'Операция не найдена';
    }
}

$result = mathOperation(20, 4, 'деление');

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Task 4</title>
    <link rel="stylesheet" href="src/assets/styles/style.css">
</head>
<body>

<div class="card">
    <h2>Задание 4</h2>

    <p><?= $result ?></p>
</div>

</body>
</html>
