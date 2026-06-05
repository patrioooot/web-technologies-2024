<?php

function calculateBySigns(int $a, int $b): int
{
    if ($a >= 0 && $b >= 0) {
        return $a - $b;
    }

    if ($a < 0 && $b < 0) {
        return $a * $b;
    }

    return $a + $b;
}

$a = -8;
$b = 15;

$result = calculateBySigns($a, $b);

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Task 1</title>
    <link rel="stylesheet" href="src/assets/styles/style.css">
</head>
<body>

<div class="card">
    <h2>Задание 1</h2>

    <p>a = <?= $a ?></p>
    <p>b = <?= $b ?></p>
    <p>Результат = <?= $result ?></p>
</div>

</body>
</html>
