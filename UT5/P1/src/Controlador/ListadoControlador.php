<?php

declare(strict_types=1);

namespace Inventario\Controlador;

use Inventario\Repositorio\EquipoRepository;
use Inventario\Soporte\Vista;

final class ListadoControlador
{
    public function __construct(private readonly EquipoRepository $repositorio) {}

    /** @param array<string, mixed> $consulta */
    public function mostrar(array $consulta): void
    {
        // TODO 06. Validar la categoría, consultar el repositorio y mostrar la vista.
        $categoria = $consulta['categoria'] ?? 'audio';
        $categorias = $this->repositorio->listarCategorias();

        if (!is_string($categoria) || !isset($categorias[$categoria])) {
            Vista::error(400, 'La categoría no es válida');
            return;
        }

        Vista::mostrar(
            'listado',
            [
                'categorias' => $categorias,
                'categoria' => $categoria,
                'equipos' => $this->repositorio->listarPorCategoria($categoria)
            ]
        );
    }
}
