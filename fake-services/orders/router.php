<?php

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

header('Content-Type: application/json');
    echo json_encode([
        ['id' => 15, 'user_id' => 1, 'total' => 250, 'status' => 'paid'],
        ['id' => 16, 'user_id' => 2, 'total' => 99, 'status' => 'pending'],
    ]);
