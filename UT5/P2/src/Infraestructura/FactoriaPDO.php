<?php

declare(strict_types=1);

namespace Archivo\Infraestructura;

use PDO;

final class FactoriaPDO
{
    public function __construct(private readonly array $config) {}

    public function crear(): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $this->config['host'],
            $this->config['puerto'],
            $this->config['base']
        );
        return new PDO($dsn, $this->config['usuario'], $this->config['contrasena'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
