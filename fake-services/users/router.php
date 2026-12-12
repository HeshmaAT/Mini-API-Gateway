<?php

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

    header('Content-Type: application/json');
    echo json_encode([
        ['id' => 1, 'name' => 'Heshmat'],
        ['id' => 2, 'name' => 'Mona'],
    ]);

