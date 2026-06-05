<?php

define('TEMPLATES_DIR', 'templates/');
define('LAYOUTS_DIR', 'layouts/');

$page = $_GET['page'] ?? 'index';

$params = [];

switch ($page) {
    case 'index':
        $params['title'] = 'Главная';
        break;

    case 'catalog':
        $params['title'] = 'Каталог';
        $params['catalog'] = getCatalog();
        break;

    case 'about':
        $params['title'] = 'О нас';
        $params['phone'] = '+7 (900) 123-45-67';
        break;

    case 'lesson18':
        $params['title'] = 'Лабораторная работа';

        $task = $_GET['task'] ?? null;
        $params['tasks'] = getTask($task);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['text'])) {
            $params['text'] = $_POST['text'];
            $params['translit'] = transliterate($_POST['text']);
        }
        break;

    default:
        echo "404";
        exit;
}

function getCatalog()
{
    return [
        [
            'name' => 'Яблоко',
            'price' => 25,
            'image' => 'apple.png'
        ],
        [
            'name' => 'Банан',
            'price' => 15,
            'image' => 'banana.png'
        ],
        [
            'name' => 'Апельсин',
            'price' => 30,
            'image' => 'orange.png'
        ]
    ];
}

function getMenu()
{
    return [
        [
            'title' => 'Главная',
            'link' => '?page=index'
        ],
        [
            'title' => 'Лабораторная',
            'link' => '?page=lesson18',
            'children' => [
                [
                    'title' => 'Основные задания',
                    'link' => '#',
                    'children' => [
                        [
                            'title' => 'Задание 1',
                            'link' => '?page=lesson18&task=one'
                        ],
                        [
                            'title' => 'Задание 2',
                            'link' => '?page=lesson18&task=two'
                        ],
                        [
                            'title' => 'Задание 3',
                            'link' => '?page=lesson18&task=three'
                        ]
                    ]
                ],
                [
                    'title' => 'Дополнительно',
                    'link' => '#',
                    'children' => [
                        [
                            'title' => 'Задание 6',
                            'link' => '?page=lesson18&task=six'
                        ]
                    ]
                ]
            ]
        ],
        [
            'title' => 'Каталог',
            'link' => '?page=catalog'
        ],
        [
            'title' => 'О нас',
            'link' => '?page=about'
        ]
    ];
}

function renderTemplate($page, $params = [])
{
    extract($params);

    ob_start();
    include TEMPLATES_DIR . $page . '.php';

    return ob_get_clean();
}

echo renderTemplate(LAYOUTS_DIR . 'main', [
    'title' => $params['title'],
    'menu' => renderTemplate('menu', [
        'menus' => getMenu()
    ]),
    'content' => renderTemplate($page, $params)
]);


function getTaskOne()
{
    $result = [];

    $number = 0;

    do {

        if ($number == 0) {
            $result[] = "$number — это ноль";
        } elseif ($number % 2 == 0) {
            $result[] = "$number — чётное число";
        } else {
            $result[] = "$number — нечётное число";
        }

        $number++;

    } while ($number <= 10);

    return $result;
}



function getRegions()
{
    return [
        'Самарская область' => [
            'Самара',
            'Тольятти',
            'Кинель',
            'Сызрань'
        ],

        'Калужская область' => [
            'Калуга',
            'Киров',
            'Козельск'
        ],

        'Тверская область' => [
            'Тверь',
            'Кимры',
            'Конаково',
            'Ржев'
        ]
    ];
}

function getTaskTwo()
{
    $result = [];

    foreach (getRegions() as $region => $cities) {
        $result[] = $region . ': ' . implode(', ', $cities);
    }

    return $result;
}


function transliterate($text)
{
    $letters = [
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d',
        'е'=>'e','ё'=>'yo','ж'=>'zh','з'=>'z','и'=>'i',
        'й'=>'j','к'=>'k','л'=>'l','м'=>'m','н'=>'n',
        'о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t',
        'у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch',
        'ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'',
        'э'=>'e','ю'=>'yu','я'=>'ya'
    ];

    $letters += array_combine(
        array_map('mb_strtoupper', array_keys($letters)),
        array_map('ucfirst', array_values($letters))
    );

    return strtr($text, $letters);
}


function getTaskSix()
{
    $result = [];

    foreach (getRegions() as $region => $cities) {

        $citiesWithK = [];

        foreach ($cities as $city) {

            if (mb_strtoupper(mb_substr($city, 0, 1)) === 'К') {
                $citiesWithK[] = $city;
            }
        }

        if (!empty($citiesWithK)) {
            $result[] = $region . ': ' . implode(', ', $citiesWithK);
        }
    }

    return $result;
}


function getTask($task = null)
{
    switch ($task) {

        case 'one':
            return [getTaskOne()];

        case 'two':
            return [getTaskTwo()];

        case 'three':
            return [];

        case 'six':
            return [getTaskSix()];

        default:
            return [
                getTaskOne(),
                getTaskTwo(),
                getTaskSix()
            ];
    }
}
