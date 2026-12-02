<?php

declare(strict_types=1);

namespace App\Connection;

use PDO;

final class ConnectionFactory
{
    public static function create(array $config): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $config['DB_HOST'],
            $config['DB_PORT'],
            $config['DB_NAME']
        );

        return new PDO(
            $dsn,
            $config['DB_USER'],
            $config['DB_PASSWORD'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
}
