<?php

declare(strict_types=1);

namespace Inventario\Modelo;

final readonly class Equipo
{
    public function __construct(
        public int $id,
        public string $nombre,
        public string $codigoCategoria,
        public string $nombreCategoria,
        public string $ubicacion,
        public string $observaciones,
    ) {
    }
}
