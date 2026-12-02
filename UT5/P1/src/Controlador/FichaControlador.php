<?php

declare(strict_types=1);

namespace Inventario\Controlador;

use Inventario\Repositorio\EquipoRepository;
use Inventario\Soporte\Vista;

final class FichaControlador
{
    public function __construct(private readonly EquipoRepository $repositorio)
    {
    }

    /** @param array<string, mixed> $consulta */
    public function mostrar(array $consulta): void
    {
        // TODO 07. Comprobar el permiso, validar el ID y mostrar la ficha.
        Vista::error(501, 'Completa el TODO 07 en FichaControlador::mostrar().');
    }
}
