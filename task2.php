<?php

$startNumber = random_int(0, 15);

function buildSequence(int $start): string
{
    $result = [];

    switch (true) {
        case $start >= 0 && $start <= 15:
            for ($i = $start; $i <= 15; $i++) {
                $result[] = $i;
            }
            break;

        default:
            return 'Некорректное значение';
    }

    return implode(', ', $result);
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Task 2</title>
    <link rel="stylesheet" href="src/assets/styles/style.css">
</head>
<body>

<div class="card">
    <h2>Задание 2</h2>

    <p>Начальное число: <?= $startNumber ?></p>

    <p><?= buildSequence($startNumber) ?></p>
</div>

</body>
</html>
