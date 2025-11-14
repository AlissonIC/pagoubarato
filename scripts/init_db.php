<?php

declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

$pdo = Database::getConnection($config);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT NOT NULL,
        price REAL NOT NULL,
        image_url TEXT DEFAULT NULL
    )'
);

$count = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

if ($count === 0) {
    $items = [
        [
            'name' => 'Amazon Echo Dot',
            'description' => 'Assistente inteligente com Alexa em português.',
            'price' => 379.90,
            'image_url' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=640',
        ],
        [
            'name' => 'Kindle Paperwhite',
            'description' => 'E-reader de alta resolução com luz ajustável.',
            'price' => 649.00,
            'image_url' => 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?w=640',
        ],
        [
            'name' => 'Amazon Fire TV Stick',
            'description' => 'Streaming em Full HD com Alexa integrada.',
            'price' => 349.90,
            'image_url' => 'https://images.unsplash.com/photo-1470240731273-7821a6eeb6bd?w=640',
        ],
        [
            'name' => 'Smart Speaker Studio',
            'description' => 'Som premium com graves potentes e Alexa.',
            'price' => 999.00,
            'image_url' => 'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=640',
        ],
        [
            'name' => 'Amazon Basics Headset',
            'description' => 'Headset bluetooth confortável e leve.',
            'price' => 199.00,
            'image_url' => 'https://images.unsplash.com/photo-1511367461989-f85a21fda167?w=640',
        ],
        [
            'name' => 'Cabo USB-C Reforçado',
            'description' => 'Carregamento rápido com 1.8m de comprimento.',
            'price' => 59.90,
            'image_url' => 'https://images.unsplash.com/photo-1517430816045-df4b7de11d1d?w=640',
        ],
        [
            'name' => 'Hub USB 3.0',
            'description' => 'Expanda a conectividade do seu notebook.',
            'price' => 89.90,
            'image_url' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=640',
        ],
        [
            'name' => 'Carregador GaN 65W',
            'description' => 'Carregador ultracompacto com USB-C e USB-A.',
            'price' => 229.90,
            'image_url' => 'https://images.unsplash.com/photo-1484704849700-f032a568e944?w=640',
        ],
    ];

    $stmt = $pdo->prepare(
        'INSERT INTO products (name, description, price, image_url) VALUES (:name, :description, :price, :image_url)'
    );

    foreach ($items as $item) {
        $stmt->execute($item);
    }
}

echo "Banco de dados inicializado com sucesso." . PHP_EOL;
