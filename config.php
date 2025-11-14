<?php

return [
    'db' => [
        'dsn' => 'sqlite:' . __DIR__ . '/data/products.sqlite',
        'username' => null,
        'password' => null,
        'options' => [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_PERSISTENT => false,
        ],
    ],
    'static_output_dir' => __DIR__ . '/static',
];
