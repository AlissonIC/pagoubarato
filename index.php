<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pdo = Database::getConnection($config);
$repository = new ProductRepository($pdo);

$searchTerm = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$productsForView = $repository->all($searchTerm !== '' ? $searchTerm : null);
$pageTitle = 'Amazon Like — Home dinâmica';

require __DIR__ . '/templates/header.php';
require __DIR__ . '/templates/home_content.php';
require __DIR__ . '/templates/footer.php';
