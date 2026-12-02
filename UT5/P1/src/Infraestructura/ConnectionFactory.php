<?php

declare(strict_types=1);

namespace Inventario\Infraestructura;

use LogicException;
use PDO;

final class ConnectionFactory
{
    /** @param array{host: string, puerto: string, base: string, usuario: string, contrasena: string} $config */
    public function __construct(private readonly array $config)
    {
    }

    public function crear(): PDO
    {
        // TODO 03. Construir el DSN pgsql, configurar el PDO y devolverlo.
        throw new LogicException('Completa el TODO 03 en ConnectionFactory::crear().');
    }
}
