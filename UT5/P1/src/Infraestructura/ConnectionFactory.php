<?php

declare(strict_types=1);

namespace Inventario\Infraestructura;

use LogicException;
use PDO;

final class ConnectionFactory
{
    /** @param array{host: string, puerto: string, base: string, usuario: string, contrasena: string} $config */
    public function __construct(private readonly array $config) {}

    public function crear(): PDO
    {
        // TODO 03. Construir el DSN pgsql, configurar el PDO y devolverlo.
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
