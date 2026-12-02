<?php

declare(strict_types=1);

use Inventario\Infraestructura\ConnectionFactory;
use Inventario\Repositorio\EquipoRepository;

$fabrica = new ConnectionFactory([
    'host' => $_ENV['DB_HOST'],
    'puerto' => $_ENV['DB_PORT'],
    'base' => $_ENV['DB_NAME'],
    'usuario' => $_ENV['DB_USER'],
    'contrasena' => $_ENV['DB_PASSWORD'],
]);

return new EquipoRepository($fabrica->crear());
