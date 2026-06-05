<?php

$yearA = idate('Y');

$yearB = date_create()->format('Y');

$yearC = strftime('%Y');

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Task 5</title>
    <link rel="stylesheet" href="src/assets/styles/style.css">
</head>
<body>

<div class="card">
    <h2>Задание 5</h2>

    <p><?= $yearA ?></p>
    <p><?= $yearB ?></p>
    <p><?= $yearC ?></p>
</div>

</body>
</html>
