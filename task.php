<?php

$config = [
    'title' => 'PHP Laboratory Work',
    'heading' => 'Лабораторная работа №16',
    'year' => date('Y')
];

function getPlural(int $number, array $forms): string
{
    $number %= 100;

    if ($number >= 11 && $number <= 19) {
        return $forms[2];
    }

    $lastDigit = $number % 10;

    return match (true) {
        $lastDigit === 1 => $forms[0],
        $lastDigit >= 2 && $lastDigit <= 4 => $forms[1],
        default => $forms[2]
    };
}

function getFormattedTime(): string
{
    $hours = (int) date('G');
    $minutes = (int) date('i');

    return sprintf(
        '%d %s %d %s',
        $hours,
        getPlural($hours, ['час', 'часа', 'часов']),
        $minutes,
        getPlural($minutes, ['минута', 'минуты', 'минут'])
    );
}

$description = '';

if (file_exists('src/assets/text.txt')) {
    $description = file_get_contents('src/assets/text.txt');
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $config['title'] ?></title>
    <link rel="stylesheet" href="src/assets/styles/style.css">
</head>
<body>

<div class="container">

    <h1><?= $config['heading'] ?></h1>

    <div class="card">
        <h2>Информация о странице</h2>

        <p><?= nl2br($description) ?></p>

        <p>
            Текущий год:
            <strong><?= $config['year'] ?></strong>
        </p>

        <p>
            Сегодня:
            <strong><?= date('d.m.Y') ?></strong>
        </p>

        <p>
            Время:
            <strong><?= getFormattedTime() ?></strong>
        </p>
    </div>

</div>

</body>
</html>
