<?php

declare(strict_types=1);

final class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(array $config): PDO
    {
        if (self::$connection === null) {
            self::$connection = new PDO(
                $config['db']['dsn'],
                $config['db']['username'],
                $config['db']['password'],
                $config['db']['options']
            );
        }

        return self::$connection;
    }
}
