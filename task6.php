<?php

function power(float $value, int $power): float
{
    if ($power === 0) {
        return 1;
    }

    if ($power < 0) {
        return 1 / power($value, abs($power));
    }

    return $value * power($value, $power - 1);
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Task 6</title>
    <link rel="stylesheet" href="src/assets/styles/style.css">
</head>
<body>

<div class="card">
    <h2>Задание 6</h2>

    <p>3⁴ = <?= power(3, 4) ?></p>

    <p>2⁻³ = <?= power(2, -3) ?></p>
</div>

</body>
</html>
