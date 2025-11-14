<?php

declare(strict_types=1);

$config = require __DIR__ . '/config.php';

spl_autoload_register(static function (string $class): void {
    $baseDir = __DIR__ . '/lib/';
    $file = $baseDir . str_replace('\\', '/', $class) . '.php';

    if (is_file($file)) {
        require $file;
    }
});
