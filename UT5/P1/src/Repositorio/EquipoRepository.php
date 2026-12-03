<?php

declare(strict_types=1);

namespace Inventario\Repositorio;

use Inventario\Modelo\Equipo;
use LogicException;
use PDO;

final class EquipoRepository
{
    public function __construct(private readonly PDO $pdo) {}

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
        $sql = 'SELECT id, nombre FROM equipos WHERE categoria_codigo = :categoria ORDER BY id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['categoria' => $categoria]);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?Equipo
    {
        // TODO 05. Buscar por ID y, si hay una fila, convertirla en un Equipo.
        $sql =
            'SELECT e.id, e.nombre AS equipo_nombre, e.categoria_codigo, 
                c.nombre AS categoria_nombre, u.nombre AS ubicacion_nombre, e.observaciones
             FROM equipos AS e
             JOIN categorias AS c ON c.codigo = e.categoria_codigo
             JOIN ubicaciones AS u ON u.id = e.ubicacion_id
             WHERE e.id = :id';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $equipo = $stmt->fetch();

        if ($equipo === false)
            return null;

        return new Equipo(
            (int) $equipo['id'],
            $equipo['equipo_nombre'],
            $equipo['categoria_codigo'],
            $equipo['categoria_nombre'],
            $equipo['ubicacion_nombre'],
            $equipo['observaciones']
        );
    }
}
