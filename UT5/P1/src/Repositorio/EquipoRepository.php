<?php

declare(strict_types=1);

namespace Inventario\Repositorio;

use Inventario\Modelo\Equipo;
use LogicException;
use PDO;

final class EquipoRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return array<string, string> Categorías indexadas por código. */
    public function listarCategorias(): array
    {
        $consulta = $this->pdo->query('SELECT codigo, nombre FROM categorias ORDER BY nombre');

        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** @return list<array{id: int, nombre: string}> */
    public function listarPorCategoria(string $categoria): array
    {
        // TODO 04. Consultar el listado para una categoría y devolver las filas.
        throw new LogicException('Completa el TODO 04 en EquipoRepository::listarPorCategoria().');
    }

    public function buscarPorId(int $id): ?Equipo
    {
        // TODO 05. Buscar por ID y, si hay una fila, convertirla en un Equipo.
        throw new LogicException('Completa el TODO 05 en EquipoRepository::buscarPorId().');
    }
}
