<?php

declare(strict_types=1);

namespace Inventario\Controlador;

use Inventario\Repositorio\EquipoRepository;
use Inventario\Soporte\Vista;

final class ListadoControlador
{
    public function __construct(private readonly EquipoRepository $repositorio)
    {
    }

    /** @param array<string, mixed> $consulta */
    public function mostrar(array $consulta): void
    {
        // TODO 06. Validar la categoría, consultar el repositorio y mostrar la vista.
        Vista::error(501, 'Completa el TODO 06 en ListadoControlador::mostrar().');
    }
}
